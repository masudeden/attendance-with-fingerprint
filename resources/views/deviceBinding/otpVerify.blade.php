<div class="modal-content user-details-modal-content" id="modal-content">
    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}"
            alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}"
            alt="featured Image" />
    </span>
    <div class="modal-header clone-modal-header margin-bottom-25">
        <div class="col-md-11">
            <h4 class="modal-title">
                @lang('english.OTP_VERIFICATION')
            </h4>
        </div>
        <div class="col-md-1">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>

    {!! Form::open([
        'url' => '#',
        'method' => 'POST',
        'class' => 'form-horizontal form-row-seperated',
        'id' => 'deviceBindForm',
        'files' => true,
    ]) !!}
    <input type="hidden" name="id" value="{{ $requestData['id'] ?? null }}">
    <div class="modal-body">

        <div class="row" style="display: flex; justify-content: center;">
            <div class="col-md-8">

                <p class="provide-otp-label">@lang('english.PLEASE_ENTER_THE_OTP_SENT_TO'):</p>
                @if (!empty($requestData['mobile_no']))
                    <div class="your-mobile-no">
                        {{ '+88XXXXXXXXX' . substr($requestData['mobile_no'], -2) }}
                    </div>
                @endif

                <div class="form-group">
                    <label class="col-md-1 control-label" for="otp"></label>
                    <div class="col-md-10">
                        {{ Form::text('otp', null, ['id' => 'otp', 'class' => 'form-control', 'placeholder' => 'Enter OTP']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('otp') }}</span>
                    </div>
                </div>

                <div class="form-row form-actions">
                    <div class="col-md-12 otp-div margin-bottom-10">
                        <button type="button" class="btn green submit-button" id="otpVerify"><i
                                class="fa fa-check"></i>
                            {!! __('english.VERIFY_BIND') !!}
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="resend-btn-div">
            <span class="resend-title">@lang('english.NOT_RECEIVED_YOUR_OTP')?</span>
            <a class="resend-btn"> @lang('english.RESEND_OTP')</a>
            <span class="resend-timer-count display-none" id="resend-timer-count"></span>
        </div>

        <p>Your otp is: {{ request()->session()->get('otp_info')['otp'] }}</p>

        <div class="modal-footer">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>
    {!! Form::close() !!}

    <span class="bottom-left">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_left.png') }}"
            alt="featured Image" />
    </span>
    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_right.png') }}"
            alt="featured Image" />
    </span>
</div>


<script type="text/javascript">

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

    $(document).on("click", ".resend-btn", function() {

        var mobile_no = $("#mobileNo").val();
        var minutes = 01;
        var seconds = 30;

        $.ajax({
            url: "{{ URL::to('device-bind/resend-otp') }}",
            type: 'POST',
            dataType: 'json',

            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                    'content')
            },
            data: {
                mobile_no: mobile_no,
            },
            beforeSend: function() {
                $('.loading-wave').removeClass('display-none');
                $('.resend-btn').prop("disabled", true);
                $('.otp-verify-and-get-nid-info').prop("disabled",
                    true);

                $('.resend-title').addClass('display-none');
                $('.resend-btn').addClass('display-none');
            },
            success: function(res) {
                $('.loading-wave').addClass('display-none');
                $('#viewOtpVerify').html(res.html);

                $('.resend-title').addClass('display-none');
                $('.resend-btn').addClass('display-none');
                $('.resend-timer-count').removeClass(
                    'display-none');

                toastr.success(res.data, res.message, options);

                var myTimer = setInterval(() => {
                    if (seconds == 0) {
                        minutes--;
                        seconds = 60;
                    }
                    $('.resend-timer-count').text(
                        'আবার ওটিপি পাঠাতে পারবেন ' +
                        minutes +
                        ':' + seconds + ' মিনিট পরে');
                    seconds--;
                    if (minutes == 0 && seconds == 0) {
                        $('.resend-timer-count').addClass(
                            'display-none');
                        $('.resend-title').removeClass(
                            'display-none');
                        $('.resend-btn').removeClass(
                            'display-none');
                        clearInterval(myTimer);
                    }
                }, 1000);

            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                $('.resend-title').removeClass(
                    'display-none');
                $('.resend-btn').removeClass(
                    'display-none');
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value +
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
                $('.resend-btn').prop("disabled", false);
                $('.otp-verify-and-get-nid-info').prop("disabled",
                    false);
                $('.loading-wave').addClass('display-none');
            }
        });
    });
</script>
