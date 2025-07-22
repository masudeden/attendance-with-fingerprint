@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="icon-badge"></i></i>@lang('english.UPDATE') @lang('english.ASSIGN_COMMANDAR')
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

                {!! Form::hidden('id', $guard_to_commander->id) !!}

                <div class="form-body">
                    <div class="row">
                        <div class="col-md-10">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="guardId">@lang('english.GUARD_LIST')
                                    :<span class="text-danger">* </span></label>
                                <div class="col-md-6">
                                    {!! Form::select('guard_id', $guardList, $guard_to_commander->guard_api_parent_key, [
                                        'id' => 'guardId',
                                        'class' => 'form-control js-source-states',
                                        'disabled' => 'disabled',
                                    ]) !!}
                                    {!! Form::hidden('guard_id', $guard_to_commander->guard_api_parent_key) !!}
                                    <span class="text-danger">{{ $errors->first('guard_id') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="ansarId">@lang('english.ANSAR_VDP_ID')
                                    :<span class="text-danger"> *</span></label>
                                <div class="col-md-6">
                                    {!! Form::text(
                                        'ansar_id',
                                        $guard_to_commander->member->ansar_id ?? ($guard_to_commander->member->vdp_id ?? null),
                                        [
                                            'id' => 'ansarId',
                                            'class' => 'form-control',
                                            'autocomplete' => 'off',
                                        ],
                                    ) !!}
                                    <span class="text-danger">{{ $errors->first('ansar_id') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="mobileNo">@lang('english.MOBILE_NO')
                                    :<span class="text-danger"> *</span></label>
                                <div class="col-md-6">
                                    {!! Form::text('mobile_no', $guard_to_commander->mobile_no, [
                                        'id' => 'mobileNo',
                                        'class' => 'form-control',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('mobile_no') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center">
                        <span class="label label-danger">{{ trans('english.NOTE') }}</span>
                        If you change the Ansar/VDP ID or mobile no, a password will be sent to the
                        provided mobile number
                    </div>
                </div>

                @php
                    $mobileNo = $guard_to_commander->mobile_no;
                    $loginMessages = session('login_messages', []);
                @endphp

                @if (isset($loginMessages[$mobileNo]))
                    <div class="alert text-center">
                        <strong>Mobile:</strong> {{ $loginMessages[$mobileNo]['username'] }} <br>
                        <strong>Password:</strong> {{ $loginMessages[$mobileNo]['password'] }}
                    </div>
                @endif

                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-offset-5 col-md-7 col-xs-offset-3 col-xs-9">
                            <button class="btn btn-circle green send-password-btn" type="button">
                                <i class="fa fa-check"></i> @lang('english.UPDATE')
                            </button>
                            <a href="{{ URL::to('/guard-to-commander' . Helper::queryPageStr($qpArr)) }}"
                                class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>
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
                $('#otpVerify').prop("disabled", true);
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
                $('#otpVerify').prop(
                    "disabled", false);
            }
        });
    });
</script>
