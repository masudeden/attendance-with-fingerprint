<div class="modal-content user-details-modal-content" id="modal-content">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}" alt="featured Image" />
    </span>

    <div class="modal-header clone-modal-header">
        <div class="col-md-7 text-right">
            <h4 class="modal-title">@lang('english.MEMBER')&nbsp;@lang('english.PROJECT') - @lang('english.USERNAME')&nbsp;@lang('english.SETUP')
            </h4>
            </h4>
        </div>
        <div class="col-md-5">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>
    <div class="modal-body user-info">

        {{-- <div class="row user-details-container"> --}}

        <form id="projectUsernameForm">
            <input type="hidden" name="user_id" id="userId" value="{{ $data->id }}">

            <div class="row user-details-container">
                <div class="col-md-5 modal-label-title">
                    <p><span>@lang('english.FULL_NAME')</span>:
                        {{ !empty($data->name_en) ? $data->name_en : 'N/A' }}
                    </p>
                </div>

                <div class="col-md-5 modal-label-title">
                    <p><span>@lang('english.USERNAME')</span>:
                        {{ !empty($data->username) ? $data->username : 'N/A' }}
                    </p>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>@lang('english.PROJECT')</th>
                                <th>@lang('english.ASSIGN')</th>
                                <th>@lang('english.PROJECT') @lang('english.USERNAME')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $projectWiseUsername = !empty($data->project_wise_username)
                                    ? json_decode($data->project_wise_username, true)
                                    : [];
                                $assignedIds = $assignedProjects->pluck('id')->toArray(); // Project IDs
                                $isSingleAssigned = count($assignedIds) === 1; // Check if only one project assigned
                            @endphp

                            @foreach ($projectList as $projectId => $projectTitle)
                                @php
                                    $isAssigned = in_array($projectId, $assignedIds);

                                    // Default username: project_wise_username if exists, otherwise core username (only if one project is assigned)
                                    if ($isAssigned) {
                                        if ($isSingleAssigned) {
                                            $username = $projectWiseUsername[$projectId] ?? $data->username;
                                        } else {
                                            $username = $projectWiseUsername[$projectId] ?? '';
                                        }
                                    } else {
                                        $username = '';
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $projectTitle }}</td>
                                    <td>
                                        <input type="checkbox" name="projects[]" value="{{ $projectId }}"
                                            class="assign-project-checkbox" {{ $isAssigned ? 'checked' : '' }}>
                                    </td>
                                    <td>
                                        <input type="text" name="project_usernames[{{ $projectId }}]"
                                            value="{{ $username }}" class="form-control project-username-input"
                                            {{ $isAssigned ? '' : 'disabled' }}>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{-- <div class="col-md-8">
                    <span class="text-bold text-center">EMIS all user list</span>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>@lang('english.ASSIGN')</th>
                                <th>@lang('english.NAME')</th>
                                <th>@lang('english.USERNAME')</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <input type="checkbox" name="username" value="ddg-trng"
                                        class="assign-project-checkbox">
                                </td>
                                <td>{{ 'DDG Trng' }}</td>
                                <td>
                                    {{ 'ddg-trng' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div> --}}
            </div>

            @if (Helper::isPermissionExists('member.projectAndUsernameSetup'))
                <div class="form-row mt-3">
                    <div class="col-md-12 text-center">
                        <button type="button" class="btn btn-circle green project-username-update">
                            @lang('english.UPDATE') &nbsp;<i class="fa fa-check"></i>
                        </button>
                    </div>
                </div>
            @endif
        </form>

        {{-- </div> --}}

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
        var options = {
            closeButton: true,
            debug: false,
            positionClass: "toast-top-right",
            onclick: null
        };

        $(document).on('change', '.assign-project-checkbox', function() {
            var $checkbox = $(this);
            var $input = $checkbox.closest('tr').find('.project-username-input');
            var coreUsername = "{{ $data->username }}";

            if ($checkbox.is(':checked')) {
                $input.prop('disabled', false);
                // Restore previously stored value or fallback to core username if empty
                var savedUsername = $input.data('saved-username') || '';
                if (savedUsername.trim() === '') {
                    savedUsername = coreUsername;
                }
                $input.val(savedUsername);
            } else {
                // Save the current username in data attribute before clearing
                $input.data('saved-username', $input.val());
                $input.val('');
                $input.prop('disabled', true);
            }
        });
    });

    $(document).on("click", ".project-username-update", function() {

        var formData = new FormData();

        // Collect user ID
        formData.append('user_id', $('#userId').val());

        // Collect checked projects and usernames
        $('.assign-project-checkbox').each(function() {
            var projectId = $(this).val();
            var username = $('input[name="project_usernames[' + projectId + ']"]').val();

            if ($(this).is(':checked')) {
                formData.append('projects[]', projectId);
                formData.append('project_usernames[' + projectId + ']', username);
            }
        });

        $.ajax({
            url: "{{ URL::to('member/project-and-username-setup') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                $('.project-username-update').prop("disabled", true);
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                $('.project-username-update').prop("disabled", false);
                App.unblockUI();

                toastr.success(res.message, 'Success', options);
                location.reload(); // reload to refresh UI
            },
            error: function(jqXhr) {
                $('.project-username-update').prop("disabled", false);
                App.unblockUI();

                if (jqXhr.status === 422 || jqXhr.status === 400) {
                    var errorsHtml = '';
                    var errors = jqXhr.responseJSON.message;
                    if (Array.isArray(errors)) {
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value + '</li>';
                        });
                    } else {
                        errorsHtml = '<li>' + errors + '</li>';
                    }
                    toastr.error('<ul>' + errorsHtml + '</ul>', 'Validation Error', options);
                } else if (jqXhr.status === 401) {
                    toastr.error(jqXhr.responseJSON.message || 'Unauthorized', 'Error', options);
                } else {
                    toastr.error('Something went wrong', 'Error', options);
                }
            }
        });
    });
</script>
