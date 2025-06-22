@include('website.layouts.header')

<div class="text-center bg-image banner member-dashboard-breadcrumb">
    <div class="">
        <div class="justify-content-right">

            <div class="text-white container mb-3">

                <div class="row">
                    <div class="col-md-12  d-flex justify-content-end">
                        <span class="breadcrumb-custom brd-common">
                            <a class="text-primary" href="{{ URL::to('/') . '/' }}"><i class="fa fa-home"></i>
                                @lang('bangla.HOME')</a> >>
                            @lang('bangla.MEMBER_DASHBOARD')
                        </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8 dashboard-left-part">
                        <span class="header-title-only text-end">
                            <h1 class="mb-3 text-white">@lang('bangla.MEMBER_DASHBOARD')&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h1>
                        </span>
                    </div>
                    <div class="col-md-4 d-flex justify-content-end dashboard-right-part">
                        @include('website.frontend.template.members.members-dashboard-breadcrumb')
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


<div class="main-content become-a-member-body">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/other_page/top_left_shape.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/other_page/top_right_shape.png') }}" alt="featured Image" />
    </span>

    <div class="container">
        <div class="row justify-content-center member-center-dashboard">

            @include('website.layouts.flash')
            <div class="col-md-6">

                <div class="member-photo-div">
                    <div class="photo-frame">
                        <img class="frame-image" src="{{ asset('public/img/photo_frame.png') }}" alt="Photo Frame">
                        @if (
                            !empty(Auth::guard('members')->user()->photo) &&
                                Storage::disk('public')->exists(Auth::guard('members')->user()->photo))
                            <img class="member-photo"
                                src="{{ asset('public/storage/' . Auth::guard('members')->user()->photo) }}"
                                alt="Member Photo">
                        @else
                            <img class="member-photo" src="{{ asset('public/img/unknown.png') }}" alt="Unknown Photo">
                        @endif
                    </div>
                </div>

                <p style="text-align: center; color: #AA100C; font-size: 20px; font-weight: 600">আপনি সিস্টেম থেকে লগআউট হচ্ছেন...</p>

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


<script>
    const logoutUrls = @json($logoutUrls);
    const redirectUrl = "{{ $redirectUrl }}";

    function loadImage(url) {
        return new Promise((resolve) => {
            const img = new Image();
            img.onload = img.onerror = () => resolve(); // continue even on error
            img.src = url;
        });
    }

    async function logoutFromAllProjectsSequentially() {
        for (const url of logoutUrls) {
            await loadImage(url);
        }

        // All done, redirect to sign-in
        window.location.href = redirectUrl;
    }

    logoutFromAllProjectsSequentially();

    // Fallback redirect after timeout in case something stalls
    setTimeout(() => {
        window.location.href = redirectUrl;
    }, 5000);
</script>

@include('website.layouts.footer')
