@extends('layouts.default')
@section('content')

    <div class="page-content">
        @include('includes.flash')
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-user-lock"></i> @lang('english.GROUP_WISE_MEMBER_ROLE_PERMISSION')
                        </div>
                        <div class="actions">
                            <button type="button" class="btn btn-md purple-studio go-back-btn" onclick="history.back()">
                                <i class="fa fa-arrow-left"></i> @lang('english.CLICK_HERE_TO_GO_BACK')
                            </button>
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <div class="permission-container">
                            <div class="row text-center">

                                {{ Form::open(['role' => 'form', 'method' => 'GET', 'url' => 'member-group-permission', 'filter', 'id' => 'userFilter']) }}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3" for="users">@lang('english.MEMBER_GROUP') :<span
                                                class="text-danger"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('member_group_id', $memberGroupList, request('member_group_id'), ['class' => 'form-control dopdownselect', 'id' => 'userGroupId']) }}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('member_group_id') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-md green btn-outline filter-submit">
                                            <i class="fa fa-search"></i> Next
                                        </button>
                                    </div>
                                </div>
                                {{ Form::close() }}
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        var options = {
            closeButton: true,
            debug: false,
            positionClass: "toast-top-right",
            onclick: null
        };
        $(document).ready(function() {

            var userAllSelected = false;
            $('#userId').multiselect({
                // numberDisplayed: 0,
                enableClickableOptGroups: true,
                // enableCollapsibleOptGroups: true,

                includeSelectAllOption: true,
                buttonWidth: '100%',
                maxHeight: 250,
                nonSelectedText: "@lang('english.SELECT_USERS')",
                enableFiltering: true,
                enableCaseInsensitiveFiltering: true,
                onSelectAll: function() {
                    userAllSelected = true;
                },
                onChange: function() {
                    userAllSelected = false;
                }
            });



            // Toggle visibility of child actions
            $('.parent-item > label').on('click', function() {
                var $parent = $(this).closest('.parent-item');
                $parent.toggleClass('show');

                var $icon = $parent.find('.toggle-icon');
                if ($parent.hasClass('show')) {
                    $icon.removeClass('fa-plus').addClass('fa-minus');
                    $parent.find('.child-actions').slideDown();
                } else {
                    $icon.removeClass('fa-minus').addClass('fa-plus');
                    $parent.find('.child-actions').slideUp();
                }
            });

            // Update the permission count
            function updatePermissionCount() {
                $('.permission-count').each(function() {
                    var totalModules = $(this).data('total');
                    var assignedModules = $(this).data('assigned');

                    // Calculate the number of checked permissions for each root permission
                    var checkedModules = 0;
                    $(this).closest('.panel').find('input[type="checkbox"]:checked').each(function() {
                        checkedModules++;
                    });

                    // Update the count text
                    $(this).text('(' + checkedModules + ' of ' + totalModules + ')');
                });
            }

            // Toggle permission checkboxes
            $('input[name="permissions[]"]').on('change', function() {
                var parentPanel = $(this).closest('.panel');
                var totalModules = parentPanel.find('input[type="checkbox"]').length;
                var assignedModules = parentPanel.find('input[type="checkbox"]:checked').length;

                // Update the count dynamically
                parentPanel.find('.permission-count').text('(' + assignedModules + ' of ' + totalModules +
                    ')');
            });

            // Grant all permissions checkbox
            $('#grant-all').on('change', function() {
                var isChecked = $(this).is(':checked');
                $('input[name="permissions[]"]:not(:disabled)').prop('checked', isChecked);
                updatePermissionCount(); // Update count after granting all permissions
            });

            // Submit permissions via AJAX
            $('#updateUserPermission').on('click', function() {
                var selectedPermissions = [];
                $('input[name="permissions[]"]:checked').each(function() {
                    selectedPermissions.push($(this).val());
                });

                if ($('#grant-all').is(':checked')) {
                    selectedPermissions = [];
                    $('input[name="permissions[]"]:not(:disabled)').each(function() {
                        selectedPermissions.push($(this).val());
                    });
                }

                var userId = $('#userId').val();
                var storeType = $('#storeType').val();
                $('#permissions').val(JSON.stringify(selectedPermissions));


                swal({
                    title: 'Are you sure?',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, Update',
                    cancelButtonText: 'No, cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ URL::to('member-permission/save') }}",

                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                    'content')
                            },
                            method: "POST",
                            cache: false,
                            data: {
                                permissions: JSON.stringify(selectedPermissions),
                                users: userId,
                                store_type: storeType
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                                $('#updateUserPermission').prop("disabled", true);
                            },
                            success: function(res) {
                                toastr.success(res.data, res.message, options);
                                window.location.href = 'user-permission';
                                $('#updateUserPermission').prop("disabled", false);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value + '</li>';
                                    });
                                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.message, '',
                                        options);
                                } else {
                                    toastr.error('Error', 'Something went wrong',
                                        options);
                                }
                                App.unblockUI();
                                $('#updateUserPermission').prop("disabled", false);
                            }
                        });
                    }
                });
            });

            // Initialize the count on page load
            updatePermissionCount();
        });
    </script>

@stop
