@include('website.layouts.header')

<div class="text-center bg-image banner">
    <div class="mask" style="height: 17vh;">
        <div class="d-flex justify-content-center align-items-center h-100">
            <div class="text-white">
                <h1 class="mb-3 text-white">{!! $target->title ?? '' !!}</h1>

                <div class="breadcrumbs">
                    <a class="text-primary" href="{{ URL::to('/') . '/' }}"><i class="fa fa-home"></i>
                        @lang('bangla.HOME')</a>  >> @lang('bangla.ABOUT_PROJECT_CODE') >>

                     {!! $target->title ?? '' !!}

                </div>

            </div>
        </div>
    </div>
</div>



@if ($target->embed_type == 0)

    <div class="main-content post-detail">

        <div class="container mb-3" style="padding-bottom: 30px;">

            <?php

            if (!empty($target->featured_image)) {
                $file = public_path() . '/uploads/website/content/img/' . $target->featured_image;
            } else {
                $file = '';
            }
            ?>
            @if (!empty($target->featured_image) && file_exists($file))
                <div class="row">
                    <div class="col-md-12 content-img">
                        <img src="{{ asset('public/uploads/website/content/img/' . $target->featured_image) }}"
                            alt="img">

                    </div>
                </div>
            @endif
            <div class="row">
                <div class="col-md-12 content-description">
                    <article>
                        <p>
                            {!! !empty($target->description) ? html_entity_decode($target->description) : '' !!}
                        </p>
                    </article>
                </div>
            </div>

            <?php

            if (!empty($target->upload_file)) {
                $file = $target->upload_file;
            } else {
                $file = '';
            }

            ?>
            @if (!empty($target->upload_file) && file_exists($file))
                <?php
                $original = '';
                if (!empty($target->upload_file)) {
                    $original = $target->upload_original ?? '';
                }
                ?>

                {{ Form::open(['url' => 'content-details/downloadFile', 'class' => 'download-file-form']) }}
                {{ Form::hidden('_method', 'POST') }}

                <div class="text-left attachment-link">
                    <a class="download-attachment tooltips btn btn-primary" title="{{ $original }}"
                        data-id="{{ $target->id ?? '' }}" data-original="{{ $target->upload_original ?? '' }}">
                        @lang('bangla.VIEW_ATTACHMENT')
                    </a>

                </div>
                {{ Form::close() }}
            @endif

        </div>
    </div>
@else
    <iframe src="{!! !empty($target->description) ? html_entity_decode($target->description) : '' !!}" width="100%" height="3600" frameborder="0" marginheight="0"
        marginwidth="0">
    </iframe>

@endif


@include('website.layouts.footer')

<script type="text/javascript">
    $(document).on("click", '.download-attachment', function(e) {
        var id = $(this).attr("data-id");
        var attachmentOriginal = $(this).attr("data-original");


        var form = $(this).parents('form');
        $('<input>').attr('type', 'hidden')
            .attr('name', 'id')
            .attr('value', id)
            .appendTo(form);
        $('<input>').attr('type', 'hidden')
            .attr('name', 'attachment_original')
            .attr('value', attachmentOriginal)
            .appendTo(form);
        form.submit();

    });
</script>
