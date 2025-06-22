@extends('layouts.default')
@section('content')
    <div class="page-content">
        @include('includes.flash')
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-line-chart"></i>@lang('english.EDIT') @lang('english.IMPORTANT_LINKS')
                        </div>
                    </div>
                    <div class="portlet-body form">
                        {!! Form::model($importantLink, [
                            'route' => ['important-links.update', $importantLink->id],
                            'method' => 'PATCH',
                            'files' => true,
                            'class' => 'form-horizontal',
                        ]) !!}
                        {{ csrf_field() }}
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-offset-1 col-md-7">

                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="title">@lang('english.TITLE') :<span
                                                class="text-danger"> *</span></label>
                                        <div class="col-md-8">
                                            {!! Form::text('title', Request::old('title'), [
                                                'id' => 'title',
                                                'class' => 'form-control',
                                                'autocomplete' => 'off',
                                            ]) !!}
                                            <span class="text-danger">{{ $errors->first('title') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="url">@lang('english.URL') :<span
                                                class="text-danger"> *</span></label>
                                        <div class="col-md-8">
                                            {!! Form::text('url', Request::old('url'), [
                                                'id' => 'url',
                                                'class' => 'form-control',
                                                'autocomplete' => 'off',
                                            ]) !!}
                                            <span class="text-danger">{{ $errors->first('url') }}</span>
                                        </div>
                                    </div>


                                    <div id="order">
                                        <div class="form-group">
                                            <label class="control-label col-md-4" for="order">@lang('english.ORDER') :<span
                                                    class="text-danger"> *</span></label>
                                            <div class="col-md-8">
                                                {!! Form::select('order', $orderList, null, ['class' => 'form-control js-source-states', 'id' => 'order']) !!}
                                                <span class="text-danger">{{ $errors->first('order') }}</span>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="status">@lang('english.STATUS') :</label>
                                        <div class="col-md-8">
                                            {!! Form::select('status', ['1' => __('english.ACTIVE'), '2' => __('english.INACTIVE')], null, [
                                                'class' => 'form-control',
                                                'id' => 'status',
                                            ]) !!}
                                            <span class="text-danger">{{ $errors->first('status') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-4 col-md-8">
                                    <button class="btn btn-circle green" type="submit">
                                        <i class="fa fa-check"></i> @lang('english.SUBMIT')
                                    </button>
                                    <a href="{{ URL::to('/important-links') }}"
                                        class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>
                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
                <!-- END BORDERED TABLE PORTLET-->
            </div>
        </div>
    </div>

@stop
