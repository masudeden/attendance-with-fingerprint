@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">

        <!-- BEGIN PORTLET-->
        @include('includes.flash')
        <!-- END PORTLET-->
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-user"></i>@lang('english.MEMBER') @lang('english.LIST')
                        </div>
                        <div class="actions">
                            <a href="{{ URL::to('import-member-ui') }}" class="btn btn-default btn-sm">
                                <i class="fa fa-plus"></i> Import @lang('english.MEMBER')</a>

                            @if (Helper::isPermissionExists('member.create'))
                                <a href="{{ URL::to('member/create' . Helper::queryPageStr($qpArr)) }}"
                                    class="btn btn-default btn-sm">
                                    <i class="fa fa-plus"></i> {{ trans('english.CREATE_A_MEMBER') }} </a>
                            @endif
                        </div>
                    </div>
                    <div class="portlet-body">

                        {{ Form::open(['role' => 'form', 'method' => 'GET', 'url' => 'member', 'filter', 'id' => 'memberFilter']) }}

                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group tooltips" title="Search by Username/Name">
                                    <label class="control-label">{{ trans('english.SEARCH_TEXT') }}</label>
                                    {{ Form::text('search_text', Request::get('search_text'), ['id' => 'userSearchText', 'class' => 'form-control', 'placeholder' => 'Search by Username/Name']) }}
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label">{{ trans('english.PROJECT') }}</label>
                                    {{ Form::select('project_id', $projectList, Request::get('project_id'), ['class' => 'form-control dopdownselect', 'id' => 'projectId']) }}
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label">{{ trans('english.GROUP') }}</label>
                                    {{ Form::select('member_group_id', $groupList, Request::get('member_group_id'), ['class' => 'form-control dopdownselect', 'id' => 'memberGroupId']) }}
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label" for="status">@lang('english.STATUS')</label>
                                    {!! Form::select(
                                        'status',
                                        ['' => __('english.SELECT_STATUS'), '1' => __('english.ACTIVE'), '2' => __('english.INACTIVE')],
                                        Request::get('status'),
                                        [
                                            'class' => 'form-control dopdownselect',
                                            'id' => 'status',
                                        ],
                                    ) !!}
                                </div>
                            </div>
                            {{-- <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label" for="availableForAttendance">@lang('english.AVAILABLE_FOR_ATTENDANCE')
                                        :</label>
                                    <div class="md-checkbox has-success" style="margin: 0 15px">
                                        {!! Form::checkbox('available_for_attendance', '1', request('available_for_attendance') == '1' ? true : false, [
                                            'id' => 'availableForAttendance',
                                            'class' => 'md-check',
                                        ]) !!}
                                        <label for="availableForAttendance">
                                            <span class="inc"></span>
                                            <span class="check mark-caheck"></span>
                                            <span class="box mark-caheck"></span>
                                        </label>

                                        <span class="text-bold">(Uncheck for all members)</span>

                                    </div>
                                </div>

                            </div> --}}

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">{{ trans('english.ATTENDANCE_TYPE') }}</label>
                                    {{ Form::select('attendance_type_id', $attendanceTypeList, Request::get('attendance_type_id'), ['class' => 'form-control dopdownselect', 'id' => 'attendanceTypeId']) }}
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 text-center">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-md green btn-outline filter-submit">
                                        <i class="fa fa-search"></i> Filter
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{ Form::close() }}
                        <div class="row">
                            <div class="table-responsive table-scrollbar">
                                <div class="col-md-12">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>{{ trans('english.SL_NO') }}</th>
                                                <th>{{ trans('english.NAME') }}</th>
                                                <th>{{ trans('english.USERNAME') }}</th>
                                                <th class='text-center'>{{ trans('english.PHOTO') }}
                                                </th>
                                                <th>{{ trans('english.OTP') . ' ' . trans('english.MOBILE_NO') }}</th>
                                                <th>{{ trans('english.GROUP') }}</th>
                                                <th>{{ trans('english.PROJECT') }}</th>
                                                <th>{{ trans('english.ATTENDANCE_TYPE') }}</th>
                                                <th>{{ trans('english.STATUS') }}</th>
                                                @if (Helper::isPermissionExists('member.edit') ||
                                                        Helper::isPermissionExists('member.destroy') ||
                                                        Helper::isPermissionExists('member.statusChange') ||
                                                        Helper::isPermissionExists('member.change_pass') ||
                                                        Helper::isPermissionExists('users.otpMobileNumberSetup') ||
                                                        Helper::isPermissionExists('member.projectAndUsernameSetupModal') ||
                                                        Helper::isPermissionExists('member.getUserInfo'))
                                                    <th class='text-center th-action'>
                                                        {{ trans('english.ACTION') }}</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!$targetArr->isEmpty())
                                                <?php
                                                $page = Request::get('page');
                                                $page = empty($page) ? 1 : $page;
                                                $sl = ($page - 1) * Session::get('paginatorCount');
                                                ?>
                                                @foreach ($targetArr as $value)
                                                    <tr class="contain-center">
                                                        <td>{{ ++$sl }}</td>
                                                        <td>{{ $value->name_en ?? '' }}
                                                        </td>
                                                        <td>{{ $value->username }}</td>
                                                        <td class="text-center">
                                                            @if (isset($value->photo))
                                                                <img width="45" height="45"
                                                                    src="{{ asset($value->photo) }}"
                                                                    alt="{{ $value->name_en }}">
                                                            @else
                                                                <img width="45" height="45"
                                                                    src="{{ URL::to('/') }}/public/img/unknown.png"
                                                                    alt="{{ $value->name_en }}">
                                                            @endif
                                                        </td>
                                                        <td>{{ $value->mobile_no ?? '' }}
                                                        <td>{{ isset($value->memberGroup) ? $value->memberGroup->name : '' }}
                                                        <td>
                                                            @if (!empty($value->projects))
                                                                @foreach ($value->projects as $project)
                                                                    <span
                                                                        class="badge badge-primary text-bold">{{ $project->title }}</span>
                                                                @endforeach
                                                            @endif
                                                        </td>
                                                        <td>{{ isset($value->attendanceType) ? $value->attendanceType->name : 'Not Required' }}

                                                        <td class="text-center">
                                                            @if ($value->status == '1')
                                                                <span class="label label-success">@lang('english.ACTIVE')</span>
                                                            @else
                                                                <span class="label label-warning">@lang('english.INACTIVE')</span>
                                                            @endif
                                                        </td>
                                                        @if (Helper::isPermissionExists('member.edit') ||
                                                                Helper::isPermissionExists('member.destroy') ||
                                                                Helper::isPermissionExists('member.statusChange') ||
                                                                Helper::isPermissionExists('member.change_pass') ||
                                                                Helper::isPermissionExists('member.otpMobileNumberSetup') ||
                                                                Helper::isPermissionExists('member.projectAndUsernameSetupModal') ||
                                                                Helper::isPermissionExists('member.getUserInfo'))
                                                            <td class="action-center r td-action">
                                                                <div class="text-center user-action">
                                                                    {{ Form::open(['url' => 'member/' . $value->id, 'id' => 'delete']) }}
                                                                    {{ Form::hidden('_method', 'DELETE') }}
                                                                    {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}

                                                                    <?php
                                                                    $dd = Request::query();
                                                                    if (!empty($dd)) {
                                                                        $param = '';
                                                                        $sn = 1;
                                                                    
                                                                        foreach ($dd as $key => $item) {
                                                                            if ($sn === 1) {
                                                                                $param .= $key . '=' . $item;
                                                                            } else {
                                                                                $param .= '&' . $key . '=' . $item;
                                                                            }
                                                                            $sn++;
                                                                        } //foreach
                                                                    }
                                                                    ?>
                                                                    @if (Helper::isPermissionExists('member.getUserInfo'))
                                                                        <a class="tooltips get-user-info mb-1"
                                                                            data-toggle="modal" data-target="#userModal"
                                                                            data-id="{{ $value->id }}" href="#userModal"
                                                                            title="{{ trans('english.DETAILS') }}"
                                                                            data-container="body" data-trigger="hover"
                                                                            data-placement="top">
                                                                            <span class="btn btn-success btn-xs">
                                                                                <i class='fa fa-user'></i>&nbsp;
                                                                            </span>
                                                                        </a>
                                                                    @endif

                                                                    @if (Helper::isPermissionExists('member.edit'))
                                                                        <a class='btn btn-primary btn-xs tooltips'
                                                                            href="{{ URL::to('member/' . $value->id . '/edit' . Helper::queryPageStr($qpArr)) }}"
                                                                            title="Edit Member" data-container="body"
                                                                            data-trigger="hover" data-placement="top">
                                                                            <i class='fa fa-edit'></i>
                                                                        </a>
                                                                    @endif

                                                                    @if (Helper::isPermissionExists('member.otpMobileNumberSetup'))
                                                                        <a class="tooltips otp-mobile-number-setup mb-1"
                                                                            data-toggle="modal"
                                                                            data-target="#userOtpSetupModal"
                                                                            data-id="{{ $value->id }}"
                                                                            href="#userOtpSetupModal"
                                                                            title="Setup OTP Mobile number"
                                                                            data-container="body" data-trigger="hover"
                                                                            data-placement="top">
                                                                            <span class="btn btn-success btn-xs">
                                                                                <i class='fa fa-mobile-alt'
                                                                                    style="margin-right: -3px;"></i>&nbsp;
                                                                            </span>
                                                                        </a>
                                                                    @endif

                                                                    @if (Helper::isPermissionExists('member.projectAndUsernameSetupModal'))
                                                                        <a class="tooltips project-username-setup mb-1"
                                                                            data-toggle="modal"
                                                                            data-target="#userProjectUsernameSetupModal"
                                                                            data-id="{{ $value->id }}"
                                                                            href="#userProjectUsernameSetupModal"
                                                                            title="Setup Project and Username"
                                                                            data-container="body" data-trigger="hover"
                                                                            data-placement="top">
                                                                            <span class="btn btn-success btn-xs">
                                                                                <i class='fa fa-plus'
                                                                                    style="margin-right: -3px;"></i>&nbsp;
                                                                            </span>
                                                                        </a>
                                                                    @endif

                                                                    @if (Helper::isPermissionExists('member.change_pass'))
                                                                        <a class="tooltips"
                                                                            href="{{ URL::to('member/cp/' . $value->id) }}@if (isset($param)) {{ '/' . $param }} @endif"
                                                                            data-original-title="Change Password">
                                                                            <span class="btn btn-success btn-xs">
                                                                                <i class="fa fa-key"></i>
                                                                            </span>
                                                                        </a>
                                                                    @endif

                                                                    @if (Helper::isPermissionExists('member.statusChange'))
                                                                        <a class='btn btn-info btn-xs tooltips'
                                                                            href="{{ URL::to('member/activate/' . $value->id) }}@if (isset($param)) {{ '/' . $param }} @endif"
                                                                            data-rel="tooltip"
                                                                            title="@if ($value->status == '1') Click here for Inactivate @else Click here for Activate @endif"
                                                                            data-container="body" data-trigger="hover"
                                                                            data-placement="top">
                                                                            @if ($value->status == '1')
                                                                                <i class='fas fa-times'></i>
                                                                            @else
                                                                                <i class='fa fa-check-circle'></i>
                                                                            @endif
                                                                        </a>
                                                                    @endif

                                                                    @if (Helper::isPermissionExists('member.destroy'))
                                                                        <button class="btn btn-danger btn-xs tooltips"
                                                                            type="submit" title="Delete"
                                                                            data-placement="top" data-rel="tooltip"
                                                                            data-original-title="Delete">
                                                                            <i class='fa fa-trash'></i>
                                                                        </button>
                                                                    @endif

                                                                    {{ Form::close() }}
                                                                </div>
                                                            </td>
                                                        @endif
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="20">
                                                        {{ trans('english.MEMBER_NOT_FOUND') }}</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                @include('layouts.paginator')
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->

    {{-- User Details Modal --}}
    <div id="userModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="userModalShow">

            </div>
        </div>

    </div>

    {{-- User OTP Setup Modal --}}
    <div id="userOtpSetupModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="userOtpSetupModalShow">

            </div>
        </div>

    </div>
    <div id="userProjectUsernameSetupModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="userProjectUsernameSetupModalShow">

            </div>
        </div>

    </div>

    <script type="text/javascript">
        var options = {
            closeButton: true,
            debug: false,
            positionClass: "toast-top-right",
            onclick: null
        };

        $(document).on('click', '.get-user-info', function(e) {
            e.preventDefault();
            var userId = $(this).data('id');

            $.ajax({
                url: "{{ URL::to('member/getUserInfo') }}",
                type: "POST",
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    user_id: userId,
                },

                success: function(response) {
                    $('#userModalShow').html(''); // blank before load.
                    $('#userModalShow').html(response.html); // load here
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value[0] +
                                '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON
                            .heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '',
                            options);
                    } else {
                        toastr.error('Error', 'Something went wrong',
                            options);
                    }
                    App.unblockUI();
                }
            });

        });

        $(document).on("submit", '#delete', function(e) {
            //This function use for sweetalert confirm message
            e.preventDefault();
            var form = this;
            swal({
                    title: 'Are you sure you want to Delete?',
                    text: '',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes, delete",
                    closeOnConfirm: false
                },
                function(isConfirm) {
                    if (isConfirm) {
                        toastr.info("Loading...", "Please Wait.", {
                            "closeButton": true
                        });
                        form.submit();
                    } else {
                        //swal(sa_popupTitleCancel, sa_popupMessageCancel, "error");

                    }
                });
        });

        $(document).on('click', '.otp-mobile-number-setup', function(e) {
            e.preventDefault();
            var userId = $(this).data('id');

            $.ajax({
                url: "{{ URL::to('member/otp-mobile-number-setup') }}",
                type: "POST",
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    user_id: userId,
                },

                success: function(response) {
                    $('#userOtpSetupModalShow').html(''); // blank before load.
                    $('#userOtpSetupModalShow').html(response.html); // load here
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value[0] +
                                '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON
                            .heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '',
                            options);
                    } else {
                        toastr.error('Error', 'Something went wrong',
                            options);
                    }
                    App.unblockUI();
                }
            });

        });
        $(document).on('click', '.project-username-setup', function(e) {
            e.preventDefault();
            var userId = $(this).data('id');

            $.ajax({
                url: "{{ URL::to('member/project-and-username-setup-modal') }}",
                type: "POST",
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    user_id: userId,
                },

                success: function(response) {
                    $('#userProjectUsernameSetupModalShow').html(''); // blank before load.
                    $('#userProjectUsernameSetupModalShow').html(response.html); // load here
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value[0] +
                                '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON
                            .heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '',
                            options);
                    } else {
                        toastr.error('Error', 'Something went wrong',
                            options);
                    }
                    App.unblockUI();
                }
            });

        });
    </script>
@stop
