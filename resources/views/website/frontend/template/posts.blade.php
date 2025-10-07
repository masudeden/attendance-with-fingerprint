@include('website.layouts.header')
{{-- start banner --}}
<div class="text-center bg-image banner">
    <div class="mask" style="height: 17vh;">
        <div class="d-flex justify-content-center align-items-center h-100">
            <div class="text-white">
                <h1 class="mb-3 text-white"><span class="left-brd">@lang('english.LATEST')</span> <span
                        class="right-brd">@lang('english.NEWS_AND_EVENTS')</span>
                </h1>

                <div class="breadcrumbs">
                    <a class="text-primary" href="{{ URL::to('/') . '/' }}"><i class="fa fa-home"></i>
                        @lang('english.HOME')</a> >> @lang('english.MEDIA') >>
                    @lang('english.LATEST') @lang('english.NEWS_AND_EVENTS')
                </div>
            </div>
        </div>
    </div>
</div>
{{-- end banner --}}

<div class="main-content news-event-div">
    <div class="container">
        <div class="row justify-content-center">

            @if (!$targetArr->isEmpty())
                @foreach ($targetArr as $target)
                    <div class="item  col-md-4">
                        <div class="post-thumbnail image-cover">
                            <a href="{{ URL::to('/news-and-events') . '/' . $target->slug }}"
                                class="post-featured-img image-cover">
                                @if (!empty($target->banner))
                                    <img height="200px" width="100px" class="group list-group-image "
                                        src="{{ asset('public/uploads/website/NewsAndEvents/upload_photo/' . $target->banner) }}"
                                        alt="featured Image" />
                                @else
                                    <img class="group list-group-image" src="{{ asset('public/img/no_image.png') }}"
                                        alt="" />
                                @endif
                            </a>
                            <div class="post-caption">
                                <a href="{{ URL::to('/') . '/news-and-events/' . $target->slug }}"
                                    class="group inner list-group-item-heading">{!! $target->title ?? '' !!}</a>
                            </div>
                            <h3 class="post-date group inner"><i class="fa fa-calendar"></i>
                                {{ Helper::formatDate($target->date_of_publish) }} </h3>

                            <div class="post-content group inner list-group-item-text text-justify">
                                {!! Helper::limitTextChars(html_entity_decode($target->description), 200) !!}
                                <a href="{{ URL::to('/') . '/news-and-events/' . $target->slug }}"
                                    class="read-more-sm">@lang('english.READ_MORE_SM') &nbsp;
                                    <svg id="f-svg-read-more" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 188.85 162.34">
                                        <g>
                                            <polygon class="f-svg-read-more-cls-2"
                                                points="168.72 9.52 69.77 57.29 13.97 9.52 168.72 9.52" />
                                            <polygon class="f-svg-read-more-cls-2"
                                                points="174.88 18.76 74.5 152.83 74.39 67.19 174.88 18.76" />
                                        </g>
                                        <polygon class="f-svg-read-more-cls-1"
                                            points="54.95 95.3 54.95 95.3 54.95 95.31 54.95 95.3" />
                                    </svg>
                                </a>
                            </div>


                        </div>
                    </div>
                @endforeach
            @else
                <div class="no-data-found">@lang('english.NO_DATA_FOUND')</div>
            @endif
            <div class="col-md-12">
                {{ $targetArr->links() }}
            </div>
        </div>

    </div>
</div>

<style>
    .glyphicon {
        margin-right: 5px;
    }

    .post-thumbnail {
        margin-bottom: 20px;
        padding: 0px;
        -webkit-border-radius: 0px;
        -moz-border-radius: 0px;
        border-radius: 0px;
    }

    .item.list-group-item {
        float: none;
        width: calc(100% - 30px);
        background-color: #fff;
        margin: 10px 0 0 15px;
    }


    .item.list-group-item .list-group-image {
        margin-right: 10px;
    }

    .item.list-group-item .post-thumbnail {
        margin-bottom: 0px;
    }

    .item.list-group-item .post-caption,
    .item.list-group-item h3.post-date,
    .item.list-group-item .post-content {
        padding: 9px 9px 0px 15px;
    }

    .item.list-group-item:nth-of-type(odd) {
        background: #eeeeee;
    }

    .item.list-group-item:before,
    .item.list-group-item:after {
        display: table;
        content: " ";
    }

    .item.list-group-item img {
        float: left;
    }

    .item.list-group-item:after {
        clear: both;
    }

    .list-group-item-text {
        margin: 0 0 11px;
    }

    .post-thumbnail {
        /*        margin: 1em 0;*/

    }

    .grid-group-item {
        margin: 15px 0;
    }

    .post-thumbnail img {
        width: 100%;
        height: 210px;
    }

    .post-thumbnail img {
        object-fit: cover;
    }

    .list-group-item a.post-featured-img {
        float: left;
        width: 30%;
    }

    .list-group-item {
        margin: 0 15px;
        box-sizing: border-box;
    }

    .list-group-item div.post-caption {
        display: flow-root;
    }

    .post-caption a {
        color: #666666;
        font-size: 18px;
        font-weight: 600;
        margin-top: 10px;
        display: block;
        transition: all 0.5s ease;
    }

    .post-caption a:hover {
        text-decoration: none;
        color: #000000;
    }

    .item.list-group-item .post-caption a {
        margin-top: 0;
    }

    .post-date,
    .post-content {
        margin: 5px 0 10px 0;
        font-size: 16px;
        display: flow-root;
    }

    .post-content {
        margin: 5px 0 10px 0;
        font-size: 14px;
        line-height: 20px;
        display: flow-root;
    }

    .well {
        margin-bottom: 0px !important;
    }
</style>
<script type="text/javascript">
    $(document).ready(function() {
        $('#list').click(function(event) {
            event.preventDefault();
            $('#posts .item').addClass('list-group-item');
            $('#posts .item').removeClass('grid-group-item');

            var maxHeight = 0;
            $(".list-group-item").css('height', 'auto');
            $(".list-group-item").each(function() {
                if ($(this).height() > maxHeight) {
                    maxHeight = $(this).height();
                }
            });
            $(".list-group-item").height(maxHeight);
        });
        $('#grid').click(function(event) {
            event.preventDefault();
            $('#posts .item').removeClass('list-group-item');
            $('#posts .item').addClass('grid-group-item');
            var maxHeight = 0;
            $(".grid-group-item").css('height', 'auto');
            $(".grid-group-item").each(function() {
                if ($(this).height() > maxHeight) {
                    maxHeight = $(this).height();
                }
            });
            $(".grid-group-item").height(maxHeight);
        });
    });

    $(document).ready(function() {
        var maxHeight = 0;
        $(".grid-group-item").each(function() {
            if ($(this).height() > maxHeight) {
                maxHeight = $(this).height();
            }
        });
        $(".grid-group-item").height(maxHeight);
    });
</script>
@include('website.layouts.footer')
