@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="icon-badge"></i></i>@lang('english.ASSIGN_COMMANDAR')
                </div>
            </div>
            <div class="portlet-body form">
                {!! Form::open([
                    'group' => 'form',
                    'url' => '#',
                    'files' => true,
                    'class' => 'form-horizontal',
                    'id' => 'assignCommander',
                ]) !!}
                {{ csrf_field() }}

                <div class="form-body">
                    <div class="row">
                        <div class="col-md-offset-1 col-md-7">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="guardId">@lang('english.GUARD_LIST')
                                    :<span class="text-danger">* </span></label>
                                <div class="col-md-8">
                                    {!! Form::select('guard_id', $guardList, null, [
                                        'id' => 'guardId',
                                        'class' => 'form-control js-source-states',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('guard_id') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="ansarId">@lang('english.ANSAR_ID')
                                    :<span class="text-danger"> *</span></label>
                                <div class="col-md-8">
                                    {!! Form::text('ansar_id', null, [
                                        'id' => 'ansarId',
                                        'class' => 'form-control',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('ansar_id') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="mobileNo">@lang('english.MOBILE_NO')
                                    :<span class="text-danger"> *</span></label>
                                <div class="col-md-8">
                                    {!! Form::text('mobile_no', null, [
                                        'id' => 'mobileNo',
                                        'class' => 'form-control',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('mobile_no') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 preview-list-block">
                            <div class="configure-preview">
                                <div id="showData">
                                    <!-- The data list will be inserted here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <div class="row">
                        <div class="text-center">
                            <a class="btn btn-circle green send-password-btn">
                                <i class="fa fa-check"></i> @lang('english.PROCEED')
                            </a>
                            <a href="{{ URL::to('/guard-to-commander' . Helper::queryPageStr($qpArr)) }}"
                                class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')
                            </a>
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
@stop

<script src="{{ asset('public/assets/global/plugins/jquery.min.js') }}" type="text/javascript">
</script>

<script type="text/javascript">
    $(document).ready(function() {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).on("change", "#guardId", function() {
            var guardId = $(this).val();
            $('#mobileNo').val('');
            $('#ansarId').val('');

            $.ajax({
                url: "{{ URL::to('guard-to-commander/get-member-list') }}",
                type: "POST",
                dataType: "json",
                data: {
                    guard_id: guardId
                },
                success: function(res) {
                    $('#showData').html(res
                        .guardWiseMemberList);
                    $('.configure-preview').css('display', 'block');
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value[0] +
                                '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON
                            .heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '',
                            options);
                    } else {
                        toastr.error('Error', 'Something went wrong',
                            options);
                    }
                    App.unblockUI();
                }
            });
        });
    });

    $(document).on("click", ".send-password-btn", function() {
        var formData = new FormData($('#assignCommander')[0]);
        $.ajax({
            url: "{{ URL::to('guard-to-commander/send-password') }}",
            type: "POST",
            datatype: 'json',
            cache: false,
            contentType: false,
            processData: false,
            data: formData,
            beforeSend: function() {
                $('.send-password-btn').prop("disabled", true);
            },
            success: function(res) {
                toastr.success(res.heading, res.message, options);

                setTimeout(function() {
                    window.location.href =
                        "{{ url('guard-to-commander') }}";
                }, 1000);
                App.unblockUI();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {
                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value[0] +
                            '</li>';
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON
                        .heading, options);
                } else if (jqXhr.status == 401) {
                    toastr.error(jqXhr.responseJSON.message, jqXhr
                        .responseJSON.heading,
                        options);
                } else {
                    toastr.error('Error', 'Something went wrong',
                        options);
                }
                $('.send-password-btn').prop(
                    "disabled", false);
            }
        });
    });

    $(document).on('blur', '#ansarId', function() {
        var ansarId = $(this).val();
        var guardId = $('#guardId').val();

        if (ansarId !== '') {
            $.ajax({
                url: "{{ route('guard-to-commander.verifyAnsar') }}",
                type: "POST",
                dataType: "json",
                data: {
                    ansar_id: ansarId,
                    guard_id: guardId,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                success: function(res) {
                    if (res.status) {
                        $('#mobileNo').val(res.mobile_no);
                    } else {
                        $('#mobileNo').val('');
                        toastr.error(res.message, 'Error');
                    }
                },
                error: function() {
                    toastr.error("Something went wrong.");
                    $('#mobileNo').val('');
                }
            });
        }

        setTimeout(function() {

        }, 1000); // 1000 milliseconds = 1 second
    });
</script>
