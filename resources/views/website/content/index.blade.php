@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-th"></i>@lang('english.CONTENT_MANAGEMENT')
                </div>
                <div class="actions">
                    @if (Helper::isPermissionExists('content.create'))
                        <a class="btn btn-default btn-sm create-new"
                            href="{{ URL::to('content/create' . Helper::queryPageStr($qpArr)) }}"> @lang('english.CREATE_NEW')
                            <i class="fa fa-plus create-new"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="portlet-body">
                <div class="row">
                    <!-- Begin Filter-->
                    {!! Form::open(['group' => 'form', 'url' => 'content/filter', 'class' => 'form-horizontal']) !!}
                    {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="search">@lang('english.SEARCH')</label>
                            <div class="col-md-8">
                                {!! Form::text('fil_search', Request::get('fil_search'), [
                                    'class' => 'form-control tooltips',
                                    'title' => 'Title',
                                    'placeholder' => 'Title',
                                    'list' => 'info',
                                    'autocomplete' => 'off',
                                ]) !!}
                                <datalist id="info">
                                    @if (!$nameArr->isEmpty())
                                        @foreach ($nameArr as $item)
                                            <option value="{{ $item->title }}" />
                                        @endforeach
                                    @endif
                                </datalist>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label class="control-label col-md-5" for="contentCatId">@lang('english.CONTENT_CATEGORY') </label>
                            <div class="col-md-7">
                                {!! Form::select('content_cat_id', $contentCatList, Request::get('content_cat_id'), [
                                    'id' => 'contentCatId',
                                    'class' => 'form-control js-source-states',
                                    'autocomplete' => 'off',
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form">
                            <button type="submit" class="btn btn-md green btn-outline filter-submit margin-bottom-20">
                                <i class="fa fa-search"></i> @lang('english.FILTER')
                            </button>
                        </div>
                    </div>
                    {!! Form::close() !!}
                    <!-- End Filter -->
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th class="vcenter text-center">@lang('english.SL_NO')</th>
                                <th class="vcenter">@lang('english.CONTENT_CATEGORY')</th>
                                <th class="vcenter">@lang('english.TITLE')</th>
                                {{-- <th class="vcenter">@lang('english.SHORT_INFO')</th> --}}
                                <th class="vcenter text-center" style="width:100px">@lang('english.ORDER')</th>
                                <th class="vcenter">@lang('english.STATUS')</th>
                                @if (Helper::isPermissionExists('content.edit') || Helper::isPermissionExists('content.destroy'))
                                    <th class="td-actions text-center vcenter">@lang('english.ACTION')</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @if (!$targetArr->isEmpty())
                                <?php
                                $page = Request::get('page');
                                $page = empty($page) ? 1 : $page;
                                $sl = ($page - 1) * Session::get('paginatorCount');
                                ?>
                                @foreach ($targetArr as $target)
                                    <tr>
                                        <td class="vcenter text-center">{{ ++$sl }}</td>
                                        <td class="vcenter" width='20%'>
                                            {{ !empty($contentCatList) && !empty($target->content_cat_id) ? $contentCatList[$target->content_cat_id] : '' }}
                                        </td>
                                        <td class="vcenter" width='20%'>{{ $target->title }}</td>
                                        {{-- <td class="vcenter" width='25%'>{{ !empty($target->description)? html_entity_decode(Helper::trimString($target->description)) :'' }}</td> --}}
                                        <td class="text-center vcenter">{{ $target->order }}</td>
                                        <td class="text-center vcenter">
                                            @if ($target->status_id == '1')
                                                <span class="label label-sm label-success">@lang('english.ACTIVE')</span>
                                            @else
                                                <span class="label label-sm label-warning">@lang('english.INACTIVE')</span>
                                            @endif
                                        </td>
                                        @if (Helper::isPermissionExists('content.edit') || Helper::isPermissionExists('content.destroy'))
                                            <td class="text-center vcenter">
                                                <div>
                                                    {{ Form::open(['url' => 'content/' . $target->id, 'id' => 'delete']) }}
                                                    {{ Form::hidden('_method', 'DELETE') }}
                                                    @if (Helper::isPermissionExists('content.edit'))
                                                        <a class="btn btn-xs btn-primary tooltips" title="Edit"
                                                            href="{{ URL::to('content/' . $target->id . '/edit' . Helper::queryPageStr($qpArr)) }}">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    @endif
                                                    @if (Helper::isPermissionExists('content.destroy'))
                                                        <button class="btn btn-xs btn-danger tooltips" title="Delete"
                                                            type="submit" data-placement="top" data-rel="tooltip"
                                                            data-original-title="Delete">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    @endif
                                                    {{ Form::close() }}
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9" class="vcenter">@lang('english.EMPTY_DATA')</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                @include('layouts.paginator')
            </div>
        </div>
    </div>


    <script type="text/javascript">
        $(document).on("submit", '#delete', function(e) {

            //This function use for sweetalert confirm message
            e.preventDefault();
            var form = this;
            swal({
                    title: 'Are you sure you want to Delete?',
                    text: '',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes, delete",
                    closeOnConfirm: false
                },
                function(isConfirm) {
                    if (isConfirm) {
                        toastr.info("Loading...", "Please Wait.", {
                            "closeButton": true
                        });
                        form.submit();
                    } else {
                        //swal(sa_popupTitleCancel, sa_popupMessageCancel, "error");

                    }
                });
        });
    </script>
@stop
