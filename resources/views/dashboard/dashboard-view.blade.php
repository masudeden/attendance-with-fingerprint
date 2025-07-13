@extends('layouts.default')
@section('content')

    <div class="page-content dashboard-page-content">

        @include('includes.flash')

        <div class="row">
            <div class="col-md-12">
                <div class="portlet light dashboard-light">

                    <!--User Info Start-->
                    <div class="row top-card-box" style="padding-top: 10px">
                        <div class="col-md-3">
                            <div class="profile-userpic">
                                @if (isset($userInfoArr->photo))
                                    <img src="{{ asset($userInfoArr->photo) }}" class="img-responsive"
                                        alt="{{ $userInfoArr->full_name }}">
                                @else
                                    <img src="{{ URL::to('/') }}/public/img/unknown.png" class="img-responsive"
                                        alt="{{ $userInfoArr->full_name }}">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-5">

                            <div class="dashboard-profile-highlight">
                                {{ (!empty(Auth::user()->rank->code) ? Auth::user()->rank->code : '') . ' ' . Auth::user()->full_name }}
                                ({{ Auth::user()->userGroup->name }})
                            </div>
                            <div class="user-group">
                                <div class="user-group">
                                    <label class="svg-icon-dashboard">
                                        {!! Helper::load_svg('img/svg/dashboard/appointment.svg') !!}
                                    </label>
                                    {{ trans('english.APPOINTMENT') }}:
                                    {{ !empty($userInfoArr->appointment->name) ? $userInfoArr->appointment->name : 'N/A' }}
                                </div>
                                <div class="user-group">
                                    <label class="svg-icon-dashboard">
                                        {!! Helper::load_svg('img/svg/dashboard/designation.svg') !!}
                                    </label>
                                    {{ trans('english.DESIGNATION') }}:
                                    {{ !empty($userInfoArr->designation->name) ? $userInfoArr->designation->name : 'N/A' }}
                                </div>
                                <div class="user-group">
                                    <label class="svg-icon-dashboard">
                                        {!! Helper::load_svg('img/svg/dashboard/rank.svg') !!}
                                    </label>
                                    {{ trans('english.RANK') }}:
                                    {{ !empty($userInfoArr->rank->name) ? $userInfoArr->rank->name : null }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="dashboard-profile-highlight">

                            </div>
                            <div class="user-group">
                                <div class="user-group">
                                    <label class="svg-icon-dashboard">
                                        {!! Helper::load_svg('img/svg/dashboard/username.svg') !!}
                                    </label>
                                    {{ trans('english.USERNAME') }}:
                                    {{ !empty($userInfoArr->username) ? $userInfoArr->username : 'N/A' }}
                                </div>
                                <div class="user-group">
                                    <label class="svg-icon-dashboard">
                                        {!! Helper::load_svg('img/svg/dashboard/mobile.svg') !!}
                                    </label>
                                    {{ trans('english.MOBILE') }}:
                                    {{ !empty($userInfoArr->phone_no) ? $userInfoArr->phone_no : 'N/A' }}
                                </div>

                            </div>
                        </div>
                    </div>
                    <!--User Info End-->

                    <!--Dashboard Admin Configure Card START-->
                    @if (Helper::isPermissionExists('dashboard.card'))
                        <div class="row top-card-box"  style="margin: 20px; padding-bottom:20px">
                            <div class="row margin-top-20">
                                <div class="col-md-12 margin-top-10">

                                    @if (Helper::isPermissionExists('users.index'))
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="{{ URL::to('/users') }}">
                                                <div class="dashboard-stat-v2  dashboard-stat green-steel tooltips"
                                                    title="@lang('english.USER')">
                                                    <div class="visual">
                                                        <i class="fa fa-users"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fa fa-users"></i>
                                                            <span class="bold" data-counter="counterup"
                                                                data-value="{{ !empty($totalUser) ? $totalUser : 0 }}">
                                                                {{ !empty($totalUser) ? $totalUser : 0 }}
                                                            </span>
                                                        </div>
                                                        <div class="desc font-size-15">
                                                            @lang('english.USER')</div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif

                                    @if (Helper::isPermissionExists('member.index'))
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="{{ URL::to('/member') }}">
                                                <div class="dashboard-stat-v2  dashboard-stat red-pink-bg tooltips"
                                                    title="@lang('english.MEMBER')">
                                                    <div class="visual">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fas fa-user"></i>
                                                            <span class="bold" data-counter="counterup"
                                                                data-value="{{ !empty($totalMembers) ? $totalMembers : 0 }}">
                                                                {{ !empty($totalMembers) ? $totalMembers : 0 }}
                                                            </span>
                                                        </div>
                                                        <div class="desc font-size-15">
                                                            @lang('english.MEMBER')</div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif

                                    @if (Helper::isPermissionExists('designation.index'))
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="{{ URL::to('/designation') }}">
                                                <div class="dashboard-stat-v2  dashboard-stat yellow-casablanca tooltips"
                                                    title="@lang('english.DESIGNATION')">
                                                    <div class="visual">
                                                        <i class="fa fa-id-badge"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fa fa-id-badge"></i>
                                                        </div>
                                                        <div class="desc font-size-15">
                                                            @lang('english.DESIGNATION')</div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif

                                    @if (Helper::isPermissionExists('user-permission.index'))
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="{{ URL::to('/user-permission') }}">
                                                <div class="dashboard-stat-v2  dashboard-stat purple-soft tooltips"
                                                    title="@lang('english.USER') @lang('english.ROLE_PERMISSION')">
                                                    <div class="visual">
                                                        <i class="fa fa-user-lock"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fa fa-user-lock"></i>
                                                        </div>
                                                        <div class="desc font-size-15">
                                                            @lang('english.USER') @lang('english.ROLE_PERMISSION')</div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif

                                    @if (Helper::isPermissionExists('project.index'))
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="{{ URL::to('/project') }}">
                                                <div class="dashboard-stat-v2  dashboard-stat yellow-mint tooltips"
                                                    title="@lang('english.PROJECT')">
                                                    <div class="visual">
                                                        <i class="fas fa-building"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fas fa-building"></i>
                                                            <span class="bold" data-counter="counterup"
                                                                data-value="{{ !empty($totalProject) ? $totalProject : 0 }}">
                                                                {{ !empty($totalProject) ? $totalProject : 0 }}
                                                            </span>
                                                        </div>
                                                        <div class="desc font-size-15">
                                                            @lang('english.PROJECT')</div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif

                                    @if (Helper::isPermissionExists('login-logout-report.index'))
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="{{ URL::to('/login-logout-report') }}">
                                                <div class="dashboard-stat-v2  dashboard-stat green-soft-bg tooltips"
                                                    title=" @lang('english.LOG_REPORT')">
                                                    <div class="visual">
                                                        <i class="fas fa-sign-in-alt"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fas fa-sign-in-alt"></i>

                                                        </div>
                                                        <div class="desc font-size-15">
                                                            @lang('english.LOG_REPORT')</div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif

                                    @if (Helper::isPermissionExists('traffic-dashboard.index'))
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="{{ URL::to('/traffic-dashboard') }}">
                                                <div class="dashboard-stat-v2  dashboard-stat purple-new-bg tooltips"
                                                    title="@lang('english.TRAFFIC_DASHBOARD')">
                                                    <div class="visual">
                                                        <i class="fas fa-chart-pie"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fas fa-chart-pie"></i>
                                                            </span>
                                                        </div>
                                                        <div class="desc font-size-15">
                                                            @lang('english.TRAFFIC_DASHBOARD')</div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif

                                    @if (Helper::isPermissionExists('slider.index'))
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="{{ URL::to('/slider') }}">
                                                <div class="dashboard-stat-v2  dashboard-stat blue-chambray-bg tooltips"
                                                    title="@lang('english.BANNER')">
                                                    <div class="visual">
                                                        <i class="fas fa-image"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fas fa-image"></i>

                                                        </div>
                                                        <div class="desc font-size-15">
                                                            @lang('english.BANNER')</div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                    <!--Dashboard Admin Configure Card END-->

                </div>
            </div>
        </div>

    </div>


    <link href="{{ asset('public/assets/pages/css/profile.min.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ asset('public/js/apexchart.js') }}"></script>
    <script src="{{ asset('public/js/snap.svg-min.js') }}" type="text/javascript"></script>

    <script type="text/javascript"></script>

@stop
