@include('website.layouts.header')

<div class="text-center bg-image banner member-dashboard-breadcrumb">
    <div class="">
        <div class="justify-content-right">

            <div class="text-white container mb-3">

                <div class="row">
                    <div class="col-md-12  d-flex justify-content-end">
                        <span class="breadcrumb-custom brd-common">
                            <a class="text-primary" href="{{ URL::to('/') . '/' }}"><i class="fa fa-home"></i>
                                @lang('bangla.HOME')</a> >> <a class="text-primary"
                                href="{{ URL::to('/members-dashboard') . '/' }}">
                                @lang('bangla.MEMBER_DASHBOARD')</a> >>
                            @lang('bangla.MEMBER_PROFILE')
                        </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7 dashboard-left-part">
                        <span class="header-title-only text-end">
                            <h1 class="mb-3 text-white">@lang('bangla.MEMBER_PROFILE')</h1>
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
        <img class="" src="{{ asset('public/img/other_page/top_left_shape.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/other_page/top_right_shape.png') }}" alt="featured Image" />
    </span>

    <div class="container">
        <div class="row justify-content-center member-request-div">
            <div class="step-4-other-info" id="otherInfo">
                <div class="apply-card member-profile-view">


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


                    @include('website.layouts.flash')
                    <div class="row">
                        <div class="col-md-12">
                            <!-- BEGIN PROFILE SIDEBAR -->
                            <div class="row">
                                <div class="col-md-3">
                                    <br>
                                    <!-- PORTLET MAIN -->
                                    <ul class="list-unstyled profile-nav">
                                        <li>
                                            @if (!empty($member->photo) && Storage::disk('public')->exists($member->photo))
                                                <img src="{{ asset('public/storage/' . Auth::guard('members')->user()->photo) }}"
                                                    class="member-profile-photo-full" alt="{{ $member->name ?? '' }}" />
                                            @else
                                                <img src="{{ URL::to('/') }}/public/img/unknown.png"
                                                    class="member-profile-photo-full" alt="{{ $member->name ?? '' }}" />
                                            @endif
                                        </li>
                                    </ul>
                                    <!-- SIDEBAR USER TITLE -->
                                    <div class="profile-usertitle">
                                        <div class="text-center profile-usertitle-name">
                                            {{ $member->name ?? '' }}
                                        </div>
                                        <p></p>
                                    </div>
                                    <!-- END SIDEBAR USER TITLE -->
                                    <!-- END PORTLET MAIN -->
                                </div>
                                <!-- START:: User Basic Info -->
                                <div class="col-md-9">
                                    <br>
                                    <!--<div class="column sortable ">-->
                                    <div class="portlet portlet-sortable box green green-color-style">
                                        <div class="portlet-title ui-sortable-handle">
                                            <div class="caption">
                                                <i class="fa fa-info-circle"></i>@lang('bangla.BASIC_INFORMATION')
                                            </div>
                                            <div class="d-flex justify-content-end">
                                                <a class="btn btn-white-bg member-profile-edit"
                                                    href="{{ URL::to('/') . '/members-profile-edit' }}">
                                                    @lang('bangla.UPDATE_PROFILE') <i class="fa fa-edit"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="portlet-body" style="padding: 8px !important">
                                            <div class="row">
                                                <div class="col-md-6 table-responsive">
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <td>@lang('bangla.NAME')
                                                                (@lang('bangla.ENGLISH'))</td>
                                                            <td class="text-bold">
                                                                {{ $memberNidInfo->name ?? '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('bangla.NAME')
                                                                (@lang('bangla.BANGLA'))</td>
                                                            <td class="text-bold">
                                                                {{ $memberNidInfo->name_bn ?? '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('bangla.FATHERS_NAME')</td>
                                                            <td class="text-bold">
                                                                {{ $memberNidInfo->fathers_name ?? '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('bangla.MOTHERS_NAME')</td>
                                                            <td class="text-bold">
                                                                {{ $memberNidInfo->mothers_name ?? '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('bangla.DATE_OF_BIRTH')</td>
                                                            <td class="text-bold">
                                                                {{ !empty($memberNidInfo->date_of_birth) ? Helper::formatDateFull($memberNidInfo->date_of_birth) : '' }}
                                                            </td>
                                                        </tr>
                                                        @if (!empty($member->vdp_id))
                                                            <tr>
                                                                <td>@lang('bangla.VDP_ID')</td>
                                                                <td class="text-bold">
                                                                    {!! !empty($member->vdp_id) ? $member->vdp_id : '' !!}
                                                                </td>
                                                            </tr>
                                                        @endif

                                                    </table>
                                                </div>

                                                <div class="col-md-6 table-responsive">
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <td>@lang('bangla.NID_NO')</td>
                                                            <td class="text-bold">
                                                                {{ $memberNidInfo->nid_no ?? '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('bangla.PHONE_NO')</td>
                                                            <td class="text-bold">
                                                                {{ $member->mobile_no }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('bangla.EMAIL')</td>
                                                            <td class="text-bold">
                                                                {{ $member->email }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('bangla.GENDER')</td>
                                                            <td class="text-bold">
                                                                {!! !empty($getGenderList[$member->gender]) ? $getGenderList[$member->gender] : null !!}</td>
                                                        </tr>
                                                        @if (!empty($member->ansar_id))
                                                            <tr>
                                                                <td>@lang('bangla.ANSAR_ID')</td>
                                                                <td class="text-bold">
                                                                    {!! !empty($member->ansar_id) ? $member->ansar_id : '' !!}
                                                                </td>
                                                            </tr>
                                                        @endif
                                                        {{-- <tr>
                                                            <td>@lang('english.STATUS')</td>
                                                            <td class="text-bold">
                                                                {{ $member->memberStatus->name ?? '' }}
                                                            </td>
                                                        </tr> --}}
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- END:: User Basic Info -->
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <br>
                            <div class="portlet portlet-sortable box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-info-circle"></i>@lang('bangla.PERMANENT_ADDRESS_INFO')
                                    </div>
                                </div>
                                <div class="portlet-body" style="padding: 8px !important">
                                    <div class="row">
                                        <div class="col-md-6 table-responsive">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <td>@lang('bangla.DIVISION')</td>
                                                    <td class="text-bold">
                                                        {{ $memberPermanentAddressInfo->division_nid ?? 'N/A' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('bangla.DISTRICT')</td>
                                                    <td class="text-bold">
                                                        {{ $memberPermanentAddressInfo->district_nid ?? 'N/A' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        @lang('bangla.UPAZILA')

                                                    </td>
                                                    <td class="text-bold">
                                                        {{ $memberPermanentAddressInfo->upazila_nid ?? 'N/A' }}
                                                    </td>
                                                </tr>

                                                @if ($addressTypePermanent == 1)
                                                    <tr>
                                                        <td>@lang('bangla.UNION')</td>
                                                        <td class="text-bold">
                                                            {{ $memberPermanentAddressInfo->union->name_bn ?? 'N/A' }}
                                                        </td>
                                                    </tr>
                                                @endif
                                                @if ($addressTypePermanent == 2)
                                                    <tr>
                                                        <td>@lang('bangla.CITY_CORPORATION')</td>
                                                        <td class="text-bold">
                                                            {{ $memberPermanentAddressInfo->city_corporation_or_pourashava_nid ?? 'N/A' }}
                                                        </td>
                                                    </tr>
                                                @endif
                                                @if ($addressTypePermanent == 3)
                                                    {{-- {{ dd('h');}} --}}
                                                    <tr>
                                                        <td>@lang('bangla.POURASHAVA')</td>
                                                        <td class="text-bold">
                                                            {{ $memberPermanentAddressInfo->city_corporation_or_pourashava_nid ?? 'N/A' }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            </table>
                                        </div>

                                        <div class="col-md-6 table-responsive">
                                            <table class="table table-bordered">

                                                <tr>
                                                    <td>@lang('bangla.POST_OFFICE')</td>
                                                    <td class="text-bold">
                                                        {{ $memberPermanentAddressInfo->post_office ?? 'N/A' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('bangla.WARD')</td>
                                                    @if (!empty($memberPermanentAddressInfo->ward_id))
                                                        <td class="text-bold">
                                                            {{ $memberPermanentAddressInfo?->ward->name }}
                                                        </td>
                                                    @else
                                                        @if ($addressTypePermanent == 1)
                                                            <td class="text-bold">
                                                                {{ $memberPermanentAddressInfo->ward_for_union_porishod_nid ?? 'N/A' }}
                                                            </td>
                                                        @else
                                                            <td class="text-bold">
                                                                {{ $memberPermanentAddressInfo->union_or_ward_nid ?? 'N/A' }}
                                                            </td>
                                                        @endif
                                                    @endif
                                                </tr>
                                                <tr>
                                                    <td>@lang('bangla.VILLAGE_OR_AREA')</td>
                                                    <td class="text-bold">
                                                        {{ $memberPermanentAddressInfo->village ?? 'N/A' }}
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- END:: User Basic Info -->
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <br>

                            <div class="portlet portlet-sortable box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-info-circle"></i>@lang('bangla.PRESENT_ADDRESS_INFORMATION')
                                    </div>
                                </div>
                                <div class="portlet-body" style="padding: 8px !important">
                                    <div class="row">
                                        <div class="col-md-6 table-responsive">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <td>@lang('bangla.DIVISION')</td>
                                                    <td class="text-bold">
                                                        {{ ($memberPresentAddressInfo->same_as_permanent == 1 ? $memberPermanentAddressInfo?->division_nid : $memberPresentAddressInfo?->division->name_bn) ?? 'N/A' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('bangla.DISTRICT')</td>
                                                    <td class="text-bold">
                                                        {{ ($memberPresentAddressInfo->same_as_permanent == 1 ? $memberPermanentAddressInfo?->district_nid : $memberPresentAddressInfo?->district->name_bn) ?? 'N/A' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        @lang('bangla.UPAZILA')
                                                    </td>
                                                    <td class="text-bold">
                                                        {{ ($memberPresentAddressInfo->same_as_permanent == 1 ? $memberPermanentAddressInfo?->upazila_nid : $memberPresentAddressInfo?->upazila->name_bn) ?? 'N/A' }}
                                                    </td>
                                                </tr>

                                                @if ($addressType == 1)
                                                    <tr>
                                                        <td>@lang('bangla.UNION')</td>
                                                        <td class="text-bold">
                                                            {{ $memberPresentAddressInfo->union->name_bn ?? 'N/A' }}
                                                            {{-- {{ ($memberPresentAddressInfo->same_as_permanent == 1 ? $memberPermanentAddressInfo?->union_nid : $memberPresentAddressInfo?->union->name) ?? 'N/A' }} --}}
                                                        </td>
                                                    </tr>
                                                @endif
                                                @if ($addressType == 2)
                                                    <tr>
                                                        <td>@lang('bangla.CITY_CORPORATION')</td>
                                                        <td class="text-bold">
                                                            {{ $memberPresentAddressInfo->cityCorporation->name_bn ?? '' }}
                                                            {{-- {{ ($memberPresentAddressInfo->same_as_permanent == 1 ? $memberPermanentAddressInfo?->city_corporation_or_pourashava_nid : $memberPresentAddressInfo?->cityCorporation->name) ?? 'N/A' }} --}}
                                                        </td>
                                                    </tr>
                                                @endif
                                                @if ($addressType == 3)
                                                    <tr>
                                                        <td>@lang('bangla.POURASHAVA')</td>
                                                        <td class="text-bold">
                                                            {{ ($memberPresentAddressInfo->same_as_permanent == 1 ? $memberPermanentAddressInfo?->city_corporation_or_pourashava_nid : $memberPresentAddressInfo?->pourashava?->name_bn) ?? 'N/A' }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            </table>
                                        </div>

                                        <div class="col-md-6 table-responsive">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <td>@lang('bangla.POST_OFFICE')</td>
                                                    <td class="text-bold">
                                                        {{ ($memberPresentAddressInfo->same_as_permanent == 1 ? $memberPermanentAddressInfo?->post_office_nid : $memberPresentAddressInfo?->post_office) ?? 'N/A' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('bangla.WARD')</td>


                                                    @if ($memberPresentAddressInfo->same_as_permanent == 1 && $addressTypePermanent == 1)
                                                        <td class="text-bold">
                                                            {{ $memberPermanentAddressInfo->ward_for_union_porishod_nid ?? 'N/A' }}
                                                        </td>
                                                    @elseif($memberPresentAddressInfo->same_as_permanent == 1 && $addressTypePermanent != 1)
                                                        <td class="text-bold">
                                                            {{ $memberPermanentAddressInfo->union_or_ward_nid ?? 'N/A' }}
                                                        </td>
                                                    @else
                                                        <td class="text-bold">
                                                            {{ $memberPresentAddressInfo->ward->name_bn ?? 'N/A' }}
                                                        </td>
                                                    @endif
                                                </tr>
                                                <tr>
                                                    <td>@lang('bangla.VILLAGE_OR_AREA')</td>
                                                    <td class="text-bold">
                                                        {{ ($memberPresentAddressInfo->same_as_permanent == 1
                                                            ? $memberPermanentAddressInfo?->village_nid
                                                            : $memberPresentAddressInfo?->village) ?? 'N/A' }}
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- END:: User Basic Info -->
                    </div>
                    <!-- START:: Training Information -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fas fa-graduation-cap green-color-style-color"></i>@lang('bangla.TRAINING_INFORMATION')
                                    </div>
                                </div>
                                <div class="portlet-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr>
                                                    <th> {{ __('bangla.SERIAL') }} </th>
                                                    <th> {{ __('bangla.NAME') }} </th>
                                                    <th> {{ __('bangla.CENTER') }} </th>
                                                    <th> {{ __('bangla.DESIGNATION') }} </th>

                                                    <th class="text-center">
                                                        {{ __('bangla.CERTIFICATE_NO') }}
                                                    </th>
                                                    <th> @lang('bangla.TRAINING_START_DATE')</th>
                                                    <th> @lang('bangla.TRAINING_END_DATE')</th>
                                                    <th> @lang('bangla.ATTACHMENT') </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($trainingInformation->isNotEmpty())
                                                    @foreach ($trainingInformation as $trainingInfo)
                                                        <tr>
                                                            <td class="fit">
                                                                {{ $loop->iteration }}</td>
                                                            <td>{{ $trainingInfo->training->training_title_bn }}
                                                            </td>
                                                            <td>{{ $trainingInfo->center ?? null }}
                                                            </td>
                                                            <td>{{ $trainingInfo->designation->name ?? null }}
                                                            </td>
                                                            <td>{{ $trainingInfo->certificate_no }}
                                                            </td>
                                                            <td>
                                                                {{ !empty($trainingInfo->training_start_date) ? Helper::formatDateFull($trainingInfo->training_start_date) : '' }}
                                                            </td>
                                                            <td>
                                                                {{ !empty($trainingInfo->training_end_date) ? Helper::formatDateFull($trainingInfo->training_end_date) : '' }}
                                                            </td>
                                                            <td class="text-center">
                                                                @if (!empty($trainingInfo->attachment))
                                                                    <a href="{{ asset('public/storage/' . $trainingInfo->attachment) }}"
                                                                        class="tooltips" title="@lang('bangla.VIEW_ATTACHEMENT')"
                                                                        target="_blank">
                                                                        <i class="far fa-file-pdf"
                                                                            style="color: red;"></i>
                                                                    </a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="8">
                                                            {{ __('bangla.NO_DATA_FOUND') }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END:: Training Information-->

                    <!-- START:: Academic Information -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fas fa-graduation-cap green-color-style-color"></i>@lang('bangla.ACADEMIC_INFORMATION')
                                    </div>
                                </div>
                                <div class="portlet-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr class="">
                                                    <th class="vcenter">
                                                        {{ __('bangla.SERIAL') }} </th>
                                                    <th class="vcenter">
                                                        {{ __('bangla.ACADEMIC_LEVEL') }}
                                                    </th>
                                                    <th class="vcenter">
                                                        {{ __('bangla.INSTITUTE_NAME') }}
                                                    </th>
                                                    <th class="vcenter">
                                                        {{ __('bangla.DEPARTMENT') }}
                                                    </th>
                                                    <th class="vcenter"> {{ __('bangla.YEAR') }}
                                                    <th class="vcenter">
                                                        {{ __('bangla.RESULT') }} </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($academicInformation->isNotEmpty())
                                                    <?php $serial = 1; ?>
                                                    @foreach ($academicInformation as $academicInfo)
                                                        <tr>
                                                            <td class="fit">
                                                                {{ $serial++ }}</td>
                                                            <td>{{ $academicInfo->academicLevel->education_deg_eng }}
                                                            </td>
                                                            <td>{{ $academicInfo->institute_name }}
                                                            </td>
                                                            <td>{{ $academicInfo->department }}
                                                            </td>
                                                            <td>{{ $academicInfo->year }}</td>
                                                            <td>{{ $academicInfo->result }}</td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="8">
                                                            {{ __('bangla.NO_DATA_FOUND') }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END:: Academic Information -->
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
        <img class="" src="{{ asset('public/img/other_page/bottom_left_shape.png') }}" alt="featured Image" />
    </span>
    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/other_page/bottom_right_shape.png') }}"
            alt="featured Image" />
    </span>

</div>

<script type="text/javascript">
    $(function() {
        $(".tooltips").tooltip();
    });
    $(document).on("click", ".remove-btn", function() {
        $('.prev-featured-image').val('');
        $('.prev-upload-file').val('');

    });

    $(document).on("change", "#divisionId", function() {
        var divisionId = $("#divisionId").val();
        $('#districtId').html('<option value="">@lang('english.SELECT_DISTRICT_OPT')</option>');
        $('#cityCorporationId').html('<option value="">@lang('english.SELECT_CITY_CORPORATION_OPT')</option>');
        $('#upazilaId').html('<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');
        $('#thanaId').html('<option value="">@lang('english.SELECT_THANA_OPT')</option>');
        $('#pourashavaId').html('<option value="">@lang('english.SELECT_POURASHAVA_OPT')</option>');
        $('#unionId').html('<option value="">@lang('english.SELECT_UNION_OPT')</option>');
        $('#wardId').html('<option value="">@lang('english.SELECT_WARD_OPT')</option>');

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

        $('#upazilaId').html('<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');
        $('#thanaId').html('<option value="">@lang('english.SELECT_THANA_OPT')</option>');
        $('#unionId').html('<option value="">@lang('english.SELECT_UNION_OPT')</option>');
        $('#wardId').html('<option value="">@lang('english.SELECT_WARD_OPT')</option>');
        $('#pourashavaId').html('<option value="">@lang('english.SELECT_POURASHAVA_OPT')</option>');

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
        var addressType = $('#addressType').val();

        $('#unionId').html('<option value="">@lang('english.SELECT_UNION_OPT')</option>');
        $('#wardId').html('<option value="">@lang('english.SELECT_WARD_OPT')</option>');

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
                upazila_id: upazilaId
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
                location.reload();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {

                if (jqXhr.status == 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    $.each(errors, function(key, value) {
                        errorsHtml += '<li>' + value +
                            '</li> ';
                    });
                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                        options);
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
        $('.present-address-fieldset, .division-block, .district-block, .city-corporation-block, .upazila-block, .union-block, .thana-block, .pourashava-block, .ward-block, .village-block')
            .hide();

        // Get the selected address type
        var addressType = $('#addressType').val();

        // Show relevant blocks based on the selected address type
        if (addressType == 1) {
            $('.present-address-fieldset, .division-block, .district-block, .upazila-block, .union-block, .ward-block, .village-block')
                .show();
        } else if (addressType == 2) {
            $('.present-address-fieldset, .division-block, .district-block, .city-corporation-block, .thana-block, .ward-block, .village-block')
                .show();
        } else if (addressType == 3) {
            $('.present-address-fieldset, .division-block, .district-block, .upazila-block, .pourashava-block, .ward-block, .village-block')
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
