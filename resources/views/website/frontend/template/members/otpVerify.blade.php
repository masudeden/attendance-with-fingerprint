@if (Request::segment(1) == 'otp-send' || Request::segment(1) == 'otp-resend')
    <div class="step-2-show">
        {!! Helper::load_svg('img/svg/bn_step_2.svg') !!}
    </div>
@endif
<div class="apply-card">

    <p class="text-danger text-center" id="othersError"></p>

    <p class="otp-verification-title">@lang('bangla.OTP_VERIFICATION')</p>
    <p class="provide-otp-label">@lang('bangla.PLEASE_ENTER_THE_OTP_SENT_TO'):</p>

    @if (!empty($mobileNumber))
        <div class="your-mobile-no">{{ '+88XXXXXXXXX' . substr($mobileNumber, -2) }}</div>
    @endif

    <div class="form-group">
        <input type="text" name="otp" class="form-control" id="otp" placeholder=" * * * * * * "
            value="{{ old('otp') ?? '' }}">
        <p class="text-danger text-center" id="otpError">{{ $errors->first('otp') }}</p>

    </div>
    <div class="form-row">
        <div class="col-md-12 otp-div">
            <button type="button" class="btn btn-sm btn-modify cancel-btn text-center" onclick="history.back()">
                @lang('bangla.CANCEL') <i class="fas fa-ban"></i>
            </button> &nbsp;
            <button type="button"
                class="btn bg-success btn-modify button-animated otp-verify-and-next">@lang('bangla.VERIFY_AND_PROCEED')<i
                    class="fa fa-play"></i></button>
        </div>
    </div>

    <div class="resend-btn-div">
        <span class="resend-title">@lang('bangla.NOT_RECEIVED_YOUR_OTP')</span> &nbsp;
        <a class="resend-btn"> @lang('bangla.RESEND_OTP')</a>
        <span class="resend-timer-count display-none" id="resend-timer-count"></span>
    </div>
    {{ request()->session()->get('step_one_info')['otp'].'1010' ?? '' }}
    {{-- wave loader --}}
    @include('website.frontend.template.members.loaderWave')

</div>
