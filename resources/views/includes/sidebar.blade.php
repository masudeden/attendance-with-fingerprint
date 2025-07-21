<?php
$currentControllerFunction = Route::currentRouteAction();
$currentCont = preg_match('/([a-z]*)@/i', request()->route()->getActionName(), $currentControllerFunction);
$routeName = Request::segment(1);
$fullRouteName = Route::getFacadeRoot()->current()->uri();
$action = Route::currentRouteAction();
?>
<div class="page-sidebar-wrapper">
    <!-- BEGIN SIDEBAR -->

    <div class="page-sidebar navbar-collapse collapse">

        <ul id="addsidebarFullMenu" class="page-sidebar-menu  page-header-fixed"
            data-keep-expanded="false" data-auto-scroll="true" data-slide-speed="200"
            style="padding-top: 0px">
            <!-- BEGIN SIDEBAR TOGGLER BUTTON -->
            <li class="sidebar-toggler-wrapper hide">
                <div class="sidebar-toggler">
                    <span></span>
                </div>
            </li>
            <!-- END SIDEBAR TOGGLER BUTTON -->

            <li class="nav-item <?php echo in_array($routeName, ['ctrlpanel-dashboard']) ? 'start active open' : ''; ?>">
                <a href="{{ URL::to('ctrlpanel-dashboard') }}" class="nav-link nav-toggle">
                    <i class="fas fa-chart-pie"></i>
                    <span class="title">{{ trans('english.DASHBOARD') }}</span>

                </a>
            </li>

            @php

                $userMPermissions = [
                    'userGroupType.index',
                    'userGroup.index',
                    'user-permission.index',
                    'rank.index',
                    'designation.index',
                    'appointment.index',
                    'grade.index',
                    'users.index',
                    'directorate.index',
                ];

                $configurePermissions = ['division.index', 'district.index', 'upazila.index'];

                $administrativeAllPermissions = array_merge(
                    $userMPermissions,
                    $configurePermissions,
                );

                $hasAdministrativeAllPermission = false;
                foreach ($administrativeAllPermissions as $permission) {
                    if (Helper::isPermissionExists($permission)) {
                        $hasAdministrativeAllPermission = true;
                        break;
                    }
                }
            @endphp


            @if ($hasAdministrativeAllPermission)
                <li class="nav-item <?php echo in_array($routeName, ['division', 'range', 'district', 'upazila', 'userGroupType', 'userGroup', 'user-permission', 'rank', 'appointment', 'branch', 'grade', 'users', 'designation', 'directorate']) ? 'start active open' : ''; ?>">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fa fa-cog"></i>
                        <span class="title">{{ trans('english.ADMINISTRATIVE_SETUP') }}</span>
                        <span class="arrow open"></span>
                    </a>

                    <ul class="sub-menu">

                        @php
                            $hasUserMPermission = false;
                            foreach ($userMPermissions as $permission) {
                                if (Helper::isPermissionExists($permission)) {
                                    $hasUserMPermission = true;
                                    break;
                                }
                            }
                        @endphp

                        @if ($hasUserMPermission)
                            <li class="nav-item <?php echo in_array($routeName, ['userGroupType', 'userGroup', 'user-permission', 'rank', 'designation', 'appointment', 'grade', 'users', 'directorate']) ? 'start active open' : ''; ?>">
                                <a href="javascript:;" class="nav-link nav-toggle">
                                    <i class="fas fa-user-shield"></i>
                                    <span class="title">@lang('english.USER_MANAGEMENT')</span>

                                    <span class="arrow open"></span>
                                </a>
                                <ul class="sub-menu" style="margin-top:5px;">
                                    @if (Helper::isPermissionExists('userGroupType.index'))
                                        <li class="nav-item <?php echo $routeName == 'userGroupType' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('userGroupType') }}"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span
                                                    class="title">{{ trans('english.USER_GROUP_TYPE') }}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('userGroup.index'))
                                        <li class="nav-item <?php echo $routeName == 'userGroup' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('userGroup') }}" class="nav-link ">
                                                <i class="fas fa-users"></i>
                                                <span
                                                    class="title">{{ trans('english.USER_GROUP') }}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('rank.index'))
                                        <li class="nav-item <?php echo $routeName == 'rank' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('rank') }}" class="nav-link ">
                                                <i class="far fa-star"></i>
                                                <span
                                                    class="title">{{ trans('english.RANK') }}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('designation.index'))
                                        <li class="nav-item <?php echo $routeName == 'designation' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('designation') }}"
                                                class="nav-link ">
                                                <i class="fa fa-id-badge"></i>
                                                <span
                                                    class="title">{{ trans('english.DESIGNATION') }}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('appointment.index'))
                                        <li class="nav-item <?php echo $routeName == 'appointment' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('appointment') }}"
                                                class="nav-link ">
                                                <i class="fas fa-award"></i>
                                                <span
                                                    class="title">{{ trans('english.APPOINTMENT') }}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('directorate.index'))
                                        <li class="nav-item <?php echo $routeName == 'directorate' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('directorate') }}"
                                                class="nav-link ">
                                                <i class="fas fa-atom"></i>
                                                <span
                                                    class="title">{{ trans('english.DIRECTORATE') }}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('grade.index'))
                                        <li class="nav-item <?php echo $routeName == 'grade' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('grade') }}" class="nav-link ">
                                                <i class="fas fa-ruler-vertical"></i>
                                                <span
                                                    class="title">{{ trans('english.GRADE') }}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('users.index'))
                                        <li class="nav-item <?php echo $routeName == 'users' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('users') }}" class="nav-link ">
                                                <i class="fas fa-user-circle"></i>
                                                <span
                                                    class="title">{{ trans('english.USER') }}</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('user-permission.index'))
                                        <li class="nav-item <?php echo $routeName == 'user-permission' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('user-permission') }}"
                                                class="nav-link ">
                                                <i class="fas fa-user-lock"></i>
                                                <span class="title">@lang('english.USER')
                                                    @lang('english.ROLE_PERMISSION')</span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif

                        @php
                            $hasConfigurePermission = false;
                            foreach ($configurePermissions as $permission) {
                                if (Helper::isPermissionExists($permission)) {
                                    $hasConfigurePermission = true;
                                    break;
                                }
                            }
                        @endphp

                        @if ($hasConfigurePermission)
                            <li class="nav-item <?php echo in_array($routeName, ['division', 'range', 'district', 'upazila']) ? 'start active open' : ''; ?>">
                                <a href="javascript:;" class="nav-link nav-toggle">
                                    <i class="fas fa-wrench"></i>
                                    <span class="title">@lang('english.CONFIGURE')</span>
                                    <span class="arrow open"></span>
                                </a>
                                <ul class="sub-menu" style="margin-top:5px;">
                                    @if (Helper::isPermissionExists('division.index'))
                                        <li class="nav-item <?php echo $routeName == 'division' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('division') }}" class="nav-link ">
                                                <i class="fas fa-layer-group"></i>
                                                <span class="title">@lang('english.DIVISION')</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('range.index'))
                                        <li class="nav-item <?php echo $routeName == 'range' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('range') }}" class="nav-link ">
                                                <i class="fas fa-object-group"></i>
                                                <span class="title">@lang('english.RANGE')</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('district.index'))
                                        <li class="nav-item <?php echo $routeName == 'district' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('district') }}" class="nav-link ">
                                                <i class="far fa-object-ungroup"></i>
                                                <span class="title">@lang('english.DISTRICT')</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('upazila.index'))
                                        <li class="nav-item <?php echo $routeName == 'upazila' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('upazila') }}" class="nav-link ">
                                                <i class="fas fa-bezier-curve"></i>
                                                <span class="title">@lang('english.UPAZILA')</span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif

                    </ul>
                </li>
            @endif




            @php

                $memberMPermissions = [
                    'project.index',
                    'memberGroup.index',
                    'member.index',
                    'member-group-permission.index',
                ];

                $hasMemberMPermissions = false;
                foreach ($memberMPermissions as $permission) {
                    if (Helper::isPermissionExists($permission)) {
                        $hasMemberMPermissions = true;
                        break;
                    }
                }

            @endphp

            @if ($hasMemberMPermissions)
                <li class="nav-item <?php echo in_array($routeName, ['project', 'memberGroup', 'member', 'import-member-ui', 'member-group-permission']) ? 'start active open' : ''; ?>">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fa fa-user"></i>
                        <span class="title">@lang('english.MEMBER') @lang('english.MANAGEMENT')</span>

                        <span class="arrow open"></span>
                    </a>
                    <ul class="sub-menu" style="margin-top:5px;">
                        @if (Helper::isPermissionExists('project.index'))
                            <li class="nav-item <?php echo $routeName == 'project' ? 'start active open' : ''; ?>">
                                <a href="{{ URL::to('project') }}" class="nav-link ">
                                    <i class="fas fa-sitemap"></i>
                                    <span class="title">{{ trans('english.PROJECT') }}</span>
                                </a>
                            </li>
                        @endif
                        @if (Helper::isPermissionExists('memberGroup.index'))
                            <li class="nav-item <?php echo $routeName == 'memberGroup' ? 'start active open' : ''; ?>">
                                <a href="{{ URL::to('memberGroup') }}" class="nav-link ">
                                    <i class="fas fa-users"></i>
                                    <span
                                        class="title">{{ trans('english.MEMBER_GROUP') }}</span>
                                </a>
                            </li>
                        @endif
                        @if (Helper::isPermissionExists('member-group-permission.index'))
                            <li class="nav-item <?php echo $routeName == 'member-group-permission' ? 'start active open' : ''; ?>">
                                <a href="{{ URL::to('member-group-permission') }}"
                                    class="nav-link ">
                                    <i class="fas fa-user-lock"></i>
                                    <span class="title">{{ trans('english.MEMBER_GROUP') }}
                                        {{ trans('english.PERMISSION') }}</span>
                                </a>
                            </li>
                        @endif
                        @if (Helper::isPermissionExists('member.index'))
                            <li class="nav-item <?php echo $routeName == 'member' || $routeName == 'import-member-ui' ? 'start active open' : ''; ?>">
                                <a href="{{ URL::to('member') }}" class="nav-link ">
                                    <i class="fas fa-user"></i>
                                    <span class="title">{{ trans('english.MEMBER') }}</span>
                                </a>
                            </li>
                        @endif

                    </ul>
                </li>
            @endif

            @php
                $attendancePermissions = [
                    'guard.index',
                    'device-binding.index',
                    'guard-to-commandar.index',
                    'guard-wise-member.index',
                    'assign-guard-wise-member.index',
                ];
                $hasAttendancePermissions = false;
                foreach ($attendancePermissions as $permission) {
                    if (Helper::isPermissionExists($permission)) {
                        $hasAttendancePermissions = true;
                        break;
                    }
                }
            @endphp



            @if ($hasAttendancePermissions)
                <li class="nav-item <?php echo in_array($routeName, ['guard', 'device-binding', 'guard-to-commander', 'guard-wise-member', 'assign-guard-wise-member']) ? 'start active open' : ''; ?>">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fas fa-user-clock"></i>
                        <span class="title">{{ trans('english.ATTENDANCE_MANAGEMENT') }}</span>
                        <span class="arrow open"></span>
                    </a>

                    <ul class="sub-menu">
                        @if (Helper::isPermissionExists('guard.index'))
                            <li class="nav-item <?php echo $routeName == 'guard' ? 'start active open' : ''; ?>">
                                <a href="{{ URL::to('guard') }}" class="nav-link ">
                                    <i class="fas fa-users"></i>
                                    <span class="title">{{ trans('english.GUARD') }}</span>
                                </a>
                            </li>
                        @endif

                        @if (Helper::isPermissionExists('device-binding.index'))
                            <li class="nav-item <?php echo $routeName == 'device-binding' ? 'start active open' : ''; ?>">
                                <a href="{{ URL::to('device-binding') }}" class="nav-link ">
                                    <i class="fas fa-sitemap"></i>
                                    <span
                                        class="title">{{ trans('english.DEVICE_BINDING') }}</span>
                                </a>
                            </li>
                        @endif

                        @if (Helper::isPermissionExists('guard-to-commander.index'))
                            <li class="nav-item <?php echo $routeName == 'guard-to-commander' ? 'start active open' : ''; ?>">
                                <a href="{{ URL::to('guard-to-commander') }}" class="nav-link ">
                                    <i class="fas fa-user-tag"></i>
                                    <span
                                        class="title">{{ trans('english.ASSIGN_COMMANDAR') }}</span>
                                </a>
                            </li>
                        @endif

                        {{-- @if (Helper::isPermissionExists('assign-guard-wise-member.index'))
                            <li class="nav-item <?php echo $routeName == 'assign-guard-wise-member' ? 'start active open' : ''; ?>">
                                <a href="{{ URL::to('assign-guard-wise-member') }}"
                                    class="nav-link ">
                                    <i class="fas fa-users"></i>
                                    <span class="title">@lang('english.ASSIGN')
                                        {{ trans('english.GUARD_WISE_MEMBER') }}</span>
                                </a>
                            </li>
                        @endif --}}

                        @if (Helper::isPermissionExists('guard-wise-member.index'))
                            <li class="nav-item <?php echo $routeName == 'guard-wise-member' ? 'start active open' : ''; ?>">
                                <a href="{{ URL::to('guard-wise-member') }}" class="nav-link ">
                                    <i class="fas fa-user-tag"></i>
                                    <span
                                        class="title">{{ trans('english.GUARD_WISE_MEMBER') }}</span>
                                </a>
                            </li>
                        @endif

                        {{-- @if ($hasAttendancePermission)
                            <li class="nav-item <?php echo in_array($routeName, ['device-binding', 'member']) ? 'start active open' : ''; ?>">
                                <a href="javascript:;" class="nav-link nav-toggle">
                                    <i class="fas fa-user-clock"></i>
                                    <span class="title">@lang('english.ATTENDANCE_MANAGEMENT')</span>

                                    <span class="arrow open"></span>
                                </a>
                                <ul class="sub-menu" style="margin-top:5px;">

                                </ul>
                            </li>
                        @endif --}}

                    </ul>
                </li>
            @endif


            {{-- @if (Helper::isPermissionExists('mass-upload-member.index'))
                <li class="nav-item <?php echo $routeName == 'mass-upload-member' ? 'start active open' : ''; ?>">
                    <a href="{{ URL::to('mass-upload-member') }}" class="nav-link ">
                        <i class="fas fa-user-plus"></i>
                        <span class="title">@lang('english.MEMBER_MASS_UPLOAD')</span>
                    </a>
                </li>
            @endif --}}


            @php
                $menuPermissions = ['menu.index', 'contentCategory.index', 'content.index'];

                $otherPermissions = [
                    'scrollmessage.index',
                    'slider.index',
                    'welcomeInfo.index',
                    'contact-info.index',
                    'important-links.index',
                    'otpLimit.index',
                ];

                $websiteAllPermissions = array_merge($menuPermissions, $otherPermissions);

                $hasWebsiteAllPermission = false;
                foreach ($websiteAllPermissions as $permission) {
                    if (Helper::isPermissionExists($permission)) {
                        $hasWebsiteAllPermission = true;
                        break;
                    }
                }
            @endphp


            @if ($hasWebsiteAllPermission)
                <li class="nav-item <?php echo in_array($routeName, ['scrollmessage', 'contentCategory', 'content', 'slider', 'menu', 'contact-info', 'welcomeInfo', 'important-links', 'otpLimit']) ? 'start active open' : ''; ?>">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fas fa-globe"></i>
                        <span class="title">@lang('english.WEBSITE')</span>

                        <span class="arrow open"></span>
                    </a>
                    <ul class="sub-menu">

                        @php
                            $hasMenuPermission = false;
                            foreach ($menuPermissions as $permission) {
                                if (Helper::isPermissionExists($permission)) {
                                    $hasMenuPermission = true;
                                    break;
                                }
                            }
                        @endphp

                        @if ($hasMenuPermission)
                            <li class="nav-item <?php echo in_array($routeName, ['menu', 'contentCategory', 'content']) ? 'start active open' : ''; ?>">
                                <a href="javascript:;" class="nav-link nav-toggle">
                                    <i class="fas fa-list"></i>
                                    <span class="title">@lang('english.MENU_MGT')</span>

                                    <span class="arrow open"></span>
                                </a>
                                <ul class="sub-menu" style="margin-top:5px;">
                                    @if (Helper::isPermissionExists('menu.index'))
                                        <li class="nav-item <?php echo $routeName == 'menu' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('menu') }}" class="nav-link">
                                                <i class="fas fa-bars"></i>
                                                <span class="title">@lang('english.MAIN_MENU')</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('contentCategory.index'))
                                        <li class="nav-item <?php echo $routeName == 'contentCategory' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('contentCategory') }}"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span class="title">@lang('english.CONTENT_CATEGORY')</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('content.index'))
                                        <li class="nav-item <?php echo $routeName == 'content' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('content') }}" class="nav-link ">
                                                <i class="fas fa-clipboard"></i>
                                                <span class="title">@lang('english.CONTENT')</span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif

                        @if (Helper::isPermissionExists('scrollmessage.index'))
                            <li class="nav-item <?php echo $routeName == 'scrollmessage' ? 'start active open' : ''; ?>">
                                <a href="{{ URL::to('scrollmessage') }}" class="nav-link ">
                                    <i class="far fa-comment-dots"></i>
                                    <span class="title">@lang('english.SCROLL_MESSAGE')</span>
                                </a>
                            </li>
                        @endif


                        @if (Helper::isPermissionExists('slider.index'))
                            <li class="nav-item <?php echo $routeName == 'slider' ? 'start active open' : ''; ?>">
                                <a href="{{ URL::to('slider') }}" class="nav-link ">
                                    <i class="far fa-images"></i>
                                    <span class="title">@lang('english.SLIDER')</span>
                                </a>
                            </li>
                        @endif

                        @if (Helper::isPermissionExists('welcomeInfo.index'))
                            <li class="nav-item <?php echo $routeName == 'welcomeInfo' ? 'start active open' : ''; ?>">
                                <a href="{{ URL::to('welcomeInfo') }}" class="nav-link ">
                                    <i class="far fa-envelope-open"></i>
                                    <span class="title">@lang('english.WELCOME_INFO')</span>
                                </a>
                            </li>
                        @endif

                        @if (Helper::isPermissionExists('contact-info.index'))
                            <li class="nav-item <?php echo $routeName == 'contact-info' ? 'start active open' : ''; ?>">
                                <a href="{{ URL::to('contact-info') }}" class="nav-link ">
                                    <i class="fas fa-phone-volume"></i>
                                    <span class="title">@lang('english.CONTACT')</span>
                                </a>
                            </li>
                        @endif

                        @if (Helper::isPermissionExists('important-links.index'))
                            <li class="nav-item <?php echo $routeName == 'important-links' ? 'start active open' : ''; ?>">
                                <a href="{{ URL::to('important-links') }}" class="nav-link ">
                                    <i class="fa fa-link"></i>
                                    <span class="title">@lang('english.IMPORTANT_LINKS')</span>
                                </a>
                            </li>
                        @endif

                        @if (Helper::isPermissionExists('otpLimit.index'))
                            <li class="nav-item <?php echo $routeName == 'otpLimit' ? 'start active open' : ''; ?>">
                                <a href="{{ URL::to('otpLimit') }}" class="nav-link ">
                                    <i class="fas fa-clock"></i>
                                    <span class="title">@lang('english.OTP_LIMIT_SETUP')</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            @php
                $logReportPermissions = ['log-report.index', 'login-logout-report.index'];
                $trafficAnalysisReportPermissions = [
                    'page-wise-traffic-report.index',
                    'traffic-dashboard.index',
                    'date-wise-traffic-report.index',
                ];

                $reportAllPermissions = array_merge(
                    $logReportPermissions,
                    $trafficAnalysisReportPermissions,
                );

                $hasReportAllPermission = false;
                foreach ($reportAllPermissions as $permission) {
                    if (Helper::isPermissionExists($permission)) {
                        $hasReportAllPermission = true;
                        break;
                    }
                }
            @endphp


            @if ($hasReportAllPermission)
                <li class="nav-item <?php echo in_array($routeName, ['log-report', 'login-logout-report', 'traffic-dashboard', 'page-wise-traffic-report', 'date-wise-traffic-report']) ? 'start active open' : ''; ?>">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fa fa-folder"></i>
                        <span class="title">{{ trans('english.REPORT') }}</span>
                        <span class="arrow open"></span>
                    </a>

                    <ul class="sub-menu">

                        @php
                            $hasLogReportPermission = false;
                            foreach ($logReportPermissions as $permission) {
                                if (Helper::isPermissionExists($permission)) {
                                    $hasLogReportPermission = true;
                                    break;
                                }
                            }
                        @endphp

                        @if ($hasLogReportPermission)
                            <li class="nav-item <?php echo in_array($routeName, ['log-report', 'login-logout-report']) ? 'start active open' : ''; ?>">
                                <a href="javascript:;" class="nav-link nav-toggle">
                                    <i class="fa fa-file"></i>
                                    <span class="title">@lang('english.LOG_REPORT')</span>
                                    <span class="arrow open"></span>
                                </a>
                                <ul class="sub-menu" style="margin-top:5px;">

                                    @if (Helper::isPermissionExists('login-logout-report.index'))
                                        <li class="nav-item <?php echo $routeName == 'login-logout-report' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('login-logout-report') }}"
                                                class="nav-link ">
                                                <i class="fas fa-sign-in-alt"></i>
                                                <span class="title">@lang('english.LOGIN_LOGOUT')</span>
                                            </a>
                                        </li>
                                    @endif

                                    @if (Helper::isPermissionExists('log-report.index'))
                                        @if (!empty(Helper::logTypeList()))
                                            @foreach (Helper::logTypeList() as $typeId => $type)
                                                <li
                                                    class="nav-item {{ $routeName == 'log-report' && Request::segment(2) == $typeId ? 'start active open' : '' }}">
                                                    <a href="{{ URL::to('log-report') . '/' . $typeId }}"
                                                        class="nav-link ">
                                                        <i class="fas fa-layer-group"></i>
                                                        <span
                                                            class="title">{{ $type ?? '' }}</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        @endif
                                    @endif

                                </ul>
                            </li>
                        @endif


                        @php
                            $hasTrafficAnalysisReportPermission = false;
                            foreach ($trafficAnalysisReportPermissions as $permission) {
                                if (Helper::isPermissionExists($permission)) {
                                    $hasTrafficAnalysisReportPermission = true;
                                    break;
                                }
                            }
                        @endphp

                        @if ($hasTrafficAnalysisReportPermission)
                            <li class="nav-item <?php echo in_array($routeName, ['traffic-dashboard', 'page-wise-traffic-report', 'date-wise-traffic-report']) ? 'start active open' : ''; ?>">

                                <a href="javascript:;" class="nav-link nav-toggle">
                                    <i class="fa fa-signal"></i>
                                    <span class="title">@lang('english.TRAFFIC_ANALYSIS')</span>
                                    <span class="arrow open"></span>
                                </a>
                                <ul class="sub-menu">
                                    @if (Helper::isPermissionExists('traffic-dashboard.index'))
                                        <li <?php $current = in_array($routeName, ['traffic-dashboard']) ? 'start active open' : ''; ?>
                                            class="nav-item  {{ $current }}">
                                            <a href="{{ url('/traffic-dashboard') }}"
                                                class="nav-link ">
                                                <i class="fas fa-chart-pie"></i>
                                                <span class="title">@lang('english.TRAFFIC_DASHBOARD')</span>
                                            </a>
                                        </li>
                                    @endif

                                    @if (Helper::isPermissionExists('page-wise-traffic-report.index'))
                                        <li
                                            <?php $current = in_array($routeName, ['page-wise-traffic-report']) ? 'start active open' : ''; ?>class="nav-item {{ $current }} nav-item  ">
                                            <a href="{{ url('/page-wise-traffic-report') }}"
                                                class="nav-link ">
                                                <i class="fa fa-file"></i>
                                                <span class="title"> @lang('english.PAGE_WISE_TRAFFIC')</span>
                                            </a>
                                        </li>
                                    @endif

                                    @if (Helper::isPermissionExists('date-wise-traffic-report.index'))
                                        <li
                                            <?php $current = in_array($routeName, ['date-wise-traffic-report']) ? 'start active open' : ''; ?>class="nav-item {{ $current }} nav-item  ">
                                            <a href="{{ url('/date-wise-traffic-report') }}"
                                                class="nav-link ">
                                                <i class="fa fa-calendar"></i>
                                                <span class="title"> @lang('english.DATE_WISE_TRAFFIC')</span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif
        </ul>




        <!-- END SIDEBAR MENU -->
    </div>

    <!-- END SIDEBAR -->
</div>
