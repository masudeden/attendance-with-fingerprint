<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <title>@lang('bangla.PROJECT_NAME') | <?php echo basename(Request::url()); ?></title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet"
        href="{{ asset('public/frontend/assets/vendor/line-awesome/line-awesome/line-awesome/css/line-awesome.min.css') }}">
    <link href="{{ asset('public/assets/global/plugins/fontawesome/css/all.min.css') }}" rel="stylesheet"
        type="text/css" />
    <!-- Plugins CSS File -->
    <link rel="stylesheet" href="{{ asset('public/frontend/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/frontend/assets/css/plugins/owl-carousel/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('public/frontend/assets/css/plugins/magnific-popup/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('public/frontend/assets/css/plugins/jquery.countdown.css') }}">
    <link href="{{ asset('public/assets/global/plugins/bootstrap-sweetalert/sweetalert.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('public/assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css') }}"
        rel="stylesheet" type="text/css" />
    <!-- Bootstrap Datepicker CSS -->
    <link href="{{ asset('public/assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css') }}"
        rel="stylesheet" type="text/css" />
    <!-- Main CSS File -->
    <link rel="stylesheet" href="{{ asset('public/frontend/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('public/frontend/assets/css/simple-line-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/frontend/assets/css/custom.css') }}">
    <link href="{{ asset('public/assets/global/css/components.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('public/assets/global/css/plugins.min.css') }}" rel="stylesheet" type="text/css" />



    {{-- lightgallery --}}
    <link rel="stylesheet"
        href="{{ asset('public/frontend/assets/lightGallery-master/dist/css/lightgallery-bundle.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('public/frontend/assets/lightGallery-master/dist/css/justifiedgallery-3.8.1.css') }}">

    {{-- datatables --}}
    <link rel="stylesheet"
        href="{{ asset('public/frontend/assets/DataTables/DataTables-1.13.3/css/dataTables.bootstrap4.min.css') }}">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ URL::to('/') }}/public/img/favicon.ico" />

    <!-- BEGIN select2 LEVEL PLUGINS -->
    <link href="{{ asset('public/assets/global/plugins/select2/css/select2.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('public/assets/global/plugins/select2/css/select2-bootstrap.min.css') }}" rel="stylesheet"
        type="text/css" />

    <script>
        const assetPaths = {
            preloaderPath: "{{ asset('public/assets/global/img/loading-spinner-blue.gif') }}",
        };
    </script>

    <script src="{{ asset('public/assets/global/plugins/jquery.min.js') }}" type="text/javascript"></script>

    <script src="{{ asset('public/assets/global/scripts/app.min.js') }}" type="text/javascript"></script>

    <script src="{{ asset('public/assets/global/plugins/jquery.blockui.min.js') }}" type="text/javascript"></script>

    <script src="{{ asset('public/assets/pages/scripts/components-bootstrap-multiselect.min.js') }}"
        type="text/javascript"></script>

    <link href="{{ asset('public/assets/global/plugins/bootstrap-toastr/toastr.min.css') }}" rel="stylesheet"
        type="text/css" />
    <script src="{{ asset('public/assets/global/plugins/bootstrap-toastr/toastr.min.js') }}" type="text/javascript">
    </script>
    <link href="{{ asset('public/assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css') }}"
        type="text/css" />


    {{-- mmenu --}}
    <link rel="stylesheet" href="{{ asset('public/frontend/assets/css/mmenu_extra.css') }}">
    <link rel="stylesheet" href="{{ asset('public/frontend/assets/css/mmenu.css') }}">
    <script src="{{ asset('public/frontend/assets/js/mmenu.js') }}"></script>


    <script src="{{ asset('public/assets/global/plugins/select2/js/select2.full.min.js') }}" type="text/javascript">
    </script>


    <script>
        document.addEventListener(
            "DOMContentLoaded", () => {

                new Mmenu("#menu", {
                    "offCanvas": {
                        "position": "left"
                    },
                    "theme": "white",
                    navbars: {
                        content: ["prev", "title", "close"]
                    },

                    setSelected: {
                        hover: true
                    }
                });
            }
        );
    </script>

</head>

{{-- <body oncontextmenu="return false;"> --}}

