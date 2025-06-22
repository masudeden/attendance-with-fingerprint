<div class=" modal-dialog">
    <div class="modal-content">
        <div class="modal-header text-center clone-modal-header">
            <button type="button" class="btn btn-circle  white pull-right tooltips" data-dismiss="modal"
                aria-hidden="true">@lang('english.CLOSE')</button>
            <h4 class="modal-title">@lang('english.VIEW_FEATURED_MORE_PAGES')</h4>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-12" id="manageEvDiv">
                    <div class="table-responsive" style="max-height: 300px;">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="vcenter">@lang('english.SL_NO')</th>
                                    <th class="vcenter">@lang('english.FEATURED_PAGED')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($pageArr))
                                    <?php
                                    $sl = 0;
                                    ?>
                                    @foreach ($pageArr->pages as $key => $pages)
                                        <tr>
                                            <td class="vcenter text-left">{!! ++$sl !!}</td>
                                            <td class="vcenter text-left"> {!! $pages ?? null !!}</td>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="2" class="vcenter">@lang('english.VISIT_NOT_AVAILABLE')</td>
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
