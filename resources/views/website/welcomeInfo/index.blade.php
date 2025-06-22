@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">

        <!-- BEGIN PORTLET-->
        @include('includes.flash')
        <!-- END PORTLET-->
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-gift"></i>{{ trans('english.WELCOME_INFO') }}
                        </div>

                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::model($welcomeInfoArr, ['route' => ['welcomeInfo.update'], 'method' => 'POST', 'class' => 'form-horizontal', 'id' => 'update']) }}
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="col-md-2 control-label">{{ trans('english.TITLE') }} :</label>
                                        <div class="col-md-10">
                                            {{ Form::text('title', !empty($welcomeInfoArr->title) ? $welcomeInfoArr->title : '', ['id' => 'title', 'class' => 'form-control', 'placeholder' => 'Type Title']) }}
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-2 control-label">{{ trans('english.CONTENT') }} :</label>
                                        <div class="col-md-10">
                                            {{ Form::textarea('content', !empty($welcomeInfoArr->content) ? $welcomeInfoArr->content : '', ['class' => 'form-control summernote_1', 'size' => '50x5', 'id' => 'content']) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-3 col-md-9">
                                    @if (Helper::isPermissionExists('welcomeInfo.update'))
                                        <button type="submit" class="btn btn-circle green">Submit</button>
                                    @endif

                                </div>
                            </div>
                        </div>
                        {{ Form::close() }}
                        <!-- END FORM-->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <link href="{{ asset('public/assets/global/plugins/bootstrap-summernote/summernote.css') }}" rel="stylesheet"
        type="text/css" />
    <script src="{{ asset('public/assets/pages/scripts/components-editors.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('public/assets/global/plugins/bootstrap-summernote/summernote.min.js') }}" type="text/javascript">
    </script>


@stop
