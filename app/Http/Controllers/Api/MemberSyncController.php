<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\Member;
use App\Models\MemberAddressInfo;
use App\Models\MemberToProject;
use Illuminate\Http\Request;

class MemberSyncController extends Controller
{
    public function memberImport(Request $request)
    {
        $page = $request->get('page', 1);

        $secretKey = env('SSO_SECRET');
        $projectApiUrl = "http://192.168.68.114/avmis/api/all-member-data";

        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Secret-Key' => $secretKey,
        ])->get($projectApiUrl, [
            'page' => $page
        ]);

        if (!$response->ok()) {
            return response()->json([
                'status' => false,
                'message' => "Failed to fetch data at page {$page}",
                'response' => $response->json(),
            ], 500);
        }

        $responseBody = $response->json();
        $imported = 0;

        if (!empty($responseBody['data'])) {
            DB::beginTransaction();
            try {
                foreach ($responseBody['data'] as $item) {
                    $memberData = $item['member'];
                    $addressData = $item['address'];
                    $guardInfo = $item['guard_info'];
                    $apiKey = $memberData['api_parent_key'];

                    $member = Member::updateOrCreate(
                        ['api_parent_key' => $apiKey],
                        [
                            'ansar_id' => $memberData['ansar_id'] ?? null,
                            'vdp_id' => $memberData['vdp_id'] ?? null,
                            'mobile_no' => $memberData['mobile_no'] ?? null,
                            'email' => $memberData['email'] ?? null,
                            'gender' => $memberData['gender'] ?? null,
                            'nid_no' => $memberData['nid_no'] ?? null,
                            'name_en' => $memberData['name_en'] ?? null,
                            'name_bn' => $memberData['name_bn'] ?? null,
                            'father_name' => $memberData['father_name'] ?? null,
                            'mother_name' => $memberData['mother_name'] ?? null,
                            'data_of_birth' => $memberData['date_of_birth'] ?? null,
                            'status' => '1'
                        ]
                    );

                    MemberAddressInfo::updateOrCreate(
                        ['member_id' => $member->id],
                        [
                            'division_id' => $addressData['division_id'] ?? null,
                            'division_text' => $addressData['division_text'] ?? null,
                            'district_id' => $addressData['district_id'] ?? null,
                            'district_text' => $addressData['district_text'] ?? null,
                            'city_corporation_id' => $addressData['city_corporation_id'] ?? null,
                            'city_corporation_text' => $addressData['city_corporation_text'] ?? null,
                            'pourashava_id' => $addressData['pourashava_id'] ?? null,
                            'pourashava_text' => $addressData['pourashava_text'] ?? null,
                            'upazila_id' => $addressData['upazila_id'] ?? null,
                            'upazila_text' => $addressData['upazila_text'] ?? null,
                            'union_id' => $addressData['union_id'] ?? null,
                            'union_text' => $addressData['union_text'] ?? null,
                            'ward_id' => $addressData['ward_id'] ?? null,
                            'ward_text' => $addressData['ward_text'] ?? null,
                            'post_office' => $addressData['post_office'] ?? null,
                            'village' => $addressData['village'] ?? null,
                        ]
                    );

                    MemberToProject::updateOrCreate(
                        ['member_id' => $member->id],
                        [
                            'project_id' => 2,
                        ]
                    );

                    $imported++;
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'status' => false,
                    'message' => "Import failed on page {$page}",
                    'error' => $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'status' => true,
            'message' => "Imported page {$page} successfully",
            'imported' => $imported,
            'last_page' => $responseBody['meta']['last_page'] ?? $page
        ]);
    }
}
