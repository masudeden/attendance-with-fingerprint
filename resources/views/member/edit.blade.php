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
                            <i class="fa fa-user"></i>{{ trans('english.UPDATE_A_MEMBER') }}
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::model($member, ['role' => 'form', 'url' => 'member/updateMember', 'files' => true, 'class' => 'form-horizontal', 'id' => 'memberUpdateForm']) }}
                        {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                        <input type="hidden" id="userId" name="member_id" value="{{ $member->id }}">
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.FULL_NAME') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('name_en', old('name_en'), ['id' => 'nameEn', 'class' => 'form-control', 'placeholder' => 'Enter Full Name']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('name_en') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.USERNAME') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-user"></i>
                                                </span>
                                                {{ Form::text('username', old('username'), ['id' => 'username', 'placeholder' => 'Enter Username', 'class' => 'form-control']) }}
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('username') }}</span>
                                        </div>
                                    </div>

                                    {{-- <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.PHONE_NUMBER') }}
                                            :</label>
                                        <div class="col-md-8">
                                            <div class="input-icon">
                                                <i class="fas fa-mobile"></i>
                                                {{ Form::text('phone_no', old('service_no'), ['id' => 'userPhoneNumber', 'class' => 'form-control', 'placeholder' => 'Enter Phone Number']) }}
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('phone_no') }}</span>
                                        </div>
                                    </div> --}}

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.STATUS') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('status', $status, old('status'), ['class' => 'form-control dopdownselect-hidden-search', 'id' => 'userStatus']) }}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('status') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.PHOTO') }}
                                            :</label>
                                        <div class="col-md-8">
                                            <div class="fileinput fileinput-new"
                                                data-provides="fileinput">
                                                <div class="fileinput-preview thumbnail"
                                                    data-trigger="fileinput"
                                                    style="width: 100px; height: 80px;">
                                                    @if (!empty($member->photo))
                                                        <img width="100px" height="80px"
                                                            src="{{ asset($member->photo) }}"
                                                            alt="{{ $member->full_name }}">
                                                    @else
                                                        <img src="{{ URL::to('/') }}/public/img/no-image.png"
                                                            alt="">
                                                    @endif
                                                </div>
                                                <div>
                                                    <span class="btn default btn-file">
                                                        <span class="fileinput-new"> Select
                                                            image
                                                        </span>
                                                        <span class="fileinput-exists"> Change
                                                        </span>
                                                        {!! Form::file('photo', null, ['id' => 'photo']) !!}
                                                        {!! Form::hidden('photo', !empty(Auth::user()->photo) ? Auth::user()->photo : null, [
                                                            'class' => 'prevPhoto',
                                                        ]) !!}
                                                    </span>
                                                    <span
                                                        class="help-block text-danger">{{ $errors->first('photo') }}</span>
                                                    @if (!empty($member->photo))
                                                        <!-- Remove Button -->
                                                        <a href="javascript:;" class="btn red"
                                                            data-dismiss="fileinput">
                                                            {{ trans('english.REMOVE') }}
                                                        </a>
                                                    @else
                                                        <a href="javascript:;"
                                                            class="btn red fileinput-exists"
                                                            data-dismiss="fileinput">
                                                            {{ trans('english.REMOVE') }} </a>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="clearfix margin-top-10">
                                                <span
                                                    class="label label-danger">{{ trans('english.NOTE') }}</span>
                                                {{ trans('english.IMAGE_DESCRIPTION') }}
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3"
                                            for="memberGroupId">@lang('english.GROUP') :<span
                                                class="text-danger"> *</span></label>
                                        <div class="col-md-8">
                                            {!! Form::select('member_group_id', $groupList, null, [
                                                'class' => 'form-control dopdownselect',
                                                'id' => 'memberGroupId',
                                            ]) !!}
                                            <span
                                                class="text-danger">{{ $errors->first('member_group_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-3"
                                            for="memberTypeId">@lang('english.TYPE') :<span
                                                class="text-danger"> *</span></label>
                                        <div class="col-md-8">
                                            {!! Form::select('member_type_id', $typeList, null, [
                                                'class' => 'form-control dopdownselect',
                                                'id' => 'memberTypeId',
                                            ]) !!}
                                            <span
                                                class="text-danger">{{ $errors->first('member_type_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-3"
                                            for="projectId">@lang('english.PROJECT') :<span
                                                class="text-danger">* </span></label>
                                        <div class="col-md-8">
                                            <span class="multiselect-native-select">
                                                {!! Form::select('project_id[]', $projectList, $selectedProjects ?? null, [
                                                    'class' => 'mt-multiselect btn btn-default',
                                                    'id' => 'projectId',
                                                    'multiple',
                                                ]) !!}
                                            </span>
                                            <span
                                                class="text-danger">{{ $errors->first('project_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="publice-user">
                                        <div class="form-group">
                                            <label class="control-label col-md-4"
                                                for="availableForAttendance">@lang('english.AVAILABLE_FOR_ATTENDANCE')
                                                :<span class="text-danger">* </span></label>
                                            <div class="col-md-4">
                                                <div class="md-checkbox has-success"
                                                    style="margin: 0 15px">
                                                    <input type="hidden"
                                                        name="available_for_attendance" value="2">
                                                    {!! Form::checkbox(
                                                        'available_for_attendance',
                                                        '1',
                                                        $member->available_for_attendance == '1' ? true : false,
                                                        [
                                                            'id' => 'availableForAttendance',
                                                            'class' => 'md-check',
                                                        ],
                                                    ) !!}
                                                    <label for="availableForAttendance">
                                                        <span class="inc"></span>
                                                        <span class="check mark-caheck"></span>
                                                        <span class="box mark-caheck"></span>
                                                    </label>
                                                    <span class="text-bold">(Uncheck for No)</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="attendanceTypeDisplay">
                                            <div class="form-group">
                                                <label class="control-label col-md-3"
                                                    for="attendanceTypeId',">@lang('english.ATTENDANCE_TYPE')
                                                    :<span class="text-danger"> *</span></label>
                                                <div class="col-md-8">
                                                    {!! Form::select('attendance_type_id', $attendanceTypeList, null, [
                                                        'class' => 'form-control dopdownselect',
                                                        'id' => 'attendanceTypeId',
                                                    ]) !!}
                                                    <span
                                                        class="text-danger">{{ $errors->first('attendance_type_id') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-5 col-md-6 col-xs-offset-3 col-xs-9">
                                    <button type="button" class="btn btn-circle green"
                                        id="updateMember"><i class='fa fa-check'></i>
                                        {{ trans('english.UPDATE') }}</button>
                                    <a href="{{ URL::to('member' . Helper::queryPageStr($qpArr)) }}">
                                        <button type="button"
                                            class="btn btn-circle grey-salsa btn-outline">{{ trans('english.CANCEL') }}</button>
                                    </a>
                                </div>
                            </div>
                        </div>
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
                    window.location.href = "{{ URL::to('member') }}" + res.filter;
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
