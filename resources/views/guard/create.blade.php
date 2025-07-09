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
                            <i class="icon-badge"></i>{{ trans('english.CREATE_NEW') }} @lang('english.GUARD')
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::open(['role' => 'form', 'url' => 'guard', 'files' => true, 'class' => 'form-horizontal', 'id' => 'create']) }}
                        {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.UPAZILA') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('upazila_id', $upazilaList, Request::get('upazila_id'), ['class' => 'form-control dopdownselect', 'id' => 'upazilaId']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('upazila_id') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.NAME') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('name', Request::get('name'), ['id' => 'name', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('name') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.ADDRESS') }}
                                            :</label>
                                        <div class="col-md-8">
                                            {{ Form::text('address', Request::get('address'), ['id' => 'address', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('address') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.CONTACT_NO') }}
                                            :</label>
                                        <div class="col-md-8">
                                            {{ Form::text('contact_no', Request::get('contact_no'), ['id' => 'contactNo', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('contact_no') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.STATUS') }}
                                            :</label>
                                        <div class="col-md-8">
                                            {!! Form::select(
                                                'status',
                                                ['1' => __('english.ACTIVE'), '2' => __('english.INACTIVE')],
                                                '1',
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'statusId',
                                                ],
                                            ) !!}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('status') }}</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-4 col-md-8">
                                    <button type="submit"
                                        class="btn btn-circle green">{{ trans('english.SUBMIT') }}</button>
                                    <a href="{{ URL::to('guard' . Helper::queryPageStr($qpArr)) }}">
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
        $(document).on("submit", '#create', function(e) {
            //This function use for sweetalert confirm message
            e.preventDefault();
            var form = this;
            swal({
                    title: 'Are you sure you want to Submit?',
                    text: '<strong></strong>',
                    type: 'warning',
                    html: true,
                    allowOutsideClick: true,
                    showConfirmButton: true,
                    showCancelButton: true,
                    confirmButtonClass: 'btn-info',
                    cancelButtonClass: 'btn-danger',
                    confirmButtonText: 'Yes, I agree',
                    cancelButtonText: 'No, I do not agree',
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

        $(document).on("change", "#divisionId", function() {
            var divisionId = $("#divisionId").val();

            $.ajax({
                url: "{{ URL::to('guard/get-district') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                        'content')
                },
                data: {
                    division_id: divisionId,
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('#districtId').html(res.html);
                    $('.tooltips').tooltip();
                    $(".js-source-states").select2();
                    App.unblockUI();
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

        $(document).on("change", "#districtId", function() {

            var districtId = $("#districtId").val();
            var permanentAddressType = $('#permanentAddressType').val();
            var url = "{{ URL::to('members/get-upazila') }}";
            if (permanentAddressType == 2) {
                var url = "{{ URL::to('members/get-city-corporation') }}";
            } else if (permanentAddressType == 3) {
                var url = "{{ URL::to('members/get-pourashava') }}";
            }

            $.ajax({
                url: url,
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                        'content')
                },
                data: {
                    district_id: districtId,
                    pourashava_type: 1,
                    address_type: permanentAddressType,
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    if (permanentAddressType == 2) {
                        $('#cityCorporationId').html(res.html);
                    } else if (permanentAddressType == 3) {
                        $('#pourashavaId').html(res.html);
                        $('#pourashavaUpazilaId').html(res.upazilaView);
                    } else {
                        $('#upazilaId').html(res.html);
                    }
                    $('.tooltips').tooltip();
                    $(".js-source-states").select2();
                    App.unblockUI();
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
