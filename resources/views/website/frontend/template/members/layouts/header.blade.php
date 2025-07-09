<div class="page-header navbar navbar-fixed-top">

    @php
        $othersInfo = App\Http\Controllers\FrontendAutoLoaderController::getOthersInfo();
        $device = $othersInfo['device'];
        $userAgent = $othersInfo['userAgent'];
    @endphp

    <!-- BEGIN HEADER INNER -->
    <div class="page-header-inner ">
        <!-- BEGIN LOGO -->
        <div class="page-logo">
            <a class="mt-3" href="{{ URL::to('/') }}">

                {!! Helper::load_svg('img/svg/admin-logo-with-title.svg') !!}

                <div class="menu-toggler sidebar-toggler">
                    <span></span>
                </div>
        </div>
        <!-- END LOGO -->
        <!-- BEGIN RESPONSIVE MENU TOGGLER -->
        <a href="javascript:;" class="menu-toggler responsive-toggler" data-toggle="collapse"
            data-target=".navbar-collapse">
            <span></span>
        </a>
        <!-- END RESPONSIVE MENU TOGGLER -->
        <!-- BEGIN PROGRAM SWITCH -->



        <!-- END PROGRAM SWITCH -->
        <!-- BEGIN TOP NAVIGATION MENU -->
        <div class="top-menu">
            <ul class="nav navbar-nav pull-right">

                <?php
                $totalNotification = 0;

                ?>

                <li id="backBtnBlock">

                </li>
                <li id="reloadBlock">

                </li>


                <li class="dropdown dropdown-extended dropdown-inbox msg-nav" id="header_inbox_bar">
                    <a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown"
                        data-close-others="true">
                        <i class="fas fa-bell"></i>
                        @if ($totalNotification != 0)
                            <span class="badge badge-default">{!! $totalNotification !!}</span>
                        @endif
                    </a>
                    <ul class="dropdown-menu">
                        <li class="external">
                            <h3>@lang('english.YOU_HAVE')
                                @if ($totalNotification != 0)
                                    <span class="bold">{!! $totalNotification !!}</span> @lang('english.NOTIFICATION')
                                @else
                                    <span class="bold"></span> @lang('english.NO_NOTIFICATION')
                                @endif
                            </h3>
                        </li>

                    </ul>
                </li>

                <li class="show-hide-side-menu">
                    <a data-container="body" class="btn-show-hide-link show-tooltip" data-toggle="tooltip"
                        data-original-title="Collapse / Expand Main Menu" data-toggle="tooltip" data-placement="bottom">
                        <i class="btn">
                            <span id="fullMenu" data-fullMenu="1"><i class="fa fa-bars"
                                    style="font-size: 20px;"></i></span>
                        </i>
                    </a>
                </li>

                <li class="dropdown dropdown-user">
                    <a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown"
                        data-close-others="true">
                        @if (isset(Auth::guard('members')->user()->photo))
                            <img class="img-circle" width="40" height="40"
                                src="{{ asset(Auth::guard('members')->user()->photo) }}">
                        @else
                            <img class="img-circle" width="40" height="40"
                                src="{{ URL::to('/') }}/public/img/unknown.png">
                        @endif
                        <span class="username username-hide-on-mobile">
                            {{ Auth::guard('members')->user()->name_en . ' (' . Auth::guard('members')->user()->memberGroup->name . ')' }}</span>
                        <i class="fa fa-angle-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-default">
                        {{-- @if (Helper::isMemberGroupPermissionExists('user_self_profile.view'))
                            <li>
                                <a href="{{ URL::to('users/userSelfProfile') }}">
                                    <i class="fas fa-user"></i> @lang('english.MY')
                                    @lang('english.PROFILE')</a>
                            </li>
                        @endif --}}

                        {{-- @if (Helper::isMemberGroupPermissionExists('user_self_profile.edit'))
                            <li>
                                <a href="{{ URL::to('users/profile/') }}">
                                    <i class="fas fa-user-cog"></i> @lang('english.UPDATE')
                                    @lang('english.PROFILE')</a>
                            </li>
                        @endif


                        @if (Helper::isMemberGroupPermissionExists('change_password_self.view'))
                            <li>
                                <a href="{{ URL::to('users/cpself/') }}">
                                    <i class="fa fa-lock"></i>
                                    {{ trans('english.CHANGE_PASSWORD') }} </a>
                            </li>
                        @endif --}}

                        @if (Helper::isMemberGroupPermissionExists('members.logoutSelf'))
                            <li class="">
                                <a href="{{ route('members.logoutSelf') }}">
                                    <i class="fa fa-power-off"></i> @lang('english.LOGOUT_FROM_CA_SYSTEM')
                                </a>
                            </li>
                        @endif
                        @if (Helper::isMemberGroupPermissionExists('members.logout'))
                            <li class="">
                                <a href="{{ route('members.logout', ['logout_mode' => 'all-project']) }}">
                                    <i class="fa fa-power-off"></i> @lang('english.LOGOUT_FROM_ALL_ASSIGNED_PROJECTS')
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('members.logout', ['logout_mode' => 'all-project-all-device']) }}">
                                    <i class="fa fa-power-off"></i> @lang('english.LOGOUT_FROM_ALL_ASSIGNED_PROJECTS_ALL_DEVICE')
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
                <!-- END USER LOGIN DROPDOWN -->
                <!-- BEGIN QUICK SIDEBAR TOGGLER -->
                <!-- DOC: Apply "dropdown-dark" class after below "dropdown-extended" to change the dropdown styte -->
                @if (Helper::isMemberGroupPermissionExists('members.logoutSelf'))
                    <li>
                        <a href="{{ route('members.logoutSelf') }}" title="@lang('english.LOGOUT')"
                            data-original-title="@lang('english.LOGOUT')" title=""
                            data-original-title="@lang('english.LOGOUT_')" data-toggle="tooltip" data-placement="bottom"
                            class="show-tooltip admin-logout-btn tooltips">
                            <i class="fa fa-power-off"></i>
                        </a>
                    </li>
                @endif
                <!-- END QUICK SIDEBAR TOGGLER -->
            </ul>
        </div>
        <!-- END TOP NAVIGATION MENU -->
    </div>
    <!-- END HEADER INNER -->
