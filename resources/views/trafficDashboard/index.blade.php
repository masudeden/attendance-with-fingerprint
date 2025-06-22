@extends('layouts.default')
@section('content')
    <div class="page-content">
        @include('layouts.flash')

        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fas fa-chart-pie"></i>@lang('english.TRAFFIC_DASHBOARD')
                        </div>
                    </div>
                    <div class="portlet-body traffic-dashboard-body">
                        <div class="row">
                            <!-- show total traffic graph (last month)-->
                            @if (!empty($dateArr))
                                <div class="col-md-12 margin-top-10">
                                    <!-- show line chart -->
                                    <div class="portlet light bordered">
                                        <div class="portlet-title course-info-portlet-title">
                                            <div class="caption">
                                                <i class="icon-bar-chart course-info-portlet-icon"></i>
                                                <span class="caption-subject course-info-portlet-subject">
                                                    @lang('english.VISITORS_SUMMARY')</span>
                                            </div>
                                        </div>
                                        <div class="portlet-body">
                                            <div class="count-style">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="col-md-offset-1 col-md-2">
                                                            <div class="text-center">
                                                                <div class="dot rounded dot-border1 margin-bottom-10 tooltips"
                                                                    title="@lang('english.TODAY_VISITOR'): {!! isset($toDaysTotalVisitorArr->total) ? $toDaysTotalVisitorArr->total : 0 !!}">
                                                                    <span
                                                                        class="bold text-center">{{ isset($toDaysTotalVisitorArr->total) ? $toDaysTotalVisitorArr->total : 0 }}</span>
                                                                </div><br />
                                                                <span class="bold">@lang('english.TODAY')</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <div style="text-align:center">
                                                                <div class="dot rounded dot-border2 margin-bottom-10 tooltips"
                                                                    title="@lang('english.YESTERDAY_VISITOR'): {!! isset($yesterDayTotalVisitorArr->total) ? $yesterDayTotalVisitorArr->total : 0 !!}">
                                                                    <span
                                                                        class="bold text-center">{{ isset($yesterDayTotalVisitorArr->total) ? $yesterDayTotalVisitorArr->total : 0 }}</span>
                                                                </div><br />
                                                                <span class="bold">@lang('english.YESTERDAY')</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <div style="text-align:center">
                                                                <div class="dot rounded dot-border3 margin-bottom-10 tooltips"
                                                                    title="@lang('english.WEEKLY_VISITOR'): {!! isset($weeklyTotalVisitorArr->total) ? $weeklyTotalVisitorArr->total : 0 !!}">
                                                                    <span
                                                                        class="bold text-center">{{ isset($weeklyTotalVisitorArr->total) ? $weeklyTotalVisitorArr->total : 0 }}</span>
                                                                </div><br />
                                                                <span class="bold">@lang('english.WEEKLY')</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <div style="text-align:center">
                                                                <div class="dot rounded dot-border4 margin-bottom-10 tooltips"
                                                                    title="@lang('english.MONTHLY_VISITOR'): {!! isset($monthlyTotalVisitorArr->total) ? $monthlyTotalVisitorArr->total : 0 !!}">
                                                                    <span
                                                                        class="bold text-center">{{ isset($monthlyTotalVisitorArr->total) ? $monthlyTotalVisitorArr->total : 0 }}</span>
                                                                </div><br />
                                                                <span class="bold">@lang('english.MONTHLY')</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <div style="text-align:center">
                                                                <div class="dot rounded dot-border5 margin-bottom-10 tooltips"
                                                                    title="@lang('english.TOTAL_VISITOR'): {!! isset($totalVisitorDataArr->total) ? $totalVisitorDataArr->total : 0 !!}"">
                                                                    <span
                                                                        class="bold text-center">{{ isset($totalVisitorDataArr->total) ? $totalVisitorDataArr->total : 0 }}</span>
                                                                </div><br />
                                                                <span class="bold">@lang('english.TOTAL')</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- show total traffic graph -->

                        </div>
                        <div class="row">
                            <!-- show total traffic graph (last month)-->
                            @if (!empty($dateArr))
                                <div class="col-md-12 margin-top-10">
                                    <!-- show line chart -->
                                    <div class="portlet light bordered">
                                        <div class="portlet-title course-info-portlet-title">
                                            <div class="caption">
                                                <i class="icon-bar-chart course-info-portlet-icon"></i>
                                                <span class="caption-subject course-info-portlet-subject">
                                                    @lang('english.TOTAL_TRAFFIC_LAST_MONTH')</span>
                                            </div>
                                        </div>
                                        <div class="portlet-body">
                                            <div id="lastMonthTraffic"
                                                style="min-width: 310px; height: 250px; margin: 0 auto;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <!-- show total traffic graph -->

                        </div>

                        <div class="row">
                            <!-- show total page visit graph -->
                            <div class="col-md-12 margin-top-10">
                                <!-- show line chart -->
                                <div class="portlet light bordered">
                                    <div class="portlet-title course-info-portlet-title">
                                        <div class="caption">
                                            <i class="icon-bar-chart course-info-portlet-icon"></i>
                                            <span class="caption-subject course-info-portlet-subject">
                                                @lang('english.TOP_TEN_FEATURED_PAGES')</span>
                                        </div>
                                    </div>
                                    <div class="portlet-body">
                                        <div id="totalPageVisit" style="min-width: 310px; height: 300px; margin: 0 auto;">
                                            @if (!empty($finalArr))
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-12 margin-top-10">
                                <!-- show pie chart -->
                                <div class="portlet light bordered">
                                    <div class="portlet-title course-info-portlet-title">
                                        <div class="caption">
                                            <i class="icon-bar-chart course-info-portlet-icon"></i>
                                            <span class="caption-subject course-info-portlet-subject">
                                                @lang('english.TOP_TEN_ACTIVE_USER')</span>
                                        </div>
                                    </div>
                                    <div class="portlet-body">
                                        <div id="activeUser" style="min-width: 310px; height: 450px; margin: 0 auto;">
                                            @if (!empty($activeUserCountArr))
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $(function() {

            //total traffic (last 30days)
            am4core.ready(function() {
                // Themes begin
                am4core.useTheme(am4themes_animated);
                // Themes end

                // Create chart instance
                var chart = am4core.create("lastMonthTraffic", am4charts.XYChart);
                //        am4core.options.autoSetClassName = true;
                var data = [];
                chart.data = [<?php
    if(!empty($dateArr)){
        foreach ($dateArr as $date => $total) {
        $count = isset($total) ? $total : '0';
        ?> {
                        year: "<?php echo Helper::printDate($date); ?>",
                        income: "<?php echo $count; ?>",
                        "lineColor": chart.colors.next()
                    },
                    <?php }
    }
    ?>
                ];
                var categoryAxis = chart.xAxes.push(new am4charts.CategoryAxis());
                categoryAxis.renderer.grid.template.location = 0;
                categoryAxis.renderer.ticks.template.disabled = true;
                categoryAxis.renderer.line.opacity = 0;
                categoryAxis.renderer.grid.template.disabled = true;
                categoryAxis.renderer.minGridDistance = 15;
                categoryAxis.dataFields.category = "year";
                categoryAxis.startLocation = 0.3;
                categoryAxis.endLocation = 0.7;
                categoryAxis.renderer.labels.template.horizontalCenter = "right";
                categoryAxis.renderer.labels.template.verticalCenter = "middle";
                categoryAxis.renderer.labels.template.rotation = -50;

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
            });
            // end am4core.ready()
            @if (!empty($currentDateWiseLogCountArr))
                //total traffic current month
                am4core.ready(function() {
                    // Themes begin
                    am4core.useTheme(am4themes_animated);
                    am4core.options.autoSetClassName = true;
                    // Themes end

                    // Create chart instance
                    var chart = am4core.create("totalVisitCurrentMonth", am4charts.XYChart);
                    var data = [];
                    chart.data = [<?php
    if(!empty($currentDateWiseLogCountArr)){
        foreach ($currentDateWiseLogCountArr as $visitorType => $total) {
        $count = isset($total) ? $total : '0';
        $visitor = [];
        if ($visitorType == 'artdoc') {
            $visitor = 'HQ ARTDOC';
        }
        if ($visitorType == 'dte_br') {
            $visitor = 'Dte/Br';
        }
        if ($visitorType != 'dte_br' && $visitorType != 'artdoc') {
            $visitor = $instituteList[$visitorType];
        }
    ?> {
                            year: "<?php echo $visitor; ?>",
                            income: "<?php echo $count; ?>",
                            expenses: "<?php echo $count; ?>",
                            "lineColor": chart.colors.next()
                        },
                        <?php }
    }
    ?>
                    ];
                    var categoryAxis = chart.xAxes.push(new am4charts.CategoryAxis());
                    categoryAxis.renderer.grid.template.location = 0;
                    categoryAxis.renderer.ticks.template.disabled = true;
                    categoryAxis.renderer.line.opacity = 0;
                    categoryAxis.renderer.grid.template.disabled = true;
                    categoryAxis.renderer.minGridDistance = 40;
                    categoryAxis.dataFields.category = "year";
                    categoryAxis.startLocation = 0.4;
                    categoryAxis.endLocation = 0.6;
                    categoryAxis.renderer.labels.template.horizontalCenter = "right";
                    categoryAxis.renderer.labels.template.verticalCenter = "middle";
                    categoryAxis.renderer.labels.template.rotation = -50;
                    //    categoryAxis.renderer.labels.template.disabled = true; //hide name

                    var valueAxis = chart.yAxes.push(new am4charts.ValueAxis());
                    valueAxis.tooltip.disabled = true;
                    valueAxis.renderer.line.opacity = 0;
                    valueAxis.renderer.ticks.template.disabled = true;
                    valueAxis.min = 0;

                    var lineSeries = chart.series.push(new am4charts.LineSeries());
                    lineSeries.dataFields.categoryX = "year";
                    lineSeries.dataFields.valueY = "income";
                    lineSeries.tooltipText = "Visit: {valueY.value}";
                    lineSeries.fillOpacity = 0.5;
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
                }); // end am4core.ready()
            @endif
            @if (!empty($toDaysLogCountArr))
                //total traffic (todays)
                am4core.ready(function() {
                    // Themes begin
                    am4core.useTheme(am4themes_animated);
                    // Themes end

                    // Create chart instance
                    var chart = am4core.create("doDaysTraffic", am4charts.XYChart);
                    am4core.options.autoSetClassName = true;
                    var data = [];
                    chart.data = [<?php
    if(!empty($toDaysLogCountArr)){
        foreach ($toDaysLogCountArr as $visitorType => $total) {
        $count = isset($total) ? $total : '0';
        $visitor = [];
        if ($visitorType == 'artdoc') {
            $visitor = 'ARTDOC';
        }
        if ($visitorType == 'dte_br') {
            $visitor = 'Dte/Br';
        }
        if ($visitorType != 'dte_br' && $visitorType != 'artdoc') {
            $visitor = $instituteList[$visitorType];
        }
    ?> {
                            year: "<?php echo $visitor; ?>",
                            income: "<?php echo $count; ?>",
                            expenses: "<?php echo $count; ?>",
                            "lineColor": chart.colors.next()
                        },
                        <?php }
    }
    ?>
                    ];
                    var categoryAxis = chart.xAxes.push(new am4charts.CategoryAxis());
                    categoryAxis.renderer.grid.template.location = 0;
                    categoryAxis.renderer.ticks.template.disabled = true;
                    categoryAxis.renderer.line.opacity = 0;
                    categoryAxis.renderer.grid.template.disabled = true;
                    categoryAxis.renderer.minGridDistance = 40;
                    categoryAxis.dataFields.category = "year";
                    categoryAxis.startLocation = 0.4;
                    categoryAxis.endLocation = 0.6;
                    categoryAxis.renderer.labels.template.horizontalCenter = "right";
                    categoryAxis.renderer.labels.template.verticalCenter = "middle";
                    categoryAxis.renderer.labels.template.rotation = -50;
                    //    categoryAxis.renderer.labels.template.disabled = true; //hide name

                    var valueAxis = chart.yAxes.push(new am4charts.ValueAxis());
                    valueAxis.tooltip.disabled = true;
                    valueAxis.renderer.line.opacity = 0;
                    valueAxis.renderer.ticks.template.disabled = true;
                    valueAxis.min = 0;

                    var lineSeries = chart.series.push(new am4charts.LineSeries());
                    lineSeries.dataFields.categoryX = "year";
                    lineSeries.dataFields.valueY = "income";
                    lineSeries.tooltipText = "Visit: {valueY.value}";
                    lineSeries.fillOpacity = 0.5;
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
                }); // end am4core.ready()
            @endif
            //show top 10 featured page
            var chart = AmCharts.makeChart("totalPageVisit", {
                "theme": "light",
                "type": "serial",
                "startDuration": 2,
                "dataProvider": [<?php
            $i = 1;
            if(!empty($finalArr)){
                foreach ($finalArr as $page => $total) {

                    $count = isset($total) ? $total : '0';
                    $slicePage = substr($page, 0,4);

                    if(strlen($slicePage) == 4){
                        $pageName = $slicePage . '...';
                    } else {
                        $pageName = $page;
                    }

                    if ($i <= 15) {
                        ?> {
                        country: "<?php echo $pageName; ?>",
                        tooltips: "<?php echo $page; ?>",
                        visits: "<?php echo $count; ?>",
                        color: "<?php echo $color[$page]; ?>"
                    },
                    <?php
                    }
                    $i++;
                }
            }
            ?>

                ],
                "valueAxes": [{
                    "position": "left",
                    "title": "Visitors"
                }],
                "graphs": [{
                    "balloonText": "[[tooltips]]: <b>[[value]]</b>",
                    "colorField": "color",
                    "fillAlphas": 1,
                    "lineAlpha": 0.1,
                    "type": "column",
                    "topRadius": 1,
                    "valueField": "visits"
                }],
                "depth3D": 40,
                "angle": 30,
                "chartCursor": {
                    "categoryBalloonEnabled": false,
                    "cursorAlpha": 0,
                    "zoomable": false
                },
                "categoryField": "country",
                "categoryAxis": {
                    "gridPosition": "start",
                    "labelRotation": 25,
                    //                    "labelsEnabled" : false//hide name
                },
            }, 0);

            //show top 10 active user
            am4core.ready(function() {

                // Themes begin
                am4core.useTheme(am4themes_animated);
                // Themes end

                // Create chart instance
                var chart = am4core.create("activeUser", am4charts.PieChart3D);
                chart.hiddenState.properties.opacity = 0; // this creates initial fade-in

                // Add data
                chart.data = [<?php
        $i = 1;
        if(!empty($activeUserCountArr)){
            foreach ($activeUserCountArr as $userId => $total) {
                $count = isset($total) ? $total : '0';
                $visitor = isset($activeUserList[$userId]) ? $activeUserList[$userId] : '';

                if ($i <= 10) {
                    ?> {
                        country: "<?php echo $visitor; ?>",
                        litres: "<?php echo $count; ?>"
                    },
                    <?php
                }
                $i++;
            }
        }
        ?>
                ];
                chart.innerRadius = am4core.percent(40);
                chart.depth = 52;
                // chart.legend = new am4charts.Legend();

                var series = chart.series.push(new am4charts.PieSeries3D());
                series.dataFields.value = "litres";
                series.dataFields.depthValue = "litres";
                series.dataFields.category = "country";
                series.slices.template.cornerRadius = 5;
                series.colors.step = 3;
            });
            // end am4core.ready()

        });
    </script>
@stop
