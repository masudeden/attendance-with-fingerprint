<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guard;
use App\Models\GuardWiseMember;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\Member;
use App\Models\MemberAddressInfo;
use App\Models\MemberToProject;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberSyncController extends Controller
{
    public function memberImport(Request $request)
    {
        $project = $request->get('project');
        $type = $request->get('type');
        $page = $request->get('page', 1);

        $secretKey = env('SSO_SECRET');
        if ($project == 'avmis_member') {
            $projectApiUrl = "http://192.168.68.114/avmis/api/all-member-data";
        } else if ($project == 'avmis_user') {
            $projectApiUrl = "http://192.168.68.114/avmis/api/all-user-data";
        } else if ($project == 'emis_ansar') {
            $projectApiUrl = "http://192.168.68.114/avmis/api/all-ansar-data-emis";
        } else if ($project == 'emis_user') {
            $projectApiUrl = "http://192.168.68.114/avmis/api/all-user-data-emis";
        }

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
                    $memberData = $item['basic_info'];
                    $addressData = $item['address'];
                    $guardInfo = $item['guard_info'];
                    $apiKey = $memberData['api_parent_key'];

                    $projectSlugFromRes = $responseBody['project'] ?? null;
                    $typeFromRes = $responseBody['type'] ?? null;


                    $projectId = Project::where('slug', $projectSlugFromRes)->value('id');
                    if (!$projectId) {
                        return response()->json([
                            'status' => false,
                            'message' => "Invalid project",
                        ], 400);
                    }

                    if ($projectSlugFromRes == 'avmis' && $typeFromRes == 'member') {
                        $memberData['member_group_id'] = 8; // Ansar/VDP
                        $memberData['username'] = $memberData['mobile_no'];
                    } elseif ($projectSlugFromRes == 'avmis' && $typeFromRes == 'user') {
                        if (in_array($memberData['user_group_id'], [1])) {
                            $memberData['member_group_id'] = 1; // Super Admin
                        } else if (in_array($memberData['user_group_id'], [10])) {
                            $memberData['member_group_id'] = 2; // Admin
                        } else if (in_array($memberData['user_group_id'], [2, 7, 8, 9])) {
                            $memberData['member_group_id'] = 3; // AV HQ
                        } else if (in_array($memberData['user_group_id'], [3])) {
                            $memberData['member_group_id'] = 4; // RC
                        } else if (in_array($memberData['user_group_id'], [4])) {
                            $memberData['member_group_id'] = 5; // DCA
                        } else if (in_array($memberData['user_group_id'], [5])) {
                            $memberData['member_group_id'] = 6; // UAVDO
                        } else if (in_array($memberData['user_group_id'], [6, 11, 12, 13, 14])) {
                            $memberData['member_group_id'] = 7; // Operator
                        }
                    } elseif ($projectSlugFromRes == 'emis' && $typeFromRes == 'ansar') {
                        $memberData['member_group_id'] = 8; // Ansar
                        $memberData['username'] = $memberData['mobile_no'];
                    } elseif ($projectSlugFromRes == 'emis' && $typeFromRes == 'user') {
                        if (in_array($memberData['type'], [11])) {
                            $memberData['member_group_id'] = 1; // Super Admin
                        } else if (in_array($memberData['type'], [77])) {
                            $memberData['member_group_id'] = 2; // Admin
                        } else if (in_array($memberData['type'], [33])) { //dg for this username
                            $memberData['member_group_id'] = 2; // AV HQ
                        } else if (in_array($memberData['type'], [66])) {
                            $memberData['member_group_id'] = 4; // RC
                        } else if (in_array($memberData['type'], [22])) {
                            $memberData['member_group_id'] = 5; // DCA
                        }
                        //  else if (in_array($memberData['type'], [5])) {
                        //     $memberData['member_group_id'] = 6; // UAVDO
                        // } 
                        else if (in_array($memberData['type'], [44, 55, 88, 99])) {
                            $memberData['member_group_id'] = 7; // Operator
                        }
                    } else {
                        return response()->json([
                            'status' => false,
                            'message' => "Invalid project or type",
                        ], 400);
                    }

                    if ($memberData['member_group_id'] == 8) {
                        $memberData['attendance_type_id'] = 1; // Set to 1 for Ansar/VDP
                    }


                    if (!empty($projectId)) {
                        $projectUsernames = [
                            $projectId => $memberData['username'] ?? null,
                        ];
                        $memberData['project_wise_username'] = json_encode($projectUsernames);
                    }

                    $member = Member::updateOrCreate(
                        ['api_parent_key' => $apiKey],
                        [
                            'username' => $memberData['username'] ?? null,
                            'password' => $memberData['password'] ?? null,
                            'project_wise_username' => $memberData['project_wise_username'] ?? null,
                            'ansar_id' => $memberData['ansar_id'] ?? null,
                            'vdp_id' => $memberData['vdp_id'] ?? null,
                            'employee_id' => $memberData['employee_id'] ?? null,
                            'mobile_no' => $memberData['mobile_no'] ?? null,
                            'email' => $memberData['email'] ?? null,
                            'gender' => $memberData['gender'] ?? null,
                            'nid_no' => $memberData['nid_no'] ?? null,
                            'name_en' => $memberData['name_en'] ?? null,
                            'name_bn' => $memberData['name_bn'] ?? null,
                            'father_name' => $memberData['father_name'] ?? null,
                            'mother_name' => $memberData['mother_name'] ?? null,
                            'date_of_birth' => $memberData['date_of_birth'] ?? null,
                            'status' => $memberData['status'] == '1' ? '1' : '2',
                            'designation' => $memberData['designation'] ?? null,
                            'member_group_id' => $memberData['member_group_id'],
                            'attendance_type_id' => $memberData['attendance_type_id'] ?? null,
                        ]
                    );

                    MemberAddressInfo::updateOrCreate(
                        ['member_id' => $member->id],
                        [
                            'division_id' => $addressData['division_id'] ?? null,
                            'division_text' => $addressData['division_text'] ?? null,
                            'range_id' => $addressData['range_id'] ?? null,
                            'range_text' => $addressData['range_text'] ?? null,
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

                    // Handle MemberToProject
                    MemberToProject::updateOrCreate(
                        ['member_id' => $member->id],
                        [
                            'project_id' => $projectId,
                        ]
                    );

                    // Save as JSON string
                    $validatedData['project_wise_username'] = json_encode($validatedData['project_usernames'] ?? []);

                    if (isset($guardInfo['guard_id'])) {
                        // Handle GuardWiseMember
                        GuardWiseMember::updateOrCreate(
                            ['member_id' => $member->id],
                            [
                                'guard_id' => $guardInfo['guard_id'] ?? null,
                                'emboded_status' => $guardInfo['emboded_status'] ?? null,
                                'created_by' => isset(Auth::user()->id) ? Auth::user()->id : null,
                                'updated_by' => isset(Auth::user()->id) ? Auth::user()->id : null,
                            ]
                        );
                    }

                    $imported++;
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'status' => false,
                    'message' => "Import failed on page {$page}",
                    'response' => $response->json(),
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

    public function guardImport(Request $request)
    {
        $project = $request->get('project');
        $type = $request->get('type');
        $page = $request->get('page', 1);

        $secretKey = env('SSO_SECRET');
        if ($project == 'emis_guard') {
            $projectApiUrl = "http://192.168.68.114/avmis/api/all-guard-data-emis";
        }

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
                    $guardData = $item['basic_info'];

                    $projectSlugFromRes = $responseBody['project'] ?? null;
                    $typeFromRes = $responseBody['type'] ?? null;
                    $apiKey = $guardData['api_parent_key'];

                    $projectId = Project::where('slug', $projectSlugFromRes)->value('id');
                    if (!$projectId) {
                        return response()->json([
                            'status' => false,
                            'message' => "Invalid project",
                        ], 400);
                    }

                    if (empty($projectSlugFromRes) || empty($typeFromRes)) {
                        return response()->json([
                            'status' => false,
                            'message' => "Invalid project or type",
                        ], 400);
                    }
                    // $arr = [
                    //     'api_parent_key' => $apiKey,
                    //         'project_id' => $projectId ?? null,
                    //         'guard_name' => $guardData['guard_name'] ?? null,
                    //         'division_id' => $guardData['division_id'] ?? null,
                    //         'division_text' => $guardData['division_text'] ?? null,
                    //         'district_id' => $guardData['district_id'] ?? null,
                    //         'district_text' => $guardData['district_text'] ?? null,
                    //         'upazila_id' => $guardData['upazila_id'] ?? null,
                    //         'upazila_text' => $guardData['upazila_text'] ?? null,
                    //         'address' => $guardData['address'] ?? null,
                    //         'contact_no' => $guardData['contact_no'] ?? null,
                    //         'status' => $guardData['status'] == 1 ? '1' : '0',
                    //         'created_by' => isset(Auth::user()->id) ? Auth::user()->id : null,
                    //         'updated_by' => isset(Auth::user()->id) ? Auth::user()->id : null,
                    // ];

                    Guard::updateOrCreate(
                        ['api_parent_key' => $apiKey],
                        [
                            'project_id' => $projectId ?? null,
                            'guard_name' => $guardData['guard_name'] ?? null,
                            'division_id' => $guardData['division_id'] ?? null,
                            'division_text' => $guardData['division_text'] ?? null,
                            'district_id' => $guardData['district_id'] ?? null,
                            'district_text' => $guardData['district_text'] ?? null,
                            'upazila_id' => $guardData['upazila_id'] ?? null,
                            'upazila_text' => $guardData['upazila_text'] ?? null,
                            'address' => $guardData['address'] ?? null,
                            'contact_no' => $guardData['contact_no'] ?? null,
                            'status' => $guardData['status'] == 1 ? '1' : '0',
                            'created_by' => isset(Auth::user()->id) ? Auth::user()->id : null,
                            'updated_by' => isset(Auth::user()->id) ? Auth::user()->id : null,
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
                    'response' => $response->json(),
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
