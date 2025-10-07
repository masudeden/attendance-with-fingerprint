@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="icon-badge"></i>@lang('english.DEVICE_BINDING')
                </div>
                <div class="actions">
                    @if (Helper::isPermissionExists('device-binding.create'))
                        <a class="btn btn-default btn-sm create-new"
                            href="{{ URL::to('device-binding/create' . Helper::queryPageStr($qpArr)) }}">
                            @lang('english.BIND_DEVICE')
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
                        'url' => 'device-binding',
                        'filter',
                        'id' => 'deviceBinding',
                        'class' => 'form-horizontal',
                    ]) !!}

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4"
                                for="search">@lang('english.SEARCH')</label>
                            <div class="col-md-8">
                                {!! Form::text('fil_search', Request::get('fil_search'), [
                                    'class' => 'form-control tooltips',
                                    'title' => 'Mobile No \ Device Id',
                                    'placeholder' => 'Mobile No \ Device Id',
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
                                <th class="vcenter text-center">@lang('english.GUARD')</th>
                                <th class="vcenter text-center">@lang('english.MOBILE_NO')</th>
                                <th class="vcenter text-center">@lang('english.DEVICE_ID')</th>
                                @if (Helper::isPermissionExists('device-binding.edit') ||
                                        Helper::isPermissionExists('device-binding.destroy'))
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
                                            {{ $target->deviceGuard?->guard_name }}</td>
                                        <td class="vcenter text-center" width='20%'>
                                            {{ $target->mobile_no }}</td>
                                        <td class="text-center vcenter">{{ $target->device_id }}</td>

                                        @if (Helper::isPermissionExists('device-binding.edit') ||
                                                Helper::isPermissionExists('device-binding.destroy'))
                                            <td class="text-center vcenter">
                                                <div>
                                                    {{ Form::open(['url' => 'device-binding/' . $target->id, 'id' => 'delete', 'method' => 'DELETE']) }}
                                                    {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                                                    @if (Helper::isPermissionExists('device-binding.edit'))
                                                        <a class="btn btn-xs btn-primary tooltips"
                                                            title="Edit"
                                                            href="{{ URL::to('device-binding/' . $target->id . '/edit' . Helper::queryPageStr($qpArr)) }}">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    @endif
                                                    @if (Helper::isPermissionExists('device-binding.destroy'))
                                                        <button class="btn btn-xs btn-danger tooltips"
                                                            title="Delete" type="submit"
                                                            data-placement="top" data-rel="tooltip"
                                                            data-original-title="Delete">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    @endif
                                                    @if (Helper::isPermissionExists('device-bind.assignCommander'))
                                                        <a href="#assignCommandarModal"
                                                            data-guard-id="{{ $target->guard_api_parent_key }}"
                                                            class="btn btn-xs btn-warning tooltips assign-commandar"
                                                            title="Click here for assign Commander"
                                                            id="assignCommandarId">
                                                            <i class="fas fa-user-plus"></i>
                                                        </a>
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

    {{-- Assign Commandar Modal --}}
    <div id="assignCommandarModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="col-md-12" id="viewAssignCommandarModal">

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

        $(document).on("click", "#assignCommandarId", function(e) {
            e.preventDefault();

            var guardId = $(this).data('guard-id');

            $.ajax({
                url: "{{ URL::to('device-bind/assign-commander') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    guard_id: guardId,
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    // Inject HTML content into modal
                    $('#viewAssignCommandarModal').html(res.html);

                    // Show the modal
                    $('#assignCommandarModal').modal('show');
                    $('.js-source-states').select2();
                    App.unblockUI();
                },
                error: function(jqXhr) {
                    App.unblockUI();

                    let heading = jqXhr.responseJSON?.heading || 'Error';
                    let message = jqXhr.responseJSON?.message ||
                        'Something went wrong';

                    if (jqXhr.status === 400 && typeof message === 'object') {
                        let errorsHtml = '';
                        $.each(message, function(key, value) {
                            errorsHtml += '<li>' + value[0] + '</li>';
                        });
                        toastr.error(errorsHtml, heading, options);
                    } else {
                        toastr.error(message, heading, options);
                    }
                }
            });
        });
    </script>
@stop
