<div class="row margin-bottom-15">
    @if (Helper::isPermissionExists('union-to-ward.saveWard'))
        <div class="col-md-2 col-xs-12">
            <div class="from-group relate-input">
                <input type="text" class="form-control integer-only" id="fromData">
                <span class="">to</span>
                <input type="text" class="form-control integer-only" id="toData">
            </div>
        </div>
        <div class="col-md-2 col-xs-12">
            <div class="relate-action-button">
                <button type="button" class="btn btn-sm btn-primary relate-button"
                    id="setData">@lang('english.RELATE')</button>
                <div class="reset-button">
                    <button type="button" class="btn btn-sm btn-success unchecked-button"
                        id="resetData">@lang('english.UNCHECKED')</button>
                </div>
            </div>
        </div>
    @endif
</div>
<table class="table table-hover" id="dataTable">
    <thead>
        <tr>
            {{-- @if (Helper::isPermissionExists('union-to-ward.saveWard')) --}}
                <th>
                    <div class="md-checkbox has-success">
                        {!! Form::checkbox('check_all', 1, false, [
                            'id' => 'checkAll',
                            'class' => 'md-check ward-check',
                        ]) !!}
                        <label for="checkAll">
                            <span class="inc"></span>
                            <span class="check mark-caheck"></span>
                            <span class="box mark-caheck"></span>
                        </label>
                    </div>
                </th>
            {{-- @endif --}}
            <th class="text-center">@lang('english.SL_NO')</th>
            <th class="text-center">@lang('english.NAME')</th>
            <th class="text-center">@lang('english.USERNAME')</th>
            <th class="text-center">@lang('english.ANSAR_VDP_ID')</th>
        </tr>
    </thead>
    <tbody>
        @php $sl= 1; @endphp
        @if (!$member->isEmpty())
            @foreach ($member as $value)
            
                <?php
                $checked = '';
                if (!empty($previousWardDataArr)) {
                    if (in_array($value->member_id, $previousWardDataArr)) {
                        $checked = 'checked';
                    } else {
                        $checked = '';
                    }
                }
                ?>
                <tr>
                    {{-- @if (Helper::isPermissionExists('union-to-ward.saveWard')) --}}
                        <td class="vcenter">
                            <div class="md-checkbox has-success tooltips">
                                {!! Form::checkbox('ward_id[]', $value->id, $checked, [
                                    'id' => 'ward-' . $value->id,
                                    'class' => 'md-check ward-checkbox',
                                ]) !!}
                                <label for="ward-{{ $value->id }}">
                                    <span class="inc"></span>
                                    <span class="check mark-caheck"></span>
                                    <span class="box mark-caheck"></span>
                                </label>
                            </div>
                        </td>
                    {{-- @endif --}}
                    <td class="vcenter text-center"> {{ $sl++ }} </td>
                    <td class="vcenter text-center"> {{ $value->member->name_en }} </td>
                    <td class="vcenter text-center"> {{ $value->member->username }} </td>
                    <td class="vcenter text-center"> {{ $value->member->ansar_id }}</td>
            @endforeach
        @else
            <tr>
                <td colspan="10">@lang('english.NO_DATA_FOUND')</td>
            </tr>
        @endif
    </tbody>
</table>
<div class="form-actions">
    <div class="row text-center">
        <div class=" col-md-12">
            @if (Helper::isPermissionExists('union-to-ward.saveWard'))
                <button class="btn btn-circle green button-submit" type="submit">
                    <i class="fa fa-check"></i> @lang('english.SUBMIT')
                </button>
                <a href="{!! URL::to('union-to-ward') !!}" class="btn btn-circle btn-outline grey-salsa"><i
                        class="fa fa-ban"></i>
                    @lang('english.CANCEL')
                </a>
            @endif
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {

        var table = $('#dataTable').DataTable();
        $('#setData').on('click', function() {
            var fromData = parseInt($('#fromData').val());
            var toData = parseInt($('#toData').val());

            if (isNaN(fromData) || isNaN(toData) || fromData > toData) {
                alert("Please enter a valid range.");
                return;
            }

            table.rows().every(function() {
                // Get the row's DOM element
                var row = $(this.node());

                row.find('.ward-checkbox').prop('checked', false);

                // Find all checkboxes in the row
                row.find('.ward-checkbox').each(function() {
                    var checkbox = $(this);
                    // var id = parseInt(checkbox.attr('id').replace(
                    //     'ward-', ''));
                    var id = parseInt(checkbox.val());
                    // Check if the ID is in the range
                    if (id >= fromData && id <= toData) {
                        checkbox.prop('checked', true);
                    }
                });
            });
        });

        $('#resetData').on('click', function() {
            $('#fromData').val('');
            $('#toData').val('');
            table.rows().every(function() {
                var row = $(this.node());
                row.find('.ward-checkbox').prop('checked', false);
            });
        });

        $('#checkAll').on('change', function() {
            var isChecked = $(this).is(':checked');
            $('.ward-checkbox').prop('checked', isChecked);
        });

        $('.ward-checkbox').on('change', function() {
            if ($('.ward-checkbox:checked').length === $('.ward-checkbox').length) {
                $('#checkAll').prop('checked', true);
            } else {
                $('#checkAll').prop('checked', false);
            }
        });
    });

    $(document).on('click', '.button-submit', function(e) {
        $(".button-submit").prop('disabled', true);
        e.preventDefault();
        var options = {
            closeButton: true,
            debug: false,
            positionClass: "toast-bottom-right",
            onclick: null,
        };
        // Serialize the form data
        var oTable = $('#dataTable').dataTable();
        var x = oTable.$('input,select').serializeArray();
        $.each(x, function(i, field) {
            $("#submitForm").append(
                $('<input>')
                .attr('type', 'hidden')
                .attr('name', field.name)
                .val(field.value));
        });
        var form_data = new FormData($('#submitForm')[0]);
        swal({
            title: 'Are you sure?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DD6B55',
            confirmButtonText: 'Yes, Save',
            cancelButtonText: 'No, Cancel',
            closeOnConfirm: true,
            closeOnCancel: true
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: "{{ URL::to('union-to-ward/save-ward') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: form_data,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {

                        toastr.success(res, res.message, options);
                        $('input[name="ward_id[]"]').remove();
                        $('#createWardModal').modal('hide');

                        if (res.type === "present") {
                            $('#unionIdp').trigger('change');
                        } else if (res.type === "permanent") {
                            $('#unionId').trigger('change');
                        } else {
                            $('#unionId').trigger('change');
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        $(".button-submit").prop('disabled', false);
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[
                                    0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON
                                .heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '',
                                options);
                        } else {
                            toastr.error('Error',
                                'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            }
        });
    });

    $('#dataTable').dataTable({
        language: {
            search: "",
            lengthMenu: "_MENU_ Records"
        },
        paging: true,
        info: true,
        order: false
    });

    $("#dataTable_filter input[type='search']").attr("placeholder", "Search here...");
    $('#dataTable_filter').append(
        '<img src="{{ asset('public/img/search_icon.png') }}" id="searchIcon" alt="Search Icon" />'
    );
</script>
