<footer class="footer footer-custom">
    @php
        $menuArr = App\Http\Controllers\FrontendAutoLoaderController::getMenu();
        $othersInfo = App\Http\Controllers\FrontendAutoLoaderController::getOthersInfo();
        $contactInfo = $othersInfo['contactInfo'];
        $importantLinks = $othersInfo['importantLinks'];
    @endphp

    <div class="footer-first">
        <div class="container">
            <div class="row">
                <div class="col-md-4 footer-contact-div">
                    <h4>@lang('bangla.CONTACT_US')</h4>
                    <ul class="contact-list">
                        <li>
                            <span class="contact-icon">
                                {!! Helper::load_svg('img/svg/email.svg') !!}
                            </span>
                            <a href="mailto:{{ $contactInfo->email ?? '' }}">{{ $contactInfo->email ?? '' }}</a>
                        </li>
                        <li>
                            <span class="contact-icon">
                                {!! Helper::load_svg('img/svg/web.svg') !!}
                            </span>
                            <a href="{{ $contactInfo->website ?? '#' }}">{{ $contactInfo->website ?? '' }}</a>
                        </li>
                        <li>
                            @if (!empty($contactInfo->phone))
                                @foreach (explode(',', $contactInfo->phone) as $phone)
                                    <span class="contact-icon">
                                        {!! Helper::load_svg('img/svg/whatsapp.svg') !!}
                                    </span>
                                    <a href="tel:{{ $phone }}">{{ $phone }}</a>
                                @endforeach
                            @endif
                        </li>


                    </ul>

                </div>

                <div class="col-md-4 footer-contact-div">
                    <h4>@lang('bangla.ADDRESS')</h4>
                    <ul class="contact-list">
                        <li>
                            <span class="contact-icon">
                                {!! Helper::load_svg('img/svg/address.svg') !!}
                            </span>
                            <a class="address">{{ $contactInfo->address ?? '' }}</a>
                        </li>

                    </ul>

                </div>

                @if (!empty($importantLinks))
                    <div class="col-md-4 footer-contact-div">
                        <h4>@lang('bangla.IMPORTANT_LINKS')</h4>
                        <ul class="contact-list">
                            @foreach ($importantLinks as $data)
                                <li>
                                    <span class="contact-icon">
                                        {!! Helper::load_svg('img/svg/link.svg') !!}
                                    </span>
                                    <a class="links" target="_blank" href="{{ $data->url }}">{{ $data->title }}</a>
                                </li>
                            @endforeach

                        </ul>

                    </div>
                @endif
            </div>
        </div>
    </div>


    <div class="footer-last">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    @lang('bangla.COPYRIGHT') &copy; {!! Helper::convertEnglishToBangla(date('Y')) !!}&nbsp;
                    <span class="bold">
                        <a class="bold" target="_blank"
                            href="{{ !empty($contactInfo->website) ? $contactInfo->website : '#' }}">
                            @lang('bangla.PROJECT_SHORT_TITLE')
                        </a>
                    </span>
                    &nbsp; | &nbsp;
                    @lang('bangla.POWERED_BY')
                    <a class="bold" target="_blank" href="http://www.swapnoloke.com">@lang('english.SWAPNOLOKE')</a>
                </div>
            </div>
        </div>
    </div>

</footer><!-- End .footer -->


</div><!-- End .page-wrapper -->

