<div class="row">
    <div class="col-md-12">
        <table class="table table-bordered table-hover" id="dataTable">
            <thead>
                <tr>
                    <th class="text-center">@lang('english.SL')</th>
                    {{-- <th class="text-center">@lang('english.PROJECT')</th> --}}
                    <th class="text-center">@lang('english.ANSAR_VDP_ID')</th>
                    <th class="text-center">@lang('english.NAME')</th>
                    <th class="text-center">@lang('english.MOBILE_NO')</th>
                    <th class="text-center">@lang('english.NID')</th>
                    <th class="text-center">@lang('english.FATHER_NAME')</th>
                    <th class="text-center">@lang('english.MOTHER_NAME')</th>
                    {{-- <th class="text-center">@lang('english.ACTION')</th> --}}
                </tr>
            </thead>
            <tbody>
                @if (!empty($memberList))
                    @foreach ($memberList as $member)
                        <tr>
                            <td class="vcenter"> {{ $loop->iteration }} </td>
                            {{-- <td class="vcenter"> {{ $member->member->project->title ?? null }} </td> --}}
                            <td class="vcenter">
                                {{ $member->member?->ansar_id ?? ($member->member?->vdp_id ?? '') }}
                            </td>
                            <td class="vcenter">{!! $member->member->name_bn ?? null !!}
                                @if ($member->member?->commander)
                                    <span class="badge bg-success">Commander</span>
                                @endif
                            </td>
                            <td class="vcenter">{!! $member->member->mobile_no ?? null !!}</td>
                            <td class="vcenter">{!! $member->member->nid_no ?? null !!}</td>
                            <td class="vcenter">{!! $member->member->father_name ?? null !!}</td>
                            <td class="vcenter">{!! $member->member->mother_name ?? null !!}</td>
                            {{-- <td class="vcenter text-center">
                                <a href="#"><i class="fas fa-info-circle"></i></a>
                            </td> --}}
                    @endforeach
                @else
                    <tr>
                        <td colspan="10">@lang('english.NO_DATA_FOUND')</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $('#dataTable').DataTable({
            // Optional settings
            paging: true,
            searching: true,
            ordering: true,
            responsive: true
        });
    });
</script>
