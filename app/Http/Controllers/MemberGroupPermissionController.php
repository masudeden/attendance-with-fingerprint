<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Helper;
use App\Models\MemberGroup;
use App\Models\MemberGroupPermission;
use App\Models\MemberPermission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;

class MemberGroupPermissionController extends Controller
{

    public function __construct() {}

    public function index(Request $request)
    {
        $data['qpArr'] = $request->all();
        $data['targetArr'] = [];


        if ($request->ajax()) {
            // Get pagination and search parameters
            $start = $request->input('start', 0);
            $length = $request->input('length', 10);
            $search = $request->input('search.value');
            $order_column = $request->input('order')[0]['column'] ?? "id";
            $order_dir = $request->input('order')[0]['dir'] ?? "ASC";

            // Define sortable columns
            $columns = ["id", "name", "status"];
            $order_column = $columns[$order_column] ?? "id";

            // Fetch users with relationships
            $query = MemberGroup::orderBy('member_groups.order', 'asc')
                ->select('member_groups.*');


            $totalRecords = $query->count();

            // Apply search filter
            if ($search) {
                $query = $query->when($search, function ($query, $search) {
                    return $query->search($search); // Apply the 'search' scope for name and nid_no
                });
            }

            // Get total count before filtering

            $filteredRecords = $query->count();

            // Fetch paginated results
            $users = $query->orderBy($order_column, $order_dir)
                ->offset($start)
                ->limit($length)
                ->get();

            // Format data for DataTables
            $data = $users->map(function ($user, $index) use ($start) {
                // Status column
                $status = $user->status == '1'
                    ? '<span class="label label-success">' . __('english.ACTIVE') . '</span>'
                    : '<span class="label label-warning">' . __('english.INACTIVE') . '</span>';

                // Action buttons
                $action = '<div class="text-center user-action">';

                // Check permission for role permission
                if (Helper::isPermissionExists('member-group-permission.show')) {
                    $action .= '<a class="btn btn-primary btn-xs tooltips" href="' . URL::to('member-group-permission?member_group_id=' . $user->id) . '"
                                        title="Update Member Group Role Permission" data-container="body" data-trigger="hover"
                                        data-placement="top">
                                        <i class="fa fa-lock"></i>
                                    </a>';

                    $action .= '<a class="tooltips get-permission-info mb-1" data-toggle="modal"
                                        data-target="#permissionDetailsModal" data-id="' . $user->id . '"
                                        href="#permissionDetailsModal" title="' . __('english.PERMISSION_DETAILS') . '"
                                        data-container="body" data-trigger="hover" data-placement="top">
                                        <span class="btn btn-success btn-xs">
                                            <i class="fa fa-eye"></i>&nbsp;
                                        </span>
                                    </a>';
                }

                $action .= '</div>';

                return [
                    'serial' => $start + $index + 1,
                    'name' => $user->name ?? 'N/A',
                    'info' => $user->info ?? 'N/A',
                    'status' => $status,
                    'order' => $user->order,
                    'action' => $action,
                ];
            })->toArray();

            // Return JSON response
            return response()->json([
                "draw" => intval($request->input('draw')),
                "recordsTotal" => $totalRecords,
                "recordsFiltered" => $filteredRecords,
                "data" => $data
            ]);
        }


        if ($request->type == "group-wise-user-role") {
            $data['memberGroupList'] = MemberGroup::orderBy('order', 'asc')
                ->status('1')
                ->pluck('name', 'id')
                // ->prepend(__('english.SELECT_USER_GROUP_OPT'), '')
                ->toArray();
            return view('memberGroupPermission.createGroupWiseUserPermission', $data);
        }

        $memberGroupId = $request->member_group_id;
        if ($memberGroupId) {

            $prevPermission = MemberGroupPermission::where('member_group_id', $memberGroupId)->value('permission_list');

            $rawPermissions = json_decode($prevPermission, true);

            // Flatten permissions
            $data['assignedPermissions'] = collect($rawPermissions)
                ->flatten()
                ->map(fn($permission) => trim($permission)) // Trim whitespace
                ->toArray();

            $data['permissionList'] = Helper::getMemberGroupPermissionList();
            $data['memberGroupList'] = MemberGroup::orderBy('order', 'asc')
                ->status('1')
                ->pluck('name', 'id')
                // ->prepend(__('english.SELECT_USER_GROUP_OPT'), '')
                ->toArray();

            return view('memberGroupPermission.showPermissionGroupWise', $data);
        }

        return view('memberGroupPermission.index', $data);
    }