</div>
<!-- END HEADER -->
<!-- BEGIN HEADER & CONTENT DIVIDER -->
<div class="clearfix second-header-top"> </div>
<!-- END HEADER & CONTENT DIVIDER -->

<script type="text/javascript">
    var options = {
        closeButton: true,
        debug: false,
        positionClass: "toast-top-right",
        onclick: null
    };
    $(function() {

        //for check mobile app
        var device = {!! json_encode($device) !!};
        var userAgent = {!! json_encode($userAgent) !!};

        if (device == 'Mobile App' || device == 'Mobile device') {

            $('<style>')
                .prop('type', 'text/css')
                .html(`
        .page-header-inner {
            margin-top: 29px;
        }
        .page-header.navbar {
            min-height: 84px !important;
        }
    `)
                .appendTo('head');


            $('#reloadBlock').html(
                '<button id="reloadBtn" class="" title="Reload"><i class="fa fa-sync"></i></button>');

            $('#reloadBtn').on('click', function() {
                location.reload(); // Reloads the page
            });

            $('#backBtnBlock').html(
                '<button id="backBtn" class="" title="Back"><i class="fa fa-arrow-circle-left"></i></button>'
            );

            $('#backBtn').on('click', function() {
                window.history.back(); // Go back to the previous page
            });

        }

        $(document).on("click", "#fullMenu", function() {
            var fullMenu = $("#fullMenu").attr("data-fullMenu");

            if (fullMenu == '1') {
                localStorage.setItem('fullMenu', fullMenu);
                $("#fullMenu").attr("data-fullMenu", "2");
                $("#addFullMenuClass").addClass("page-sidebar-closed");
                $("#addsidebarFullMenu").addClass("page-sidebar-menu-closed");
                // $("#fullMenu").text("{{ __('english.SCREEN_WITH_FULL_MENU') }}");
                $('.btn-show-hide-link').attr('data-original-title',
                        "{{ __('english.SCREEN_WITH_FULL_MENU') }}")
                    // .tooltip('dispose') // Remove old tooltip instance
                    .tooltip(); // Re-initialize tooltip with the new title

            } else {
                localStorage.removeItem('fullMenu');
                $("#fullMenu").attr("data-fullMenu", "1");
                $("#addFullMenuClass").removeClass("page-sidebar-closed");
                $("#addsidebarFullMenu").removeClass("page-sidebar-menu-closed");
                $('.btn-show-hide-link').attr('data-original-title',
                        "{{ __('english.FULL_SCREEN') }}")
                    // .tooltip('dispose') // Remove old tooltip instance
                    .tooltip(); // Re-initialize tooltip with the new title
                // $("#fullMenu").text("{{ __('english.FULL_SCREEN') }}");
            }
        });
        if (localStorage.getItem('fullMenu') == '1') {
            $("#fullMenu").attr("data-fullMenu", "2");
            $("#addFullMenuClass").addClass("page-sidebar-closed");
            $("#addsidebarFullMenu").addClass("page-sidebar-menu-closed");
            $('.btn-show-hide-link').attr('data-original-title',
                    "{{ __('english.SCREEN_WITH_FULL_MENU') }}")
                // .tooltip('dispose') // Remove old tooltip instance
                .tooltip(); // Re-initialize tooltip with the new title
            // $("#fullMenu").text("{{ __('english.SCREEN_WITH_FULL_MENU') }}");
        } else {
            $("#fullMenu").attr("data-fullMenu", "1");
            $("#addFullMenuClass").removeClass("page-sidebar-closed");
            $("#addsidebarFullMenu").removeClass("page-sidebar-menu-closed");
            $('.btn-show-hide-link').attr('data-original-title',
                    "{{ __('english.FULL_SCREEN') }}")
                // .tooltip('dispose') // Remove old tooltip instance
                .tooltip(); // Re-initialize tooltip with the new title
            // $("#fullMenu").text("{{ __('english.FULL_SCREEN') }}");
        }
        $('.tooltips').tooltip({
            container: 'body' // Forces tooltip to be inside <body>, avoiding clipping
        });
    });
</script>
