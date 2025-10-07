<div class="modal-lg modal-dialog">
    <div class="modal-content">
        <div class="modal-header text-center clone-modal-header">
            <button type="button" class="btn btn-circle  white pull-right tooltips" data-dismiss="modal"
                aria-hidden="true">@lang('english.CLOSE')</button>
            <h4 class="modal-title">@lang('english.VIEW_VISIT_DETAILS')</h4>
        </div>
        <div class="modal-body">
            <div class="row">

                <div class="col-md-12" id="manageEvDiv">
                    <div class="table-responsive" style="max-height: 450px;">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="vcenter">@lang('english.SL_NO')</th>
                                    <th class="vcenter text-center">@lang('english.VISITOR')</th>
                                    <th class="text-center vcenter">@lang('english.LOGIN')</th>
                                    {{-- <th class="text-center vcenter">@lang('label.LOGOUT')</th>
                                    <th class="vcenter text-center">@lang('label.DURATION')</th> --}}
                                    <th class="text-center vcenter">@lang('english.IP')</th>
                                    <th class="text-center vcenter">@lang('english.BROWSER')</th>
                                    <th class="text-center vcenter">@lang('english.OS')</th>
                                    {{-- <th class="text-center vcenter">@lang('label.DEVICE')</th> --}}
                                    <th class="text-center vcenter">@lang('english.FEATURED_PAGED')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($targetArr))
                                    <?php
                                    $sl = 0;
                                    ?>
                                    @foreach ($targetArr as $target)
                                        <tr>
                                            <td class="vcenter">{!! ++$sl !!}</td>
                                            <td class="vcenter text-center">{!! isset($userList[$target['user_id']]) ? $userList[$target['user_id']] : '' !!} </td>
                                            <td class="vcenter text-center">{!! Helper::printDateTime($target['login']) !!} </td>
                                            {{-- <td class="vcenter text-center">{!! isset($target['logout']) ? Helper::printDateTime($target['logout']) : '' !!}</td> --}}
                                            {{-- <td class="vcenter text-center">{!! $target['duration'] !!}</td> --}}
                                            <td class="vcenter text-center">
                                                @if ($target['ip'] == '::1' || $target['ip'] == '120.0.0.1')
                                                    @lang('english.LOCALHOST')
                                                @else
                                                    {!! $target['ip'] !!}
                                                @endif
                                            </td>
                                            <td class="vcenter text-center">
                                                <!-- show browser-->
                                                <?php if (isset($browserOsArr[$target['user_id']]['browser'])) { ?>
                                                <img class="browse-info-icon tooltips" width="30" height="30"
                                                    title="{!! $browserOsArr[$target['user_id']]['browser'] !!}"
                                                    src="{{ URL::to('/') }}/public/img/tracker/browsers/{!! isset($browserOsArr[$target['user_id']]['browser'])
                                                        ? $browserOsArr[$target['user_id']]['browser'].'.png'
                                                        : '' !!}"
                                                    alt="{!! $browserOsArr[$target['user_id']]['browser'] !!}" /><br />
                                                <?php } else { ?>
                                                <img class="browse-info-icon tooltips" width="30" height="30"
                                                    title="{!! $browserOsArr[$target['user_id']]['browser'] !!}"
                                                    src="{{ URL::to('/') }}/public/img/tracker/browsers/default_browser"
                                                    alt="{!! $browserOsArr[$target['user_id']]['browser'] !!}" /><br />
                                                <?php } ?>
                                            </td>
                                            <td class="vcenter text-center">
                                                <!-- show operating_system-->
                                                <?php if (isset($browserOsArr[$target['user_id']]['operating_system'])) { ?>
                                                <img class="browse-info-icon tooltips" width="30" height="30"
                                                    title="{!! $browserOsArr[$target['user_id']]['operating_system'] !!}"
                                                    src="{{ URL::to('/') }}/public/img/tracker/os/{!! isset($browserOsArr[$target['user_id']]['operating_system'])
                                                        ? $browserOsArr[$target['user_id']]['operating_system'].'.png'
                                                        : '' !!}"
                                                    alt="{!! $browserOsArr[$target['user_id']]['operating_system'] !!}" /><br />
                                                <?php } else { ?>
                                                <img class="browse-info-icon tooltips" width="30" height="30"
                                                    title="{!! $browserOsArr[$target['user_id']]['operating_system'] !!}"
                                                    src="{{ URL::to('/') }}/public/img/tracker/browsers/default_browser"
                                                    alt="{!! $browserOsArr[$target['user_id']]['operating_system'] !!}" /><br />
                                                <?php } ?>
                                            </td>

                                            {{-- <td class="vcenter text-center">
                                                <!-- show device-->

                                            </td> --}}
                                            <td class="vcenter text-center">
                                                @if (!empty($target['pageArr']))
                                                    <?php $i = 1; ?>
                                                    @foreach ($target['pageArr']['pages'] as $key => $pages)
                                                        <?php if ($i <= 2) { ?>
                                                        @if ($pages != 'dashboard-generateDashboard')
                                                            <i class="fa fa-arrow-right"></i>
                                                            {!! $pages ?? null !!}<br />
                                                        @endif
                                                        <?php };
                                $i++;
                                ?>
                                                    @endforeach
                                                    <!-- page arr contain three or more page than show more page label -->
                                                    @if (count($target['pageArr']['pages']) > 2)
                                                        <br />
                                                        <a href="#morePages" role="button" class="btn blue more-page"
                                                            data-toggle="modal"
                                                            data-id="{!! $target['id'] !!}">@lang('english.MORE_PAGES')</a>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="7" class="vcenter">@lang('english.VISIT_NOT_AVAILABLE')</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal"
                    class="btn btn-outline dark btn-circle">@lang('english.CANCEL')</button>
            </div>
        </div>
        <!-- show view more pages modal -->
        <div id="morePages" class="modal fade" tabindex="-1" aria-hidden="true">
            <div id="showMorePages">
                <div id="showMorePages"><!--    ajax will be load here--></div>

            </div>
        </div>


        <script type="text/javascript">
            $(function() {
                $('.browse-info-icon').tooltip();

                //get visit details modal
                $(document).on('click', '.more-page', function() {
                    var logHistoryId = $(this).attr("data-id");

                    $.ajax({
                        url: "{{ URL::to('date-wise-traffic-report/getMorePage') }}",
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            log_history_id: logHistoryId,
                        },
                        beforeSend: function() {
                            //App.blockUI({ boxed: true });
                        },
                        success: function(res) {
                            $('#showMorePages').html(res.html);
                            //App.unblockUI();
                        },
                    });
                });
            });
        </script>
