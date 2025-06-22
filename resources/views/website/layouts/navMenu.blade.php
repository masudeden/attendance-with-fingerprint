<nav id="menu" class="mm-menu mm-horizontal mm-offcanvas">
    @if (!empty($globalparameterArr['menuArr']))
        <ul class="mm-list mm-panel mm-opened mm-current" id="mm-0">
            <?php $sl = 0; ?>
            @foreach ($globalparameterArr['menuArr'] as $menu)
                @if ($menu['menu_bar'] == '1')
                    <?php
                    // $activeClass = '';
                    if (!empty($menu['child'])) {
                        $activeClass = in_array(Request::url(), array_column($menu['child'], 'target_url')) ? 'active mm-selected' : '';
                    } else {
                        $activeClass = in_array(Request::url(), [$menu['target_url'], rtrim($menu['target_url'], '/')]) ? 'active mm-selected' : '';
                    }

                    if (!empty(Request::get('non_menu'))) {
                        $activeClass = in_array(Request::get('non_menu'), array_column($menu['child'], 'non_menu_child')) || Request::get('non_menu') == $menu['non_menu_child'] ? 'active' : '';
                    }
                    ?>
                    <li
                        class="{{ ($sl + 1) % 2 == 0 ? 'even' : 'odd' }} {{ $sl == 0 ? 'first-child' : '' }}  {{ $activeClass }}">
                        @if (!empty($menu['child']))
                            <a class="mm-subopen" href="#mm-{{ $menu['id'] }}"></a>
                        @endif
                        <a class="{{ !empty($menu['child']) ? 'mm-subopen-text' : '' }}"
                            href="{{ !empty($menu['child']) ? '#mm-' . $menu['id'] : $menu['target_url'] }}">
                            {{ $menu['title'] }}
                        </a>
                    </li>
                    <?php $sl++; ?>
                @endif
            @endforeach

            

        </ul>


        <?php $sl = 0; ?>
        @foreach ($globalparameterArr['menuArr'] as $menu)
            @if ($menu['menu_bar'] == '1')
                <ul id="mm-{{ $menu['id'] }}" class="mm-list mm-panel {{ $sl == 0 ? 'mm-highest' : 'mm-hidden' }}">
                    <li class="mm-subtitle odd first-child">
                        <a class="mm-subclose" href="#mm-0">{{ $menu['title'] }}</a>
                    </li>
                    @if (!empty($menu['child']))
                        <?php
                        $ssl = 1;
                        ?>
                        @foreach ($menu['child'] as $subMenu)
                            <?php
                            $activeLiClild = in_array(Request::url(), [$subMenu['target_url'], rtrim($subMenu['target_url'], '/')]) ? 'active-ch' : '';
                            $activeClass = Request::url() == $subMenu['target_url'] ? 'class="active-child" data-parent-id="' . $subMenu['parent_id'] . '"' : '';
                            ?>


                            <li
                                class="{{ ($ssl + 1) % 2 == 0 ? 'even' : 'odd' }} {{ $ssl == sizeof($menu['child']) - 1 ? 'last-child' : '' }}   {{ $activeLiClild }}">

                                {{-- <a href="{{ $subMenu['target_url'] }}">
                                    {{ $subMenu['title'] }}
                                </a> --}}

                                @if (!empty($subMenu['child']))
                                    <a class="mm-subopen" href="#mm-{{ $subMenu['id'] }}"></a>
                                @endif
                                <a class="{{ !empty($subMenu['child']) ? 'mm-subopen-text' : '' }}"
                                    href="{{ !empty($subMenu['child']) ? '#mm-' . $subMenu['id'] : $subMenu['target_url'] }}">
                                    {{ $subMenu['title'] }}
                                </a>


                                <ul>
                                    <?php $ssl++; ?>


                                    <li>
                                        @if (array_key_exists('child', $subMenu))
                                            @if (!empty($subMenu['child']))
                                                <ul class='sub-sub-menu'>
                                                    @foreach ($subMenu['child'] as $child2_menu)
                                                        {{-- <li><a
                                                    href='{{ $child2_menu['target_url'] }}'>{{ $child2_menu['title'] }}</a>
                                            </li> --}}
                                                        <?php
                                                        $ssl = 1;
                                                        ?>

                                                        <?php
                                                        $activeLiClild = in_array(Request::url(), [$child2_menu['target_url'], rtrim($child2_menu['target_url'], '/')]) ? 'active-ch' : '';
                                                        $activeClass = Request::url() == $child2_menu['target_url'] ? 'class="active-child" data-parent-id="' . $child2_menu['parent_id'] . '"' : '';
                                                        ?>
                                                        <li
                                                            class="{{ ($ssl + 1) % 2 == 0 ? 'even' : 'odd' }} {{ $ssl == sizeof($subMenu['child']) - 1 ? 'last-child' : '' }}   {{ $activeLiClild }}">

                                                            {{-- <a href="{{ $subMenu['target_url'] }}">
                                    {{ $subMenu['title'] }}
                                </a> --}}



                                                            @if (!empty($child2_menu['child']))
                                                                <a class="mm-subopen-child2"
                                                                    href="#mm-{{ $child2_menu['id'] }}"></a>
                                                            @endif
                                                            <a class="{{ !empty($child2_menu['child']) ? 'mm-subopen-text' : '' }}"
                                                                href="{{ !empty($child2_menu['child']) ? '#mm-' . $child2_menu['id'] : $child2_menu['target_url'] }}">
                                                                {{ $child2_menu['title'] }}
                                                            </a>


                                                        </li>
                                                    @endforeach

                                                </ul>
                                            @endif
                                        @endif
                                </ul>



                            </li>
                        @endforeach


                    @endif



                </ul>
                <?php $sl++; ?>
            @endif
        @endforeach
    @endif
</nav>


<script>
    $(function() {
        $(document).on('click', '.mm-subopen, .mm-subopen-text', function() {
            var href = $(this).attr('href');
            $('.mm-list.mm-panel.mm-highest').removeClass('mm-highest').addClass('mm-hidden');

            $(href).removeClass('mm-hidden').addClass('mm-highest').addClass('mm-current').addClass(
                'mm-opened');
        });


        $(document).on('click', '.sub-sub-menu .mm-subopen-child2, .mm-subopen-text', function() {
            var href = $(this).attr('href');
            $('.mm-list.mm-panel.mm-highest').removeClass('mm-highest').addClass('mm-hidden');

            $(href).removeClass('mm-hidden').addClass('mm-highest').addClass('mm-current').addClass(
                'mm-opened');
        });


        $(document).on('click', '.mm-subclose', function() {
            var href = $(this).attr('href');
            $('.mm-list.mm-panel.mm-highest').removeClass('mm-current').removeClass('mm-opened');

            $(href).removeClass('mm-subopened').addClass('mm-current');
        });
    });
</script>
