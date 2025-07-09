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
            <div class="col-md-8">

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
                <p class="text-center congo-text">@lang('bangla.WELCOME') !</p>
                <p class="text-center stay-connected-text">
                    @lang('bangla.DASHBOARD_TEXT_1')
                    @if (!$projects->isEmpty())
                        @lang('bangla.DASHBOARD_TEXT_2')
                    @endif
                </p>


                <div class="text-center row justify-content-center">
                    @if (!$projects->isEmpty())
                        @php
                            $colorStyles = [
                                ['bg' => '#ABCDFF66', 'shadow' => 'rgba(18, 67, 175, 0.5)'], // 66 = 40% opacity
                                ['bg' => '#FFABCB66', 'shadow' => 'rgba(186, 0, 76, 0.5)'],
                                ['bg' => '#9AE8D966', 'shadow' => 'rgba(14, 124, 116, 0.5)'],
                                ['bg' => '#FFABF766', 'shadow' => 'rgba(204, 2, 194, 0.5)'],
                            ];
                        @endphp
                        @foreach ($projects as $index => $project)
                            @php
                                $style = $colorStyles[$index % count($colorStyles)];
                            @endphp

                            <a href="{{ url('/projects/sso-launch/' . $project->slug) }}" target="_blank"
                                 class="btn go-to-project text-center m-2"
                                style="background-color: {{ $style['bg'] }};
                       box-shadow: 0 4px 10px {{ $style['shadow'] }} !important;
                       border-radius: 16px !important;
                       padding: 10px;
                       text-align: center;
                       width: 140px;
                       display: inline-block;
                       margin: 15px !important;">

                                @if (!empty($project->photo))
                                    <img class="sso-project-image text-center" width="60" height="60"
                                        src="{{ asset($project->photo) }}" alt="{{ $project->title }}">
                                @else
                                    <img class="sso-project-image text-center" width="60" height="60"
                                        src="{{ URL::to('/') }}/public/img/no-image.png" alt="">
                                @endif

                                <p class="text-center sso-project-name mt-2" style="color: #000; font-weight: bold;">
                                    {{ $project->title ?? '' }}
                                    <i class="fa fa-caret-right sso-project-icon"></i>
                                </p>
                            </a>
                        @endforeach
                    @else
                        <span>@lang('bangla.PROJECT_NOT_AVAILABLE')</span>
                    @endif
                </div>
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
    $(document).ready(function() {
        $('.tooltips').tooltip();
        $('#brd-toggle-menu').on('click', function() {
            $('#brd-dropdown-menu').toggle();
        });

        if (window.location.search.includes('error=')) {
            const cleanUrl = window.location.origin + window.location.pathname;
            window.history.replaceState({}, document.title, cleanUrl);
        } else {
            $('.member-center-dashboard .alert').remove(); // Hides the alert
        }

        $('.member-center-dashboard .btn-close').on('click', function(e) {

            window.location.href = "{{ url('/members-dashboard') }}";
        });
    });
</script>

@include('website.layouts.footer')
