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
    <input type="hidden" name="guard_id" value="{{ $requestData['guard_id'] }}">
    <input type="hidden" name="mobile_no" value="{{ $requestData['mobile_no'] }}">
    <input type="hidden" name="device_id" value="{{ $requestData['device_id'] }}">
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
