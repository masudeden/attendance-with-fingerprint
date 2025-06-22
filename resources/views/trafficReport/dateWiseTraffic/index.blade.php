@extends('layouts.default')
@section('content')
    <div class="page-content">
        @include('layouts.flash')
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="icon-bar-chart course-info-portlet-icon"></i>@lang('english.DATE_WISE_TRAFFIC')
                        </div>
                    </div>
                    <div class="portlet-body">
                        <div class="row">
                            <!-- Begin Filter-->
                            {!! Form::open(['group' => 'form', 'url' => 'date-wise-traffic-report/filter', 'class' => 'form-horizontal']) !!}

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3" for="fromDate">@lang('english.FROM_DATE') :<span
                                            class="text-danger"> *</span></label>
                                    <div class="col-md-7">
                                        <div class="input-group date datepicker2" style="z-index: 0 !important;">
                                            {!! Form::text('from_date', Request::get('from_date'), [
                                                'id' => 'fromDate',
                                                'class' => 'form-control',
                                                'placeholder' => 'yyyy-mm-dd',
                                                'readonly' => '',
                                            ]) !!}
                                            <span class="input-group-btn">
                                                <button class="btn default reset-date" type="button" remove="fromDate">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                                <button class="btn default reset-date border-right-radius-3 " type="button">
                                                    <i class="fa fa-calendar"></i>
                                                </button>
                                            </span>
                                        </div>
                                        <span class="text-danger">{{ $errors->first('from_date') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3" for="toDate">@lang('english.TO_DATE') :<span
                                            class="text-danger"> *</span></label>
                                    <div class="col-md-7">
                                        <div class="input-group date datepicker2" style="z-index: 0 !important;">
                                            {!! Form::text('to_date', Request::get('to_date'), [
                                                'id' => 'toDate',
                                                'class' => 'form-control',
                                                'placeholder' => 'yyyy-mm-dd',
                                                'readonly' => '',
                                            ]) !!}

                                            <span class="input-group-btn">
                                                <button class="btn default reset-date" type="button" remove="toDate">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                                <button class="btn default reset-date border-right-radius-3" type="button">
                                                    <i class="fa fa-calendar"></i>
                                                </button>
                                            </span>
                                        </div>
                                        <span class="text-danger">{{ $errors->first('to_date') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group">
                                <label class="control-label col-md-5" for="">&nbsp;</label>
                                <div class="col-md-7">
                                    <button type="submit" class="btn btn-md green btn-outline filter-btn border-radius-3"
                                        id="modeController" value="Show Filter Info" data-mode="1">
                                        <i class="fa fa-search"></i> @lang('english.GENERATE')
                                    </button>
                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}
                        <!--filter form close-->

                        @if ($request->generate == 'true')
                            @if (!empty($dateWiseLogCountArr))
                                <div class="row">
                                    <!-- show line chart -->
                                    <div class="col-md-12 margin-top-10">
                                        <div
                                            class="portlet light portlet-fit full-height-content full-height-content-scrollable bordered">
                                            <div class="portlet-body">
                                                <div class="slimScrollDiv"
                                                    style="position: relative; overflow: hidden; width: auto; height: 320px;">
                                                    <div id="chartdiv"
                                                        style="min-width: 310px; height: 300px; margin: 0 auto;"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <div class="row">
                                <div class="col-md-offset-8 col-md-4" id="manageEvDiv">
                                    <a class="btn btn-md btn-success vcenter" target="_blank"
                                        href="{!! URL::full() . '&view=print' !!}">
                                        <i class="fa fa-print"></i> @lang('english.PRINT')
                                    </a>
                                    <a class="btn btn-icon-only btn-warning tooltips vcenter" title="Download PDF"
                                        href="{!! URL::full() . '&view=pdf' !!}">
                                        <i class="fa fa-download"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="table-responsive" id="data" style="max-height: 500px;">
                                <table class="table table-bordered table-hover table-head-fixer-color" id="dataTable">
                                    <thead>
                                        <tr>
                                            <th class="vcenter">@lang('english.DATE')</th>
                                            <th class="vcenter text-center">@lang('english.NUMBER_OF_VISIT')</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @if (!empty($dateWiseLogCountArr))
                                            <!-- check dateWiseLogCountArr -->
                                            @foreach ($dateWiseLogCountArr as $date => $totalVisit)
                                                <!-- start dateWiseLogCountArr foreach -->
                                                <tr>
                                                    <td class="vcenter">{!! Helper::printDate($date) !!}</td>
                                                    <td class="text-center vcenter visit course-info-link"
                                                        data-id="{!! $date !!}" data-toggle="modal"
                                                        data-target="#modalVisitDetails">
                                                        <span class="badge-this-wk show-tooltip" data-container="body"
                                                            data-original-title="@lang('english.CLICK_TO_VIEW_BROWSE_DETAILS')" data-toggle="tooltip"
                                                            data-placement="bottom">{!! $totalVisit ?? 0 !!}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <!-- end dateWiseLogCountArr foreach -->
                                            <tr class="bg-default">
                                                <td class="vcenter"><strong>@lang('english.TOTAL')</strong></td>
                                                <td class="text-center vcenter visit course-info-link" data-id=""
                                                    data-toggle="" data-target="">
                                                    <strong> {!! array_sum($dateWiseLogCountArr) !!} </strong>
                                                </td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td colspan="4">@lang('english.TRAFFIC_REPORT_NOT_AVAILABLE_HERE')</td>
                                            </tr>
                                        @endif
                                        <!-- check dateWiseLogCountArr -->
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!--Compose modal start-->
    <div id="modalVisitDetails" class="modal fade" tabindex="-1" role="basic" aria-hidden="true">
        <div id="showVisitDetails"></div>

    </div>
    <!--Compose modal start-->

    <script>
        $(document).ready(function() {
            $('.datepicker2').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true,
            });
        });

        $(document).ready(function() {
            const getTodayDate = () => {
                const today = new Date();
                const day = String(today.getDate()).padStart(2, '0');
                const month = String(today.getMonth() + 1).padStart(2, '0');
                const year = today.getFullYear();
                return `${year}-${month}-${day}`;
            };

            const getTwoDaysBeforeDate = () => {
                const today = new Date();
                today.setDate(today.getDate() - 5); // Subtract 5 days
                const day = String(today.getDate()).padStart(2, '0');
                const month = String(today.getMonth() + 1).padStart(2, '0');
                const year = today.getFullYear();
                return `${year}-${month}-${day}`;
            };

            // Set the dates
            $('#toDate').val(getTodayDate());
            $('#fromDate').val(getTwoDaysBeforeDate());
        });
    </script>






    @if ($request->generate == 'true')
        <script type="text/javascript">
            $(function() {
                //        $('#fromDate').datepicker({
                //            todayHighlight: true
                //        });
                //        $( "#fromDate" ).datepicker({maxDate: new Date()});
                //        $( "#toDate" ).datepicker({maxDate: new Date()});

                //get visit details modal
                $(document).on('click', '.visit', function() {
                    var date = $(this).attr("data-id");
                    $.ajax({
                        url: "{{ URL::to('date-wise-traffic-report/getUniqueVisitDetails') }}",
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            date: date,
                        },
                        beforeSend: function() {
                            //App.blockUI({ boxed: true });
                        },
                        success: function(res) {
                            $('#showVisitDetails').html(res.html);
                            //App.unblockUI();
                        },
                    });
                });

                am4core.ready(function() {
                    // Themes begin
                    am4core.useTheme(am4themes_animated);
                    // Themes end

                    // Create chart instance
                    var chart = am4core.create("chartdiv", am4charts.XYChart);
                    am4core.options.autoSetClassName = true;
                    var data = [];
                    chart.data = [<?php
if (!empty($dateWiseLogCountArr)) {
    foreach ($dateArr as $date => $total) {
        $count = isset($total) ? $total : '0';
        ?> {
                            year: "<?php echo Helper::printDate($date); ?>",
                            income: "<?php echo $count; ?>",
                            "lineColor": chart.colors.next()
                        },
                        <?php
    }
}
?>
                    ];
                    var categoryAxis = chart.xAxes.push(new am4charts.CategoryAxis());
                    categoryAxis.renderer.grid.template.location = 0;
                    categoryAxis.renderer.ticks.template.disabled = true;
                    categoryAxis.renderer.line.opacity = 0;
                    categoryAxis.renderer.grid.template.disabled = true;
                    categoryAxis.renderer.minGridDistance = 10;
                    categoryAxis.dataFields.category = "year";
                    categoryAxis.startLocation = 0.3;
                    categoryAxis.endLocation = 0.7;
                    categoryAxis.renderer.labels.template.horizontalCenter = "right";
                    categoryAxis.renderer.labels.template.verticalCenter = "middle";
                    categoryAxis.renderer.labels.template.rotation = -50;
                    categoryAxis.renderer.labels.template.disabled = true; //hide name

                    var valueAxis = chart.yAxes.push(new am4charts.ValueAxis());
                    valueAxis.tooltip.disabled = true;
                    valueAxis.renderer.line.opacity = 0;
                    valueAxis.renderer.ticks.template.disabled = true;
                    valueAxis.min = 0;
                    var lineSeries = chart.series.push(new am4charts.LineSeries());
                    lineSeries.dataFields.categoryX = "year";
                    lineSeries.dataFields.valueY = "income";
                    lineSeries.tooltipText = "Total Visit: {valueY.value}";
                    lineSeries.fillOpacity = 0.5;
                    lineSeries.labelRotation = 120;
                    lineSeries.strokeWidth = 3;
                    lineSeries.propertyFields.stroke = "lineColor";
                    lineSeries.propertyFields.fill = "lineColor";
                    var bullet = lineSeries.bullets.push(new am4charts.CircleBullet());
                    bullet.circle.radius = 6;
                    bullet.circle.fill = am4core.color("#fff");
                    bullet.circle.strokeWidth = 3;
                    chart.cursor = new am4charts.XYCursor();
                    chart.cursor.behavior = "panX";
                    chart.cursor.lineX.opacity = 0;
                    chart.cursor.lineY.opacity = 0;
                    // chart.scrollbarX = new am4core.Scrollbar();
                    // chart.scrollbarX.parent = chart.bottomAxesContainer;

                });
                // end am4core.ready()
            });
        </script>
    @endif
@stop
