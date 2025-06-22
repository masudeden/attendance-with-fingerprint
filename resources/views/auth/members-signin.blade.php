@include('website.layouts.header')
{{-- start banner --}}
<div class="text-center bg-image banner">
    <div class="mask" style="height: 17vh;">
        <div class="d-flex justify-content-center align-items-center h-100">
            <div class="text-white">
                <h1 class="mb-3 text-white">@lang('bangla.SIGN_IN')</h1>

                <div class="breadcrumbs">
                    <a class="text-primary" href="{{ URL::to('/') . '/' }}"><i class="fa fa-home"></i>
                        @lang('bangla.HOME')</a> >>
                    @lang('bangla.SIGN_IN')

                </div>

            </div>
        </div>
    </div>
</div>
{{-- end banner --}}

<div class="main-content become-a-member-body">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/other_page/top_left_shape.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/other_page/top_right_shape.png') }}" alt="featured Image" />
    </span>

    <div class="container">

        <div class="row justify-content-center member-request-div">
            <div class="step-1-otp-send">
                <div class="apply-card login-content">
                    @include('website.layouts.flash')
                    <div class="row">
                        <div class="col-md-5">
                            <div class="left-side-content text-center">
                                <div class="logo-sign-up-page">
                                    {!! Helper::load_svg('img/svg/logo.svg') !!}
                                </div>
                                <p>@lang('bangla.ANSAR_AND_VDP_MGT')</p>
                                <p>@lang('bangla.INFO_SYSTEM')</p>
                            </div>
                        </div>



                        <div class="col-md-7 login-from">
                            <img class="right-side-one" src="public/img/dashboard/Right-Side_01.png">
                            <div class="login-right-side">

                                {{-- <div class="age-limit-note">
                                    <span class="label "><i class="fas fa-exclamation-triangle"></i></span>
                                    @lang('bangla.RULES_FOR_APPLICATION'):
                                    @if (!empty($ageLimitNote1))
                                        <li>
                                            {{ $ageLimitNote1 ?? '' }}
                                        </li>
                                    @endif

                                    <li>
                                        {{ $ageLimitNote2 . $ageLimitNote3 ?? '' }}
                                    </li>
                                </div> --}}

                                <span class="text-danger" id="errorMessage">{{ $errors->first('mobile_no') }}</span>

                                <form class="sign-form " method="POST" action="{{ route('members.signed-in') }}"
                                    id="stepOneForm">
                                    @csrf
                                    <div class="form-group">
                                        <label for="username">@lang('bangla.USERNAME')/@lang('bangla.EMAIL') <span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="input-group">
                                            <input type="text" name="username" value="{{ old('username') }}"
                                                class="form-control" id="userName" placeholder="@lang('bangla.ENTER_YOUR_VALID_USERNAMEOR_EMAIL')" />
                                        </div>
                                        <span class="text-danger"
                                            id="errorUsername">{{ $errors->first('username') }}</span>
                                    </div>


                                    <div class="form-group">
                                        <label for="password" class="label-with-forgot">@lang('bangla.PASSWORD')&nbsp;<span
                                                class="text-danger">
                                                *</span>
                                            {{-- <a href="{{ route('members.forgotPassForm') }}" class="forgot-pass">@lang('bangla.FORGOT_PASSWORD') ?</a> --}}
                                        </label>
                                        <div class="input-group">
                                            <input id="password" class="form-control" type="password"
                                                autocomplete="off" placeholder="@lang('bangla.ENTER_YOUR_PASSWORD')" name="password" />
                                            <button type="button" class="btn btn-light input-group-text pass-show-hide"
                                                onclick="togglePassword('password', this)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <span class="text-danger"
                                            id="errorPassword">{{ $errors->first('password') }}</span>

                                    </div>
                            </div>
                            <div class="form-action">
                                <div class="text-center">
                                    <button type="submit" id="submitBtn"
                                        class="btn button-animated otp-send">{{ trans('bangla.NEXT_STEP') }}
                                        <i class="fa fa-play"></i></button>
                                </div>
                            </div>

                            {{-- <div class="text-center register-message">
                                <span class="dont-have-account">@lang('bangla.DONT_HAVE_ACCOUNT')</span>
                                <a href="{{ route('members.apply') }}" class="apply-here">
                                    @lang('bangla.APPLY_HERE')
                                </a>
                            </div> --}}
                            </form>
                            {{-- wave loader --}}
                            @include('website.frontend.template.members.loaderWave')
                            <img class="right-side-two" src="public/img/dashboard/Right-Side_02.png">
                        </div>
                    </div>
                </div>
            </div>

            <div class="step-2-verification" id="otpVerification">

            </div>
        </div>
    </div>

    <span class="bottom-left">
        <img class="" src="{{ asset('public/img/other_page/bottom_left_shape.png') }}" alt="featured Image" />
    </span>
    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/other_page/bottom_right_shape.png') }}" alt="featured Image" />
    </span>