<nav id="menu">

    <ul>
        <?php
        $parentItem = 'parent-item ';
        foreach ($menuArr as $menu):
            if ($menu['menu_bar'] == '1') {
                $liClass = 'level1';
            }
            $aClass = '';
            $caret = '';
            $menuIcon = '';
            if (array_key_exists('child', $menu)) {
                if (sizeof($menu['child']) > 0) {
                    //print_r($menu['child']);
                    //$liClass = 'dropdown';
                    //$aClass = 'dropdown-toggle';
                    //$caret = '<b class="caret"></b>';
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

            $activeClass = Request::url() == $menu['target_url'] ? 'active' : '';
            $displayNone = Auth::guard('members')->check() && $menu['route'] == 'apply' ? 'display-none' : '';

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
                $selected = '';
                if (Str::contains(request()->fullUrl(), $menu['target_url'])) {
                    $selected = 'Selected';
                }
                echo '<li class=' . $selected . $displayNone . '><a href=' . $menu['target_url'] . '>' . $menuIcon . $menu['title'] . ' ' . $caret . '</a>';
            }
            if (array_key_exists('child', $menu)):
                if (!empty($menu['child'])) {
                    echo '<ul>';
                    foreach ($menu['child'] as $child_menu):
                        if (!empty($child_menu['icon_image'])) {
                            $subMenuIcon =
                                "<img class='sub-menu-icon grayscale'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                src='" .
                                asset('public/uploads/menu/iconImage/' . $child_menu['icon_image']) .
                                "'
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                alt='" .
                                $child_menu['title'] .
                                "'>";
                        }

                        $activeClass = Request::url() == $child_menu['target_url'] ? 'class="active-child" data-parent-id="' . $child_menu['parent_id'] . '"' : '';
                        if ($child_menu['open_new_tab'] == 1) {
                            $selected = '';
                            if (Str::contains(request()->fullUrl(), $child_menu['target_url'])) {
                                $selected = 'Selected';
                            }
                            echo "<li class=$selected><a href='{$child_menu['target_url']}' {$activeClass} target='_blank'>{$subMenuIcon} {$child_menu['title']}</a>";
                        } else {
                            $selected = '';
                            if (Str::contains(request()->fullUrl(), $child_menu['target_url'])) {
                                $selected = 'Selected';
                            }
                            echo "<li class=$selected><a href='{$child_menu['target_url']}' {$activeClass}>{$subMenuIcon} {$child_menu['title']}</a>";
                        }
                        if (array_key_exists('child', $child_menu)):
                            if (!empty($child_menu['child'])) {
                                echo '<ul>';
                                foreach ($child_menu['child'] as $child2_menu):
                                    $selected = '';
                                    if (Str::contains(request()->fullUrl(), $child2_menu['target_url'])) {
                                        $selected = 'Selected';
                                    }
                                    echo "<li class=$selected><a href='{$child2_menu['target_url']}'>{$child2_menu['title']}</a>";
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
        ?>
    </ul>
</nav>


<button id="scroll-top" title="Back to Top"><i class="fa fa-arrow-up"></i></button>



<!-- Plugins JS File -->

<script src="{{ asset('public/frontend/assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/jquery.hoverIntent.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/superfish.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/bootstrap-input-spinner.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/jquery.plugin.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/js/jquery.countdown.min.js') }}"></script>

<!-- Main JS File -->
<!--------Album----------->
<script src="{{ asset('public/css/gallery/js/album.js.download.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/js/owl.carousel.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/picturefill.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/lightgallery.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/lg-thumbnail.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/lg-video.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/lg-autoplay.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/lg-zoom.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/lg-hash.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/lg-pager.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/gallery/jquery.mousewheel.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/css/gallery/js/nivo-lightbox.js') }}" type="text/javascript"></script>
<!--gallery-->
<script src="{{ asset('public/frontend/assets/js/main.js') }}"></script>
<script src="{{ asset('public/assets/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js') }}"
    type="text/javascript"></script>

{{-- lightgallery --}}
<script src="{{ asset('public/frontend/assets/lightGallery-master/dist/lightgallery.umd.js') }}"></script>
<script src="{{ asset('public/frontend/assets/lightGallery-master/dist/plugins/zoom/lg-zoom.umd.js') }}"></script>
<script src="{{ asset('public/frontend/assets/lightGallery-master/dist/plugins/thumbnail/lg-thumbnail.umd.js') }}">
</script>
<script
    src="{{ asset('public/frontend/assets/lightGallery-master/site/assets/js/vendor/jquery.justifiedGallery.js') }}">
</script>

<script src="{{ asset('public/assets/global/plugins/bootstrap-sweetalert/sweetalert.min.js') }}"
    type="text/javascript"></script>
<!-- Bootstrap Datepicker JS -->
<script src="{{ asset('public/assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"
    type="text/javascript"></script>
{{-- datatables --}}
<script src="{{ asset('public/frontend/assets/DataTables/DataTables-1.13.3/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/frontend/assets/DataTables/DataTables-1.13.3/js/dataTables.bootstrap4.min.js') }}">
</script>

<script src="{{ asset('public/assets/global/plugins/select2/js/select2.full.min.js') }}" type="text/javascript">
</script>

<script src="{{ asset('public/frontend/assets/js/jquery.marquee.min.js') }}"></script>


<script type="text/javascript">
    $(document).ready(function() {
        $('.js-source-states').select2();
        $('.tooltips').tooltip();
        $(".banner").css("background-image",
            "url('{{ URL::to('/') }}/public/img/breadcum_bg.jpg')");
        $(".active-child").closest("li.parent-item").addClass('active');
        // $('.lightgallery').lightGallery();
        var lightgalleries = document.getElementsByClassName('lightgallery');
        for (let gallery of lightgalleries) {

            lightGallery(gallery, {
                plugins: [lgZoom, lgThumbnail],
                speed: 500,
            });
        }


        for (li of $('nav#menu li[data-mm-child]')) {
            $(li).children().eq(0).attr('href', $(li).children().eq(1).attr('href'))
        }

        $('.marquee').marquee({
            //speed in milliseconds of the marquee
            duration: 20000,
            //gap in pixels between the tickers

            //time in milliseconds before the marquee will start animating
            delayBeforeStart: 0,
            //'left' or 'right'
            direction: 'left',
            //true or false - should the marquee be duplicated to show an effect of continues flow
            duplicated: false,
            pauseOnHover: true
        });


        function reveal() {
            var reveals = document.querySelectorAll(".reveal");

            for (var i = 0; i < reveals.length; i++) {
                var windowHeight = window.innerHeight;
                var elementTop = reveals[i].getBoundingClientRect().top;
                var elementVisible = 150;

                if (elementTop < windowHeight - elementVisible) {
                    reveals[i].classList.add("active");
                } else {
                    reveals[i].classList.remove("active");
                }
            }
        }

        window.addEventListener("scroll", reveal);



    });

    function togglePassword(fieldId, button) {
        const input = document.getElementById(fieldId);
        const icon = button.querySelector('i');
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = "password";
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    $(".integer-only").each(function() {
        $(this).keypress(function(e) {
            var code = e.charCode;

            if (((code >= 48) && (code <= 57)) || code == 0) {
                return true;
            } else {
                return false;
            }
        });
    });
</script>
@yield('page-script')
</body>

</html>
