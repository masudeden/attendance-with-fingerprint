@include('website.layouts.header')
{{-- start banner --}}

<div class="text-center bg-image banner">
    <div class="mask" style="height: 17vh;">
        <div class="d-flex justify-content-center align-items-center h-100">
            <div class="text-white">
                <h1 class="mb-3 text-white post-detail-heading"><span class="left-brd">@lang('english.LATEST')</span> <span
                        class="right-brd">@lang('english.NEWS_AND_EVENTS')</h1>

                <div class="breadcrumbs">
                    <a class="text-primary" href="{{ URL::to('/') . '/' }}"><i class="fa fa-home"></i>
                        @lang('english.HOME')</a> >> @lang('english.MEDIA') >>
                    <a class="text-primary" href="{{ URL::to('/') . '/news-and-events' }}">
                        @lang('english.LATEST') @lang('english.NEWS_AND_EVENTS')</a> >>
                    {!! $postDetail->title ?? '' !!}

                </div>

            </div>
        </div>
    </div>
</div>

{{-- end banner --}}
<div class="main-content post-detail">

    <div class="container">
        <div class="row">

            @if (!empty($postDetail->banner))
                <div class="col-md-4 featured-image postDetails">
                    <img class="news-events-details-img"
                        src="{{ asset('public/uploads/website/NewsAndEvents/upload_photo/' . $postDetail->banner ?? '') }}"
                        alt="featured image">
                </div>
            @endif


            <div class="col-md-8 post-content text-justify">
                <div class="post-date news-date"><i class="fa fa-calendar"></i> {{ Helper::formatDate($postDetail->date_of_publish) }}
                </div>
                <h3>{!! $postDetail->title ?? '' !!}</h3>
                {!! html_entity_decode($postDetail->description) ?? '' !!}
            </div>

            @if (!empty($postDetail->url))
                <div class="text-left">

                    <a href="{{ $postDetail->url }}"  target='_blank'
                        class="read-more-sm">@lang('english.EXTERNAL_LINK') &nbsp;
                        <svg id="f-svg-read-more" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 188.85 162.34">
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
            @endif

            <div class="col-md-12 pb-15 text-center mt-15">
                @if (!empty(Helper::prevPost('news_and_events', $postDetail->order, $postDetail->category_id)))
                    <a class="btn btn-md btn-info" href="{!! URL::to('/') . '/news-and-events/' . Helper::prevPost('news_and_events', $postDetail->order, $postDetail->category_id)->slug !!}"><i
                            class="fa fa-backward"></i>{{ trans('english.PREV') }}</a>
                @endif
                @if (!empty(Helper::nextPost('news_and_events', $postDetail->order, $postDetail->category_id)))
                    <a class="btn btn-md btn-info" href="{!! URL::to('/') . '/news-and-events/' . Helper::nextPost('news_and_events', $postDetail->order, $postDetail->category_id)->slug !!}">{{ trans('english.NEXT') }} <i
                            class="fa fa-forward"></i></a>
                @endif
            </div>
        </div>
    </div>
</div>
@include('website.layouts.footer')
