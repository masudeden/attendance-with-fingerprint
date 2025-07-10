<?php

namespace App\Http\Controllers;

use Helper;
use App\Imports\ExcelImport;
use App\Models\AcademicLevel;
use App\Models\CityCorporation;
use App\Models\District;
use App\Models\Member;
use App\Models\MemberAcademicInformation;
use App\Models\MemberMfsInfo;
use App\Models\MemberNidInfo;
use App\Models\MemberPermanentAddressInfo;
use App\Models\MemberPersonalInfo;
use App\Models\MemberPresentAddressInfo;
use App\Models\MemberQuotaSetup;
use App\Models\MemberTrainingInfo;
use App\Models\Pourashava;
use App\Models\Range;
use App\Models\RegistrationCompliance;
use App\Models\Training;
use App\Models\Union;
use App\Models\Upazila;
use App\Models\Ward;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class MassUploadMemberController extends Controller
{
    public function index(Request $request)
    {
        session()->forget(['memberData', 'memberTypeId']);
        $data = [];
        $massUploadMemberTypeList = array('' => __('english.SELECT_MEMBER_TYPE_OPT')) + Helper::massMemberTypeArr();
        $data['massUploadMemberTypeList']  = $massUploadMemberTypeList;

        return view('massUploadMember.index', $data);
    }

    public function importAllMembers(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'member_type_id' => 'required',
            'file' => 'required|mimes:xlsx,xls|max:20480'
        ], [
            'member_type_id.required' => 'Member Type must be selected!',
            'file.required' => 'File must be selected!',
        ]);

        // Retrieve validated data
        $memberTypeId = $validated['member_type_id'];
        $file = $validated['file'];

        // Convert Excel to an array efficiently
        $memberData = Excel::toArray(new ExcelImport, $file);

        // Store data in session (avoid unnecessary JSON encoding)
        session()->put('memberData', $memberData);
        session()->put('memberTypeId', $memberTypeId);

        // Redirect to the next step
        return redirect()->route('mass-upload-member.show-imported-member');
    }

    public function showImportedMember(Request $request)
    {
        // Retrieve session data
        $memberTypeId = session()->get('memberTypeId');
        $memberData = session()->get('memberData');

        $memberDataArr = $memberArr = [];

        if (!empty($memberData)) {
            $memberDataArr = array_slice($memberData[0], 1); // Skip the first row (header)
        }

        $errorFlag = false;
        // Track duplicates within the uploaded Excel file
        $uploadedMobiles = [];
        $uploadedEmails = [];
        $uploadedNids = [];
        $errors = [];
        // Fetch all existing records in one go
        $existingRecords = [
            'mobile' => $this->getExistingRecords(Member::class, 'mobile_no', array_column($memberDataArr, 0)),
            'email'  => $this->getExistingRecords(Member::class, 'email', array_column($memberDataArr, 1)),
            'nid'    => $this->getExistingRecords(Member::class, 'nid_no', array_column($memberDataArr, 2)),
        ];

        foreach ($memberDataArr as $index => $row) {

            // Mobile Number Validation
            $engNum = $row[0] ? Helper::convertBanglaToEnglish($row[0]) : null;
            $number = $engNum ? preg_replace('/\D/', '', $engNum) : null;
            if (isset($number)) {
                $formattedNumber = Helper::AddZeroBeforeNumber($number);

                // Check duplicate in Excel file
                if (in_array($formattedNumber, $uploadedMobiles)) {
                    $errors[] = "Mobile number Duplicate '$row[0]' found in Serial " . ($index + 1);
                    $memberArr[$index]['mobile_duplicate_error_msg'] = "Mobile number Duplicate " . ' ' . $row[0];
                    $errorFlag = true;
                } else {
                    $uploadedMobiles[] = $formattedNumber;
                }

                // Check duplicate in database
                if (in_array($formattedNumber, $existingRecords['mobile'])) {
                    $errors[] = "Mobile number '$formattedNumber' already exists in the database. Serial number " . ($index + 1) . ".";
                    $memberArr[$index]['mobile_no']['error_msg'] = "Mobile number $number is already taken";
                    $errorFlag = true;
                } else {
                    $memberArr[$index]['mobile_no'] = $formattedNumber;
                }
            } else {
                $memberArr[$index]['mobile_no']['error_msg'] = 'Empty';
                $errors[] = "Mobile number is empty in serial number " . ($index + 1) . ".";
                $errorFlag = true;
            }

            // Email Validation
            $email = $row[1] ?? null;
            if ($email) {
                if (in_array($email, $existingRecords['email'])) {
                    $memberArr[$index]['email']['error_msg'] = 'Email is already taken';
                } else {
                    $memberArr[$index]['email'] = $email;
                }
            } else {
                $memberArr[$index]['email']['error_msg'] = 'Empty';
            }

            // NID Validation
            $nid = isset($row[2]) ? Helper::convertBanglaToEnglish($row[2]) : null;
            if ($nid) {
                // Validate NID format
                $validator = Validator::make(
                    ['nid_no' => $nid],
                    ['nid_no' => ['numeric', 'digits_between:10,17']]
                );

                if ($validator->fails()) {
                    $memberArr[$index]['nid_no']['invalid'] = 'NID number ' . $nid . ' format is invalid';
                    $errors[] = "NID number " . $nid . " format is Invalid in serial number " . ($index + 1) . ".";
                    $errorFlag = true;
                }

                // Check duplicate in Excel file
                if (in_array($nid, $uploadedNids)) {
                    $errors[] = "NID number Duplicate '$nid' found in Serial " .  ($index + 1);
                    $memberArr[$index]['duplicate_nid_error_msg'] = "NID number Duplicate $nid ";
                    $errorFlag = true;
                } else {
                    $uploadedNids[] = $nid;
                }

                // Check duplicate in database
                if (in_array($nid, $existingRecords['nid'])) {
                    $memberArr[$index]['nid_no']['error_msg'] = 'NID number ' . $nid . ' is already taken';
                    $errors[] = "NID number '$nid' is already exists in the database. Serial number " . ($index + 1) . ".";
                    $errorFlag = true;
                } else {
                    $memberArr[$index]['nid_no']['value'] = $nid;
                }
            } else {
                $memberArr[$index]['nid_no']['error_msg'] = 'Empty';
                $errors[] = "NID number field is empty in serial number " . ($index + 1) . ".";
                $errorFlag = true;
            }

            // Name Field
            if (isset($row[3])) {
                $memberArr[$index]['name'] = $row[3];
            } else {
                $memberArr[$index]['name'] = null;
                // $errors[] = "Name field is empty in serial number " . ($index + 1) . ".";
                // $errorFlag = true;
            }

            // Name (Bangla) Field
            if (isset($row[4])) {
                $memberArr[$index]['name_bn'] = $row[4];
            } else {
                $memberArr[$index]['name_bn'] = null;
                $errors[] = "Name field is empty in serial number " . ($index + 1) . ".";
                $errorFlag = true;
            }

            // Father's Name Field
            if (isset($row[5])) {
                $memberArr[$index]['fathers_name'] = $row[5];
            } else {
                $memberArr[$index]['fathers_name'] = null;
                // $errors[] = "Father's name field is empty in serial number " . ($index + 1) . ".";
                $errorFlag = false;
            }

            // Mother's Name Field
            if (isset($row[6])) {
                $memberArr[$index]['mothers_name'] = $row[6];
            } else {
                $memberArr[$index]['mothers_name'] = null;
                // $errors[] = "Mother's name field is empty in serial number " . ($index + 1) . ".";
                $errorFlag = false;
            }

            // date of birth Field
            if (isset($row[7])) {
                $dateOfBirth = $row[7];
                $convertedDate = Helper::formatExcelDate($dateOfBirth);
                $memberArr[$index]['date_of_birth'] = $convertedDate;

                // Default values for age limits
                $trainedMemberMinAgeLimit = $unTrainedMemberMinAgeLimit = 18;
                $trainedMemberMaxAgeLimit = $unTrainedMemberMaxAgeLimit = 55;

                // Fetch age limits from the database
                $trainedMemberAgeInfo = RegistrationCompliance::where('is_trained', '1')->first();
                if ($trainedMemberAgeInfo) {
                    $trainedMemberMinAgeLimit = $trainedMemberAgeInfo->min_age;
                    $trainedMemberMaxAgeLimit = $trainedMemberAgeInfo->max_age;
                }

                $unTrainedMemberAgeInfo = RegistrationCompliance::where('is_trained', '2')->first();
                if ($unTrainedMemberAgeInfo) {
                    $unTrainedMemberMinAgeLimit = $unTrainedMemberAgeInfo->min_age;
                    $unTrainedMemberMaxAgeLimit = $unTrainedMemberAgeInfo->max_age;
                }

                // Calculate overall min & max age limits
                $minAgeLimit = min($trainedMemberMinAgeLimit, $unTrainedMemberMinAgeLimit);
                $maxAgeLimit = max($trainedMemberMaxAgeLimit, $unTrainedMemberMaxAgeLimit);

                // Application open date
                $applicationOpenDate = MemberQuotaSetup::value('application_open_date');
                if ($applicationOpenDate) {
                    $minDate = Carbon::parse($applicationOpenDate)->subYears($minAgeLimit)->format('Y-m-d');
                    $maxDate = Carbon::parse($applicationOpenDate)->subYears($maxAgeLimit + 1)->format('Y-m-d');
                } else {
                    $minDate = now()->subYears($minAgeLimit)->format('Y-m-d');
                    $maxDate = now()->subYears($maxAgeLimit + 1)->format('Y-m-d');
                }

                // Validate the date of birth
                $isInvalidDate = ($convertedDate < $maxDate || $convertedDate > $minDate);
                $memberArr[$index]['dob_invalid'] = $isInvalidDate;
            } else {
                $memberArr[$index]['date_of_birth'] = null;
                $errors[] = "Date of birth field is empty in serial number " . ($index + 1) . ".";
                $errorFlag = true;
            }

            // Gender processing inside your loop
            if (isset($row[8])) {
                $genderId = $this->getGenderId($row[8]);

                // Store gender ID and text
                $memberArr[$index]['gender_id'] = $genderId;
                $memberArr[$index]['gender_text'] = $row[8];  // Store the text as well

                // Handle invalid gender ID
                if (empty($genderId)) {
                    $memberArr[$index]['gender_id']['error_msg'] = 'Not Matched';
                    // $errorFlag = true;
                }
            } else {
                // Handle missing gender value
                $memberArr[$index]['gender_id']['error_msg'] = 'Empty';
                $memberArr[$index]['gender_text'] = null;
            }

            // Permanent Division
            if (!empty($row[10])) {
                $districtId = $this->getLocationId($row[11], District::class);

                $divisionId = null;
                if ($districtId) {
                    $divisionId = District::where('id', $districtId)->value('division_id');
                }

                $memberArr[$index]['permanent_division_id'] = $divisionId;
                $memberArr[$index]['permanent_division_text'] = $row[9];

                if (!empty($divisionId)) {
                    $memberArr[$index]['division_matched'] = 1;
                } else {
                    $memberArr[$index]['permanent_division_id']['alert_msg'] = 'Not Matched';
                }
            } else {
                $memberArr[$index]['permanent_division_id']['error_msg'] = 'Empty';
                $errorFlag = true;
            }

            // Permanent Range
            if (!empty($row[10])) {
                $rangeId = $this->getLocationId($row[10], Range::class);
                $memberArr[$index]['permanent_range_id'] = $rangeId;
                $memberArr[$index]['permanent_range_text'] = $row[10];

                if (empty($rangeId)) {
                    $memberArr[$index]['permanent_range_id']['alert_msg'] = 'Not Matched';
                }
            } elseif (empty($row[10])) {
                $districtId = $this->getLocationId($row[11], District::class);

                $rangeId = null;
                if ($districtId) {
                    $rangeId = Range::where('id', $districtId)->value('id');
                    $memberArr[$index]['permanent_range_id'] = $rangeId;
                }
            } else {
                $memberArr[$index]['permanent_range_id']['error_msg'] = 'Empty';
                $errors[] = "Range field is empty in serial number " . ($index + 1) . ".";
                $errorFlag = true;
            }

            // Permanent District
            if (isset($row[11])) {
                $districtId = $this->getLocationId($row[11], District::class);
                $memberArr[$index]['permanent_district_id'] = $districtId;
                $memberArr[$index]['permanent_district_text'] = $row[11];

                if (!empty($districtId)) {
                    $memberArr[$index]['district_matched'] = 1;
                } else {
                    $memberArr[$index]['permanent_district_id']['alert_msg'] = 'Not Matched';
                }
            } else {
                $memberArr[$index]['permanent_district_id']['error_msg'] = 'Empty';
                $errors[] = "Permanent district field is empty in serial number " . ($index + 1) . ".";
                $errorFlag = true;
            }

            // Permanent City Corporation
            if (isset($row[12])) {
                $cityCorporationId = $this->getLocationId($row[12], CityCorporation::class);
                $memberArr[$index]['permanent_city_corporation_id'] = $cityCorporationId;
                $memberArr[$index]['permanent_city_corporation_text'] = $row[12];

                if (!empty($cityCorporationId)) {
                    $memberArr[$index]['city_corporation_matched'] = 1;
                } else {
                    $memberArr[$index]['permanent_city_corporation_id']['alert_msg'] = 'Not Matched';
                }
            } else {
                $memberArr[$index]['permanent_city_corporation_id']['error_msg'] = 'Empty';
            }

            // Permanent Upazila
            if (isset($row[13])) {
                $upazilaId = $this->getLocationId($row[13], Upazila::class);
                $memberArr[$index]['permanent_upazila_id'] = $upazilaId;
                $memberArr[$index]['permanent_upazila_text'] = $row[13];

                if (!empty($upazilaId)) {
                    $memberArr[$index]['upazila_matched'] = 1;
                } else {
                    $memberArr[$index]['permanent_upazila_id']['alert_msg'] = 'Not Matched';
                }
            } else {
                $memberArr[$index]['permanent_upazila_id']['error_msg'] = 'Empty';
                $errors[] = "Permanent upazila field is empty in serial number " . ($index + 1) . ".";
                $errorFlag = true;
            }

            // Permanent Union
            if (isset($row[14])) {
                $unionId = $this->getLocationId($row[14], Union::class);
                $memberArr[$index]['permanent_union_id'] = $unionId;
                $memberArr[$index]['permanent_union_text'] = $row[14];

                if (!empty($unionId)) {
                    $memberArr[$index]['union_matched'] = 1;
                } else {
                    $memberArr[$index]['permanent_union_id']['alert_msg'] = 'Not Matched';
                }
            } else {
                $memberArr[$index]['permanent_union_id']['error_msg'] = 'Empty';
            }

            // Permanent Pourashava
            if (isset($row[15])) {
                $pourashavaId = $this->getLocationId($row[15], Pourashava::class);
                $memberArr[$index]['permanent_pourashava_id'] = $pourashavaId;
                $memberArr[$index]['permanent_pourashava_text'] = $row[15];

                if (!empty($pourashavaId)) {
                    $memberArr[$index]['pourashava_matched'] = 1;
                } else {
                    $memberArr[$index]['permanent_pourashava_id']['alert_msg'] = 'Not Matched';
                }
            } else {
                $memberArr[$index]['permanent_pourashava_id']['error_msg'] = 'Empty';
            }

            // Permanent Ward
            if (isset($row[16])) {
                $wardId = $this->getLocationId($row[16], Ward::class);
                $memberArr[$index]['permanent_ward_id'] = $wardId;
                $memberArr[$index]['permanent_ward_text'] = $row[16];

                if (!empty($wardId)) {
                    $memberArr[$index]['ward_matched'] = 1;
                } else {
                    $memberArr[$index]['permanent_ward_id']['alert_msg'] = 'Not Matched';
                }
            } else {
                $memberArr[$index]['permanent_ward_id']['error_msg'] = 'Empty';
            }

            // Permanent Village/Area Field
            if (isset($row[17])) {
                $memberArr[$index]['permanent_village'] = $row[17];
            } else {
                $memberArr[$index]['permanent_village'] = null;
                // $errors[] = "Permanent village field is empty in serial number " . ($index + 1) . ".";
                $errorFlag = false;
            }

            // Permanent Post Office Field
            if (isset($row[18])) {
                $memberArr[$index]['permanent_post_office'] = $row[18];
            } else {
                $memberArr[$index]['permanent_post_office'] = null;
                // $errors[] = "Permanent post office field is empty in serial number " . ($index + 1) . ".";
                $errorFlag = false;
            }

            // Academic Level
            if (isset($row[19])) {

                $academicValue = trim($row[19]);
                $academicId = $this->getAcademicId($academicValue); // This will return null if not matched
                $memberArr[$index]['academic_text'] = $academicValue;

                if ($academicId !== null) {
                    // Valid academic ID found
                    $memberArr[$index]['academic_id'] = $academicId;
                } else {
                    // No match found, explicitly set academic_id to null and add alert
                    $memberArr[$index]['academic_id'] = null;
                    $memberArr[$index]['academic_alert_msg'] = 'Not Matched';
                }
            } else {
                // Row[19] is empty, set academic_id to null and add error
                $memberArr[$index]['academic_id'] = null;
                $memberArr[$index]['academic_error_msg'] = 'Empty';
            }

            // institutione Field
            if (isset($row[20])) {
                $memberArr[$index]['institution'] = $row[20];
            } else {
                $memberArr[$index]['institution'] = null;
            }

            // Certificate No
            if (isset($row[21])) {
                $memberArr[$index]['certificate_no'] = $row[21];
            } else {
                $memberArr[$index]['certificate_no'] = null;
            }

            // Center Name
            if (isset($row[22])) {
                $memberArr[$index]['center_name'] = $row[22];
            } else {
                $memberArr[$index]['center_name'] = null;
            }

            // trg description
            if (isset($row[23])) {
                $memberArr[$index]['trg_description'] = $row[23];
            } else {
                $memberArr[$index]['trg_description'] = null;
            }

            // height
            if (isset($row[24])) {
                $memberArr[$index]['height'] = $row[24];
            } else {
                $memberArr[$index]['height'] = null;
            }

            // mfs account no
            if (isset($row[25])) {
                $number = $row[25] ?? null;
                $formattedNumber = Helper::AddZeroBeforeNumber($number);
                $memberArr[$index]['mfs_account'] = $formattedNumber;
            } else {
                $memberArr[$index]['mfs_account'] = null;
            }

            // mfs type
            if (isset($row[26])) {
                $memberArr[$index]['mfs_type'] = $row[26];
            } else {
                $memberArr[$index]['mfs_type'] = null;
            }

            // mfs owner
            if (isset($row[27])) {
                $memberArr[$index]['mfs_owner'] = $row[27];
            } else {
                $memberArr[$index]['mfs_owner'] = null;
            }
        }
        return view('massUploadMember.showImportedData', compact('memberData', 'memberArr', 'memberTypeId', 'errorFlag', 'errors'));
    }


    public function saveImportedMember(Request $request)
    {
        $memberTypeId = $request->member_type_id;
        $memberArr = json_decode($request->member_array, true);

        try {
            DB::beginTransaction();

            $batchSize = 200; // Adjust based on system capacity
            $memberChunks = array_chunk($memberArr, $batchSize);

            foreach ($memberChunks as $chunk) {
                $this->processMember($chunk, $memberTypeId);
            }
            DB::commit();

            Session::flash('success', __('english.MEMBERS_HAVE_BEEN_IMPORTED_SUCCESSFULLY'));

            $redirectUrl = [
                1 => 'member?type=1',
                2 => 'ansar-member?type=13&ansar_type=1',
                3 => 'ansar-member?type=13&ansar_type=2',
                4 => 'ansar-member?type=13&ansar_type=3',
            ][$memberTypeId] ?? 'mass-upload-member/show-imported-member';

            return Redirect::to($redirectUrl);
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', 'Member ' . trans('english.COULD_NOT_BE_INSERTED') . $e->getMessage());
            return Redirect::to('mass-upload-member/show-imported-member');
        }
    }

    private function processMember($memberChunk, $memberTypeId)
    {
        $status = $memberTypeId != 1 ? 13 : 1;
        $defaultPassword = !empty(__('english.DEFAULT_PASSWORD')) ? bcrypt(__('english.DEFAULT_PASSWORD')) : null;
        $mobileNo = null;
        $membersData = [];
        $memberNidData = [];
        $memberAcademicData = $memberTrainingData = $memberPersonalData = [];

        foreach ($memberChunk as $member) {

            if (isset($member['mobile_no']) && !is_array($member['mobile_no'])) {
                $mobileNo = preg_replace('/\D/', '', $member['mobile_no']);
            }

            $password = !empty($mobileNo) ? bcrypt($mobileNo) : null;

            $memberData = [
                'mobile_no' => $mobileNo,
                'email' => isset($member['email']) && !is_array($member['email']) ? $member['email'] : null,
                'gender' => isset($member['gender_id']) && !is_array($member['gender_id']) ? $member['gender_id'] : null,
                // 'certificate_no' => isset($member['certificate_no']) && !is_array($member['certificate_no']) ? $member['certificate_no'] : null,
                'member_status_id' => $status,
                'password' => $password,
                'member_from' => '2', //for mass upload
                'nid_verified' => '2', //for not verified
                'training_status' => (!empty($member['certificate_no']) || !empty($member['center_name'])) ? '1' : '2', //2 for not trained
                'created_by' => Auth::user()->id,
                'updated_by' => Auth::user()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $membersData[] = $memberData;
        }

        // Insert all members at once
        Member::insert($membersData);

        // Retrieve last inserted IDs
        $lastInsertedId = Member::latest('id')->first()->id;
        $newMemberIds = range($lastInsertedId - count($membersData) + 1, $lastInsertedId);

        foreach ($memberChunk as $index => $member) {
            $memberId = $newMemberIds[$index];

            $memberNidData[] = [
                'member_id' => $memberId,
                'nid_no' =>  $member['nid_no']['value'] ?? null,
                'name' => !empty($member['name']) ? $member['name'] : ($member['name_bn'] ?? null), //excel not given english name, so we add bangla name in english
                'name_bn' => $member['name_bn'] ?? null,
                'fathers_name' => $member['fathers_name'] ?? null,
                'mothers_name' => $member['mothers_name'] ?? null,
                'date_of_birth' =>  $member['date_of_birth'] ?? null,

                'name_from_excel' =>  !empty($member['name']) ? $member['name'] : ($member['name_bn'] ?? null),
                'name_bn_from_excel' =>  $member['name_bn'] ?? null,
                'fathers_name_from_excel' =>  $member['fathers_name'] ?? null,
                'mothers_name_from_excel' =>  $member['mothers_name'] ?? null,
            ];

            $isAcademicIdValid = !empty($member['academic_id']) && !is_array($member['academic_id']);
            $isInstitutionValid = !empty($member['institution']) && !is_array($member['institution']);

            if ($isAcademicIdValid || $isInstitutionValid || !empty($member['academic_text'])) {
                $memberAcademicData[] = [
                    'member_id'            => $memberId,
                    'academic_level_id'    => $isAcademicIdValid ? $member['academic_id'] : null,
                    'academic_level_text'  => $isAcademicIdValid ? null : ($member['academic_text'] ?? null),
                    'institute_name'       => $member['institution'] ?? null,
                    'created_by'           => Auth::id(),
                    'updated_by'           => Auth::id(),
                    'created_at'           => now(),
                    'updated_at'           => now(),
                ];
            }

            $this->prepareMemberAddressData($member, $memberId);

            if (!empty($member['certificate_no']) || !empty($member['center_name'])) {
                $memberTrainingData[] = [
                    'member_id' => $memberId,
                    'training_id' => 1, // Default training ID: VDP Moulik Training
                    'center' => $member['center_name'],
                    'certificate_no' => $member['certificate_no'],
                    'description' => $member['trg_description'],
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($member['height'])) {
                $memberPersonalData[] = [
                    'member_id' => $memberId,
                    'height_ft' => $member['height'],
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($member['mfs_account'])) {
                $memberMfsData[] = [
                    'member_id' => $memberId,
                    'account_no' =>  $member['mfs_account'] ?? null,
                    'type' => $member['mfs_type'],
                    'owner' => $member['mfs_owner'],
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Bulk insert into other tables
        if (!empty($memberNidData)) {
            MemberNidInfo::insert($memberNidData);
        }
        if (!empty($memberAcademicData)) {
            MemberAcademicInformation::insert($memberAcademicData);
        }
        if (!empty($memberTrainingData)) {
            MemberTrainingInfo::insert($memberTrainingData);
        }
        if (!empty($memberPersonalData)) {
            MemberPersonalInfo::insert($memberPersonalData);
        }

        if (!empty($memberMfsData)) {
            MemberMfsInfo::insert($memberMfsData);
        }

        if (!empty($memberNidData)) {
            foreach ($memberNidData as $data) {
                // For Log Report Start
                Helper::memberLifeCycleLogGenerate($data['member_id'], 'Created VDP Member (Excel)');
                // For Log Report End
            }
        }
    }

    private function prepareMemberAddressData($member, $memberId)
    {
        $addressTypeP = 1;
        $cityCorporationIdP = $pourashavaIdP = $unionIdP = null;

        if (isset($member['permanent_pourashava_id']) && !is_array($member['permanent_pourashava_id'])) {
            $pourashavaIdP = $member['permanent_pourashava_id'];
            $addressTypeP = 3;
        }
        if (isset($member['permanent_city_corporation_id']) && !is_array($member['permanent_city_corporation_id'])) {
            $cityCorporationIdP = $member['permanent_city_corporation_id'];
            $addressTypeP = 2;
        }
        if (isset($member['permanent_union_id']) && !is_array($member['permanent_union_id'])) {
            $unionIdP = $member['permanent_union_id'];
            $addressTypeP = 1;
        }

        //division id get from district id
        $divisionId = null;
        if (isset($member['permanent_district_id']) && !is_array($member['permanent_district_id'])) {
            $memberPermanentAddressArr['division_id'] = $member['permanent_division_id'] ?? null;
            $divisionId = District::where('id', $member['permanent_district_id'])->value('division_id');
        }

        $memberPermanentAddressArr = [
            'member_id' => $memberId,
            'address_type' => $addressTypeP,
            'division_id' => (isset($member['permanent_division_id']) && !is_array($member['permanent_division_id']) ? $member['permanent_division_id'] : ($divisionId ?? null)),
            'district_id' => isset($member['permanent_district_id']) && !is_array($member['permanent_district_id']) ? $member['permanent_district_id'] : null,
            'city_corporation_id' => $cityCorporationIdP,
            'pourashava_id' => $pourashavaIdP ?? null,
            'upazila_id' => isset($member['permanent_upazila_id']) && !is_array($member['permanent_upazila_id']) ? $member['permanent_upazila_id'] : null,
            'union_id' => $unionIdP ?? null,
            'ward_id' => isset($member['permanent_ward_id']) && !is_array($member['permanent_ward_id']) ? $member['permanent_ward_id'] : null,
            'village' =>  $member['permanent_village'] ?? null,
            'post_office' => $member['permanent_post_office'] ?? null,


            'division_nid' => $member['permanent_division_text'] ?? null,
            'district_nid' => $member['permanent_district_text'] ?? null,
            'city_corporation_or_pourashava_nid' => $member['permanent_city_corporation_text'] ?? null,
            'upazila_nid' => $member['permanent_upazila_text'] ?? null,
            'city_corporation_or_pourashava_nid' => $member['permanent_pourashava_text'] ?? null,
            'union_or_ward_nid' => $member['permanent_union_text'] ?? null,
            'ward_for_union_porishod_nid' => $member['permanent_ward_text'] ?? null,
            'village_nid' => $member['permanent_village'] ?? null,
            'post_office_nid' => $member['permanent_post_office'] ?? null,

            'division_matched' => isset($member['permanent_division_id']) || !empty($divisionId) ? '1' : $member['division_matched'] ?? null,
            'district_matched' => $member['district_matched'] ?? null,
            'upazila_matched' => $member['upazila_matched'] ?? null,
            'pourashava_matched' => $member['pourashava_matched'] ?? null,
            'city_corporation_matched' => $member['city_corporation_matched'] ?? null,
            'union_matched' => $member['union_matched'] ?? null,
            'ward_matched' => $member['ward_matched'] ?? null,
        ];

        MemberPermanentAddressInfo::insert($memberPermanentAddressArr);

        $memberPermanentAddressArr['same_as_permanent'] = 1;
        MemberPresentAddressInfo::create($memberPermanentAddressArr);
    }

    private function getExistingRecords($model, $column, array $values)
    {
        return $model::whereIn($column, $values)->pluck($column)->toArray();
    }

    // Caching the gender map for performance (if gender list rarely changes)
    function getGenderId($genderText)
    {
        $genderMap = Cache::remember('gender_map', 60, function () {
            $genderList = Helper::getGenderListBn();
            return collect(array_map('strtolower', $genderList))->flip();
        });

        return $genderMap->get(strtolower($genderText));
    }

    private function getLocationId($value, $model)
    {
        if (preg_match('/[\x{0980}-\x{09FF}]/u', $value)) {
            // If value contains Bangla characters, use 'name_bn'
            $columnName = 'name_bn';
            if ($model == Union::class) {
                // Remove Bangla numbering prefixes like "৭ নং"
                $normalizedValue = preg_replace('/^\s*[০-৯]+\s*নং\s*/u', '', trim($value));
                return $model::whereRaw('BINARY ' . $columnName . ' = ?', $normalizedValue)->value('id');
            } else {
                return $model::whereRaw('BINARY ' . $columnName . ' = ?', [trim($value)])->value('id');
            }
        } else {
            // If value is in English, use 'name'
            $columnName = 'name';
            return $model::whereRaw('LOWER(' . $columnName . ') = ?', [trim(strtolower($value))])->value('id');
        }
    }

    public function getAcademicId($academicValue)
    {
        // Remove all spaces (including full-width and non-breaking)
        $normalizedValue = preg_replace('/\s+/u', '', $academicValue);

        // Check if the value contains Bangla characters
        if (preg_match('/[\x{0980}-\x{09FF}]/u', $normalizedValue)) {
            // Match with name_bn for Bangla
            return AcademicLevel::whereRaw('BINARY education_deg_bng = ?', [$normalizedValue])->value('id');
        } else {
            // Match with English name, normalize to lowercase and strip spaces
            $normalizedEngValue = strtolower($academicValue);
            return AcademicLevel::whereRaw('LOWER(education_deg_eng) = ?', [$normalizedEngValue])->value('id');
        }
    }

    public function showErrorMember(Request $request)
    {
        $errors = json_decode($request->input('duplicate_members'), true) ?? [];

        // Render the error list inside the modal
        $view = view('massUploadMember.showDuplicateMemberDetails', compact('errors'))->render();
        return response()->json(['html' => $view]);
    }
}
