<div class="modal-content user-details-modal-content" id="modal-content">
    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}"
            alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}"
            alt="featured Image" />
    </span>
    <div class="modal-header clone-modal-header margin-bottom-25">
        <div class="col-md-11">
            <h4 class="modal-title">
                @lang('english.ASSIGN_COMMANDAR')
            </h4>
        </div>
        <div class="col-md-1">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>

    {!! Form::open([
        'url' => '#',
        'method' => 'POST',
        'class' => 'form-horizontal form-row-seperated',
        'id' => 'assignCommanderForm',
        'files' => true,
    ]) !!}

    <input type="hidden" name="guard_id" id="memberGuardId" value="{{ $requestData['guard_id'] }}">

    <div class="modal-body">

        <div class="row" style="display: flex; justify-content: center;">
            <div class="col-md-11">

                <div class="form-group">
                    <label class="control-label col-md-4" for="guardId">@lang('english.GUARD_LIST')
                        :<span class="text-danger">* </span></label>
                    <div class="col-md-6">
                        {!! Form::select('guard_id', $guardList, $requestData['guard_id'], [
                            'id' => 'guardId',
                            'class' => 'form-control js-source-states',
                            'disabled' => 'disabled',
                        ]) !!}
                        <span class="text-danger">{{ $errors->first('guard_id') }}</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-4" for="ansarId">@lang('english.ANSAR_ID')
                        :<span class="text-danger"> *</span></label>
                    <div class="col-md-6">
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
                    <div class="col-md-6">
                        {!! Form::text('mobile_no', null, [
                            'id' => 'mobileNo',
                            'class' => 'form-control',
                            'autocomplete' => 'off',
                        ]) !!}
                        <span class="text-danger">{{ $errors->first('mobile_no') }}</span>
                    </div>
                </div>

                <div class="form-row form-actions">
                    <div class="col-md-12 otp-div margin-bottom-10">
                        <button type="button" class="btn green assign-commander"
                            id="commanderAssign"><i class="fa fa-check"></i>
                            {!! __('english.SUBMIT') !!}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {!! Form::close() !!}

    <div class="modal-footer">
        <button type="button" data-dismiss="modal" data-placement="left"
            class="btn red pull-right tooltips border-radius-10"
            title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
    </div>

    <span class="bottom-left">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_left.png') }}"
            alt="featured Image" />
    </span>
    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_right.png') }}"
            alt="featured Image" />
    </span>
</div>

<script type="text/javascript">
    $(document).on('blur', '#ansarId', function() {
        var ansarId = $(this).val();
        var guardId = $('#memberGuardId').val();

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

    $(document).on("click", "#commanderAssign", function() {
        var formData = new FormData($('#assignCommanderForm')[0]);
        $.ajax({
            url: "{{ URL::to('guard-to-commander/send-password') }}",
            type: "POST",
            datatype: 'json',
            cache: false,
            contentType: false,
            processData: false,
            data: formData,
            beforeSend: function() {
                $('#commanderAssign').prop("disabled", true);
            },
            success: function(res) {
                setTimeout(function() {
                    window.location.href =
                        "{{ url('guard-to-commander') }}";
                }, 1000);
                toastr.success(res.heading, res.message, options);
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
                $('#commanderAssign').prop(
                    "disabled", false);
            }
        });
    });
</script>
