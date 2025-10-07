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
                            <i class="icon-badge"></i>@lang('english.ASSIGN') @lang('english.GUARD_WISE_MEMBER')
                        </div>
                    </div>
                    <div class="portlet-body">
                        <!-- Begin Filter-->

                        {!! Form::open([
                            'group' => 'form',
                            'url' => '#',
                            'class' => 'form-horizontal',
                            'id' => 'submitForm',
                        ]) !!}
                        {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                        <div class="row margin-top-10">
                            <div class="form-group">
                                <label class="col-md-4 control-label">{{ trans('english.PROJECT') }}
                                    :<span class="required"> *</span></label>
                                <div class="col-md-4">
                                    {{ Form::select('project_id', $projectList, Request::get('project_id'), ['class' => 'form-control dopdownselect', 'id' => 'projectId']) }}
                                    <span class="help-block text-danger">
                                        {{ $errors->first('project_id') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="row margin-top-10">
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
                        </div>

                        <div class="row margin-top-15">
                            <div class="col-md-8">
                                <div id="showMember"></div>
                            </div>
                            <div class="col-md-4 preview-list-block">
                                <div class="preview-section">
                                    <p class="text-center"> @lang('english.CHECKED_ITEM_OVERVIEW')
                                    </p>
                                    <div id="showData">
                                        <!-- The data list will be inserted here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->

    <script type="text/javascript">
        var options = {
            closeButton: true,
            debug: false,
            positionClass: "toast-bottom-right",
            onclick: null
        };

        $(document).on("change", "#projectId", function() {
            var projectId = $("#projectId").val();

            $('.preview-section, #showMember').css({
                'display': 'none'
            });

            $.ajax({
                url: "{{ URL::to('assign-guard-wise-member/get-guard') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    project_id: projectId
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('#guardId').html(res.html);
                    $('.tooltips').tooltip();
                    $(".js-source-states").select2();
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

        $(document).on("change", "#guardId", function() {
            var projectId = $("#projectId").val();
            var guardId = $("#guardId").val();

            if (guardId == '') {
                $('.preview-section, #showMember').css({
                    'display': 'none'
                });
                return false;
            }

            $.ajax({
                url: "{{ URL::to('assign-guard-wise-member/get-member') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    project_id: projectId,
                    guard_id: guardId
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('.preview-section').css('display', 'block');
                    $('#showMember').css('display', 'block');
                    $('#showMember').html(res.html);
                    $('#showData').html(res.prevWardlist);
                    $('.tooltips').tooltip();
                    $(".js-source-states").select2();
                    App.unblockUI();
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    //    App.unblockUI();
                }
            }); //ajax
            App.unblockUI();
        });
    </script>
@stop
