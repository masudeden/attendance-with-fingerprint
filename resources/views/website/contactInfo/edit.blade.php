@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-road"></i>@lang('english.UPDATE_CONTACT')
                </div>
            </div>
            <div class="portlet-body form">
                {!! Form::model($target, [
                    'route' => ['contact-info.update', $target->id],
                    'method' => 'PATCH',
                    'files' => true,
                    'class' => 'form-horizontal',
                ]) !!}
                {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                {{ csrf_field() }}
                <div class="form-body">
                    <div class="row">
                        <div class="col-md-12">

                            <div class="form-group">
                                <label class="control-label col-md-3" for="email">@lang('english.EMAIL') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-5">
                                    {!! Form::text('email', null, ['id' => 'email', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="website">@lang('english.WEBSITE') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-5">
                                    {!! Form::text('website', null, ['id' => 'website', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                    <span class="text-danger">{{ $errors->first('website') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="phone">@lang('english.PHONE') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-5">
                                    {!! Form::text('phone', null, ['id' => 'phone', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                    <span class="text-danger">{{ $errors->first('phone') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="hotline">@lang('english.HOTLINE') :<span
                                        class="text-danger"></span></label>
                                <div class="col-md-5">
                                    {!! Form::text('hotline', null, ['id' => 'hotline', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                    <span class="text-danger">{{ $errors->first('hotline') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="address">@lang('english.ADDRESS') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-5">
                                    {!! Form::text('address', null, ['id' => 'address', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                    <span class="text-danger">{{ $errors->first('address') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3"> @lang('english.SIGNATURE'): </label>

                                <div class="col-md-5 fileinput fileinput-new" data-provides="fileinput">
                                    <div class="fileinput-preview thumbnail" data-trigger="fileinput"
                                        style="width: 200px; height: 150px;">
                                        @if (!empty($target->photo))
                                            <img src="{{ URL::to('/') }}/public/uploads/signature/{{ $target->photo }}"
                                                alt="" />
                                        @else
                                            <img src="{{ URL::to('/') }}/public/img/no-image.png" alt="">
                                        @endif
                                    </div>
                                    <div>
                                        <span class="btn default btn-file">
                                            <span class="fileinput-new">@lang('english.SELECT_SIGNATURE') </span>
                                            <span class="fileinput-exists"> @lang('english.CHANGE') </span>
                                            <input type="file" name="photo">
                                            {!! Form::hidden('prev_photo', !empty($target->photo) ? $target->photo : null, [
                                                'class' => 'prev-featured-image',
                                            ]) !!}
                                        </span>
                                        @if (!empty($target->photo))
                                            <a href="javascript:;" class="btn red remove-btn" data-dismiss="fileinput">
                                                @lang('english.REMOVE') </a>
                                        @else
                                            <a href="javascript:;" class="btn red fileinput-exists"
                                                data-dismiss="fileinput">
                                                @lang('english.REMOVE') </a>
                                        @endif

                                        <div class=""><span class="text-danger">{{ $errors->first('photo') }}</span>
                                        </div>
                                    </div>

                                    <div class="clearfix margin-top-10">
                                        <span class="label label-danger">{{ trans('english.NOTE') }}</span>
                                        {{ trans('english.SIGNATURE_IMAGE_DESCRIPTION') }}
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="gEmbed">@lang('english.GMAP_EMBED_CODE') :</label>
                                <div class="col-md-5">
                                    {!! Form::textarea('google_emed', !empty($target->google_emed) ? $target->google_emed : '', [
                                        'id' => 'gEmbed',
                                        'class' => 'form-control',
                                        'size' => '30x5',
                                        'autocomplete' => 'off',
                                        'placeholder' => __('english.GMAP_EMBED_CODE_PLACEHOLDER'),
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('address') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="gEmbed">@lang('english.MAP_VIEW') :</label>
                                <div class="=col-md-5  map-view width-full">
                                    {{-- {!! !empty($target->google_emed) ? $target->google_emed : '' !!} --}}
                                    <iframe src=" {!! !empty($target->google_emed) ? $target->google_emed : '' !!}" width="40%" height="220" frameborder="0"
                                        style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"
                                        allow="geolocation" referrerpolicy="no-referrer" sandbox="allow-scripts">
                                    </iframe>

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
                                <a href="{{ URL::to('/contact-info' . Helper::queryPageStr($qpArr)) }}"
                                    class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>
                            </div>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>



        <script type="text/javascript">
            $(document).on("click", ".remove-btn", function() {
                $('.prev-featured-image').val('');
                $('.prev-upload-file').val('');

            });
        </script>
    @stop
