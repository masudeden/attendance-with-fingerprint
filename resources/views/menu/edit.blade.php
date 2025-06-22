@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-bars"></i>@lang('english.UPDATE_MENU')
                </div>
            </div>
            <div class="portlet-body form">
                {!! Form::model($target, [
                    'route' => ['menu.update', $target->id],
                    'method' => 'PATCH',
                    'files' => true,
                    'class' => 'form-horizontal',
                ]) !!}
                {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                {{ csrf_field() }}
                <div class="form-body">
                    <div class="row">
                        <div class="col-md-6">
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

                            @if (!empty($target->type_id))
                                <div id="display">
                                    @if ($target->type_id == 2)
                                        <div class="form-group">
                                            <label class="control-label col-md-4" for="url">@lang('english.URL') :</label>
                                            <div class="col-md-8">
                                                {!! Form::text('url', null, ['id' => 'title', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                                <span class="text-danger">{{ $errors->first('url') }}</span>
                                            </div>
                                        </div>
                                    @elseif($target->type_id == 5)
                                        <div class="form-group">
                                            <label class="control-label col-md-4" for="content">@lang('english.CONTENT_CATEGORY') :<span
                                                    class="text-danger"> *</span></label>
                                            <div class="col-md-8">
                                                {!! Form::select('content_cat_id', $contentCatList, null, [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'contentCatId',
                                                ]) !!}
                                                <span class="text-danger">{{ $errors->first('content_cat_id') }}</span>
                                            </div>
                                        </div>
                                        @if (!empty($target->content_cat_id))
                                            <div class="form-group prev-content">
                                                <label class="control-label col-md-4" for="content">@lang('english.CONTENT')
                                                    :<span class="text-danger"> *</span></label>
                                                <div class="col-md-8">
                                                    {!! Form::select('content_id', $contentList, null, [
                                                        'class' => 'form-control js-source-states',
                                                        'id' => 'contentId',
                                                    ]) !!}
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        <div></div>
                                    @endif
                                </div>
                                <div id="content">

                                </div>
                            @endif



                            @if ($target->open_new_tab == '1')
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="openNewTab">@lang('english.OPEN_NEW_TAB')
                                        :</label>
                                    <div class="col-md-7 checkbox-center md-checkbox has-success" style="margin: 0 15px">

                                        <input type="hidden" name="open_new_tab" value="0">
                                        {!! Form::checkbox('open_new_tab', 1, true, ['id' => 'openNewTab', 'class' => 'md-check']) !!}
                                        <label for="openNewTab">
                                            <span class="inc"></span>
                                            <span class="check mark-caheck"></span>
                                            <span class="box mark-caheck"></span>
                                        </label>
                                    </div>
                                </div>
                            @else
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="openNewTab">@lang('english.OPEN_NEW_TAB')
                                        :</label>
                                    <div class="col-md-7 checkbox-center md-checkbox has-success" style="margin: 0 15px">

                                        <input type="hidden" name="open_new_tab" value="0">
                                        {!! Form::checkbox('open_new_tab', 1, false, ['id' => 'openNewTab', 'class' => 'md-check']) !!}
                                        <label for="openNewTab">
                                            <span class="inc"></span>
                                            <span class="check mark-caheck"></span>
                                            <span class="box mark-caheck"></span>
                                        </label>
                                    </div>
                                </div>
                            @endif

                            <div id="orderingDisplay" style="justify-content: center; align-items: center; margin: 20px;">
                                @if (!empty($orderInfoParentWise))
                                    <div>
                                        <p
                                            style="text-align: center; font-size: 16px; font-weight: 600; margin-bottom: 10px;">
                                            Menu ordering details
                                        </p>
                                        <div
                                            style="width: 300px; max-height: 200px; overflow-y: auto; border: 1px solid #ccc; border-radius: 8px; margin-left: 195px;">
                                            <table style="width: 100%; border-collapse: collapse;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            style="border: 1px solid #ddd; padding: 8px; text-align: left; background-color: #f2f2f2;">
                                                            Menu
                                                        </th>
                                                        <th
                                                            style="border: 1px solid #ddd; padding: 8px; text-align: right; background-color: #f2f2f2;">
                                                            Order
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($orderInfoParentWise as $data)
                                                        <tr>
                                                            <td
                                                                style="border: 1px solid #ddd; padding: 8px; text-align: left;">
                                                                {{ $data->title }}
                                                            </td>
                                                            <td
                                                                style="border: 1px solid #ddd; padding: 8px; text-align: right;">
                                                                {{ $data->order }}
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="2"
                                                                style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                No data available
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div id="order">
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="orderId">@lang('english.ORDER') :</label>
                                    <div class="col-md-8">
                                        {!! Form::select('order', $orderList, $target->order, [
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
                                    {!! Form::select('status_id', ['1' => __('english.ACTIVE'), '2' => __('english.INACTIVE')], null, [
                                        'class' => 'form-control',
                                        'id' => 'statusId',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('status_id') }}</span>
                                </div>
                            </div>

                        </div>


                        <div class="col-md-6">

                            {{-- <p class="col-md-offset-1 col-md-11" for="menuReplacement">@lang('english.MENU_PLACEMENT')
                                :<span class="text-success"> @lang('english.CHOOSE_MENU_PLACEMENT_OPTION')</span></p> --}}

                            {{-- Top Bar --}}
                            {{-- @if ($target->top_bar == '1')
                                <div class="form-group">
                                    <div class="col-md-offset-1 col-md-1">
                                        <div class="checkbox-center md-checkbox has-success" style="margin: 0 15px">
                                            <input type="hidden" name="top_bar" value="0">
                                            {!! Form::checkbox('top_bar', 1, true, ['id' => 'topBar', 'class' => 'md-check']) !!}

                                            <label for="topBar">
                                                <span class="inc"></span>
                                                <span class="check mark-check"></span>
                                                <span class="box mark-check"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <label class="col-md-2" for="topBar">@lang('english.TOP_MENU') </label>
                                </div>
                            @else
                                <div class="form-group">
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
                                </div>
                            @endif --}}



                            {{-- Menu Bar --}}

                            {{-- @if ($target->menu_bar == '1')
                                <div class="form-group">
                                    <div class="col-md-offset-1 col-md-1">
                                        <div class="checkbox-center md-checkbox has-success" style="margin: 0 15px">
                                            <input type="hidden" name="menu_bar" value="0">
                                            {!! Form::checkbox('menu_bar', 1, true, ['id' => 'menuBar', 'class' => 'md-check']) !!}

                                            <label for="menuBar">
                                                <span class="inc"></span>
                                                <span class="check mark-check"></span>
                                                <span class="box mark-check"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <label class="col-md-2" for="menuBar">@lang('english.MAIN_MENU') </label>
                                </div>
                            @else
                                <div class="form-group">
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
                                </div>
                            @endif --}}




                            <div class="form-group">
                                <label class="control-label col-md-3"> @lang('english.ICON_IMAGE') :</label>
                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                    <div class="fileinput-preview thumbnail" data-trigger="fileinput"
                                        style="width: 200px; height: 150px;">
                                        @if (!empty($target->icon_image))
                                            <img
                                                src="{{ URL::to('/') }}/public/uploads/menu/iconImage/{{ $target->icon_image }}" />
                                        @else
                                            <img src="{{ URL::to('/') }}/public/img/no-image.png" alt="">
                                        @endif
                                    </div>
                                    <div>
                                        <span class="btn green-seagreen btn-outline btn-file">
                                            <span class="fileinput-new"> @lang('english.SELECT_IMAGE') </span>
                                            <span class="fileinput-exists"> @lang('english.CHANGE') </span>
                                            {!! Form::file('icon_image', null, ['id' => 'iconImage']) !!}
                                            {!! Form::hidden('icon_image', !empty($target->icon_image) ? $target->icon_image : null, [
                                                'class' => 'prev-icon-image',
                                            ]) !!}

                                        </span>
                                        @if (!empty($target->icon_image))
                                            <a href="javascript:;" class="btn red" data-dismiss="fileinput">
                                                Remove </a>
                                        @else
                                            <a href="javascript:;" class="btn red fileinput-exists"
                                                data-dismiss="fileinput"> Remove </a>
                                        @endif
                                    </div>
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
                $('#content').html('');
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
                    $('#content').html('');
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('#display').html(res.html);
                    $(".js-source-states").select2();
                    App.unblockUI();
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
            $('.prev-content').addClass('display-none');
            if (contentCatId == '0') {
                $('#content').html('');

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
