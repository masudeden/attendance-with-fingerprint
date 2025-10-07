<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class FingerprintController extends Controller
{
    /**
     * Enroll a fingerprint for a member.
     */


public function enroll(Request $request)
{
    $validated = $request->validate([
        'mobile_no'   => ['required','regex:/^(01[3-9]\d{8})$/'],
        'fp_template' => ['required','string'],   // Base64
        'device_id'   => ['nullable','string','max:100'],
        'guard_name'  => ['required','string','max:255'],
        'captured_at' => ['required','date'],
    ]);

    try {
        // 1) Decode Base64 → binary
        $b64 = preg_replace('/\s+/', '', $validated['fp_template']);
        $b64 = strtr($b64, '-_', '+/'); 
        $pad = strlen($b64) % 4; if ($pad) $b64 .= str_repeat('=', 4 - $pad);
        $tplBinary = base64_decode($b64, true);
        if ($tplBinary === false || $tplBinary === '') {
            return response()->json(['status'=>false,'message'=>'Invalid template encoding'], 422);
        }

        $mobile     = $validated['mobile_no'];
        $deviceId   = $validated['device_id'] ?? null;
        $guardName  = $validated['guard_name'];
        $capturedAt = Carbon::parse($validated['captured_at'])->toDateTimeString();

        // 2) RULE #1: Search Member Through Mobile Number
        if (DB::table('member_finger_prints')->where('mobile_no', $mobile)->exists()) {
            return response()->json([
                'status'  => false,
                'message' => 'This mobile number is already enrolled',
            ], 409);
        }

        // 3) RULE #2: Is the same fingerprint on another mobile?
        $row = DB::table('member_finger_prints')
            ->select('mobile_no')
            ->whereRaw('fp_template = ?', [$tplBinary])
            ->first();

        if ($row && $row->mobile_no !== $mobile) {
            return response()->json([
                'status'  => false,
                'message' => 'This fingerprint is already registered with another mobile number',
            ], 409);
        }

        // 4) Insert
        DB::table('member_finger_prints')->insert([
            'mobile_no'   => $mobile,
            'fp_template' => $tplBinary,
            'device_id'   => $deviceId,
            'guard_name'  => $guardName,
            'captured_at' => $capturedAt,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        // 5) Member Name (if Available)
        $member = DB::table('members')
            ->select(['name_en','name_bn'])
            ->where('mobile_no', $mobile)
            ->first();

        $displayName = $member
            ? ($member->name_en ?? $member->name_bn ?? $mobile)
            : $mobile;

        // 6) Success response
        return response()->json([
            'status'  => true,
            'data'    => [
                'name'       => $displayName,
                'mobile_no'  => $mobile,
                'guard_name' => $guardName,
            ],
            'message' => 'Fingerprint enrolled',
        ], 201);

    } catch (\Throwable $e) {
        Log::error('Enroll failed', ['err'=>$e->getMessage(), 'trace'=>$e->getTraceAsString()]);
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
                    ->orderByDesc('created_at')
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


public function attendance(Request $request)
{
    try {
        // 1) Validate unified body
        $request->validate([
            'probe'     => ['required','string'],
            'device_id' => ['required','string','max:255'],
            'date'      => ['required','date_format:Y-m-d'],
            'time'      => ['required','date_format:H:i:s'],
            'remarks'   => ['nullable','string','max:255'],
        ]);

        $date = (string)$request->input('date');
        $time = (string)$request->input('time');
        $reqDevice = (string)$request->input('device_id');

        // 2) Decode probe (Base64)
        $probeB64 = preg_replace('/\s+/', '', (string)$request->input('probe'));
        $probeB64 = strtr($probeB64, '-_', '+/');
        $pad = strlen($probeB64) % 4; if ($pad) { $probeB64 .= str_repeat('=', 4 - $pad); }
        $probeBin = base64_decode($probeB64, true);
        if ($probeBin === false || $probeBin === '') {
            return response()->json(['status'=>false,'message'=>'INVALID_PROBE_BASE64'], 422);
        }

        // 3) Init matcher
        $pdo = DB::connection()->getPdo();
        $fm  = new \App\Services\FingerMatch($pdo);

        $readBlob = static function ($col) : string {
            if (\is_resource($col)) { $s = \stream_get_contents($col); return ($s === false) ? '' : $s; }
            if (\is_string($col))   { return $col; }
            return (string) $col;
        };

        // 4) Match fingerprint globally
        $matchedMobile = null; $verify = null;
        $rows = DB::table('member_finger_prints')
            ->select(['mobile_no','fp_template'])
            ->orderByDesc('created_at')->orderByDesc('id')
            ->cursor();

        foreach ($rows as $r) {
            $tpl = $readBlob($r->fp_template);
            if ($tpl === '') continue;

            $cmp = $fm->compare($tpl, $probeBin);
            $verifyNorm = [
                'score_raw' => (int)($cmp['score_raw'] ?? 0),
                'percent'   => (int)round($cmp['percent'] ?? 0),
                'match'     => !empty($cmp['match']),
                'threshold' => (int)($cmp['threshold'] ?? 0),
                'scale'     => (int)($cmp['scale'] ?? 1000),
            ];

            if ($verifyNorm['match']) {
                $matchedMobile = $r->mobile_no;
                $verify = $verifyNorm;
                break;
            }
        }

        if (!$matchedMobile) {
            return response()->json(['status'=>false,'message'=>'NO_MATCH','data'=>new \stdClass()], 404);
        }

        // 5) Resolve member
        $member = DB::table('members')
            ->select(['id','name_en','name_bn'])
            ->where('mobile_no', $matchedMobile)
            ->first();

        if (!$member) {
            return response()->json(['status'=>false,'message'=>'MEMBER_NOT_FOUND'], 404);
        }
        $displayName = $member->name_en ?? $member->name_bn ?? $matchedMobile;

        // 6) Decide: Check-In vs Check-Out
        $existing = DB::table('attendance')
            ->where('member_id', $member->id)
            ->where('check_in_date', $date)
            ->first();

        if (!$existing) {
            // ---- Check-In ----

                DB::table('attendance')->insert([
                    'member_id'      => $member->id,
                    'device_id'      => $reqDevice,
                    'check_in_date'  => $date,
                    'in_time'        => $time,
                    'check_out_date' => null,
                    'out_time'       => null,
                    'status'         => 'Checked In',
                    'remarks'        => $request->input('remarks'),
                    'captured_at'    => now(),
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);

            return response()->json([
                'status'  => true,
                'data'    => [
                    'member_id'      => $member->id,
                    'mobile_no'      => $matchedMobile,
                    'name'            => $displayName,
                    'check_in_date'   => $date,
                    'check_in_day'    => Carbon::parse($date)->format('l'),
                    'check_in_time'   => $time,
                    'check_out_time'  => null,
                    'status'          => 'Checked In',
                    'verify'          => $verify,
                ],
                'message' => 'Successfully Checked In',
            ], 200);
        }

        // ---- Check-Out ----
/*        if (!empty($existing->out_time)) {
            return response()->json(['status'=>false,'message'=>'ALREADY_CHECKED_OUT'], 409);
        }*/

       // $check_in_date = $existing->check_in_date;

        //  Device must match
        if ($existing->device_id !== $reqDevice) {
            return response()->json([
                'status'  => false,
                'message' => 'CHECKOUT_DEVICE_MISMATCH',
            ], 403);
        }

        DB::table('attendance')->where('id', $existing->id)->update([
            'check_out_date' => $date,
            'out_time'       => $time,
            'status'         => 'Checked Out',
            // keep original device_id
            'remarks'        => $request->input('remarks') ?: $existing->remarks,
            'updated_at'     => now(),
        ]);

        return response()->json([
            'status'  => true,
            'data'    => [
                'member_id'      => $member->id,
                'mobile_no'      => $matchedMobile,
                'name'           => $displayName,
                'check_in_date'  => $existing->check_in_date,
                'check_out_date' => $date,
                'check_in_day'   => Carbon::parse($existing->check_in_date)->format('l'),
                'check_out_day'  => Carbon::parse($date)->format('l'),
                'check_in_time'  => $existing->in_time,
                'check_out_time' => $time,
                'status'         => 'Checked Out',
                'verify'         => $verify,
            ],
            'message' => 'Successfully Checked Out',
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $ve) {
        return response()->json(['status'=>false,'message'=>$ve->getMessage()], 422);
    } catch (\Throwable $e) {
        Log::error('ATTENDANCE SERVER_ERROR', ['err'=>$e->getMessage(), 'trace'=>$e->getTraceAsString()]);
        return response()->json(['status'=>false,'message'=>'SERVER_ERROR'], 500);
    }
}

}
