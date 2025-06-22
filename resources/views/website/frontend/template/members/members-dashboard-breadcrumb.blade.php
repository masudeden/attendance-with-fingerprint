<div class="member-dashboard-brd">
    <?php
    $notificationCount = 1;
    $title = __('bangla.YOU_HAVE') . ' ' . $notificationCount . ' ' . __('bangla.HAVE_FEEDBACK_NOTIFICATION');
    ?>
    {{-- <a href="javascript:;" class="btn btn-sm tooltips notification dropdown-toggle" data-toggle="dropdown"
        data-hover="dropdown" data-close-others="true" title="{{ $title }}" class="btn btn-sm tooltips notification">
        <i class="fa fa-bell"></i>
        <span
            class="badge badge-default {{ $notificationCount == 0 ? 'display-none' : '' }}">{{ $notificationCount }}</span>
    </a>
    <ul class="dropdown-menu">
        <li class="external">
            <div class="notification-popup-div">
                <span class="notification-title"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                    @lang('english.NO_DATA_FOUND')

                </span>
            </div>
        </li>
    </ul> --}}

    <ul class="member-brd-ul menu navbar-nav mr-auto">
        <!-- First Main Menu -->
        <li class="parent-item">
            <a href="#">
                @if (
                    !empty(Auth::guard('members')->user()->photo) &&
                        Storage::disk('public')->exists(Auth::guard('members')->user()->photo))
                    <img class="visitor-image"
                        src="{{ asset('public/storage/' . Auth::guard('members')->user()->photo) }}" alt="">
                @else
                    <img class="visitor-image" src="{{ asset('public/img/unknown.png') }}" alt="">
                @endif
                <p class="member-name">
                    <span>
                        {{ isset(Auth::guard('members')->user()->name) ? Str::limit(Auth::guard('members')->user()->name, 18) : __('bangla.MEMBER') }}
                        &nbsp;
                    </span>
                    <span class="view-profile">
                        <i class="fas fa-angle-down"></i>
                    </span>

                </p>

            </a>
            <ul class="sub-menu">
                <span class='ul-top-arraw-div'>
                    <img class='ul-top-arrow' src="{{ asset('public/img/menu_top_indicator.png') }}" alt=''>
                </span>
                {{-- <li class="menu-item {{ Request::segment(1) == 'members-profile' ? 'active-li' : '' }}">
                    <a href="{{ route('members.profile') }}" class="">
                        <img class='li-icon-profile' src="{{ asset('public/img/sub_menu_bar_view_profile_icon.png') }}"
                            alt=''> &nbsp;
                        <span class="li-text">@lang('bangla.VIEW_PROFILE')</span>
                    </a>
                </li>
                <li class="menu-item {{ Request::segment(1) == 'members-profile-edit' ? 'active-li' : '' }}">
                    <a href="{{ route('members.memberProfileEdit') }}" class="">
                        <img class='li-icon-profile-up'
                            src="{{ asset('public/img/sub_menu_bar_update_profile_icon.png') }}" alt=''> &nbsp;
                        <span class="li-text">@lang('bangla.UPDATE_PROFILE')</span>
                    </a>
                </li>
                <li class="menu-item {{ Request::segment(1) == 'members-other-info-edit' ? 'active-li' : '' }}">
                    <a href="{{ route('members.membersOtherInfoEdit') }}" class="">
                        <img class='li-icon-login-up'
                            src="{{ asset('public/img/sub_menu_bar_update_login_credential_icon.png') }}"
                            alt=''> &nbsp;
                        <span class="li-text">@lang('bangla.UPDATE_LOGIN_CREDENTIALS')</span>
                    </a>
                </li> --}}
                <li class="menu-item logout-li">
                    <a href="{{ route('members.logoutSelf') }}" class="btn btn-sm member-logout-main-drop-down">
                        @lang('bangla.LOGOUT_FROM_CA_SYSTEM') <i class="fa fa-power-off"></i>
                    </a>
                </li>
                <li class="menu-item logout-li">
                    <a href="{{ route('members.logout', ['logout_mode' => 'all-project']) }}"
                        class="btn btn-sm member-logout-main-drop-down">
                        @lang('bangla.LOGOUT_FROM_ALL_ASSIGNED_PROJECTS') <i class="fa fa-power-off"></i>
                    </a>
                </li>
                <li class="menu-item logout-li">
                    <a href="{{ route('members.logout', ['logout_mode' => 'all-project-all-device']) }}"
                        class="btn btn-sm member-logout-main-drop-down">
                        @lang('bangla.LOGOUT_FROM_ALL_ASSIGNED_PROJECTS_ALL_DEVICE') <i class="fa fa-power-off"></i>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Second Main Menu -->
        <li class="parent-item logout-menu">
            <a href="{{ route('members.logoutSelf') }}" class="btn btn-sm member-logout">
                <i class="fa fa-power-off"></i>
            </a>
            <ul class="sub-menu logout-sub">
                <span class='ul-top-arraw-div'>
                    <img class='ul-top-arrow' src="{{ asset('public/img/menu_top_indicator.png') }}" alt=''>
                </span>
                <li class="menu-item">
                    <a href="{{ route('members.logoutSelf') }}" class="">
                        @lang('bangla.LOGOUT_FROM_CA_SYSTEM')
                    </a>
                </li>
            </ul>
        </li>
    </ul>


</div>


<script>
    $(document).ready(function() {

        const $logout = $('#dropdown-menu-logout');

        // Show and hide dropdown on hover
        $('.member-logout, #dropdown-menu-logout').on('mouseenter', function() {
            $logout.show(); // Show the dropdown when hovering over the button or dropdown
        }).on('mouseleave', function() {
            $logout.hide(); // Hide the dropdown when leaving the button or dropdown
        });


        const $dropdownMenu = $('#dropdown-menu');

        // Toggle visibility on click
        $('#toggle-menu, .name-block').on('click', function(event) {
            event.stopPropagation(); // Prevent event from bubbling to document
            $dropdownMenu.toggle(); // Toggle visibility
        });

        // Close the dropdown when clicking outside
        $(document).on('click', function() {
            $dropdownMenu.hide(); // Hide the dropdown
        });
    });
</script>