</div>

@section('page-script')
    <script>
        var options = {
            closeButton: true,
            debug: false,
            positionClass: "toast-top-right",
            onclick: null
        };

        $(document).ready(function() {

            $(document).on("click", ".otp-send", function() {

                // Gather form data
                var formData = new FormData($('#stepOneForm')[0]);


                $.ajax({
                    url: "{{ URL::to('sign-in-otp-send') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        $('.loading-wave').removeClass('display-none');
                        $('.otp-send').prop("disabled", true);
                    },
                    success: function(res) {
                        $('.loading-wave').addClass('display-none');
                        $('.step-1-otp-send').addClass('display-none');

                        toastr.success(res.data, res.message, options);

                        $('#otpVerification').html(res.html);
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {

                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value +
                                    '</li>';
                            });

                            // Clear previous errors
                            $('#errorUsername').text('');
                            $('#errorPassword').text('');
                            $('#errorMessage').text('');

                            // Display errors
                            if (errors.username) {
                                $('#errorUsername').text(errors.username[0]);
                            }
                            if (errors.password) {
                                $('#errorPassword').text(errors.password[0]);
                            }

                        } else if (jqXhr.status == 401) {

                            // Clear previous errors
                            $('#errorUsername').text('');
                            $('#errorPassword').text('');
                            $('#errorMessage').text('');

                            // Display errors
                            if (jqXhr.responseJSON.message) {
                                $('#errorMessage').text(jqXhr.responseJSON.message);
                            }

                            // toastr.error(jqXhr.responseJSON.message, '',
                            //     options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }

                        $('.otp-send').prop("disabled", false);
                        $('.loading-wave').addClass('display-none');
                    }
                });
            });

            $(document).on("click", ".resend-btn", function() {

                var mobile_no = $("#mobileNo").val();
                var minutes = 01;
                var seconds = 30;

                $.ajax({
                    url: "{{ URL::to('sign-in-otp-resend') }}",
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
                        $('.otp-verify-and-next').prop("disabled",
                            true);

                        $('.resend-title').addClass('display-none');
                        $('.resend-btn').addClass('display-none');
                    },
                    success: function(res) {
                        $('.loading-wave').addClass('display-none');
                        $('#otpVerification').html(res.html);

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
                        $('.otp-verify-and-next').prop("disabled",
                            false);
                        $('.loading-wave').addClass('display-none');
                    }
                });


            });

            $(document).on("click", ".otp-verify-and-next", function() {

                var otp = $('#otp').val();

                $.ajax({
                    url: "{{ URL::to('sign-in') }}",
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        otp: otp,
                    },
                    beforeSend: function() {
                        $('.loading-wave').removeClass('display-none');
                        $('.otp-verify-and-next').prop("disabled",
                            true);
                    },
                    success: function(res) {

                        $('.loading-wave').addClass('display-none');
                        $('.otp-verify-and-next').removeClass(
                            'disabled');

                        toastr.success(res.data, res.message, options);
                        window.location.href = 'members-dashboard';

                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {

                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value +
                                    '</li>';
                            });

                            // Clear previous errors
                            $('#othersError').text('');
                            $('#otpError').text('');

                            // Display errors
                            if (errors.otp) {
                                $('#otpError').text(errors.otp[0]);
                            }

                            // toastr.error(errorsHtml, jqXhr.responseJSON
                            //     .heading,
                            //     options);
                        } else if (jqXhr.status == 401) {
                            // Clear previous errors
                            $('#otpError').text('');
                            $('#othersError').text('');

                            // Display errors
                            if (jqXhr.responseJSON.message) {
                                $('#othersError').text(jqXhr.responseJSON.message);
                            }

                            // toastr.error(jqXhr.responseJSON.message, '',
                            //     options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        $('.otp-verify-and-next').prop("disabled",
                            false);
                        $('.loading-wave').addClass('display-none');
                    }
                });


            });

        });
    </script>
@endsection

@include('website.layouts.footer')