    public function showPermission(Request $request, $memberGroupId)
    {
        $prevPermission = MemberGroupPermission::where('member_group_id', $memberGroupId)->first();

        $rawPermissions = !empty($prevPermission->permission_list) ?  json_decode($prevPermission->permission_list, true) : null;
        $userInfo = MemberGroup::where('id', $memberGroupId)->first();
        if ($request->ajax()) {

            // Get the full permission list
            $permissionList = Helper::getMemberGroupPermissionList();

            // Expand and flatten permissions
            $assignedPermissions = collect($rawPermissions)
                ->flatten()
                ->flatMap(function ($permission) {
                    return explode(',', $permission);
                })
                ->map(fn($permission) => trim($permission))
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            // Filter the permission list to only show assigned permissions with their names
            $assignedWithNames = $this->getAssignedPermissionsWithNames($permissionList, $assignedPermissions);

            $view = view('memberGroupPermission.permissionDetailsModal', [
                'userInfo' => $userInfo,
                'assignedWithNames' => $assignedWithNames,
                'assignedPermissions' => $assignedPermissions
            ])->render();

            return response()->json(['html' => $view]);
        }

        $data['userInfo'] = $userInfo;

        // Flatten permissions
        $data['assignedPermissions'] = collect($rawPermissions)
            ->flatten()
            ->map(fn($permission) => trim($permission)) // Trim whitespace
            ->toArray();

        $data['permissionList'] = Helper::getMemberGroupPermissionList();

        return view('memberGroupPermission.showPermission', $data);
    }

    private function getAssignedPermissionsWithNames($permissionList, $assignedPermissions)
    {
        $result = [];

        foreach ($permissionList as $item) {
            // Handle root items with children
            if (isset($item['children'])) {
                $childPermissions = $this->getAssignedPermissionsWithNames($item['children'], $assignedPermissions);

                if (!empty($childPermissions)) {
                    $result[] = [
                        'root' => $item['root'] ?? null,
                        'children' => $childPermissions
                    ];
                }
            }
            // Handle items with actions (like Configure sections)
            elseif (isset($item['actions'])) {
                $filteredActions = array_filter($item['actions'], function ($action) use ($assignedPermissions) {
                    $actionPermissions = explode(',', $action['value']);
                    return !empty(array_intersect($actionPermissions, $assignedPermissions));
                });

                if (!empty($filteredActions)) {
                    $result[] = [
                        'text' => $item['text'],
                        'actions' => array_values($filteredActions)
                    ];
                }
            }
            // Handle simple permission items
            else {
                $permissions = explode(',', $item['value']);
                $matchedPermissions = array_intersect($permissions, $assignedPermissions);

                if (!empty($matchedPermissions)) {
                    $result[] = [
                        'value' => $item['value'],
                        'name' => $item['name']
                    ];
                }
            }
        }

        return $result;
    }

    public function savePermission(Request $request)
    {

        if ($request->store_type == "user-group") {

            try {
                if (!empty($request->member_group_id)) {

                    MemberGroupPermission::updateOrCreate(
                        ['member_group_id' => $request->member_group_id],
                        [
                            'permission_list' => $request->input('permissions') ?? null,
                            'created_by'      => Auth::user()->id ?? null,
                            'updated_by'      => Auth::user()->id ?? null,
                            'created_at'      => now(),
                            'updated_at'      => now(),
                        ]
                    );
                }

                Session::flash('success', trans('english.MEMBER_GROUP') . ' ' . trans('english.ROLE_PERMISSION') . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));

                return Response::json(array('success' => true, 'heading' => 'Success', 'message' => trans('english.MEMBER_GROUP') . ' ' . trans('english.ROLE_PERMISSION') . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY')), 201);
            } catch (\Exception $e) {
                DB::rollback();
                dd($e->getMessage());
                Session::flash('success', trans('english.MEMBER_GROUP') . ' ' . trans('english.ROLE_PERMISSION') . trans('english.COULD_NOT_BE_UPDATED') . $e->getMessage());
                return Response::json(array('success' => false, 'heading' => 'Error', 'message' => trans('english.MEMBER_GROUP') . ' ' . trans('english.ROLE_PERMISSION') . trans('english.COULD_NOT_BE_UPDATED')), 401);
            }
        }

        DB::beginTransaction();
        try {

            MemberGroupPermission::updateOrCreate(
                ['member_group_id' => $request->member_group_id],
                [
                    'permission_list' => $request->input('permissions') ?? null,
                    'created_by'      => Auth::user()->id ?? null,
                    'updated_by'      => Auth::user()->id ?? null,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]
            );

            DB::commit();
            return Response::json(array('success' => true, 'heading' => 'Success', 'message' => trans('english.MEMBER_GROUP') . ' ' . trans('english.ROLE_PERMISSION') . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY')), 201);
        } catch (\Exception $e) {
            DB::rollback();
            dd($e->getMessage());
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' => trans('english.MEMBER_GROUP') . ' ' . trans('english.ROLE_PERMISSION') . trans('english.COULD_NOT_BE_UPDATED')), 401);
        }
    }
}
