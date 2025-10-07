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
                            <i class="fa fa-user"></i>@lang('english.PROJECT') @lang('english.SETUP')
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::open(['role' => 'form', 'url' => '#', 'files' => true, 'class' => 'form-horizontal', 'id' => 'projectUsernameForm']) }}

                        {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                        <div class="form-body">

                            <input type="hidden" name="user_id" id="userId" value="{{ $data->id }}">

                            <div class="row user-details-container">
                                <div class="col-md-5 modal-label-title">
                                    <p><span>@lang('english.FULL_NAME')</span>:
                                        {{ !empty($data->name_en) ? $data->name_en : 'N/A' }}
                                    </p>
                                </div>

                                <div class="col-md-5 modal-label-title">
                                    <p><span>@lang('english.USERNAME')</span>:
                                        {{ !empty($data->username) ? $data->username : 'N/A' }}
                                    </p>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>@lang('english.PROJECT')</th>
                                                <th>@lang('english.SYNC_DATA')</th>
                                                <th>@lang('english.STATUS')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $projectWiseUsername = !empty($data->project_wise_username)
                                                    ? json_decode($data->project_wise_username, true)
                                                    : [];
                                                $assignedIds = $assignedProjects->pluck('id')->toArray(); // Project IDs
                                                $isSingleAssigned = count($assignedIds) === 1; // Check if only one project assigned
                                            @endphp

                                            @foreach ($projectList as $projectInfo)
                                                @php
                                                    $isAssigned = in_array($projectInfo->id, $assignedIds);

                                                    // Default username: project_wise_username if exists, otherwise core username (only if one project is assigned)
                                                    if ($isAssigned) {
                                                        if ($isSingleAssigned) {
                                                            $username =
                                                                $projectWiseUsername[$projectInfo->id] ?? $data->username;
                                                        } else {
                                                            $username = $projectWiseUsername[$projectInfo->id] ?? '';
                                                        }
                                                    } else {
                                                        $username = '';
                                                    }
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="projects[]" value="{{ $projectInfo->id }}"
                                                            class="assign-project-checkbox"
                                                            {{ $isAssigned ? 'checked' : '' }}>
                                                        {{ $projectInfo->title }}
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-green btn-xs tooltips" type="button"
                                                            title="Sync" data-placement="top" data-rel="tooltip"
                                                            data-original-title="Sync"> Sync
                                                            <i class='fa fa-plus'></i>
                                                        </button>
                                                    </td>
                                                    @if (isset($assignedProjectsSyncStatus[$projectInfo->id]) && $assignedProjectsSyncStatus[$projectInfo->id] == '1')
                                                        <td>
                                                            <span class="label label-sm label-success">Synced</span>
                                                            <a href="{{ $projectInfo->project_url }}" target="_blank">Role Setup <i class='fa fa-arrow-right'></i></a>
                                                        </td>
                                                    @else
                                                        <td><span class="label label-sm label-danger">Not Synced</span></td>
                                                    @endif
                                                    {{-- <td>
                                                        <input type="text" name="project_usernames[{{ $projectInfo->id }}]"
                                                            value="{{ $username }}"
                                                            class="form-control project-username-input"
                                                            {{ $isAssigned ? '' : 'disabled' }}>
                                                    </td> --}}
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                            </div>

                        </div>
                        {{-- <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-5 col-md-6 col-xs-offset-3 col-xs-9">
                                    @if (Helper::isPermissionExists('member.projectAndUsernameSetup'))
                                        <button type="button" class="btn btn-circle green" id="updateMember"><i
                                                class='fa fa-check'></i>
                                            {{ trans('english.UPDATE') }}</button>
                                    @endif
                                    <a href="{{ URL::to('member' . Helper::queryPageStr($qpArr)) }}">
                                        <button type="button"
                                            class="btn btn-circle grey-salsa btn-outline">{{ trans('english.CANCEL') }}</button>
                                    </a>
                                </div>
                            </div>
                        </div> --}}
                        {{ Form::close() }}
                        <!-- END FORM-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->

    <script type="text/javascript">
        var options = {
            closeButton: true,
            debug: false,
            positionClass: "toast-bottom-right",
            onclick: null
        };

        function toggleProjectBlocks() {
            var memberTypeId = $('#memberTypeId').val();

            // Toggle based on selected type
            if (memberTypeId == '1') {
                $('.publice-user').show();
            } else if (memberTypeId == '2') {
                $('.publice-user').hide();
            } else {
                // If none match, hide both (optional)
                $('.publice-user').hide();
            }
        }

        // Run on page load
        $(document).ready(function() {
            toggleProjectBlocks();

            // Bind change event
            $('#memberTypeId').on('change', toggleProjectBlocks);
        });

        $('#projectId').on('change', function() {
            var selectedCount = $(this).val().length;
            var memberTypeId = $('#memberTypeId').val();

            if (memberTypeId == 1 && selectedCount > 1) {
                toastr.error('You can select only one project for this member type', 'Error',
                    options);

                // Automatically deselect all except the first
                $('#projectId').val([selected[0]]).multiselect('refresh');
            }
        });

        $(document).ready(function() {

            var userAllSelected = false;
            $('#projectId').multiselect({
                // numberDisplayed: 0,
                enableClickableOptGroups: true,
                // enableCollapsibleOptGroups: true,

                includeSelectAllOption: true,
                buttonWidth: '100%',
                maxHeight: 250,
                nonSelectedText: "@lang('english.SELECT_PROJECT_OPT')",
                enableFiltering: true,
                enableCaseInsensitiveFiltering: true,
                onSelectAll: function() {
                    userAllSelected = true;
                },
                onChange: function() {
                    userAllSelected = false;
                }
            });

            function toggleAttendanceTypeDisplay() {
                if ($('#availableForAttendance').is(':checked')) {
                    $('#attendanceTypeDisplay').show();
                } else {
                    $('#attendanceTypeDisplay').hide();
                }
            }

            // Initial check on page load
            toggleAttendanceTypeDisplay();

            // Toggle on checkbox change
            $('#availableForAttendance').change(function() {
                toggleAttendanceTypeDisplay();
            });
        });


        $(document).on("click", "#updateMember", function() {

            // Gather form data
            var formData = new FormData($('#memberUpdateForm')[0]);

            $.ajax({
                url: "{{ URL::to('member/updateMember') }}",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                        'content')
                },
                type: "POST",
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,
                data: formData,
                beforeSend: function() {
                    $('#updateMember').prop("disabled", true);
                },
                success: function(res) {
                    toastr.success(res.data, res.message, options);
                    window.location.href = "{{ URL::to('member?type=sso') }}" + res.filter;
                },
                error: function(jqXhr, ajaxOptions, thrownError) {

                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value +
                                '</li> ';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                            options);
                    } else {
                        toastr.error('Error', 'Something went wrong',
                            options);
                    }
                    $('#updateMember').prop("disabled", false);
                }
            });


        });
    </script>
@stop
