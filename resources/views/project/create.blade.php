@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-file-word-o"></i>@lang('english.CREATE') @lang('english.PROJECT')
                </div>
            </div>
            <div class="portlet-body form">
                {!! Form::open(['group' => 'form', 'url' => 'project', 'files' => true, 'class' => 'form-horizontal']) !!}
                {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                {{ csrf_field() }}
                <div class="form-body">
                    <div class="row">
                        <div class="col-md-7">

                            <div class="form-group">
                                <label class="control-label col-md-3" for="title">@lang('english.TITLE') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-7">
                                    {!! Form::text('title', null, ['id' => 'title', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                    <span class="text-danger">{{ $errors->first('title') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="projectUrl">@lang('english.PROJECT_URL') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-7">
                                    {!! Form::text('project_url', null, ['id' => 'projectUrl', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                    <span class="text-danger">{{ $errors->first('project_url') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="loginUrl">@lang('english.LOGIN_URL') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-7">
                                    {!! Form::text('login_url', null, ['id' => 'loginUrl', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                    <span class="text-danger">{{ $errors->first('login_url') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="loginGuard">@lang('english.LOGIN_GUARD') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-7">
                                    {!! Form::text('login_guard', 'web', ['id' => 'login_guard', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                    <span class="text-danger">{{ $errors->first('loginGuard') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="successRedirectUrl">@lang('english.SUCCESS_REDIRECT_URL') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-7">
                                    {!! Form::text('success_redirect_url', null, [
                                        'id' => 'successRedirectUrl',
                                        'class' => 'form-control',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('success_redirect_url') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="tableName">@lang('english.TABLE_NAME') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-7">
                                    {!! Form::text('table_name', null, ['id' => 'tableName', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                    <span class="text-danger">{{ $errors->first('table_name') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="usernameColumn">@lang('english.USERNAME_COLUMN') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-7">
                                    {!! Form::text('username_column', null, [
                                        'id' => 'usernameColumn',
                                        'class' => 'form-control',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('username_column') }}</span>
                                </div>
                            </div>

                            <!-- START:: Embeded Type -->
                            {{-- <div class="form-group">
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
                        </div> --}}
                            <!-- END:: Embeded Type -->



                            <div class="form-group">
                                <label class="control-label col-md-3" for="orderId">@lang('english.ORDER') :<span
                                        class="text-danger">* </span></label>
                                <div class="col-md-7">
                                    {!! Form::select('order_id', $orderList, $lastOrderNumber, [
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
                                    {!! Form::select('status', ['1' => __('english.ACTIVE'), '0' => __('english.INACTIVE')], '1', [
                                        'class' => 'form-control',
                                        'id' => 'statusId',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('status') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <label class="control-label col-md-3">@lang('english.IMAGE') :</label>
                                <div class="col-md-7 fileinput fileinput-new" data-provides="fileinput">
                                    <div class="fileinput-new thumbnail" style="width: 200px; height: 150px;">
                                        <img src="{{ URL::to('/') }}/public/img/no-image.png" alt="">
                                    </div>
                                    <div class="fileinput-preview fileinput-exists thumbnail"
                                        style="max-width: 200px; max-height: 150px;"> </div>
                                    <div>
                                        <span class="btn default btn-file">
                                            <span class="fileinput-new">@lang('english.SELECT_IMAGE') </span>
                                            <span class="fileinput-exists"> @lang('english.CHANGE') </span>
                                            <input type="file" name="photo"> </span>
                                        <a href="javascript:;" class="btn red fileinput-exists" data-dismiss="fileinput">
                                            @lang('english.REMOVE') </a>
                                        <div class=""><span
                                                class="text-danger">{{ $errors->first('photo') }}</span></div>
                                    </div>
                                    <div class="clearfix margin-top-10">
                                        <span class="label label-danger">@lang('english.NOTE')</span> @lang('english.ACCEPTED_IMAGE_FORMATE_jpg_png_jpeg_gif')
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-offset-4 col-md-8">
                            <button class="btn btn-circle green" type="submit" name="submit">
                                <i class="fa fa-check"></i> @lang('english.SUBMIT')
                            </button>
                            <a href="{{ URL::to('/project' . Helper::queryPageStr($qpArr)) }}"
                                class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>

@stop
