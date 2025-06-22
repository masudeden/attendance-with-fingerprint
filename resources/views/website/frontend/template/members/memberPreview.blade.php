
<div class="modal-content">

    <span class="preview-top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}" alt="featured Image" />
    </span>
    <span class="preview-top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}" alt="featured Image" />
    </span>

    <div class="main-content apply-card member-profile-view members-preview members-preview-mobile-view">
        <div class="modal-header margin-bottom-25">
            <div class="col-md-11 text-center">
                <h3 class="modal-title bold">@lang('bangla.MEMBER_DETAILS')</h3>
            </div>
            <div class="col-md-1">
                <button type="button" data-bs-dismiss="modal" data-placement="left"
                    class="btn red pull-right tooltips border-radius-10"
                    title="@lang('bangla.CLOSE_THIS_POPUP')">@lang('bangla.DO_CLOSE')</button>
            </div>
        </div>

        <div class="">
            <div class="row">
                <div class="col-md-12">
                    <div class="portlet portlet-sortable box green green-color-style">
                        <div class="portlet-title ui-sortable-handle">
                            <div class="caption">
                                <i class="fa fa-info-circle"></i>@lang('bangla.BASIC_INFORMATION')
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
                                                {{ $nidInfoResponse['nameEn'] ?? null }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>@lang('bangla.NAME')
                                                (@lang('bangla.BANGLA'))</td>
                                            <td class="text-bold">

                                                {{ $nidInfoResponse['name'] ?? null }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>@lang('bangla.FATHERS_NAME')</td>
                                            <td class="text-bold">
                                                {{ $nidInfoResponse['father'] ?? null }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>@lang('bangla.MOTHERS_NAME')</td>
                                            <td class="text-bold">
                                                {{ $nidInfoResponse['mother'] ?? null }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>@lang('bangla.DATE_OF_BIRTH')</td>
                                            <td class="text-bold">
                                                {{ !empty($nidInfoResponse['dateOfBirth']) ? Helper::formatDateFull($nidInfoResponse['dateOfBirth']) : '' }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>

                                <div class="col-md-6 table-responsive">
                                    <table class="table table-bordered">
                                        <tr>
                                            <td>@lang('bangla.NID_NO')</td>
                                            <td class="text-bold">
                                                {{ $nidInfoResponse['nationalId'] ?? null }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>@lang('bangla.PHONE_NO')</td>
                                            <td class="text-bold">
                                                {{ $memberNidInfo['mobile_no'] ?? null }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>@lang('bangla.EMAIL')</td>
                                            <td class="text-bold">
                                                {{ $email ?? __('bangla.N_A') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>@lang('bangla.GENDER')</td>
                                            <td class="text-bold">
                                                {!! !empty($getGenderList[$genderId]) ? $getGenderList[$genderId] : null !!}
                                            </td>
                                        </tr>
                                        @if (!empty($ansarId))
                                            <tr>
                                                <td>@lang('bangla.ANSAR_ID')</td>
                                                <td class="text-bold">
                                                    {!! !empty($ansarId) ? $ansarId : null !!}
                                                </td>
                                            </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>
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
                                                {{ $nidInfoResponse['permanentAddress']['division'] ?? __('bangla.N_A') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>@lang('bangla.DISTRICT')</td>
                                            <td class="text-bold">
                                                {{ $nidInfoResponse['permanentAddress']['district'] ?? __('bangla.N_A') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                @lang('bangla.UPAZILA')
                                            </td>
                                            <td class="text-bold">
                                                {{ $nidInfoResponse['permanentAddress']['upozila'] ?? __('bangla.N_A') }}
                                            </td>
                                        </tr>
                                        @if (
                                            $memberNidInfo['permanent_address_type'] == 1 &&
                                                empty($nidInfoResponse['permanentAddress']['cityCorporationOrMunicipality']))
                                            <tr>
                                                <td>@lang('bangla.UNION')</td>
                                                <td class="text-bold">
                                                    {{ $nidInfoResponse['permanentAddress']['unionOrWard'] ?? __('bangla.N_A') }}
                                                </td>
                                            </tr>
                                        @elseif ($memberNidInfo['permanent_address_type'] == 2)
                                            <tr>
                                                <td>@lang('bangla.CITY_CORPORATION')</td>
                                                <td class="text-bold">
                                                    {{ $nidInfoResponse['permanentAddress']['cityCorporationOrMunicipality'] ?? __('bangla.N_A') }}
                                                </td>
                                            </tr>
                                        @elseif (
                                            $memberNidInfo['permanent_address_type'] == 3 ||
                                                !empty($nidInfoResponse['permanentAddress']['cityCorporationOrMunicipality']))
                                            <tr>
                                                <td>@lang('bangla.POURASHAVA')</td>
                                                <td class="text-bold">
                                                    {{ $nidInfoResponse['permanentAddress']['cityCorporationOrMunicipality'] ?? __('bangla.N_A') }}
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
                                                {{ isset($memberNidInfo['post_office']) ? $memberNidInfo['post_office'] : __('bangla.N_A') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>@lang('bangla.WARD')</td>

                                            @if ($memberNidInfo['ward_matched'] == 1)
                                                <td class="text-bold">
                                                    {{ $wardList[$memberNidInfo['ward_id']] ?? __('bangla.N_A') }}
                                                </td>
                                            @else
                                                @if (
                                                    $memberNidInfo['permanent_address_type'] == 1 &&
                                                        empty($nidInfoResponse['permanentAddress']['cityCorporationOrMunicipality']))
                                                    <td class="text-bold">
                                                        {{ $nidInfoResponse['permanentAddress']['wardForUnionPorishod'] ?? __('bangla.N_A') }}
                                                    </td>
                                                @else
                                                    <td class="text-bold">
                                                        {{ $nidInfoResponse['permanentAddress']['unionOrWard'] ?? __('bangla.N_A') }}
                                                    </td>
                                                @endif
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>@lang('bangla.VILLAGE_OR_AREA')</td>
                                            <td class="text-bold">
                                                {{ isset($memberNidInfo['village']) ? $memberNidInfo['village'] : __('bangla.N_A') }}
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
                                                {{ ($sameAsPermanent == 1 ? $nidInfoResponse['permanentAddress']['division'] : $divisionName) ?? __('bangla.N_A') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>@lang('bangla.DISTRICT')</td>
                                            <td class="text-bold">
                                                {{ ($sameAsPermanent == 1 ? $nidInfoResponse['permanentAddress']['district'] : $districtName) ?? __('bangla.N_A') }}
                                            </td>
                                        </tr>
                                        @if ($sameAsPermanent == 1)
                                            <tr>
                                                <td>
                                                    @lang('bangla.UPAZILA')
                                                </td>
                                                <td class="text-bold">
                                                    {{ $nidInfoResponse['permanentAddress']['upozila'] ?? __('bangla.N_A') }}
                                                </td>
                                            </tr>
                                            @if (
                                                $memberNidInfo['permanent_address_type'] == 1 &&
                                                    empty($nidInfoResponse['permanentAddress']['cityCorporationOrMunicipality']))
                                                <tr>
                                                    <td>@lang('bangla.UNION')</td>
                                                    <td class="text-bold">
                                                        {{ $nidInfoResponse['permanentAddress']['unionOrWard'] ?? __('bangla.N_A') }}
                                                    </td>
                                                </tr>
                                            @elseif ($memberNidInfo['permanent_address_type'] == 2)
                                                <tr>
                                                    <td>@lang('bangla.CITY_CORPORATION')</td>
                                                    <td class="text-bold">
                                                        {{ $nidInfoResponse['permanentAddress']['cityCorporationOrMunicipality'] ?? __('bangla.N_A') }}
                                                    </td>
                                                </tr>
                                            @elseif (
                                                $memberNidInfo['permanent_address_type'] == 3 ||
                                                    !empty($nidInfoResponse['permanentAddress']['cityCorporationOrMunicipality']))
                                                <tr>
                                                    <td>@lang('bangla.POURASHAVA')</td>
                                                    <td class="text-bold">
                                                        {{ $nidInfoResponse['permanentAddress']['cityCorporationOrMunicipality'] ?? __('bangla.N_A') }}
                                                    </td>
                                                </tr>
                                            @endif
                                        @else
                                            @if ($presentAddressType == 1)
                                                <tr>
                                                    <td>@lang('bangla.UNION')</td>
                                                    <td class="text-bold">
                                                        {{ $unionName ?? __('bangla.N_A') }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if ($presentAddressType == 2)
                                                <tr>
                                                    <td>@lang('bangla.CITY_CORPORATION')</td>
                                                    <td class="text-bold">
                                                        {{ $CityCorporationName ?? __('bangla.N_A') }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if ($presentAddressType == 3)
                                                <tr>
                                                    <td>@lang('bangla.POURASHAVA')</td>
                                                    <td class="text-bold">
                                                        {{ $pourashavaName ?? __('bangla.N_A') }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($CityCorporationName) && empty($pourashavaName))
                                                <tr>
                                                    <td>
                                                        @lang('bangla.THANA')
                                                    </td>
                                                    <td class="text-bold">
                                                        {{ $thanaName ?? __('bangla.N_A') }}
                                                    </td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <td>
                                                        @lang('bangla.UPAZILA')
                                                    </td>
                                                    <td class="text-bold">
                                                        {{ $upazilaName ?? __('bangla.N_A') }}
                                                    </td>
                                                </tr>
                                            @endif
                                        @endif
                                    </table>
                                </div>

                                <div class="col-md-6 table-responsive">
                                    <table class="table table-bordered">
                                        <tr>
                                            <td>@lang('bangla.POST_OFFICE')</td>
                                            <td class="text-bold">
                                                {{ ($sameAsPermanent == 1 ? $memberNidInfo['post_office'] : $postOffice) ?? __('bangla.N_A') }}
                                            </td>
                                        </tr>
                                        @if ($sameAsPermanent == 1)
                                            <tr>
                                                <td>@lang('bangla.WARD')</td>

                                                @if ($memberNidInfo['ward_matched'] == 1)
                                                    <td class="text-bold">
                                                        {{ $wardList[$memberNidInfo['ward_id']] ?? __('bangla.N_A') }}
                                                    </td>
                                                @else
                                                    @if (
                                                        $memberNidInfo['permanent_address_type'] == 1 &&
                                                            empty($nidInfoResponse['permanentAddress']['cityCorporationOrMunicipality']))
                                                        <td class="text-bold">
                                                            {{ $nidInfoResponse['permanentAddress']['wardForUnionPorishod'] ?? __('bangla.N_A') }}
                                                        </td>
                                                    @else
                                                        <td class="text-bold">
                                                            {{ $nidInfoResponse['permanentAddress']['unionOrWard'] ?? __('bangla.N_A') }}
                                                        </td>
                                                    @endif
                                                @endif
                                            </tr>
                                        @else
                                            <tr>
                                                <td>@lang('bangla.WARD')</td>
                                                <td class="text-bold">
                                                    {{ $wardName ?? __('bangla.N_A') }}
                                                </td>
                                            </tr>
                                        @endif

                                        <tr>
                                            <td>@lang('bangla.VILLAGE_OR_AREA')</td>
                                            <td class="text-bold">
                                                {{ ($sameAsPermanent == 1 ? $memberNidInfo['village'] : $village) ?? __('bangla.N_A') }}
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
                                            <th> {{ __('bangla.TITLE') }} </th>
                                            <th> {{ __('bangla.CENTER') }} </th>

                                            <th class="text-center">
                                                {{ __('bangla.CERTIFICATE_NO') }}
                                            </th>
                                            <th> @lang('bangla.TRAINING_START_DATE')</th>
                                            <th> @lang('bangla.TRAINING_END_DATE') </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($trainStatus == 1)
                                            <tr>
                                                <td class="fit">1</td>
                                                <td> {{ $trainingName ?? __('bangla.N_A') }}</td>
                                                <td> {{ $centerName ?? __('bangla.N_A') }}</td>
                                                <td> {{ $certificateNo ?? __('bangla.N_A') }}</td>
                                                <td>{{ Helper::formatDateFull($trainingStartDate) ?? __('bangla.N_A') }}
                                                </td>
                                                <td> {{ Helper::formatDateFull($trainingEndDate) ?? __('bangla.N_A') }}
                                                </td>
                                            </tr>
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
        </div>
        <div class="modal-footer">
            <button type="button" class="btn red border-radius-10"
                data-bs-dismiss="modal">@lang('bangla.DO_CLOSE')</button>
        </div>
    </div>

    <span class="preview-bottom-left">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_left.png') }}" alt="featured Image" />
    </span>
    <span class="preview-bottom-right">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_right.png') }}" alt="featured Image" />
    </span>

</div>
