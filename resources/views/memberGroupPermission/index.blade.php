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
                            <i class="fa fa-user-lock"></i>@lang('english.ROLE_PERMISSION') (@lang('english.MEMBER_GROUP') @lang('english.LIST'))
                        </div>
                        <div class="actions">
                            @if (Helper::isPermissionExists('member-group-permission.save'))
                                <a href="{{ URL::to('member-group-permission?type=group-wise-user-role') }}" class="btn btn-default btn-sm"
                                    title="Create Group Wise Member Role Permission">
                                    <i class='fa fa-lock'></i> @lang('english.GROUP_WISE_MEMBER_ROLE_PERMISSION')</a>
                                {{-- <a href="{{ URL::to('user-permission?type=multi-user-role') }}" class="btn btn-default btn-sm"
                                    title="Create Multi User Role Permission">
                                    <i class='fa fa-lock'></i> @lang('english.MULTI_USER_ROLE_PERMISSION')</a> --}}
                            @endif
                        </div>
                    </div>
                    <div class="portlet-body">

                        <div class="row">
                            <div class="table-responsive">
                                <div id="modifyTable">

                                    <table class="table table-hover" id="dataTable">
                                        <thead>
                                            <tr>
                                                <th>{{ trans('english.SL_NO') }}</th>
                                                <th style="width: 350px;">{{ trans('english.NAME') }}</th>
                                                <th style="width: 350px;">{{ trans('english.INFO') }}</th>
                                                <th>{{ trans('english.STATUS') }}</th>
                                                <th>{{ trans('english.ORDER') }}</th>
                                                @if (Helper::isPermissionExists('member-group-permission.show'))
                                                    <th class='text-center'>{{ trans('english.ACTION') }}</th>
                                                @endif
                                            </tr>
                                        </thead>

                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- User Details Modal --}}
    <div id="userModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="userModalShow">

            </div>
        </div>

    </div>

    {{-- User Details Modal --}}
    <div id="permissionDetailsModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="permissionDetailsModalShow">

            </div>
        </div>

    </div>
    <!-- END CONTENT BODY -->

    <script type="text/javascript">
        $(document).ready(function() {

        // Initialize DataTable with custom settings
        var table = $('#dataTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ url('member-group-permission') }}", // Ensure this URL is correct
                type: "GET",
                data: function(d) {
                    d.type = 'ajax';
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                        'content') // Include CSRF token
                },

                error: function(xhr, error, code) {
                    console.error('Error fetching data:', error);
                }
            },
            columns: [{
                    data: 'serial', // Use 'serial' instead of 'DT_RowIndex'
                    name: 'serial',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'name',
                    searchable: true,
                    orderable: false,
                },
                {
                    data: 'info',
                    name: 'info',
                    searchable: true,
                    orderable: false,
                },
                {
                    data: 'status',
                    name: 'status',
                    searchable: true,
                    orderable: false,
                },
                {
                    data: 'order',
                    name: 'order',
                    searchable: true,
                    orderable: false,
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
            ],
            order: [
                [1, 'asc'] // Set default ordering by the second column (name)
            ],
            language: {
                search: "", // Hide default search label
                lengthMenu: "_MENU_ Records" // Customize the length menu
            },
            paging: true,
            info: true,
            order: false,
        });



            $("#dataTable_filter input[type='search']").attr("placeholder", "Search here...");
            $('#dataTable_filter').append(
                '<img src="{{ asset('public/img/search_icon.png') }}" id="searchIcon" alt="Search Icon" />'
            );

            $(document).on('click', '.get-permission-info', function(e) {
                e.preventDefault();
                var userId = $(this).data('id');

                $.ajax({
                    url: "{{ URL::to('member-group-permission/') }}" + '/' + userId,
                    type: "GET",
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        member_group_id: userId,
                    },

                    success: function(response) {
                        $('#permissionDetailsModalShow').html(''); // blank before load.
                        $('#permissionDetailsModalShow').html(response.html); // load here
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        $('#permissionDetailsModalShow').html(
                            '<i class="fa fa-info-sign"></i> Something went wrong, Please try again...'
                        );
                    }
                });

            });


        });
    </script>
@stop
