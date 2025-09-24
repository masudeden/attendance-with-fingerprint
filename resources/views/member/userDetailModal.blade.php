<div class="modal-content user-details-modal-content" id="modal-content">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}" alt="featured Image" />
    </span>

    <div class="modal-header clone-modal-header">
        <div class="col-md-11 col-xs-10">
            <h4 class="modal-title">@lang('english.MEMBER_DETAILS')&nbsp;
                {{-- <a href="{{ URL::to('users/getUserInfo/' . $data->id . '?view=print') }}" title="Print"
                    target="_blank" class="btn btn-info label-success tooltips rounded-0 print"><i
                        class="fa fa-print"></i></a> --}}
            </h4>
        </div>
        <div class="col-md-1 col-xs-2">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>
    <div class="modal-body user-info">
        <div class="user-photo">
            @if (isset($data->photo))
                <img src="{{ asset($data->photo) }}" alt="{{ $data->name }}">
            @else
                <img src="{{ URL::to('/') }}/public/img/unknown.png" alt="{{ $data->name }}">
            @endif
        </div>

        <div class="row user-details-container">
            <div class="col-md-5 modal-label-title">
                <p><span>@lang('english.NAME')</span>:
                    {{ !empty($data->name_en) ? $data->name_en : 'N/A' }}</p>

                <p><span>@lang('english.MEMBER_GROUP')</span>:
                    {{ isset($data->memberGroup) ? $data->memberGroup->name : 'N/A' }}
                </p>
                <p><span>@lang('english.USERNAME')</span>:
                    {{ !empty($data->username) ? $data->username : 'N/A' }}</p>

                <p><span>@lang('english.MOBILE_NO')</span>:
                    {{ !empty($data->mobile_no) ? $data->mobile_no : 'N/A' }}</p>
                <p><span>@lang('english.OTP') @lang('english.MOBILE_NO')</span>:
                    {{ !empty($data->mobile_no) ? $data->mobile_no : 'N/A' }}</p>
                @if ($data->member_group_id == 8)
                    <p><span>@lang('english.NID')</span>:
                        {{ !empty($data->nid_no) ? $data->nid_no : 'N/A' }}</p>
                    <p>
                        @php
                            $id = 'N/A';
                            $title = 'Member ID';
                            if ($data->vdp_id) {
                                $title = 'VDP ID';
                                $id = $data->vdp_id;
                            } elseif ($data->ansar_id) {
                                $title = 'Ansar ID';
                                $id = $data->ansar_id;
                            } elseif ($data->employee_id) {
                                $title = 'Employee ID';
                                $id = $data->employee_id;
                            }
                        @endphp
                        <span>{{ $title }}</span>: {{ $id }}
                    </p>
                @endif

            </div>

            <div class="col-md-5 modal-label-title">
                @if ($data->member_group_id == 8)
                    <p><span>@lang('english.FATHER_NAME')</span>:
                        {{ !empty($data->father_name) ? $data->father_name : 'N/A' }}</p>
                    <p><span>@lang('english.MOTHER_NAME')</span>:
                        {{ !empty($data->mother_name) ? $data->mother_name : 'N/A' }}</p>
                @endif

                <p><span>@lang('english.ATTENDANCE_TYPE')</span>:
                    {{ isset($data->attendanceType) ? $data->attendanceType->name : 'Not Required' }}
                </p>

                <p><span>@lang('english.PROJECT')</span>:<br>
                    @if (!empty($data->projects))
                        @foreach ($data->projects as $project)
                            <span class="badge badge-primary text-bold">{{ $project->title }}</span>
                        @endforeach
                    @endif
                </p>


                <p><span>@lang('english.STATUS')</span>:
                    @if ($data->status == '1')
                        <span class="label label-success">@lang('english.ACTIVE')</span>
                    @elseif ($data->status == '2')
                        <span class="label label-warning">@lang('english.INACTIVE')</span>
                    @elseif ($data->status == '3')
                        <span class="label label-warning">@lang('english.ALUMNI')</span>
                    @endif
                </p>

            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" data-dismiss="modal" data-placement="left"
            class="btn red pull-right tooltips border-radius-10" title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
    </div>

    <span class="bottom-left">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_left.png') }}" alt="featured Image" />
    </span>
    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_right.png') }}" alt="featured Image" />
    </span>

</div>

<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {
        $(".tooltips").tooltip();
    });
</script>
