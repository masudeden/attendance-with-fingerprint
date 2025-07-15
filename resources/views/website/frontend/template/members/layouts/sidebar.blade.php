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

            <li class="nav-item <?php echo in_array($routeName, ['members-dashboard']) ? 'start active open' : ''; ?>">
                <a href="{{ URL::to('members-dashboard') }}" class="nav-link nav-toggle">
                    <i class="fas fa-chart-pie"></i>
                    <span class="title">{{ trans('english.DASHBOARD') }}</span>

                </a>
            </li>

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
