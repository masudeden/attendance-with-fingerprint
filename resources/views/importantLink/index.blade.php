@extends('layouts.default')
@section('content')
    <div class="page-content">
        @include('includes.flash')
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="icon-badge"></i>{{ trans('english.IMPORTANT_LINKS') }}
                        </div>
                        <div class="actions">
                            @if (Helper::isPermissionExists('important-links.create'))
                                <a href="{{ URL::to('important-links/create') }}" class="btn btn-default btn-sm">
                                    <i class="fa fa-plus"></i> {{ trans('english.CREATE') }} @lang('english.IMPORTANT_LINKS')</a>
                            @endif
                        </div>
                    </div>
                    <div class="portlet-body">

                        <div class="row">
                            <!-- Begin Filter-->
                            {{ Form::open(['role' => 'form', 'method' => 'GET', 'url' => 'important-links', 'filter']) }}

                            <div class="row">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="filSearch">@lang('english.SEARCH')</label>
                                        <div class="col-md-8">
                                            {!! Form::text('fil_search', Request::get('fil_search'), [
                                                'class' => 'form-control tooltips',
                                                'id' => 'filSearch',
                                                'title' => __('english.TITLE'),
                                                'placeholder' => __('english.TITLE'),
                                                'list' => 'rankName',
                                                'autocomplete' => 'off',
                                            ]) !!}

                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form">
                                        <button type="submit"
                                            class="btn btn-md green-seagreen btn-outline filter-submit margin-bottom-20">
                                            <i class="fa fa-search"></i> @lang('english.FILTER')
                                        </button>
                                    </div>
                                </div>
                            </div>
                            {!! Form::close() !!}
                            <!-- End Filter -->
                        </div>


                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th class="text-center vcenter">@lang('english.SL_NO')</th>
                                        <th class="vcenter">@lang('english.TITLE')</th>
                                        <th class="vcenter">@lang('english.URL')</th>
                                        <th class="text-center vcenter">@lang('english.ORDER')</th>
                                        <th class="text-center vcenter">@lang('english.STATUS')</th>
                                        @if (Helper::isPermissionExists('important-links.edit') || Helper::isPermissionExists('important-links.destroy'))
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
                                                <td class="text-center vcenter">{{ ++$sl }}</td>
                                                <td class="vcenter">{{ $target->title }}</td>
                                                <td class="vcenter">{{ $target->url }}</td>
                                                <td class="text-center vcenter">{{ $target->order }}</td>

                                                <td class="text-center vcenter">
                                                    @if ($target->status == '1')
                                                        <span class="label label-sm label-success">@lang('english.ACTIVE')</span>
                                                    @else
                                                        <span class="label label-sm label-warning">@lang('english.INACTIVE')</span>
                                                    @endif
                                                </td>
                                                @if (Helper::isPermissionExists('important-links.edit') || Helper::isPermissionExists('important-links.destroy'))
                                                    <td class="td-actions text-center vcenter">
                                                        <div class="width-inherit">
                                                            {{ Form::open(['url' => 'important-links/' . $target->id . Helper::queryPageStr($qpArr), 'id' => 'delete']) }}
                                                            {{ Form::hidden('_method', 'DELETE') }}
                                                            @if (Helper::isPermissionExists('important-links.edit'))
                                                                <a class="btn btn-xs btn-primary tooltips " title="Edit"
                                                                    href="{{ URL::to('important-links/' . $target->id . '/edit' . Helper::queryPageStr($qpArr)) }}">
                                                                    <i class="fa fa-edit"></i>
                                                                </a>
                                                            @endif
                                                            @if (Helper::isPermissionExists('important-links.destroy'))
                                                                <button class="btn btn-xs btn-danger tooltips"
                                                                    title="Delete" type="submit" data-placement="top"
                                                                    data-rel="tooltip" data-original-title="Delete">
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
                                            <td colspan="8" class="vcenter">@lang('english.NO_DATA_FOUND')</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        @include('layouts.paginator')
                    </div>
                </div>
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
