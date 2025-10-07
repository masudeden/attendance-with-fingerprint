@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-file-word-o"></i>@lang('english.UPDATE_CONTENT')
                </div>
            </div>
            <div class="portlet-body form">
                {!! Form::model($target, [
                    'route' => ['content.update', $target->id],
                    'method' => 'PATCH',
                    'files' => true,
                    'class' => 'form-horizontal',
                ]) !!}
                {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}

                {{ csrf_field() }}
                <div class="form-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label col-md-3" for="contentCatId">@lang('english.CONTENT_CATEGORY') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-7">
                                    {!! Form::select('content_cat_id', $contentCatList, null, [
                                        'id' => 'contentCatId',
                                        'class' => 'form-control js-source-states',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('content_cat_id') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="title">@lang('english.TITLE') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-7">
                                    {!! Form::text('title', null, ['id' => 'title', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                    <span class="text-danger">{{ $errors->first('title') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="shortInfo">@lang('english.SHORT_INFO') :</label>
                                <div class="col-md-7">
                                    {!! Form::textarea('short_info', null, [
                                        'id' => 'shortInfo',
                                        'class' => 'form-control',
                                        'class' => 'form-control summernote',
                                        'rows' => '10',
                                    ]) !!}
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="description">@lang('english.DESCRIPTION') :<span
                                        class="text-danger"> </span></label>
                                <div class="col-md-7">
                                    {!! Form::textarea('description', null, [
                                        'id' => 'description',
                                        'class' => 'form-control summernote',
                                        'rows' => '30',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('description') }}</span>
                                </div>
                            </div>
                            
                            <!-- START:: Embeded Type -->

                            @if ($target->embed_type == '1')
                                <div class="form-group">
                                    <label class="control-label col-md-3" for="description">@lang('english.EMBED_TYPE') :<span class="text-danger"> </span></label>
                                    <div class="col-md-7">
                                        <div class="checkbox-center md-checkbox has-success">
                                            <input type="hidden" name="embed_type" value="0">
                                            {!! Form::checkbox('embed_type', 1, true, ['id' => 'embedType', 'class' => 'md-check']) !!}
                                            <label for="embedType">
                                                <span class="inc"></span>
                                                <span class="check mark-check"></span>
                                                <span class="box mark-check"></span>
                                                (@lang('english.PUT_TICK_AS_EMBED_TYPE'))
                                            </label>
                                        </div>
                                       
                                    </div>
                                </div>
                            @else
                                <div class="form-group">
                                    <label class="control-label col-md-3" for="description">@lang('english.EMBED_TYPE') :<span class="text-danger"> </span></label>
                                    <div class="col-md-7">
                                        <div class="checkbox-center md-checkbox has-success">
                                            <input type="hidden" name="embed_type" value="0">
                                            {!! Form::checkbox('embed_type', 1, false, ['id' => 'embedType', 'class' => 'md-check']) !!}
                                            <label for="embedType">
                                                <span class="inc"></span>
                                                <span class="check mark-check"></span>
                                                <span class="box mark-check"></span>
                                                (@lang('english.PUT_TICK_AS_EMBED_TYPE'))
                                            </label>
                                        </div>
                                       
                                    </div>
                                </div>
                            @endif
                            
                            <!-- END:: Embeded Type -->

                            <div class="form-group">
                                <label class="control-label col-md-3">@lang('english.FEATURED_IMAGE') :</label>

                                <div class="col-md-7 fileinput fileinput-new" data-provides="fileinput">
                                    <div class="fileinput-preview thumbnail" data-trigger="fileinput"
                                        style="width: 200px; height: 150px;">
                                        @if (!empty($target->featured_image))
                                            <img src="{{ URL::to('/') }}/public/uploads/website/content/img/{{ $target->featured_image }}"
                                                alt="" />
                                        @else
                                            <img src="{{ URL::to('/') }}/public/img/no-image.png" alt="">
                                        @endif
                                    </div>
                                    <div>
                                        <span class="btn default btn-file">
                                            <span class="fileinput-new">@lang('english.SELECT_IMAGE') </span>
                                            <span class="fileinput-exists"> @lang('english.CHANGE') </span>
                                            <input type="file" name="featured_image">
                                            {!! Form::hidden('prev_featured_image', !empty($target->featured_image) ? $target->featured_image : null, [
                                                'class' => 'prev-featured-image',
                                            ]) !!}
                                        </span>
                                        @if (!empty($target->featured_image))
                                            <a href="javascript:;" class="btn red remove-btn" data-dismiss="fileinput">
                                                @lang('english.REMOVE') </a>
                                        @else
                                            <a href="javascript:;" class="btn red fileinput-exists"
                                                data-dismiss="fileinput"> @lang('english.REMOVE') </a>
                                        @endif

                                        <div class=""><span
                                                class="text-danger">{{ $errors->first('featured_image') }}</span></div>
                                    </div>
                                    <div class="clearfix margin-top-10">
                                        <span class="label label-danger">@lang('english.NOTE')</span> @lang('english.ACCEPTED_IMAGE_FORMATE_jpg_png_jpeg_gif')
                                    </div>
                                </div>


                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="uploadFile">@lang('english.UPLOAD_FILE') :</label>
                                <div class="col-md-7">
                                    <div class="fileinput fileinput-new" data-provides="fileinput">
                                        <div class="input-group input-large">
                                            <div class="form-control uneditable-input input-fixed input-medium"
                                                data-trigger="fileinput" style="width: 100%!important;">
                                                <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                                <span
                                                    class="fileinput-filename">{{ !empty($target->upload_file) ? $target->upload_original : '' }}</span>
                                            </div>
                                            <span class="input-group-addon btn default btn-file">
                                                <span class="fileinput-new"> @lang('english.SELECT_FILE') </span>
                                                <span class="fileinput-exists"> @lang('english.CHANGE') </span>
                                                {!! Form::file('upload_file', null, ['id' => 'uploadFile', 'class' => 'form-control']) !!}
                                                {{-- {!! Form::hidden('prev_upload_file', !empty($target->upload_file) ? $target->upload_file : null) !!} --}}


                                                @if (!empty($target->upload_file))
                                                    {!! Form::hidden('upload_file', !empty($target->upload_file) ? $target->upload_file : null) !!}
                                                    {!! Form::hidden('prev_upload_original', !empty($target->upload_original) ? $target->upload_original : null) !!}
                                                @endif
                                            </span>
                                            @if (!empty($target->upload_file))
                                                <a href="javascript:;" class="input-group-addon btn red remove-btn"
                                                    data-dismiss="fileinput"> @lang('english.REMOVE')</a>
                                            @else
                                                <a href="javascript:;" class="input-group-addon btn red fileinput-exists"
                                                    data-dismiss="fileinput"> @lang('english.REMOVE')</a>
                                            @endif
                                        </div>
                                        <div class=""><span
                                                class="text-danger">{{ $errors->first('upload_file') }}</span></div>

                                    </div>
                                    <div class="clearfix margin-top-10">
                                        <span class="label label-danger">@lang('english.NOTE')</span> @lang('english.ACCEPTED_FILE_FORMATE_pdf_txt_docx')
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="orderId">@lang('english.ORDER') :<span
                                        class="text-danger">* </span>
                                </label>
                                <div class="col-md-7">
                                    {!! Form::select('order_id', $orderList, $target->order, [
                                        'id' => 'orderId',
                                        'class' => 'form-control js-source-states',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('order_id') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="statusId">@lang('english.STATUS') :</label>
                                <div class="col-md-7">
                                    {!! Form::select('status_id', ['1' => __('english.ACTIVE'), '0' => __('english.INACTIVE')], null, [
                                        'class' => 'form-control',
                                        'id' => 'status',
                                    ]) !!}

                                    <span class="text-danger">{{ $errors->first('status_id') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-offset-4 col-md-8">
                            <button class="btn btn-circle green" type="submit">
                                <i class="fa fa-check"></i> @lang('english.SUBMIT')
                            </button>
                            <a href="{{ URL::to('/content' . Helper::queryPageStr($qpArr)) }}"
                                class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>

    <link href="{{ asset('public/css/website/summernote.min.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ asset('public/js/website/summernote.min.js') }}" type="text/javascript"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 200,
                codeviewFilter: true,

            });
            $(document).on("click", ".remove-btn", function() {
                $('.prev-featured-image').val('');
                $('.prev-upload-file').val('');

            });
        });
    </script>
@stop
