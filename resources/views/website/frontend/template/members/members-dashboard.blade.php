@extends('website.frontend.template.members.layouts.default')
@section('content')

    <div class="page-content dashboard-page-content">

        @include('includes.flash')

        <div class="row">
            <div class="col-md-12">
                <div class="attendance-block">
                    <div class="col-md-2" style="display: flex;">
                        <div class="imformation">
                            <span>Attendance</span><br>
                            <label>{{ now()->format('F j, Y') }}</label>
                        </div>
                        
                        <div class="icon" style="margin-left: 15px">
                            <img src="{{ asset('public/img/dashboard/calender.png') }}"
                                alt="Calender Image">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">

                <div class="portlet light dashboard-light ">
                    <div class="title">
                        <span>Ansar & VDP All Projects</span>
                    </div>

                    @if (Helper::isMemberGroupPermissionExists('members.ssoLaunch'))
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

                                        <p class="text-center sso-project-name mt-2"
                                            style="color: #000; font-weight: bold;">
                                            {{ $project->title ?? '' }}
                                            <i class="fa fa-caret-right sso-project-icon"></i>
                                        </p>
                                    </a>
                                @endforeach
                            @else
                                <span>@lang('bangla.PROJECT_NOT_AVAILABLE')</span>
                            @endif
                        </div>
                    @endif

                </div>
            </div>
        </div>


        {{-- <div class="row">
            <div class="col-md-4">
            </div>
            <div class="col-md-8">
                <div class="total-member-attendance">
                    <div class="member-card">
                        <h3>Checked In</h3>
                    </div>
                    <div class="member-card">
                        sasasa
                    </div>
                    <div class="member-card">
                        sasasa
                    </div>
                    <div class="member-card">
                        sasasa
                    </div>

                </div>
            </div>
        </div> --}}

    </div>


    <link href="{{ asset('public/assets/pages/css/profile.min.css') }}" rel="stylesheet"
        type="text/css" />
    <script src="{{ asset('public/js/apexchart.js') }}"></script>
    <script src="{{ asset('public/js/snap.svg-min.js') }}" type="text/javascript"></script>

    <script type="text/javascript"></script>

@stop
