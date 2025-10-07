<div id="tab_2_3" class="tab-pane">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="cp-reset-password">
                {{ Form::open(['role' => 'form', '#', 'class' => 'form-horizontal', 'id' => 'resetData', 'files' => true]) }}

                <div class="mb-3 row">
                    <label
                        class="col-md-4 col-form-label">{{ trans('english.CURRENT_PASSWORD') }}
                        :<span class="required">*</span></label>
                    <div class="col-md-8">
                        {{ Form::password('old_password', ['id' => 'oldPassword', 'class' => 'form-control password-address-input', 'placeholder' => 'Enter Your Current Password']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('old_password') }}</span>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label
                        class="col-md-4 col-form-label">{{ trans('english.NEW_PASSWORD') }}
                        :<span class="required">*</span></label>
                    <div class="col-md-8">
                        {{ Form::password('new_password', ['id' => 'newPassword', 'class' => 'form-control password-address-input', 'placeholder' => 'Enter Your New Password']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('new_password') }}</span>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label
                        class="col-md-4 col-form-label">{{ trans('english.CONFIRM_PASSWORD') }}
                        :<span class="required">*</span></label>
                    <div class="col-md-8">
                        {{ Form::password('confirm_password', ['id' => 'confirmPassword', 'class' => 'form-control password-address-input', 'placeholder' => 'Enter Your New Password']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('confirm_password') }}</span>
                    </div>
                </div>

               <div class="form-actions ">
                    <div class="row">
                        <div class="text-center">
                            <button class="btn reset-button"
                                id="resetButton" type="submit">
                                <i class="fa fa-check"></i>
                                @lang('english.RESET')
                            </button>
                            <a href="{{ URL::to('/cp-login-dashboard') }}"
                                class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                        </div>
                    </div>
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
</div>
