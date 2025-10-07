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
                            <i class="icon-badge"></i>{{ trans('english.UPDATE') }} @lang('english.GUARD')
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::model($guard, ['route' => ['guard.update', $guard->id], 'method' => 'PUT', 'class' => 'form-horizontal', 'files' => true, 'id' => 'update']) }}
                        {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                        <div class="form-body">
                            <div class="row">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label">{{ trans('english.UPAZILA') }}
                                                :<span class="required"> *</span></label>
                                            <div class="col-md-8">
                                                {{ Form::select('upazila_id', $upazilaList, Request::get('upazila_id'), ['class' => 'form-control dopdownselect', 'id' => 'upazilaId']) }}
                                                <div class="clearfix margin-top-10">
                                                    <span class="label label-danger">@lang('english.FORMAT')</span>
                                                    Upazila/Thana > District > Division
                                                </div>
                                                <span class="help-block text-danger">
                                                    {{ $errors->first('upazila_id') }}</span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label">{{ trans('english.PROJECT') }}
                                                :<span class="required"> *</span></label>
                                            <div class="col-md-8">
                                                {{ Form::select('project_id', $projectList, Request::get('project_id'), ['class' => 'form-control dopdownselect', 'id' => 'projectId']) }}
                                                <span class="help-block text-danger">
                                                    {{ $errors->first('project_id') }}</span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label">{{ trans('english.NAME') }}
                                                :<span class="required"> *</span></label>
                                            <div class="col-md-8">
                                                {{ Form::text('name', old('name', $guard->guard_name), ['id' => 'name', 'class' => 'form-control', 'placeholder' => '']) }}
                                                <span class="help-block text-danger">
                                                    {{ $errors->first('name') }}</span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label">{{ trans('english.ADDRESS') }}
                                                :</label>
                                            <div class="col-md-8">
                                                {{ Form::text('address', Request::get('address'), ['id' => 'address', 'class' => 'form-control', 'placeholder' => '']) }}
                                                <span class="help-block text-danger">
                                                    {{ $errors->first('address') }}</span>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label">{{ trans('english.CONTACT_NO') }}
                                                :</label>
                                            <div class="col-md-8">
                                                {{ Form::text('contact_no', Request::get('contact_no'), ['id' => 'contactNo', 'class' => 'form-control', 'placeholder' => '']) }}
                                                <span class="help-block text-danger">
                                                    {{ $errors->first('contact_no') }}</span>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label">{{ trans('english.STATUS') }}
                                                :<span class="required"> *</span></label>
                                            <div class="col-md-8">
                                                {!! Form::select(
                                                    'status',
                                                    ['1' => __('english.ACTIVE'), '0' => __('english.INACTIVE')],
                                                    '1',
                                                    [
                                                        'class' => 'form-control js-source-states',
                                                        'id' => 'statusId',
                                                    ],
                                                ) !!}
                                                <span
                                                    class="help-block text-danger">{{ $errors->first('status') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-4 col-md-8">
                                    <button type="submit"
                                        class="btn btn-circle green">{{ trans('english.SUBMIT') }}</button>
                                    <a href="{{ URL::to('guard' . Helper::queryPageStr($qpArr)) }}">
                                        <button type="button"
                                            class="btn btn-circle grey-salsa btn-outline">{{ trans('english.CANCEL') }}</button>
                                    </a>
                                </div>
                            </div>
                        </div>
                        {{ Form::close() }}
                        <!-- END FORM-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->

    <script type="text/javascript">
        $(document).on("submit", '#update', function(e) {
            //This function use for sweetalert confirm message
            e.preventDefault();
            var form = this;
            swal({
                    title: 'Are you sure you want to Submit?',
                    text: '<strong></strong>',
                    type: 'warning',
                    html: true,
                    allowOutsideClick: true,
                    showConfirmButton: true,
                    showCancelButton: true,
                    confirmButtonClass: 'btn-info',
                    cancelButtonClass: 'btn-danger',
                    confirmButtonText: 'Yes, I agree',
                    cancelButtonText: 'No, I do not agree',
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
