<div class="apply-card">
    <p class="page-title">@lang('bangla.UPDATE_LOGIN_CREDENTIALS')</p>

    <form method="POST" action="#" id="othersInfoForm" enctype="multipart/form-data">
        @csrf


        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="mobile_no">@lang('bangla.MOBILE_NO')</label>
                    <input type="text" name="mobile_no" value="{{ Auth::guard('members')->user()->mobile_no }}"
                        class="form-control" id="mobile_no" placeholder="@lang('bangla.ENTER_YOUR_NEW_VALID_MOBILE_NO')">
                    <span class="text-danger" id="mobileNoError">{{ $errors->first('mobile_no') }}</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="email">@lang('bangla.EMAIL')<span class="text-danger"> </span></label>
                    <input type="text" name="email" value="{{ Auth::guard('members')->user()->email }}" autocomplete="new-email"
                        class="form-control" id="email" placeholder="@lang('bangla.ENTER_YOUR_NEW_VALID_EMAIL')">
                    <span class="text-danger" id="emailError">{{ $errors->first('email') }}</span>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="password">@lang('bangla.PASSWORD')<span class="text-danger">
                        </span></label>
                    <div class="input-group">
                        <input id="password" class="form-control" type="password" autocomplete="new-password"
                            placeholder="@lang('bangla.ENTER_YOUR_PASSWORD')" name="password" required />
                        <button type="button" class="btn btn-light input-group-text pass-show-hide"
                            onclick="togglePassword('password', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>

                    <span class="text-danger" id="passwordError">{{ $errors->first('password') }}</span><br>
                    <span class="help-block text-danger"><span class="label text-danger"><i class="fas fa-exclamation-triangle"></i></span> {{ trans('bangla.COMPLEX_PASSWORD_INSTRUCTION') }}</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="password_confirmation">@lang('bangla.CONFIRM_PASSWORD')<span class="text-danger">
                        </span></label>
                    <div class="input-group">
                        <input id="password_confirmation" class="form-control" type="password" autocomplete="new-password"
                            placeholder="@lang('bangla.CONFIRM_YOUR_PASSWORD')" name="password_confirmation" required />
                        <button type="button" class="btn btn-light input-group-text pass-show-hide"
                            onclick="togglePassword('password_confirmation', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <span class="text-danger" id="passwordConfirmationError">{{ $errors->first('password_confirmation') }}</span><br>

                </div>
            </div>
            <div class="clearfix margin-top-10">
                <span class="label label-danger">@lang('bangla.NOTE')</span>
                @lang('bangla.AFTER_UPDATE_INFO')
            </div>
        </div>

        <div class="form-group text-center submit-btn">
            <a href="{{ route('members.memberProfileEdit') }}" class="btn btn-sm btn-modify cancel-btn text-center">
                @lang('bangla.CANCEL') <i class="fa fa-ban"></i>
            </a>
            <button type="button" class="btn bg-success btn-modify button-animated all-info-submit">@lang('bangla.DO_UPDATE')
                <i class="fa fa-check"></i></button><br>
        </div>

    </form>

    {{-- wave loader --}}
    @include('website.frontend.template.members.loaderWave')

</div>

<script>
    var options = {
        closeButton: true,
        debug: false,
        positionClass: "toast-top-right",
        onclick: null
    };
</script>
