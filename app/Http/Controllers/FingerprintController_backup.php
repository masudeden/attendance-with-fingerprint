<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\FingerMatch;

class FingerprintController extends Controller
{
    /**
     * Enroll a fingerprint for a member.
     */
    public function enroll(Request $request)
    {
        $validated = $request->validate([
            'mobile_no'     => ['required','regex:/^(01[3-9]\d{8})$/'],
            'fp_template'   => ['required','string'], // Base64
            'device_id'     => ['nullable','string','max:100'],
            'captured_at'   => ['nullable','date'],
        ]);

        try {
            // 0) Decode Base64 safely
            $b64 = preg_replace('/\s+/', '', $validated['fp_template']);
            $b64 = strtr($b64, '-_', '+/'); // URL-safe -> std
            $pad = strlen($b64) % 4; if ($pad) $b64 .= str_repeat('=', 4 - $pad);
            $tplBinary = base64_decode($b64, true);
            if ($tplBinary === false || $tplBinary === '') {
                return response()->json(['status'=>false,'message'=>'Invalid template encoding'], 422);
            }

            $mobile = $validated['mobile_no'];
            $capturedAt = $validated['captured_at'] ?? now();

            // RULE #1: a mobile can have only ONE template
            $alreadyForThisMobile = DB::table('member_finger_prints')
                ->where('mobile_no', $mobile)
                ->exists();

            if ($alreadyForThisMobile) {
                return response()->json([
                    'status'  => false,
                    'message' => 'This mobile number is already enrolled',
                ], 409);
            }

            // RULE #2: the same template cannot be used by another mobile
            $pdo = DB::connection()->getPdo();
            $stmt = $pdo->prepare("
                SELECT mobile_no
                  FROM member_finger_prints
                 WHERE fp_template = :tpl
                 LIMIT 1
            ");
            $stmt->bindParam(':tpl', $tplBinary, \PDO::PARAM_LOB);
            $stmt->execute();
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);

            if ($row && $row['mobile_no'] !== $mobile) {
                return response()->json([
                    'status'  => false,
                    'message' => 'This fingerprint is already registered with another mobile number',
                ], 409);
            }

            // Insert
            $ins = $pdo->prepare("
                INSERT INTO member_finger_prints
                    (mobile_no, fp_template, device_id, captured_at, created_at, updated_at)
                VALUES
                    (:m, :tpl, :dev, :cap, NOW(), NOW())
            ");
            $ins->bindValue(':m', $mobile);
            $ins->bindParam(':tpl', $tplBinary, \PDO::PARAM_LOB);
            $ins->bindValue(':dev', $validated['device_id'] ?? null);
            $ins->bindValue(':cap', $capturedAt);
            $ins->execute();

            return response()->json([
                'status'  => true,
                'message' => 'Fingerprint enrolled'
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json(['status'=>false,'message'=>$ve->getMessage()], 422);
        } catch (\Throwable $e) {
            \Log::error('Enroll failed', ['err'=>$e->getMessage()]);
            return response()->json(['status'=>false,'message'=>'ENROLL_FAILED'], 500);
        }
    }

    /**
     * Verify a fingerprint against enrolled templates.
     */
    public function verify(Request $request)
    {
        try {
            // 1) Validate (mobile is OPTIONAL)
            $request->validate([
                'probe'     => ['required','string'],
                'mobile_no' => ['nullable','regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            ]);

            // 2) Base64 -> binary for probe
            $probeB64 = (string) $request->input('probe');
            $probeB64 = preg_replace('/\s+/', '', $probeB64);
            $probeB64 = strtr($probeB64, '-_', '+/');
            $pad = strlen($probeB64) % 4; if ($pad) $probeB64 .= str_repeat('=', 4 - $pad);
            $probeBin = base64_decode($probeB64, true);
            if ($probeBin === false || $probeBin === '') {
                return response()->json(['status'=>false,'message'=>'INVALID_PROBE_BASE64'], 422);
            }

            // 3) SDK init
            $pdo = \DB::connection()->getPdo();
            $fm  = new \App\Services\FingerMatch($pdo);

            // helper to normalize BLOB column to string
            $readBlob = static function ($col) : string {
                if (\is_resource($col)) {
                    $s = \stream_get_contents($col);
                    return ($s === false) ? '' : $s;
                }
                if (\is_string($col)) {
                    return $col; // LONGBLOB commonly arrives as string in Laravel
                }
                return (string) $col;  // fallback
            };

            // 4) Targeted verify (latest template for mobile_no)
            if ($request->filled('mobile_no')) {
                $mobile = preg_replace('/^\+?88/', '', (string) $request->input('mobile_no'));

                $row = \DB::table('member_finger_prints')
                    ->select(['mobile_no','fp_template']) // include mobile_no
                    ->where('mobile_no', $mobile)
                    ->orderByDesc('captured_at')
                    ->orderByDesc('id')
                    ->first();

                if (!$row) {
                    return response()->json(['status'=>false,'message'=>'TEMPLATE_NOT_FOUND'], 404);
                }

                $tpl = $readBlob($row->fp_template);
                if ($tpl === '') {
                    \Log::warning('FP: empty enrolled template', ['mobile'=>$mobile]);
                    return response()->json(['status'=>false,'message'=>'ENROLLED_TEMPLATE_EMPTY'], 500);
                }

                $res = $fm->compare($tpl, $probeBin);

                \Log::info('FP verify (targeted)', [
                    'mobile'    => $mobile,
                    'tpl_len'   => strlen($tpl),
                    'probe_len' => strlen($probeBin),
                    'result'    => $res,
                ]);

                return response()->json([
                    'status'  => true,
                    'data'    => array_merge($res, ['mobile_no' => $row->mobile_no]),
                    'message' => 'Fingerprint matched successfully',
                ], 200);
            } // <-- closes only the IF, not the TRY

            // 5) Global verify: scan all templates, first match wins
            $rows = \DB::table('member_finger_prints')->select(['mobile_no','fp_template'])->cursor();

            foreach ($rows as $row) {
                $tpl = $readBlob($row->fp_template);
                if ($tpl === '') {
                    \Log::warning('FP: empty template skipped', ['mobile'=>$row->mobile_no]);
                    continue;
                }

                $res = $fm->compare($tpl, $probeBin);
                if (!empty($res['match'])) {
                    \Log::info('FP verify (global) matched', [
                        'mobile'    => $row->mobile_no,
                        'tpl_len'   => strlen($tpl),
                        'probe_len' => strlen($probeBin),
                        'result'    => $res,
                    ]);

                    return response()->json([
                        'status'  => true,
                        'data'    => array_merge($res, ['mobile_no' => $row->mobile_no]),
                        'message' => 'Fingerprint matched successfully',
                    ], 200);
                }
            }

            // nothing matched
            return response()->json([
                'status'  => false,
                'message' => 'NO_MATCH',
                'data'    => new \stdClass(),
            ], 404);

        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json(['status'=>false,'message'=>$ve->getMessage()], 422);
        } catch (\Throwable $e) {
            \Log::error('FP VERIFY SERVER_ERROR', ['err'=>$e->getMessage(), 'trace'=>$e->getTraceAsString()]);
            return response()->json(['status'=>false,'message'=>'SERVER_ERROR'], 500);
        }
    }
}

