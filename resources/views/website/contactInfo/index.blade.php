@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-road"></i>@lang('english.CONTACT')
                </div>
            </div>
            <div class="portlet-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th class="vcenter" width="80">@lang('english.SL_NO')</th>
                                <th class="vcenter">@lang('english.EMAIL')</th>
                                <th class="text-center vcenter">@lang('english.WEBSITE')</th>
                                <th class="text-center vcenter">@lang('english.PHONE')</th>
                                <th class="text-center vcenter">@lang('english.HOTLINE')</th>
                                <th class="text-center vcenter">@lang('english.ADDRESS')</th>
                                {{-- <th class="text-center vcenter" style="height: 50px; width:50px">@lang('english.GMAP_EMBED_CODE')</th> --}}
                                {{-- <th class=" text-center vcenter">@lang('english.STATUS')</th> --}}
                                @if (Helper::isPermissionExists('contact-info.edit'))
                                    <th class="td-actions text-center vcenter">@lang('english.ACTION')</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @if (!$targetArr->isEmpty())
                                <?php
                                $page = Request::get('page');
                                $page = empty($page) ? 1 : $page;
                                $sl = ($page - 1) * Session::get('paginatorCount');
                                ?>
                                @foreach ($targetArr as $target)
                                    <tr>
                                        <td class="vcenter">{{ ++$sl }}</td>
                                        <td class="vcenter">{{ $target->email }}</td>
                                        <td class="vcenter">{{ $target->website }}</td>
                                        <td class="vcenter">{{ $target->phone }}</td>
                                        <td class="vcenter">{{ $target->hotline }}</td>
                                        <td class="vcenter">{!! $target->address !!}</td>

                                        {{-- <td class="vcenter map-view width-full">
                                            <iframe src=" {!! !empty($target->google_emed) ? $target->google_emed : '' !!}" width="100%" height="220"
                                                frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false"
                                                tabindex="0" allow="geolocation" referrerpolicy="no-referrer" sandbox="allow-scripts"></iframe>

                                        </td> --}}
                                        @if (Helper::isPermissionExists('contact-info.edit'))
                                            <td class="text-center vcenter">
                                                <div>
                                                    <a class="btn btn-xs btn-primary tooltips" title="Edit"
                                                        href="{{ URL::to('contact-info/' . $target->id . '/edit' . Helper::queryPageStr($qpArr)) }}">
                                                        <i class="fa fa-edit"></i>
                                                    </a>

                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9" class="vcenter">@lang('english.NO_DATA_FOUND')</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                @include('layouts.paginator')
            </div>
        </div>
    </div>


    <script type="text/javascript">
        $(document).on("submit", '#delete', function(e) {
            alert
            //This function use for sweetalert confirm message
            e.preventDefault();
            var form = this;
            swal({
                    title: 'Are you sure you want to Delete?',
                    text: '',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes, delete",
                    closeOnConfirm: false
                },
                function(isConfirm) {
                    if (isConfirm) {
                        toastr.info("Loading...", "Please Wait.", {
                            "closeButton": true
                        });
                        form.submit();
                    } else {
                        //swal(sa_popupTitleCancel, sa_popupMessageCancel, "error");

                    }
                });
        });
    </script>
@stop
