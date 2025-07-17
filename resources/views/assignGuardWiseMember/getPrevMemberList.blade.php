@if ($previousDataArr->isNotEmpty())
    <div class="row">
        <h3 class="text-center">
            {{ trans('english.ALREADY_ASSIGNED_WARD_LIST') }}
        </h3>
    </div>
    <div class="table-container">
        <table class="table table-hover preview-data-list">
            <thead>
                <tr>
                    <th class="text-center">@lang('english.SL_NO')</th>
                    <th class="text-center">@lang('english.WARD')</th>
                    <th class="text-center">@lang('english.GEO_CODE')</th>
                </tr>
            </thead>
            <tbody>
                @php $sl= 1; @endphp

                @foreach ($prevMemberList as $value)
                    <tr>
                        <td class="vcenter text-center"> {{ $sl++ }} </td>
                        <td class="vcenter text-center"> {{ $value->member->name_en }} </td>
                        <td class="vcenter text-center"> {{ $value->member->username  }}</td>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="text-center"> {{ count($prevMemberList) }} @lang('english.WARDS_SELECTED')
    </p>
@else
    <div class="no-data-found">
        {!! Helper::load_svg('img/svg/no_wards_selected.svg') !!}
    </div>
@endif