<body>
    <div class="page-wrapper page">
        <ul class="menu mobile-secondary-nav">
            {{-- mobile-version top menu content here --}}
        </ul>

        @php
            $menuArr = App\Http\Controllers\FrontendAutoLoaderController::getMenu();
            $othersInfo = App\Http\Controllers\FrontendAutoLoaderController::getOthersInfo();
            $scrollmessageList = $othersInfo['scrollmessageList'];
        @endphp

        <header class="header header-14">
            <div class="header-bottom sticky-header header-all">
                <div class="top-header">

                    <!--scrollbar start-->
                    @if (!$scrollmessageList->isEmpty())
                        <div class="scroll">
                            <span class="scroll-title">@lang('bangla.UPDATES'): </span>
                            <div class="marquee marquee2">
                                <?php
                                $str = '';
                                ?>
                                @foreach ($scrollmessageList as $message)
                                    <?php $str .= '<span class="envelop_icon">&nbsp;</span> ' . $message->message . '&nbsp; &nbsp; &nbsp; &nbsp; '; ?>
                                @endforeach
                                <?php
                                echo trim($str, ' | ');
                                ?>
                            </div>
                        </div>
                    @endif
                    <!--end scrollbar section -->

                    <div class="container top-bar-part">
                        <div class="row align-items-center">
                            <div class="col-md-6 col-6">
                                <div class="registration-no text-start">

                                </div>
                            </div>

                            <div class="col-md-6 col-6 text-end signin-div">
                                @if (Auth::guard('members')->check())
                                    {{-- @if (Request::segment(1) == 'members-dashboard')
                                        <a href="{{ route('members.dashboard') }}" class="active">@lang('bangla.DASHBOARD')</a>
                                    @elseif(Request::segment(1) == 'members-profile' ||
                                            Request::segment(1) == 'members-profile-edit' ||
                                            Request::segment(1) == 'members-other-info-edit')
                                        <a href="{{ route('members.profile') }}" class="active">@lang('bangla.PROFILE')</a>
                                    @endif --}}
                                @else
                                    <a href="{{ route('members.sign-in') }}"
                                        class="{{ Request::segment(1) == 'sign-in' ? 'active' : '' }}">
                                        <img class="sub-menu-icon"
                                            src="{{ asset('public/img/sign_in_menu_icon_white.png') }}" />
                                        <span class="sign-in-menu">
                                            @lang('bangla.SIGN_IN')
                                        </span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-auto col-lg-3 col-xl-3 col-sm-3 col-xs-10 col-xxl-3">
                            <div class="logo-top">
                                <a href="{{ URL::to('/') }}" class="logo">

                                    {!! Helper::load_svg('img/svg/frontend-logo-with-title.svg') !!}

                                </a>
                            </div>
                        </div><!-- End .col-xl-3 col-xxl-2 -->

                        <div class="col col-lg-9 col-xl-9 col-sm-9 col-xs-2 col-xxl-9 all-menu-container">

                            <div class="row primary-header-container mt-5">

                                <div class="main-header-top">
                                    <nav class="navbar navbar-expand-lg navbar-inverse">

                                        <button class="navbar-toggle" type="button">
                                            <a href="#menu">
                                                <span class="icon-bar"></span>
                                                <span class="icon-bar"></span>
                                                <span class="icon-bar"></span>
                                            </a>
                                        </button>

                                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                            <ul class="menu navbar-nav mr-auto">
                                                <?php
                                                $parentItem = 'parent-item ';
                                                if (!empty($menuArr)) {
                                                    foreach ($menuArr as $menu):
                                                        if ($menu['menu_bar'] == '1') {
                                                            $liClass = 'level1';
                                                        }
                                                        $aClass = '';
                                                        $caret = '';
                                                        $menuIcon = '';
                                                        $subMenuIcon =
                                                            "<img class='sub-menu-icon'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                src='" .
                                                            asset('public/img/default_icon.png') .
                                                            "'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                alt=''>";

                                                        $ulTopArrowIcon =
                                                            "<img class='ul-top-arrow'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                src='" .
                                                            asset('public/img/menu_top_indicator.png') .
                                                            "'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                alt=''>";

                                                        if (array_key_exists('child', $menu)) {
                                                            if (sizeof($menu['child']) > 0) {
                                                            }
                                                        }

                                                        if (!empty($menu['icon_image'])) {
                                                            // $menuIcon = '<span class="menu-icon"><i class="' . $menu['icon'] . '"></i></span>';
                                                            $mainMenuIcon =
                                                                "<img class='main-menu-icon grayscale'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                src='" .
                                                                asset('public/uploads/menu/iconImage/' . $menu['icon_image']) .
                                                                "'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                alt='" .
                                                                $menu['title'] .
                                                                "'>";
                                                            $menuIcon = '<span class="menu-icon main-menu">' . $mainMenuIcon . '</span>';
                                                        } else {
                                                            $mainMenuIcon =
                                                                "<img class='main-menu-icon grayscale'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                src='" .
                                                                asset('public/img/default_icon.png') .
                                                                "'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                alt='" .
                                                                $menu['title'] .
                                                                "'>";
                                                            $menuIcon = '<span class="menu-icon main-menu">' . $mainMenuIcon . '</span>';
                                                        }

                                                        $activeClass = Request::segment(1) == $menu['route'] ? 'active' : '';
                                                        $displayNone = Auth::guard('members')->check() && $menu['route'] == 'apply' ? 'display-none' : '';
                                                        // $activeClass = Request::url() == $menu['target_url'] ? 'active' : '';

                                                        if ($menu['route'] == 'sign-in') {
                                                            if (Auth::guard('members')->check()) {
                                                                $menu['title'] = __('bangla.DASHBOARD');
                                                                $menu['target_url'] = 'members-dashboard';

                                                                $mainMenuIcon =
                                                                    "<img class='main-menu-icon grayscale'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                src='" .
                                                                    asset('public/img/dashboard_menu_icon.png') .
                                                                    "'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                alt='" .
                                                                    $menu['title'] .
                                                                    "'>";
                                                                $menuIcon = '<span class="menu-icon main-menu">' . $mainMenuIcon . '</span>';

                                                                if (Request::segment(1) == 'members-dashboard') {
                                                                    $activeClass = 'active';
                                                                    $menu['title'] = __('bangla.DASHBOARD');
                                                                    $menu['target_url'] = 'members-dashboard';
                                                                } elseif (Request::segment(1) == 'members-profile' || Request::segment(1) == 'members-profile-edit' || Request::segment(1) == 'members-other-info-edit') {
                                                                    $activeClass = 'active';
                                                                    $menu['title'] = __('bangla.MY_PROFILE');
                                                                    $menu['target_url'] = 'members-profile';

                                                                    $mainMenuIcon =
                                                                        "<img class='main-menu-icon grayscale'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                src='" .
                                                                        asset('public/uploads/menu/iconImage/' . $menu['icon_image']) .
                                                                        "'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                alt='" .
                                                                        $menu['title'] .
                                                                        "'>";
                                                                    $menuIcon = '<span class="menu-icon main-menu">' . $mainMenuIcon . '</span>';
                                                                }
                                                            }
                                                        }

                                                        if ($menu['menu_bar'] == '1') {
                                                            echo "<li class=\"parent-item " . $activeClass . $displayNone . "\" ><a class='$aClass' id=\"menu-" . $menu['id'] . "\" href=" . $menu['target_url'] . '>' . $menuIcon . $menu['title'] . ' ' . $caret . '</a>';
                                                        }
                                                        if (array_key_exists('child', $menu)):
                                                            if (!empty($menu['child'])) {
                                                                echo "<ul class='sub-menu'>";
                                                                echo "<span class='ul-top-arraw-div'> {$ulTopArrowIcon} </span>";
                                                                foreach ($menu['child'] as $child_menu):
                                                                    if (!empty($child_menu['icon_image'])) {
                                                                        $subMenuIcon =
                                                                            "<img class='sub-menu-icon'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                src='" .
                                                                            asset('public/uploads/menu/iconImage/' . $child_menu['icon_image']) .
                                                                            "'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                alt='" .
                                                                            $child_menu['title'] .
                                                                            "'>";
                                                                    }
                                                                    // $activeClass = Request::url() == $child_menu['target_url'] ? 'class="active-child" data-parent-id="' . $child_menu['parent_id'] . '"' : '';
                                                                    $activeClass = Request::segment(1) == $child_menu['route'] ? 'class="active-child" data-parent-id="' . $child_menu['parent_id'] . '"' : '';

                                                                    if ($child_menu['open_new_tab'] == 1) {
                                                                        echo "<li class='menu-item menu-item-type-custom menu-item-object-custom'>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a href='{$child_menu['target_url']}' {$activeClass} target='_blank'>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            {$subMenuIcon}
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <span class='sub-menu-title'>{$child_menu['title']}</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </a>";
                                                                    } else {
                                                                        echo "<li class='menu-item menu-item-type-custom menu-item-object-custom'>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a href='{$child_menu['target_url']}' {$activeClass}>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            {$subMenuIcon}
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <span class='sub-menu-title'>{$child_menu['title']}</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </a>";
                                                                    }
                                                                    if (array_key_exists('child', $child_menu)):
                                                                        if (!empty($child_menu['child'])) {
                                                                            echo "<ul class='sub-menu'>";
                                                                            foreach ($child_menu['child'] as $child2_menu):
                                                                                echo "<li><a href='{$child2_menu['target_url']}'>{$child2_menu['title']}</a>";
                                                                            endforeach;
                                                                            echo '</ul>';
                                                                        }
                                                                    endif;
                                                                endforeach;
                                                                echo '</ul>';
                                                            }
                                                        endif;
                                                        echo '</li>';
                                                    endforeach;
                                                }
                                                ?>
                                        </div><!-- End .col-xl-9 col-xxl-10 -->
                                    </nav><!-- End .main-nav -->
                                </div>
                            </div>

                        </div><!-- End .col-xl-9 col-xxl-10 -->

                    </div><!-- End .row -->
                </div><!-- End .container-fluid -->
            </div><!-- End .header-bottom -->
        </header><!-- End .header -->
