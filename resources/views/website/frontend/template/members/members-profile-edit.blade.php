@include('website.layouts.header')

<div class="text-center bg-image banner member-dashboard-breadcrumb">
    <div class="">
        <div class="justify-content-right">

            <div class="text-white container mb-3">

                <div class="row">
                    <div class="col-md-12  d-flex justify-content-end">
                        <span class="breadcrumb-custom brd-common">
                            <a class="text-primary" href="{{ URL::to('/') . '/' }}"><i
                                    class="fa fa-home"></i>
                                @lang('bangla.HOME')</a> >> <a class="text-primary"
                                href="{{ URL::to('/members-dashboard') . '/' }}">
                                @lang('bangla.MEMBER_DASHBOARD')</a> >>
                            @lang('bangla.UPDATE_PROFILE')
                        </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7 dashboard-left-part">
                        <span class="header-title-only text-end">
                            <h1 class="mb-3 text-white">@lang('bangla.UPDATE_PROFILE')</h1>
                        </span>
                    </div>
                    <div class="col-md-5 d-flex justify-content-end dashboard-right-part">
                        @include('website.frontend.template.members.members-dashboard-breadcrumb')
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


<div class="main-content become-a-member-body members-profile">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/other_page/top_left_shape.png') }}"
            alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/other_page/top_right_shape.png') }}"
            alt="featured Image" />
    </span>

    <div class="container">
        <div class="row justify-content-center member-request-div">
            <div class="step-4-other-info" id="otherInfo">

                <div class="apply-card">

                    <span class="profile-top-left">
                        <img class=""
                            src="{{ asset('public/img/other_page/member-profile/profile_left_top.png') }}"
                            alt="" />
                    </span>
                    <span class="profile-top-right">
                        <img class=""
                            src="{{ asset('public/img/other_page/member-profile/profile_right_top.png') }}"
                            alt="" />
                    </span>

                    {!! Form::open([
                        'group' => 'form',
                        'url' => '',
                        'files' => true,
                        'class' => 'form-horizontal',
                        'id' => 'profileUpdateForm',
                    ]) !!}
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><a class="btn btn-modify-green"
                                        href="{{ URL::to('/') . '/members-other-info-edit' }}">
                                        @lang('bangla.UPDATE_LOGIN_CREDENTIALS') <i
                                            class="fa fa-pen"></i>
                                    </a></label>
                            </div>

                            <div class="form-group input-group">
                                <label class="col-md-10"
                                    for="toggleDisableCheckbox">@lang('bangla.SAME_AS_PERMANENT_ADDRESS')?</label>
                                <div class="col-md-2 md-checkbox has-success">
                                    {!! Form::checkbox(
                                        'same_as_permanent_address',
                                        1,
                                        $memberPresentAddressInfo->same_as_permanent == '1' ? true : '',
                                        [
                                            'id' => 'toggleDisableCheckbox',
                                            'class' => 'md-check',
                                        ],
                                    ) !!}
                                    <label for="toggleDisableCheckbox">
                                        <span class="inc"></span>
                                        <span class="check mark-caheck"></span>
                                        <span class="box mark-caheck"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="addressType">@lang('bangla.PRESENT') @lang('bangla.ADDRESS_TYPE')
                                    :<span class="text-danger"> *</span></label>
                                {!! Form::select('present_address_type', $addressTypeList, $addressType, [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'addressType',
                                ]) !!}
                                <span class="text-danger"
                                    id="presentAddressTypeError">{{ $errors->first('present_address_type') }}</span>
                            </div>
                        </div>


                    </div>

                    <fieldset class="present-address-fieldset">
                        <p class="address-info-title">@lang('bangla.PRESENT_ADDRESS_INFORMATION')
                          </p>

                        <div class="row">
                            <div class="col-md-6 division-block">
                                <div class="form-group">
                                    <label for="divisionId">@lang('bangla.DIVISION') :<span
                                            class="text-danger">
                                            *</span></label>
                                    {!! Form::select(
                                        'division_id',
                                        $divisionList,
                                        $memberPresentAddressInfo->division_id ?? '',
                                        [
                                            'class' => 'form-control js-source-states',
                                            'id' => 'divisionId',
                                        ],
                                    ) !!}
                                    <span class="text-danger"
                                        id="divisionIdError">{{ $errors->first('division_id') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 district-block">
                                <div class="form-group">
                                    <label for="districtId">@lang('bangla.DISTRICT') :<span
                                            class="text-danger">
                                            *</span></label>
                                    {!! Form::select(
                                        'district_id',
                                        $districtList,
                                        $memberPresentAddressInfo->district_id ?? '',
                                        [
                                            'class' => 'form-control js-source-states',
                                            'id' => 'districtId',
                                        ],
                                    ) !!}
                                    <span class="text-danger"
                                        id="districtIdError">{{ $errors->first('district_id') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 city-corporation-block">
                                <div class="form-group">
                                    <label for="cityCorporationId">@lang('bangla.CITY_CORPORATION') :<span
                                            class="text-danger">
                                            *</span></label>
                                    {!! Form::select(
                                        'city_corporation_id',
                                        $cityCorporationList,
                                        $memberPresentAddressInfo->city_corporation_id ?? '',
                                        [
                                            'class' => 'form-control js-source-states',
                                            'id' => 'cityCorporationId',
                                        ],
                                    ) !!}
                                    <span class="text-danger"
                                        id="cityCorporationIdError">{{ $errors->first('city_corporation_id') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 upazila-block">
                                <div class="form-group">
                                    <label for="upazilaId">@lang('bangla.UPAZILA') :<span
                                            class="text-danger">
                                            *</span></label>
                                    {!! Form::select('upazila_id', $upazilaList, $memberPresentAddressInfo->upazila_id ?? '', [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'upazilaId',
                                    ]) !!}
                                    <span class="text-danger"
                                        id="upazilaIdError">{{ $errors->first('upazila_id') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 thana-block">
                                <div class="form-group">
                                    <label for="thanaId">@lang('bangla.THANA') :<span
                                            class="text-danger">
                                            *</span></label>
                                    {!! Form::select('thana_id', $thanaList, $memberPresentAddressInfo->upazila_id ?? '', [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'thanaId',
                                    ]) !!}
                                    <span class="text-danger"
                                        id="thanaIdError">{{ $errors->first('thana_id') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 pourashava-block">
                                <div class="form-group">
                                    <label for="pourashavaId">@lang('bangla.POURASHAVA') :<span
                                            class="text-danger">
                                            *</span></label>
                                    {!! Form::select(
                                        'pourashava_id',
                                        $pourashavaList,
                                        $memberPresentAddressInfo->pourashava_id ?? '',
                                        [
                                            'class' => 'form-control js-source-states',
                                            'id' => 'pourashavaId',
                                        ],
                                    ) !!}
                                    <span class="text-danger"
                                        id="pourashavaIdError">{{ $errors->first('pourashava_id') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 union-block">
                                <div class="form-group">
                                    <label for="unionId">@lang('bangla.UNION') :<span
                                            class="text-danger">
                                            *</span></label>
                                    {!! Form::select('union_id', $unionList, $memberPresentAddressInfo->union_id ?? '', [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'unionId',
                                    ]) !!}
                                    <span class="text-danger"
                                        id="unionIdError">{{ $errors->first('union_id') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 post-office-block">
                                <div class="form-group">
                                    <label for="postOffice">@lang('bangla.POST_OFFICE') :<span
                                            class="text-danger">
                                            *</span></label>
                                    <input type="text" name="post_office"
                                        value="{{ $memberPresentAddressInfo->post_office ?? '' }}"
                                        class="form-control" id="postOffice"
                                        placeholder="Enter your post office, postal code">
                                    <span class="text-danger"
                                        id="postOfficeError">{{ $errors->first('post_office') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 ward-block">
                                <div class="form-group">
                                    <label for="wardId">@lang('bangla.WARD') :<span
                                            class="text-danger">
                                            *</span></label>
                                    {!! Form::select('ward_id', $wardList, $memberPresentAddressInfo->ward_id ?? '', [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'wardId',
                                    ]) !!}
                                    <span class="text-danger"
                                        id="wardIdError">{{ $errors->first('ward_id') }}</span>
                                </div>
                            </div>

                        </div>
                        <div class="row">

                            <div class="col-md-12 village-block">
                                <div class="form-group">
                                    <label for="village">@lang('bangla.VILLAGE_OR_AREA') :<span
                                            class="text-danger">
                                            *</span></label>
                                    <input type="text" name="village"
                                        value="{{ $memberPresentAddressInfo->village ?? '' }}"
                                        class="form-control" id="village"
                                        placeholder="Enter your village or area">

                                    <span class="text-danger"
                                        id="villageError">{{ $errors->first('village') }}</span>
                                </div>
                            </div>
                        </div>

                    </fieldset>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group margin-bottom-30">
                                <label for="photo">@lang('bangla.PHOTO') :<span
                                        class="text-danger">
                                    </span></label>
                                <div class="col text-center">
                                    <div class="fileinput fileinput-new"
                                        data-provides="fileinput">
                                        <div class="fileinput-preview thumbnail"
                                            data-trigger="fileinput"
                                            style="width: auto; height: 150px;">
                                            @if (
                                                !empty(Auth::guard('members')->user()->photo) &&
                                                    Storage::disk('public')->exists(Auth::guard('members')->user()->photo))
                                                <img src="{{ asset('public/storage/' . Auth::guard('members')->user()->photo) }}"
                                                    alt="">
                                            @else
                                                <img src="{{ asset('public/img/unknown.png') }}"
                                                    alt="">
                                            @endif
                                        </div>
                                        <div>
                                            <span class="btn default btn-file">
                                                <span class="fileinput-new"> @lang('bangla.SELECT_IMAGE') </span>
                                                <span class="fileinput-exists"> @lang('bangla.DO_CHANGE') </span>
                                                {{ Form::file('photo', ['id' => 'photo', 'class' => 'photo']) }}
                                                {!! Form::hidden(
                                                    'photo',
                                                    !empty(Auth::guard('members')->user()->photo) ? Auth::guard('members')->user()->photo : null,
                                                    [
                                                        'class' => 'prevPhoto',
                                                    ],
                                                ) !!}
                                            </span>

                                            @if (!empty(Auth::guard('members')->user()->photo))
                                                <a href="javascript:;" class="btn red remove-btn"
                                                    data-dismiss="fileinput">
                                                    {{ trans('bangla.REMOVE') }}
                                                </a>
                                            @else
                                                <a href="javascript:;"
                                                    class="btn red fileinput-exists"
                                                    data-dismiss="fileinput">
                                                    {{ trans('bangla.REMOVE') }} </a>
                                            @endif
                                        </div>
                                    </div>
                                    <br>
                                    <span class="help-block text-danger"
                                        id="photoError">{{ $errors->first('photo') }}</span>

                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group margin-bottom-30 ">
                                <label for="signature">@lang('bangla.SIGNATURE') :<span
                                        class="text-danger">
                                    </span></label>
                                <div class="col text-center">
                                    <div class="fileinput fileinput-new"
                                        data-provides="fileinput">
                                        <div class="fileinput-preview thumbnail"
                                            data-trigger="fileinput"
                                            style="width: auto; height: 150px;">
                                            @if (
                                                !empty(Auth::guard('members')->user()->signature) &&
                                                    Storage::disk('public')->exists(Auth::guard('members')->user()->signature))
                                                <img src="{{ asset('public/storage/' . Auth::guard('members')->user()->signature) }}"
                                                    alt="">
                                            @else
                                                <img src="{{ asset('public/img/no-image.png') }}"
                                                    alt="">
                                            @endif
                                        </div>
                                        <div>
                                            <span class="btn default btn-file">
                                                <span class="fileinput-new"> @lang('bangla.SELECT_IMAGE') </span>
                                                <span class="fileinput-exists"> @lang('bangla.DO_CHANGE') </span>
                                                {{ Form::file('signature', ['id' => 'signature', 'class' => 'signature']) }}
                                                {!! Form::hidden(
                                                    'signature',
                                                    !empty(Auth::guard('members')->user()->signature)
                                                        ? Auth::guard('members')->user()->signature
                                                        : null,
                                                    [
                                                        'class' => 'prevSignature',
                                                    ],
                                                ) !!}
                                            </span>
                                            @if (!empty(Auth::guard('members')->user()->signature))
                                                <a href="javascript:;" class="btn red remove-btn"
                                                    data-dismiss="fileinput">
                                                    {{ trans('bangla.REMOVE') }}
                                                </a>
                                            @else
                                                <a href="javascript:;"
                                                    class="btn red fileinput-exists"
                                                    data-dismiss="fileinput">
                                                    {{ trans('bangla.REMOVE') }} </a>
                                            @endif
                                        </div>
                                    </div>
                                    <br>
                                    <span class="help-block text-danger"
                                        id="signatureError">{{ $errors->first('signature') }}</span>

                                </div>
                            </div>
                        </div>

                        <div class="clearfix margin-top-10">
                            <span class="label text-danger"><i
                                    class="fas fa-exclamation-triangle"></i></span>
                            {{ trans('bangla.PROFILE_IMAGE_DESCRIPTION') }}
                        </div>
                    </div>

                    <div class="form-group cnt-btn-div form-btn-all d-flex justify-content-center">
                        <a href="{{ route('members.profile') }}"
                            class="btn btn-sm btn-modify cancel-btn-ash text-center">
                            @lang('bangla.CANCEL') <i class="fa fa-ban"></i>
                        </a>
                        <button type="button" id="updateProfile"
                            class="btn bg-success btn-modify button-animated">@lang('bangla.DO_UPDATE')
                            <i class="fa fa-check"></i></button>
                    </div>

                    {!! Form::close() !!}

                    {{-- wave loader --}}
                    @include('website.frontend.template.members.loaderWave')


                    <span class="profile-bottom-left">
                        <img class=""
                            src="{{ asset('public/img/other_page/member-profile/profile_left_bottom.png') }}"
                            alt="" />
                    </span>
                    <span class="profile-bottom-right">
                        <img class=""
                            src="{{ asset('public/img/other_page/member-profile/profile_right_bottom.png') }}"
                            alt="" />
                    </span>


                </div>

            </div>
        </div>
    </div>

    <span class="bottom-left">
        <img class="" src="{{ asset('public/img/other_page/bottom_left_shape.png') }}"
            alt="featured Image" />
    </span>
    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/other_page/bottom_right_shape.png') }}"
            alt="featured Image" />
    </span>

</div>

<script type="text/javascript">
    $(document).ready(function() {
        $('#toggleDisableCheckbox').change(function() {
            if ($(this).is(':checked')) {
                $('#addressType, #unionId, #divisionId, #cityCorporationId, #districtId, #upazilaId, #thanaId, #pourashavaId, #unionid, #postOffice, #wardId, #village')
                    .prop('disabled', true).addClass('readonly-block');
            } else {
                $('#addressType, #unionId, #divisionId, #cityCorporationId, #districtId, #upazilaId, #thanaId, #pourashavaId, #unionid, #postOffice, #wardId, #village')
                    .prop('disabled', false).removeClass(
                        'readonly-block');
            }
        }).trigger('change'); // <-- This ensures the logic runs on page load
    });

    $(document).on("click", ".remove-btn", function() {
        $('.prev-featured-image').val('');
        $('.prev-upload-file').val('');

    });

    $(document).on("change", "#divisionId", function() {
        var divisionId = $("#divisionId").val();
        $('#districtId').html('<option value="">@lang('bangla.SELECT_DISTRICT_OPT')</option>');
        $('#cityCorporationId').html('<option value="">@lang('bangla.SELECT_CITY_CORPORATION_OPT')</option>');
        $('#upazilaId').html('<option value="">@lang('bangla.SELECT_UPAZILA_OPT')</option>');
        $('#thanaId').html('<option value="">@lang('bangla.SELECT_THANA_OPT')</option>');
        $('#pourashavaId').html('<option value="">@lang('bangla.SELECT_POURASHAVA_OPT')</option>');
        $('#unionId').html('<option value="">@lang('bangla.SELECT_UNION_OPT')</option>');
        $('#wardId').html('<option value="">@lang('bangla.SELECT_WARD_OPT')</option>');

        $.ajax({
            url: "{{ URL::to('members/get-district') }}",
            type: "POST",
            dataType: "json",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                division_id: divisionId,
            },
            beforeSend: function() {
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                $('#districtId').html(res.html);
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

    $(document).on("change", "#districtId", function() {

        var districtId = $("#districtId").val();
        var addressType = $('#addressType').val();

        $('#upazilaId').html('<option value="">@lang('bangla.SELECT_UPAZILA_OPT')</option>');
        $('#thanaId').html('<option value="">@lang('bangla.SELECT_THANA_OPT')</option>');
        $('#unionId').html('<option value="">@lang('bangla.SELECT_UNION_OPT')</option>');
        $('#wardId').html('<option value="">@lang('bangla.SELECT_WARD_OPT')</option>');
        $('#pourashavaId').html('<option value="">@lang('bangla.SELECT_POURASHAVA_OPT')</option>');

        var url = "{{ URL::to('members/get-upazila') }}";
        if (addressType == 2) {
            var url = "{{ URL::to('members/get-city-corporation') }}";
        }

        $.ajax({
            url: url,
            type: "POST",
            dataType: "json",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                district_id: districtId
            },
            beforeSend: function() {
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                if (addressType == 2) {
                    $('#cityCorporationId').html(res.html);
                } else {
                    $('#upazilaId').html(res.html);
                }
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

    $(document).on("change", "#upazilaId", function() {

        var upazilaId = $("#upazilaId").val();
        var districtId = $("#districtId").val();
        var addressType = $('#addressType').val();

        $('#unionId').html('<option value="">@lang('bangla.SELECT_UNION_OPT')</option>');
        $('#wardId').html('<option value="">@lang('bangla.SELECT_WARD_OPT')</option>');

        var url = "{{ URL::to('members/get-union') }}";
        if (addressType == 3) {
            var url = "{{ URL::to('members/get-pourashava') }}";
        }

        $.ajax({
            url: url,
            type: "POST",
            dataType: "json",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                upazila_id: upazilaId,
                district_id: districtId,
                from: 'edit'
            },
            beforeSend: function() {
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                if (addressType == 3) {
                    $('#pourashavaId').html(res.html);
                } else {
                    $('#unionId').html(res.html);
                }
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

    $(document).on("change", "#unionId, #thanaId, #pourashavaId", function() {

        var unionId = $("#unionId").val();
        var cityCorporationId = $("#cityCorporationId").val();
        var thanaId = $("#thanaId").val();
        var pourashavaId = $("#pourashavaId").val();
        var addressType = $('#addressType').val();

        $.ajax({
            url: "{{ URL::to('members/get-ward') }}",
            type: "POST",
            dataType: "json",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                union_id: unionId,
                city_corporation_id: cityCorporationId,
                thana_id: thanaId,
                pourashava_id: pourashavaId,
                address_type: addressType,
            },
            beforeSend: function() {
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                $('#wardId').html(res.html);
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

    $(document).on("change", "#cityCorporationId", function() {

        var cityCorporationId = $("#cityCorporationId").val();

        $.ajax({
            url: "{{ URL::to('members/get-thana') }}",
            type: "POST",
            dataType: "json",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                city_corporation_id: cityCorporationId,
            },
            beforeSend: function() {
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                $('#thanaId').html(res.html);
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


    $(document).on("click", "#updateProfile", function() {
        var options = {
            closeButton: true,
            debug: false,
            positionClass: "toast-top-right",
            onclick: null
        };

        // Gather form data
        var formData = new FormData($('#profileUpdateForm')[0]);

        $.ajax({
            url: "{{ URL::to('members-profile-update') }}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                    'content')
            },
            type: "POST",
            datatype: 'json',
            cache: false,
            contentType: false,
            processData: false,
            data: formData,
            beforeSend: function() {
                $('.loading-wave').removeClass('display-none');
                $('#updateProfile').prop("disabled", true);
            },
            success: function(res) {
                toastr.success(res.data, res.message, options);
                window.location.href = 'members-profile';
            },
            error: function(jqXhr, ajaxOptions, thrownError) {

                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value +
                            '</li> ';
                    });

                    // Clear previous errors
                    $('#presentAddressTypeError').text('');
                    $('#divisionIdError').text('');
                    $('#districtIdError').text('');
                    $('#cityCorporationIdError').text('');
                    $('#upazilaIdError').text('');
                    $('#thanaIdError').text('');
                    $('#pourashavaIdError').text('');
                    $('#unionIdError').text('');
                    $('#wardIdError').text('');
                    $('#postOfficeError').text('');
                    $('#villageError').text('');
                    $('#photoError').text('');
                    $('#signatureError').text('');

                    // Display errors
                    if (errors.present_address_type) {
                        $('#presentAddressTypeError').text(errors
                            .present_address_type[0]);
                    }
                    if (errors.division_id) {
                        $('#divisionIdError').text(errors.division_id[0]);
                    }
                    if (errors.district_id) {
                        $('#districtIdError').text(errors.district_id[0]);
                    }
                    if (errors.city_corporation_id) {
                        $('#cityCorporationIdError').text(errors
                            .city_corporation_id[0]);
                    }
                    if (errors.upazila_id) {
                        $('#upazilaIdError').text(errors.upazila_id[0]);
                    }
                    if (errors.thana_id) {
                        $('#thanaIdError').text(errors.thana_id[0]);
                    }
                    if (errors.pourashava_id) {
                        $('#pourashavaIdError').text(errors.pourashava_id[0]);
                    }
                    if (errors.union_id) {
                        $('#unionIdError').text(errors.union_id[0]);
                    }
                    if (errors.ward_id) {
                        $('#wardIdError').text(errors.ward_id[0]);
                    }
                    if (errors.post_office) {
                        $('#postOfficeError').text(errors.post_office[0]);
                    }
                    if (errors.village) {
                        $('#villageError').text(errors.village[0]);
                    }
                    if (errors.photo) {
                        $('#photoError').text(errors.photo[0]);
                    }
                    if (errors.signature) {
                        $('#signatureError').text(errors.signature[0]);
                    }


                    // toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                    //     options);
                } else {
                    toastr.error('Error', 'Something went wrong',
                        options);
                }
                $('#updateProfile').prop("disabled", false);
                $('.loading-wave').addClass('display-none');
            }
        });


    });


    function toggleAddressBlocks() {
        // Hide all blocks initially
        $('.present-address-fieldset, .division-block, .district-block, .city-corporation-block, .upazila-block, .union-block, .thana-block, .pourashava-block, .ward-block, .village-block, .post-office-block')
            .hide();

        // Get the selected address type
        var addressType = $('#addressType').val();

        // Show relevant blocks based on the selected address type
        if (addressType == 1) {
            $('.present-address-fieldset, .division-block, .district-block, .upazila-block, .union-block, .ward-block, .village-block, .post-office-block')
                .show();
        } else if (addressType == 2) {
            $('.present-address-fieldset, .division-block, .district-block, .city-corporation-block, .thana-block, .ward-block, .village-block, .post-office-block')
                .show();
        } else if (addressType == 3) {
            $('.present-address-fieldset, .division-block, .district-block, .upazila-block, .pourashava-block, .ward-block, .village-block, .post-office-block')
                .show();
        }
    }

    // Run on page load
    toggleAddressBlocks();

    // Run on change of address type
    $('#addressType').change(function() {
        toggleAddressBlocks();
        // Trigger change event on #divisionId
        $('#divisionId').trigger('change');
    });
</script>
@include('website.layouts.footer')
