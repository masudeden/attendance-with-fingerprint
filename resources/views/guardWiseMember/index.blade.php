@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="icon-badge"></i>@lang('english.GUARD_WISE_MEMBER')
                </div>
                <div class="actions">
                </div>
            </div>
            <div class="portlet-body">
                {!! Form::open([
                    'group' => 'form',
                    'url' => '#',
                    'class' => 'form-horizontal',
                    'id' => 'submitForm',
                ]) !!}
                {{ csrf_field() }}
                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group">
                            <label class="control-label col-md-4" for="guardId">@lang('english.GUARD_LIST')
                                :<span class="text-danger">* </span></label>
                            <div class="col-md-4">
                                {!! Form::select('guard_id', $guardList, null, [
                                    'id' => 'guardId',
                                    'class' => 'form-control js-source-states',
                                    'autocomplete' => 'off',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('guard_list') }}</span>
                            </div>
                        </div>
                        <div id="memberList">

                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $(document).on('change', '#guardId', function() {
            var guardId = $("#guardId").val();

            $.ajax({
                url: "{{ URL::to('guard-wise-member/get-member') }}",
                type: "POST",
                datatype: 'json',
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
                    $("#memberList").html(res.html);
                    $('.tooltips').tooltip();
                    App.unblockUI();
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value[0] + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                    App.unblockUI();
                }
            });
        });
    </script>
@stop
