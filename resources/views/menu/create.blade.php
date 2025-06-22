@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-bars"></i>@lang('english.CREATE_MENU')
                </div>
            </div>
            <div class="portlet-body form">
                {!! Form::open([
                    'group' => 'form',
                    'url' => 'menu',
                    'files' => true,
                    'method' => 'post',
                    'class' => 'form-horizontal',
                ]) !!}
                {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                {{ csrf_field() }}
                <div class="form-body">
                    <div class="row">
                        <div class=" col-md-6">

                            <div class="form-group">
                                <label class="control-label col-md-4" for="title">@lang('english.TITLE') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-8">
                                    {!! Form::text('title', null, ['id' => 'title', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                    <span class="text-danger">{{ $errors->first('title') }}</span>
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="control-label col-md-4" for="parentId">@lang('english.PARENTS') :</label>
                                <div class="col-md-8">
                                    {!! Form::select('parent_id', $parentsArr, null, [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'parentId',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('parent_id') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="typeId">@lang('english.TYPE') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-8">
                                    {!! Form::select('type_id', $typeArr, null, ['class' => 'form-control js-source-states', 'id' => 'typeId']) !!}

                                    <span class="text-danger">{{ $errors->first('type_id') }}</span>
                                </div>
                            </div>
                            <div id="display">

                            </div>
                            <div id="content">
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="openNewTab">@lang('english.OPEN_NEW_TAB')
                                    :</label>
                                <div class="col-md-8">
                                    <div class="md-checkbox has-success" style="margin: 0 15px">
                                        <input type="hidden" name="open_new_tab" value="0">
                                        {!! Form::checkbox('open_new_tab', 1, false, ['id' => 'openNewTab', 'class' => 'md-check']) !!}
                                        <label for="openNewTab">
                                            <span class="inc"></span>
                                            <span class="check mark-caheck"></span>
                                            <span class="box mark-caheck"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div id="orderingDisplay">

                            </div>

                            <div id="order">
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="orderId">@lang('english.ORDER') :</label>
                                    <div class="col-md-8">
                                        {!! Form::select('order', $orderList, $lastOrderNumber, [
                                            'id' => 'orderId',
                                            'class' => 'form-control js-source-states',
                                            'autocomplete' => 'off',
                                        ]) !!}
                                        <span class="text-danger">{{ $errors->first('order') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="statusId">@lang('english.STATUS') :</label>
                                <div class="col-md-8">
                                    {!! Form::select('status_id', ['1' => __('english.ACTIVE'), '2' => __('english.INACTIVE')], '1', [
                                        'class' => 'form-control',
                                        'id' => 'statusId',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('status_id') }}</span>
                                </div>
                            </div>

                        </div>

                        <div class="col-md-6">
                            {{-- <p class="col-md-offset-1 col-md-11 menuPlacement" for="menuReplacement">@lang('english.MENU_PLACEMENT')
                                :<span class="text-success"> @lang('english.CHOOSE_MENU_PLACEMENT_OPTION')</span></p> --}}

                            {{-- Top Bar --}}
                            {{-- <div class="form-group">
                                <div class="col-md-offset-1 col-md-1">
                                    <div class="checkbox-center md-checkbox has-success" style="margin: 0 15px">
                                        <input type="hidden" name="top_bar" value="0">
                                        {!! Form::checkbox('top_bar', 1, false, ['id' => 'topBar', 'class' => 'md-check']) !!}

                                        <label for="topBar">
                                            <span class="inc"></span>
                                            <span class="check mark-check"></span>
                                            <span class="box mark-check"></span>
                                        </label>
                                    </div>
                                </div>

                                <label class="col-md-2" for="topBar">@lang('english.TOP_MENU') </label>
                            </div> --}}


                            {{-- Menu Bar --}}

                            {{-- <div class="form-group">
                                <div class="col-md-offset-1 col-md-1">
                                    <div class="checkbox-center md-checkbox has-success" style="margin: 0 15px">
                                        <input type="hidden" name="menu_bar" value="0">
                                        {!! Form::checkbox('menu_bar', 1, false, ['id' => 'menuBar', 'class' => 'md-check']) !!}

                                        <label for="menuBar">
                                            <span class="inc"></span>
                                            <span class="check mark-check"></span>
                                            <span class="box mark-check"></span>
                                        </label>
                                    </div>
                                </div>
                                <label class="col-md-2" for="menuBar">@lang('english.MAIN_MENU') </label>
                            </div> --}}

                            <div class="form-group">
                                <label class="control-label col-md-3">@lang('english.ICON_IMAGE') :</label>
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
                                            <input type="file" name="icon_image"> </span>
                                        <a href="javascript:;" class="btn red fileinput-exists" data-dismiss="fileinput">
                                            @lang('english.REMOVE') </a>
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
                            <a href="{{ URL::to('/menu' . Helper::queryPageStr($qpArr)) }}"
                                class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(document).on('change', '#typeId', function() {

            var typeId = $('#typeId').val();

            if (typeId == '0') {
                $('#display').html('');
                return false;
            }

            $.ajax({
                url: "{{ URL::to('menu/getTypeWiseField') }}",
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    type_id: typeId
                },
                beforeSend: function() {
                    $('#display').html('');
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('#display').html(res.html);
                    $(".js-source-states").select2();
                    App.unblockUI();
                    //alert(url);
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                    App.unblockUI();
                }
            });
        });


        $(document).on('change', '#parentId', function() {

            var parentId = $('#parentId').val();

            if (parentId == '0') {
                $('#orderingDisplay').html('');
                return false;
            }

            $.ajax({
                url: "{{ URL::to('menu/getParentWiseOrder') }}",
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    parent_id: parentId
                },
                beforeSend: function() {
                    $('#orderingDisplay').html('');
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('#orderingDisplay').html(res.html);
                    $(".js-source-states").select2();
                    App.unblockUI();
                    //alert(url);
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                    App.unblockUI();
                }
            });
        });


        $(document).on('change', '#contentCatId', function() {

            var contentCatId = $('#contentCatId').val();
            if (contentCatId == '0') {
                $('#content').html('');
                $('.load-content').html('');
                return false;
            }

            $.ajax({
                url: "{{ URL::to('menu/getContentName') }}",
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    content_cat_id: contentCatId
                },
                beforeSend: function() {
                    $('#content').html('');
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('#content').html(res.html);
                    $(".js-source-states").select2();
                    App.unblockUI();
                    //alert(url);
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                    App.unblockUI();
                }
            });
        });
    </script>
@stop
