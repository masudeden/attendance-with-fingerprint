@include('website.layouts.header')

@include('website.frontend.template.home_banner')


@if (!empty($welcomeInfo->title) || !empty($welcomeInfo->title))
    <div id="about">
        <span class="about-top-left">
            <img class="" src="{{ asset('public/img/other_page/about_top_left.png') }}" alt="" />
        </span>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="text-center mb-5">
                        <h1 class="font-weight-bold welcome-heading fadeInRight">
                            {{ $welcomeInfo->title ?? '' }}</h1>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <p class="mb-0 text-center fadeInLeft">
                        {!! html_entity_decode($welcomeInfo->content ?? '') !!}
                    </p>
                </div>
            </div>
        </div>
        <span class="about-bottom-right">
            <img class="" src="{{ asset('public/img/other_page/about_bottom_right.png') }}" alt="" />
        </span>
    </div>
@endif

<script src="{{ asset('public/js/website/waypoint.js') }}" type="text/javascript"></script>

@section('page-script')
    <script type="text/javascript">
        $(document).ready(function() {

            $('.number-counter').each(function() {
                $(this).prop('Counter', 0).animate({
                    Counter: $(this).text()
                }, {
                    duration: 4000,
                    easing: 'swing',
                    step: function(now) {
                        $(this).text(Math.ceil(now));
                    }
                });
            });
            $('.slide-opacity').click(function() {
                ($(this).removeClass('slide-opacity'));
            });


        });
    </script>
@endsection
@include('website.layouts.footer')
