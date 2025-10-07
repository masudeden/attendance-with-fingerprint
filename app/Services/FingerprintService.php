<?php

namespace App\Services;

use App\Models\Member;
use Illuminate\Support\Facades\DB;

class FingerprintService
{
    public function __construct() {}

    /** Step-1: mobile_no দিয়ে member খুঁজে name_bn রিটার্ন */
    public function checkMobile(string $mobile): array
    {
        $normalized = preg_replace('/^\+?88/', '', $mobile);
        $member = Member::where('mobile_no', $normalized)->first();

        if (!$member) {
            return ['ok'=>false, 'message'=>'Member not found'];
        }
        return ['ok'=>true, 'name_bn'=>$member->name_bn, 'member_id'=>$member->id, 'mobile_no'=>$member->mobile_no];
    }

    /** Step-2: ফিঙ্গারপ্রিন্ট সেভ (Base64/HEX/raw → binary, তারপর INSERT LONGBLOB) */
    public function enroll(int $memberId, string $mobile, string $tplPayload, string $format='base64', ?string $deviceId=null, ?string $capturedAt=null): array
    {
        $pdo = DB::connection()->getPdo();
        $fm  = new \App\Services\FingerMatch($pdo);

        $bin = \App\Services\FingerMatch::decodeIncoming($tplPayload, $format); // আপনার ফাইলের একই মেথড :contentReference[oaicite:15]{index=15}

        DB::beginTransaction();
        try {
            $fm->saveEnrollmentRow($memberId, $mobile, $bin, $deviceId, $capturedAt);
            DB::commit();
            return ['ok'=>true];
        } catch (\Throwable $e) {
            DB::rollBack();
            return ['ok'=>false, 'message'=>'SERVER_ERROR'];
        }
    }

    /** Verify: probe vs latest enrolled of the member */
    public function verifyByMember(int $memberId, string $probePayload, string $format='base64'): array
    {
        $pdo = DB::connection()->getPdo();
        $fm  = new \App\Services\FingerMatch($pdo);
        $probe = \App\Services\FingerMatch::decodeIncoming($probePayload, $format);
        return $fm->verifyByMemberId($memberId, $probe);
    }

    /** Verify (fallback): probe vs all templates (প্রথম ম্যাচ পেলেই রিটার্ন) */
    public function verifyAgainstAll(string $probePayload, string $format='base64'): array
    {
        $pdo = DB::connection()->getPdo();
        $fm  = new \App\Services\FingerMatch($pdo);
        $probe = \App\Services\FingerMatch::decodeIncoming($probePayload, $format);

        $stmt = $pdo->query("SELECT mfp.member_id, mfp.mobile_no, mfp.fp_template, mem.name_bn
                             FROM member_finger_prints mfp
                             LEFT JOIN members mem ON mem.id = mfp.member_id");

        foreach ($stmt as $row) {
            $tpl = $row['fp_template'];
            if (\is_resource($tpl)) $tpl = \stream_get_contents($tpl);
            $res = $fm->compare($tpl, $probe); // আপনার compare() লজিক 그대로 ব্যবহার :contentReference[oaicite:16]{index=16}
            if (!empty($res['match'])) {
                return [
                    'ok'        => true,
                    'member_id' => (int) $row['member_id'],
                    'mobile_no' => $row['mobile_no'],
                    'name_bn'   => $row['name_bn'] ?? '',
                    'percent'   => $res['percent'],
                    'score'     => $res['score_raw'],
                ];
            }
        }
        return ['ok'=>false, 'message'=>'NO_MATCH'];
    }
}

