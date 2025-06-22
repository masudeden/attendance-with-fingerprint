@include('website.layouts.header')
{{-- start banner --}}
<div class="text-center bg-image banner">
    <div class="mask" style="height: 17vh;">
        <div class="d-flex justify-content-center align-items-center h-100">
            <div class="text-white">
                <h1 class="mb-3 text-white">@lang('english.WELCOME')</h1>

                <div class="breadcrumbs">
                    <a class="text-primary" href="{{ URL::to('/') . '/' }}"><i class="fa fa-home"></i>
                        @lang('english.HOME')</a> /
                    <i class="fa fa-stop"></i> @lang('english.WELCOME')

                </div>

            </div>
        </div>
    </div>
</div>
{{-- end banner --}}


<div class="main-content post-detail">
    <div class="container mb-3" style="padding-bottom: 30px;">
        <div class="row">
            <div class="col-md-12">
                <article>
                    <p class="welcome-description">
                        {!! $targetArr->content ?? '' !!}
                    </p>
                </article>
            </div>
        </div>
    </div>
</div>
@include('website.layouts.footer')
