@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="icon-badge"></i>@lang('english.ASSIGN_COMMANDAR')
                </div>
                <div class="actions">
                    @if (Helper::isPermissionExists('guard-to-commander.create'))
                        <a class="btn btn-default btn-sm create-new"
                            href="{{ URL::to('guard-to-commander/create' . Helper::queryPageStr($qpArr)) }}">
                            @lang('english.ASSIGN')
                            <i class="fa fa-plus create-new"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="portlet-body">
                <div class="row">
                    <!-- Begin Filter-->
                    {!! Form::open([
                        'role' => 'form',
                        'method' => 'GET',
                        'url' => 'guard-to-commander',
                        'filter',
                        'id' => 'guardToCommanderFilter',
                        'class' => 'form-horizontal',
                    ]) !!}

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4"
                                for="search">@lang('english.SEARCH')</label>
                            <div class="col-md-8">
                                {!! Form::text('fil_search', Request::get('fil_search'), [
                                    'class' => 'form-control tooltips',
                                    'title' => 'Mobile No',
                                    'placeholder' => 'Mobile No',
                                    'autocomplete' => 'off',
                                ]) !!}
                            </div>
                        </div>

                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label class="control-label col-md-3"
                                for="guardId">@lang('english.GUARD')</label>
                            <div class="col-md-9">
                                {!! Form::select('guard_id', $guardList, Request::get('guard_id'), [
                                    'class' => 'form-control dopdownselect',
                                    'id' => 'guardId',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form">
                            <button type="submit"
                                class="btn btn-md green btn-outline filter-submit margin-bottom-20">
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
                                <th class="vcenter text-center" width="10%">@lang('english.SL_NO')</th>
                                <th class="vcenter text-center">@lang('english.GUARD') @lang('english.NAME')</th>
                                <th class="vcenter text-center">@lang('english.COMMANDAR') @lang('english.NAME')
                                </th>
                                <th class="vcenter text-center">@lang('english.COMMANDAR') @lang('english.ANSAR_VDP_ID')
                                </th>
                                <th class="vcenter text-center">@lang('english.COMMANDAR') @lang('english.MOBILE_NO')
                                </th>
                                @if (Helper::isPermissionExists('guard-to-commander.edit') ||
                                        Helper::isPermissionExists('guard-to-commander.destroy'))
                                    <th class="td-actions text-center vcenter" width="15%">
                                        @lang('english.ACTION')</th>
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
                                        <td class="vcenter text-center" width='20%'>
                                            {{ $target->commandarGuard->guard_name ?? null }}
                                        </td>
                                        <td class="vcenter text-center">{{ $target->member->name_bn }}
                                        </td>
                                        <td class="vcenter text-center">
                                            @if ($target->member->project_id == 1)
                                                {{ $target->member->ansar_id }}
                                            @else
                                                {{ $target->member->vdp_id }}
                                            @endif
                                        </td>
                                        <td class="vcenter text-center" width='20%'>
                                            {{ $target->mobile_no }}
                                        </td>

                                        @if (Helper::isPermissionExists('guard-to-commander.edit') ||
                                                Helper::isPermissionExists('guard-to-commander.destroy'))
                                            <td class="text-center vcenter">
                                                <div>
                                                    {{ Form::open(['url' => url('guard-to-commander/' . $target->id), 'id' => 'delete', 'method' => 'DELETE']) }}
                                                    {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}

                                                    @if (Helper::isPermissionExists('guard-to-commander.edit'))
                                                        <a class="btn btn-xs btn-primary tooltips"
                                                            title="Edit"
                                                            href="{{ URL::to('guard-to-commander/' . $target->id . '/edit' . Helper::queryPageStr($qpArr)) }}">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    @endif
                                                    @if (Helper::isPermissionExists('guard-to-commander.destroy'))
                                                        <button class="btn btn-xs btn-danger tooltips"
                                                            title="Delete" type="submit"
                                                            data-placement="top" data-rel="tooltip"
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
                                    <td colspan="9" class="vcenter">@lang('english.NO_DATA_FOUND')</td>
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
