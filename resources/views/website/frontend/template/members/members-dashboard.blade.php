@extends('website.frontend.template.members.layouts.default')
@section('content')

    <div class="page-content dashboard-page-content">

        @include('includes.flash')

        <div class="row">
            @if (Helper::isMemberGroupPermissionExists('dashboard.member-attendance-counting.card'))
                <div class="col-md-12">
                    <div class="attendance-block">
                        <div class="col-md-2" style="display: flex;">
                            <div class="imformation">
                                <span>@lang('english.ATTENDANCE')</span><br>
                                <label>{{ now()->format('F j, Y') }}</label>
                            </div>

                            <div class="icon" style="margin-left: 15px">
                                <img src="{{ asset('public/img/dashboard/calender.png') }}" alt="Calender Image">
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="row">
            @if (Helper::isMemberGroupPermissionExists('dashboard.member-attendance-statistics-chart'))
                <div class="col-md-4">
                    <div id="attendanceStatisticsPieChart">
                        <span class="title">@lang('english.STATISTICS')</span>
                    </div>
                </div>
            @endif
            @if (Helper::isMemberGroupPermissionExists('dashboard.member-attendance-counting.card'))
                <div class="col-md-8">
                    <div class="col-md-3">
                        <div class="checked-in-block">
                            <span class="icon"><img src="{{ asset('public/img/dashboard/checked_in.jpg') }}"
                                    alt=""></span>
                            <p class="title">@lang('english.CHECKED_IN')</p>
                            <p class="count">{{ Helper::numberFormatCount($totalCheckedInMember) }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="leave-in-block">
                            <span class="icon"><img src="{{ asset('public/img/dashboard/on_leave.jpg') }}"
                                    alt=""></span>
                            <p class="title">@lang('english.CHECKED_OUT')</p>
                            <p class="count">{{ Helper::numberFormatCount($totalCheckedOutMember) }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="not-checked-in-block">
                            <span class="icon"><img src="{{ asset('public/img/dashboard/not_checked_in.jpg') }}"
                                    alt=""></span>
                            <p class="title">@lang('english.NOT_CHECKED_IN')</p>
                            <p class="count">{{ Helper::numberFormatCount($totalNotCheckedInMember) }}</p>
                        </div>
                    </div>
                    {{-- <div class="col-md-3">
                        <div class="leave-in-block">
                            <span class="icon"><img src="{{ asset('public/img/dashboard/on_leave.jpg') }}"
                                    alt=""></span>
                            <p class="title">@lang('english.ON_LEAVE')</p>
                            <p class="count">{{ Helper::numberFormatCount($totalOnLeaveMember) }}</p>
                        </div>
                    </div> --}}
                    <div class="col-md-3">
                        <div class="total-in-block">
                            <span class="icon"><img src="{{ asset('public/img/dashboard/total_member.jpg') }}"
                                    alt=""></span>
                            <p class="title">@lang('english.TOTAL_MEMBER')</p>
                            <p class="count">{{ Helper::numberFormatCount($totalMemberActive) }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="row">
            @if (Helper::isMemberGroupPermissionExists('dashboard.member-attendance-graph'))
                <div class="col-md-4">
                    <div class="attendance-bar-chart-div">
                        <div class="title">
                            <span>@lang('english.LAST_7_DAYS') @lang('english.ATTENDANCE')</span>
                        </div>
                        <div id="attendanceBarChart">

                        </div>
                    </div>
                </div>
            @endif

            @if (Helper::isMemberGroupPermissionExists('members.ssoLaunch'))
                <div class="col-md-4">
                    <div class="av-all-project-div">
                        <div class="title">
                            <span>@lang('english.AV_ALL_PROJECTS')</span>
                        </div>

                        <div class="row text-center av-all-projects">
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

                                    <div class="col-md-4">
                                        <a href="{{ url('/projects/sso-launch/' . $project->slug) }}" target="_blank"
                                            class="btn go-to-project text-center m-2"
                                            style="background-color: {{ $style['bg'] }}; box-shadow: 0 4px 10px {{ $style['shadow'] }} !important;
                                                    border-radius: 16px !important;
                                                    padding: 10px;
                                                    text-align: center;
                                                    width: 135px;
                                                    height: 125px;
                                                    display: inline-block;
                                                    margin: 10px 5px 5px 5px !important;">

                                            @if (!empty($project->photo))
                                                <img class="sso-project-image text-center" width="50" height="50"
                                                    style="margin-bottom: 5px;" src="{{ asset($project->photo) }}"
                                                    alt="{{ $project->title }}">
                                            @else
                                                <img class="sso-project-image text-center" width="40" height="40"
                                                    src="{{ URL::to('/') }}/public/img/no-image.png" alt="">
                                            @endif

                                            <p class="text-center sso-project-name"
                                                style="color: #000; font-weight: bold; font-size:12px; margin:0px;">
                                                {{ $project->title ?? '' }}
                                                <i class="fa fa-caret-right sso-project-icon"></i>
                                            </p>

                                            @if (Helper::isMemberGroupPermissionExists('dashboard.member-attendance-counting.card'))
                                                {{-- <p class="text-center sso-project-attendance-percent"
                style="color: #000; font-weight: bold; font-size:18px; margin:3px;">
                70%
            </p>
            <p class="text-center sso-project-attendance-percent"
                style="color: #000; font-weight: bold; font-size:10px; margin:3px;">
                @lang('english.ATTENDANCE')
            </p> --}}
                                            @endif
                                        </a>

                                    </div>
                                @endforeach
                            @else
                                <span class="text-bold margin-top-20">@lang('english.PROJECT_NOT_AVAILABLE')</span>
                            @endif
                        </div>

                    </div>
                </div>
            @endif

            @if (Helper::isMemberGroupPermissionExists('dashboard.card'))
                <div class="col-md-4">
                    <div class="others-cart-div">
                        <div class="title">
                            <span>@lang('english.IMPORTANT_LINKS')</span>
                        </div>
                        <div class="others-cart">
                            <div class="others-cart-line-1">
                                <div class="others-cart-left">
                                    <a href="#" class="display-flex others-content guard_devices_check_in">
                                        <span class="icon"><img
                                                src="{{ asset('public/img/dashboard/card/guard_devices_check_in.png') }}"
                                                alt=""></span>
                                        <p class="title">@lang('english.GUARD_WISE_MEMBER')</p>
                                    </a>
                                </div>
                                <div class="others-cart-right">
                                    <a href="#" class="display-flex others-content individual_devices">
                                        <span class="icon"><img
                                                src="{{ asset('public/img/dashboard/card/individual_devices.png') }}"
                                                alt=""></span>
                                        <p class="title">@lang('english.ATTENDANCE') @lang('english.REPORT')</p>
                                    </a>
                                </div>
                            </div>
                            <div class="others-cart-line-2">
                                <div class="others-cart-left">
                                    <a href="#" class="display-flex others-content active_devices">
                                        <span class="icon"><img
                                                src="{{ asset('public/img/dashboard/card/active_devices.png') }}"
                                                alt=""></span>
                                        <p class="title">@lang('english.ACTIVE_DEVICES')</p>
                                    </a>
                                </div>
                                <div class="others-cart-right">
                                    <a href="#" class="display-flex others-content inactive_devices">
                                        <span class="icon"><img
                                                src="{{ asset('public/img/dashboard/card/inactive_devices.png') }}"
                                                alt=""></span>
                                        <p class="title">@lang('english.GUARD') @lang('english.INFO')</p>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            @endif
        </div>


    </div>


    <link href="{{ asset('public/assets/pages/css/profile.min.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ asset('public/js/apexchart.js') }}"></script>
    <script src="{{ asset('public/js/snap.svg-min.js') }}" type="text/javascript"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            var attendanceStatisticsPieChart = {
                series: [@json($totalCheckedInMember), @json($totalCheckedOutMember),
                    @json($totalNotCheckedInMember), @json($totalMemberActive)
                ],
                chart: {
                    type: 'pie',
                    width: '100%', // Make width responsive to container
                    events: {
                        mounted: function(chartContext) {
                            setTimeout(function() {
                                chartContext.toggleDataPointSelection(0);
                            }, 300);
                        }
                    }
                },
                labels: [
                    @json(__('english.CHECKED_IN')),
                    @json(__('english.CHECKED_OUT')),
                    @json(__('english.NOT_CHECKED_IN')),
                    @json(__('english.TOTAL_MEMBER'))
                ],
                colors: ['#4B92E3', '#FF666D', '#40C568', '#FFC414'],
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: '100%' // Avoid hardcoding small widths
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            };

            var chart = new ApexCharts(document.querySelector("#attendanceStatisticsPieChart"),
                attendanceStatisticsPieChart);
            chart.render();




            var attendanceBarChart = {
                series: [{
                        name: @json(__('english.PRESENCE')),
                        data: @json($attendanceChartData['presence'])
                    },
                    {
                        name: @json(__('english.ABSENT')),
                        data: @json($attendanceChartData['absent'])
                    }
                ],
                chart: {
                    type: 'bar',
                    height: 280,
                    toolbar: {
                        show: false
                    }
                },
                colors: ['#4B92E3', '#FFC414'],
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '70%',
                        borderRadius: 5,
                        borderRadiusApplication: 'end'
                    },
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: @json($attendanceChartData['categories']),
                },
                yaxis: {
                    title: {
                        text: ''
                    }
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val;
                        }
                    }
                }
            };

            var chart = new ApexCharts(document.querySelector("#attendanceBarChart"), attendanceBarChart);
            chart.render();
        });
    </script>

@stop
