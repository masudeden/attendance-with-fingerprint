<?php
declare(strict_types=1);

namespace App\Services;

final class FingerMatch
{
    private \PDO $pdo;
    private $ffi;
    private int $maxScore;
    private int $passThreshold;

    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;

        if (!\extension_loaded('FFI')) {
            throw new \RuntimeException('FFI is not enabled in PHP.');
        }

        $libReal = \realpath(config('fingerprint.lib_path'));
        if ($libReal === false || !\is_file($libReal) || !\is_readable($libReal)) {
            throw new \RuntimeException('Fingerprint library not found or not readable: ' . config('fingerprint.lib_path'));
        }

        // Vendor SDK C header
        $cdef = <<<CDEF
            short MatchScore(const unsigned char* tplA, const unsigned char* tplB);
            short Match2Fp(const unsigned char* tplA, const unsigned char* tplB);
            void  AlgVersion(char* out);
        CDEF;

        $this->ffi = \FFI::cdef($cdef, $libReal);

        $this->maxScore      = (int) config('fingerprint.max_score', 100);
        if ($this->maxScore <= 0) { $this->maxScore = 100; }

        $this->passThreshold = (int) config('fingerprint.pass_threshold_percent', 70);
    }

    /**
     * Decode payload to raw bytes.
     * Accepts base64 (standard or URL-safe), hex, or raw.
     */
    public static function decodeIncoming(string $payload, string $format = 'base64'): string
    {
        $format = strtolower($format);

        if ($format === 'base64') {
            $b64 = preg_replace('/\s+/', '', $payload ?? '');
            $b64 = strtr($b64, '-_', '+/'); // URL-safe → std
            $pad = strlen($b64) % 4;
            if ($pad) { $b64 .= str_repeat('=', 4 - $pad); }

            $bin = base64_decode($b64, true);
            if ($bin === false) {
                throw new \InvalidArgumentException('Invalid Base64 payload');
            }
            return $bin;
        }

        if ($format === 'hex') {
            if (!ctype_xdigit($payload) || (strlen($payload) % 2) !== 0) {
                throw new \InvalidArgumentException('Invalid HEX payload');
            }
            $bin = hex2bin($payload);
            if ($bin === false) {
                throw new \InvalidArgumentException('HEX decode failed');
            }
            return $bin;
        }

        // Assume already raw
        return $payload;
    }

    /**
     * Internal safe SDK call using allocated buffers.
     */
    private function callCompare(string $a, string $b): int
    {
        $lenA = strlen($a);
        $lenB = strlen($b);
        if ($lenA === 0 || $lenB === 0) {
            return -1;
        }

        $bufA = \FFI::new("unsigned char[$lenA]", false);
        \FFI::memcpy($bufA, $a, $lenA);

        $bufB = \FFI::new("unsigned char[$lenB]", false);
        \FFI::memcpy($bufB, $b, $lenB);

        // Attempt 1: MatchScore
        try {
            $score = (int) $this->ffi->MatchScore($bufA, $bufB);
        } catch (\Throwable $e) {
            $score = -32768; // sentinel
        }

        // Fallback if negative
        if ($score < 0) {
            try {
                $score = (int) $this->ffi->Match2Fp($bufA, $bufB);
            } catch (\Throwable $e) {
                $score = -32767;
            }
        }

        return $score;
    }

    /**
     * Compare two templates and return structured result.
     */
    public function compare(string $enrolledTpl, string $probeTpl): array
    {
        $scoreRaw = $this->callCompare($enrolledTpl, $probeTpl);

        if ($scoreRaw < 0) {
            return [
                'score_raw' => $scoreRaw,
                'percent'   => 0,
                'match'     => false,
                'threshold' => $this->passThreshold,
                'scale'     => $this->maxScore,
                'reason'    => 'SDK_NEGATIVE_SCORE',
            ];
        }

        $percent = (int) round(($scoreRaw / $this->maxScore) * 100);
        $percent = max(0, min(100, $percent));

        $match = ($percent >= $this->passThreshold);

        return [
            'score_raw' => $scoreRaw,
            'percent'   => $percent,
            'match'     => $match,
            'threshold' => $this->passThreshold,
            'scale'     => $this->maxScore,
        ];
    }
}

