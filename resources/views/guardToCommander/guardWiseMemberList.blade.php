@if ($guardWiseMemberList->isNotEmpty())
    <h3 class="text-center preview-header">
        @lang('english.GUARD_WISE_MEMBER_LIST')
    </h3>
    <div class="table-container">
        <table class="table table-hover preview-data-list">
            <thead>
                <tr>
                    <th class="text-center">@lang('english.SL_NO')</th>
                    <th class="text-center">@lang('english.ANSAR') @lang('english.NAME')</th>
                    <th class="text-center">@lang('english.ANSAR_ID')</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($guardWiseMemberList as $item)
                    <tr>
                        <td class="vcenter text-center"> {{ $loop->iteration }} </td>
                        <td class="vcenter text-center">{{ $item->member->name_bn ?? 'N/A' }}</td>
                        <td class="vcenter text-center">
                            {{ $item->member?->ansar_id ?? ($item->member?->vdp_id ?? '') }}
                         </td>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="text-center">
        {{ count($guardWiseMemberList) }} @lang('english.MEMBERS') in this guard
    </p>
@else
    <div class="no-data-found">
        {!! Helper::load_svg('img/svg/no_data_found.svg') !!}
    </div>
@endif
