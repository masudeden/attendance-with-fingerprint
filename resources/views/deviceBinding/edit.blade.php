@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="icon-badge"></i></i>@lang('english.UPDATE') @lang('english.BIND_DEVICE')
                </div>
            </div>
            <div class="portlet-body form">

                {!! Form::open([
                    'group' => 'form',
                    'url' => '#',
                    'files' => true,
                    'class' => 'form-horizontal',
                ]) !!}
                {{ csrf_field() }}

                <div class="form-body">
                    <div class="row">
                        <div class="col-md-10">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="guardId">@lang('english.GUARD')
                                    @lang('english.NAME')
                                    :<span class="text-danger">* </span></label>
                                <div class="col-md-6">
                                    {!! Form::select('guard_id', $guardList, $deviceBinding->guard_id, [
                                        'id' => 'guardId',
                                        'class' => 'form-control js-source-states',
                                        'autocomplete' => 'off',
                                        'disabled' => 'disabled',
                                    ]) !!}
                                    {!! Form::hidden('guard_id', $deviceBinding->guard_id) !!}
                                    <span class="text-danger">{{ $errors->first('guard_id') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="mobileNo">@lang('english.MOBILE_NO')
                                    :<span class="text-danger"> *</span></label>
                                <div class="col-md-6">
                                    {!! Form::text('mobile_no', $deviceBinding->mobile_no, [
                                        'id' => 'mobileNo',
                                        'class' => 'form-control',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('mobile_no') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="deviceId">@lang('english.DEVICE_ID')
                                    :<span class="text-danger"> *</span></label>
                                <div class="col-md-6">
                                    {!! Form::text('device_id', $deviceBinding->device_id, [
                                        'id' => 'deviceId',
                                        'class' => 'form-control',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('device_id') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center">
                        <span class="label label-danger">{{ trans('english.NOTE') }}</span>
                        If you change the mobile number or
                        device ID, verification via OTP will be required
                    </div>
                </div>
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-offset-5 col-md-7 col-xs-offset-3 col-xs-9">

                            <a class="btn btn-circle green device-bind-btn" data-toggle="modal"
                                href="#deviceBindingModal" title="Edit">
                                <i class="fa fa-check"></i> @lang('english.UPDATE')
                            </a>

                            <a href="{{ URL::to('/device-binding' . Helper::queryPageStr($qpArr)) }}"
                                class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
@stop


<div id="deviceBindingModal" class="modal fade" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="col-md-12" id="viewOtpVerify">

        </div>
    </div>
</div>
<script src="{{ asset('public/assets/global/plugins/jquery.min.js') }}" type="text/javascript">
</script>

<script type="text/javascript">
    $(document).on("click", ".device-bind-btn", function(e) {
        e.preventDefault();

        var guardId = $('#guardId').val();
        var mobileNo = $('#mobileNo').val();
        var deviceId = $('#deviceId').val();
        var id = "{{ $deviceBinding->id }}";

        $.ajax({
            url: "{{ URL::to('device-bind/send-otp') }}",
            type: "POST",
            dataType: "json",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                id: id,
                guard_id: guardId,
                mobile_no: mobileNo,
                device_id: deviceId,
                update: 'update'
            },
            beforeSend: function() {
                $('.device-bind-btn').prop("disabled", true);
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {

                if (res.data == 'update') {
                    setTimeout(function() {
                        window.location.href =
                            "{{ url('device-binding') }}";
                    }, 1000);
                }
                // Show success message
                toastr.success(res.message, 'Success');

                // Inject HTML content into modal
                $('#viewOtpVerify').html(res.html);

                // Show the modal
                $('#deviceBindingModal').modal('show');
                App.unblockUI();
            },
            error: function(jqXhr) {
                App.unblockUI();

                let heading = jqXhr.responseJSON?.heading || 'Error';
                let message = jqXhr.responseJSON?.message ||
                    'Something went wrong';

                if (jqXhr.status === 400 && typeof message === 'object') {
                    let errorsHtml = '';
                    $.each(message, function(key, value) {
                        errorsHtml += '<li>' + value[0] + '</li>';
                    });
                    toastr.error(errorsHtml, heading, options);
                } else {
                    toastr.error(message, heading, options);
                }
                $('.device-bind-btn').prop("disabled", false);
            }
        });
    });

    $(document).on("click", "#otpVerify", function() {
        var formData = new FormData($('#deviceBindForm')[0]);
        $.ajax({
            url: "{{ URL::to('device-bind/otp-verify') }}",
            type: "POST",
            datatype: 'json',
            cache: false,
            contentType: false,
            processData: false,
            data: formData,
            beforeSend: function() {
                $('#otpVerify').prop("disabled", true);
            },
            success: function(res) {
                setTimeout(function() {
                    window.location.href =
                        "{{ url('device-binding') }}";
                }, 1000);
                toastr.success(res.heading, res.message, options);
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
                        .heading, options);
                } else if (jqXhr.status == 401) {
                    toastr.error(jqXhr.responseJSON.message, jqXhr
                        .responseJSON.heading,
                        options);
                } else {
                    toastr.error('Error', 'Something went wrong',
                        options);
                }
                $('#otpVerify').prop(
                    "disabled", false);
            }
        });
    });
</script>
