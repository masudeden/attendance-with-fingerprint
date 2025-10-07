@include('website.layouts.header')
{{-- start banner --}}
<div class="text-center bg-image banner">
    <div class="mask" style="height: 17vh;">
        <div class="d-flex justify-content-center align-items-center h-100">
            <div class="text-white">
                <h1 class="mb-3 text-white">@lang('bangla.CONTACT_US')</h1>

                <div class="breadcrumbs">
                    <a class="text-primary" href="{{ URL::to('/') . '/' }}"><i class="fa fa-home"></i>
                        @lang('bangla.HOME')</a> >>
                    @lang('bangla.CONTACT_US')

                </div>

            </div>
        </div>
    </div>
</div>
{{-- end banner --}}
<div class="main-content post-detail contactDiv">
    <div class="container mb-3" style="padding-bottom: 30px;">
        @php
            $othersInfo = App\Http\Controllers\FrontendAutoLoaderController::getOthersInfo();
            $contactInfo = $othersInfo['contactInfo'];
        @endphp

        <div class="row contact-ful">
            <div class="col-md-8">
                <div class="margin-top-10 contact-info-main-contact">
                    <p>
                        <span class="text-dark pb-15 contact-info-sub-heading-1">@lang('bangla.CONTACT_INFO') </span> <br />
                    <p>@lang('bangla.CONTACT_INFO_DESCRIPTION')</p>
                    </p>
                </div>
                <div class="contact-info">
                    <ul class="contact-info-addresses left-column">
                        <li>
                            <span class="contact-icon">
                                {!! Helper::load_svg('img/svg/email.svg') !!}
                            </span>
                            <a href="mailto:{{ $contactInfo->email ?? '' }}">{{ $contactInfo->email ?? '' }}</a>
                        </li>
                        <li>
                            <span class="contact-icon">
                                {!! Helper::load_svg('img/svg/address.svg') !!}
                            </span>
                            <a class="address">{{ $contactInfo->address ?? '' }}</a>
                        </li>

                    </ul>

                    <ul class="contact-info-addresses right-column">
                        <li>
                            @if (!empty($contactInfo->phone))
                                @foreach (explode(',', $contactInfo->phone) as $phone)
                                    <span class="contact-icon">
                                        {!! Helper::load_svg('img/svg/whatsapp.svg') !!}
                                    </span>
                                    <a href="tel:{{ $phone }}">{{ $phone }}</a>
                                @endforeach
                            @endif
                        </li>
                        <li>
                            <span class="contact-icon">
                                {!! Helper::load_svg('img/svg/web.svg') !!}
                            </span>
                            <a href="{{ $contactInfo->website ?? '#' }}">{{ $contactInfo->website ?? '' }}</a>
                        </li>

                    </ul>
                </div>

                <div class="contact-info-img">
                    {!! Helper::load_svg('img/svg/contact-laptop.svg') !!}

                </div>

            </div>

            {{-- <div class="col-md-6">
                <div class="contact-form">
                    <p class="text-center">
                        <span class="text-dark pb-15 contact-info-sub-heading-1">@lang('english.CONTACT') </span> <span
                            class="contact-info-sub-heading-2">@lang('english.FORM')</span>
                    </p>

                    @include('website.layouts.flash')
                    <form method="POST" action={{ url('/contact-form-submit') }}>
                        {{ Form::token() }}

                        <div class="form-group">
                            <label for="name">@lang('english.FULLNAME')<span class="text-danger"> *</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control"
                                id="name" placeholder="Enter your Full Name">
                            <span class="text-danger">{{ $errors->first('name') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="email">@lang('english.EMAIL')<span class="text-danger"> *</span></label>
                            <input type="text" name="email" value="{{ old('email') }}" class="form-control"
                                id="email" placeholder="Enter your Email">
                            <span class="text-danger">{{ $errors->first('email') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="phone">@lang('english.PHONE')<span class="text-danger"> *</span></label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control"
                                id="phone" placeholder="Enter your phone number">
                            <span class="text-danger">{{ $errors->first('phone') }}</span>
                        </div>
                        <div class="form-group">
                            <label for="message">@lang('english.MESSAGE')<span class="text-danger"> *</span></label>
                            <textarea name="message" rows="2" style="height: auto;" class="form-control" id="message"
                                placeholder="Enter your message">{{ old('message') }}</textarea>
                            <span class="text-danger">{{ $errors->first('message') }}</span>
                        </div>


                        <input type="hidden" id="sum" name="sum" value="{{ $sum }}">

                        <div class="form-group">
                            <label for="captcha">@lang('english.SECURITY_CODE'):<span class="text-danger">
                                    * </span><span class="text-danger">{{ $num1 . '+' . $num2 . '=?' }}</span></label>
                            <input type="text" name="captcha" class="form-control" id="captcha"
                                value="{{ old('captcha') }}" placeholder="Enter the Security Code">
                            <span class="text-danger">{{ $errors->first('captcha') }}</span>
                        </div>

                        <div class="member-req-cont-info">
                            {!! $memberReqInfo->contact_info ?? '' !!}
                        </div>

                        <div class="form-group text-center req-submit">
                            <button type="submit" id="reqSubmit" class="btn bg-success">@lang('english.SUBMIT') <i
                                    class="fa fa-play"></i></button>
                        </div>
                    </form>
                </div>
            </div> --}}

            <span class="frame plane-container">
                {!! Helper::load_svg('img/svg/plane.svg') !!}
            </span>

        </div>

    </div>

    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/other_page/contact_right_bottom.png') }}" alt="featured Image" />
    </span>
</div>

<div class="contact-us-body">
    <span class="top-left">
        <img class="" src="{{ asset('public/img/other_page/gallery_bottom_left.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/other_page/gallery_bottom_right.png') }}" alt="featured Image" />
    </span>
    <p class="text-center map-title">
         <span
            class="contact-info-sub-heading-2">@lang('bangla.GOOGLE_MAP_E')</span>
            <span class="text-dark pb-15 contact-info-sub-heading-1">@lang('bangla.FIND_US') </span> <br />
    <p>
        @if (!empty($targetInfo->google_emed))
            <div class="map">
                <iframe src="{{ $targetInfo->google_emed ?? '' }}" width="100%" height="450" frameborder="0"
                    style="border:0;" allowfullscreen="" sandbox="allow-scripts" aria-hidden="false" tabindex="0">
                </iframe>
            </div>
        @endif
        {{-- <span class="bottom-right">
            <img class="" src="{{ asset('public/img/other_page/gallery_bottom_right.png') }}"
                alt="featured Image" />
        </span> --}}
</div>


@section('page-script')
    <script>
        $(document).ready(function() {
            const submitButton = $('#reqSubmit');
            const sum = $('#sum').val();
            submitButton.attr('disabled', true);

            $('#captcha').keyup(function() {

                if (this.value === sum) {
                    submitButton.attr('disabled', false);
                    $('.captcha-error').addClass('display-none')
                } else {
                    submitButton.attr('disabled', true);
                    $('.captcha-error').removeClass('display-none')
                }
            });

        });
    </script>
@endsection

@include('website.layouts.footer')
