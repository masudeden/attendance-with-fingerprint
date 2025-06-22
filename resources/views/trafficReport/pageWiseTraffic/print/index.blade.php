<html>
    <head>
        <title>@lang('english.PROJECT_NAME')</title>
        @if(Request::get('view') == 'print')
        <link rel="shortcut icon" href="{{URL::to('/')}}/public/img/favicon.ico" />
        <link href="{{asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css')}}" rel="stylesheet" type="text/css" />
        @elseif(Request::get('view') == 'pdf')
        <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.ico" />
        <link href="{{ asset('/public/assets/layouts/layout/css/downloadPdfPrint/print.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css')}}" rel="stylesheet" type="text/css" />
        @endif
    </head>
    <body>

        <div class="header">
             @if(Request::get('view') == 'pdf' || Request::get('view') == 'print')
                <img src="{!! asset('public/img/logo_with_black_title.png') !!}" alt="AVMIS Logo"/>
            @else
                <img src="{!! asset('public/img/no-image.png') !!}" alt="AVMIS Logo"/>
            @endif
            <p>@lang('english.PAGE_WISE_TRAFFIC') @lang('english.REPORT')</p>
        </div>

        <div class="report-title">
            <table class="no-border">
                <thead>
                    <tr>
                        <th class="no-border text-left">
                            @lang('english.FROM_DATE') : {!! Request::get('from_date') !!}
                        </th>
                        <th class="no-border text-left">
                            @lang('english.TO_DATE') :  {!! Request::get('to_date') !!}
                        </th>
                    </tr>
                </thead>
            </table>
        </div>

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th class="vcenter text-left">@lang('english.SL_NO')</th>
                    <th class="vcenter text-left">@lang('english.FETURED_PAGES')</th>
                    <th class="vcenter text-center">@lang('english.NUMBER_OF_VISIT')</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($finalArr))<!-- check finalArr -->
                <?php
                $sl = 0;
                ?>
                @foreach($finalArr as $page => $total)<!-- start finalArr foreach -->
                <tr>
                    <td class="vcenter">{!! ++$sl !!}</td>
                    <td class="vcenter">{!! $page !!}</td>
                    <td class="text-center vcenter visit course-info-link"  data-id="" data-toggle="modal" data-target="#modalVisitDetails">
                        <span class="badge-this-wk show-tooltip" data-container="body" data-original-title="@lang('english.CLICK_TO_VIEW_BROWSE_DETAILS')" data-toggle="tooltip" data-placement="bottom">{!! $total??0 !!}</span>
                    </td>
                </tr>
                @endforeach<!-- end finalArr foreach -->
                <tr class="bg-default">
                    <td class="vcenter">@lang('english.TOTAL')</td>
                    <td class="vcenter">&nbsp;</td>
                    <td class="text-center vcenter visit course-info-link"  data-id="" data-toggle="" data-target="">
                        <strong>{!! array_sum($finalArr) !!}</strong>
                    </td>
                </tr>
                @else
                <tr>
                    <td colspan="4">@lang('english.LOG_HISTORY_NOT_AVAILABLE_HERE')</td>
                </tr>
                @endif<!-- check targetArr -->
            </tbody>
        </table>

        <table class="no-border">
            <tr>
                <td class="no-border text-left">@lang('english.PRINTED_FROM_PROJECT_NAME')</td>
                <td class="no-border text-right">@lang('english.REPORT_GENERATED_ON') {{ Helper::dateTimeFormat(date('Y-m-d H:i:s')).' by '.(!empty(Auth::user()->rank->code) ? Auth::user()->rank->code : '') . ' ' . Auth::user()->full_name }}</td>
            </tr>
        </table>
        <script type="text/javascript">
            document.addEventListener("DOMContentLoaded", function(event) {
                window.print();
            });
        </script>
    </body>
