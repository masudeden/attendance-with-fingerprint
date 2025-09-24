@extends('layouts.default')
@section('content')
    <div class="page-content">

        <!-- BEGIN PORTLET-->
        @include('includes.flash')
        <!-- END PORTLET-->

        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-user"></i>Import Members
                        </div>
                    </div>

                    <div class="portlet-body">

                        <style>
                            #progress-container {
                                display: none;
                                width: 100%;
                                background-color: #eee;
                                margin-top: 20px;
                                border-radius: 4px;
                                overflow: hidden;
                            }

                            #progress-bar {
                                width: 0;
                                height: 30px;
                                background-color: #4CAF50;
                                text-align: center;
                                color: white;
                                line-height: 30px;
                                font-weight: bold;
                            }

                            #please-wait {
                                font-weight: bold;
                                color: #e67e22;
                                margin-top: 15px;
                                display: none;
                            }

                            .import-btn {
                                margin-right: 10px;
                                margin-bottom: 10px;
                                padding: 10px 20px;
                                font-size: 16px;
                                border: none;
                                color: white;
                                background-color: #28a745;
                                border-radius: 4px;
                                cursor: pointer;
                                transition: background-color 0.2s ease;
                            }

                            .import-btn:hover {
                                background-color: #218838;
                            }

                            .import-btn:hover:enabled {
                                background-color: #218838;
                            }

                            .import-btn:disabled {
                                background-color: #ccc !important;
                                cursor: not-allowed;
                                color: #666;
                            }

                            #please-wait,
                            #import-title,
                            #time-info {
                                transition: all 0.5s ease;
                            }
                        </style>

                        <div class="row">
                            <div class="col-md-12">
                                <!-- Buttons for each project -->
                                <button class="import-btn" data-project="avmis_member">Start Import from AVMIS
                                    Member</button>
                                <button class="import-btn" data-project="avmis_user">Start Import from AVMIS User</button>
                                <br>
                                {{-- <button class="import-btn" data-project="emis_guard">Start Import from EMIS Guard</button>
                                <button class="import-btn" data-project="emis_ansar">Start Import from EMIS Ansar</button> --}}
                                {{-- <button class="import-btn" data-project="emis_user">Start Import from EMIS User</button> --}}
                                <br>
                                {{-- <button class="import-btn" data-project="apmis_civil_employee">Start Import from APMIS Civil Employee</button>
                                <button class="import-btn" data-project="apmis_battalion_employee">Start Import from APMIS Battalion Employee</button> --}}

                                <div id="import-title" style="font-weight:bold; margin-top:10px; display:none;"></div>

                                <!-- Please Wait with Spinner -->
                                <div id="please-wait"
                                    style="font-weight:bold; color:#e67e22; margin-top:15px; display:none;">
                                    <span class="spinner" style="margin-right: 8px;">🌀</span>
                                    Please wait, don’t close or reload this page...
                                </div>

                                <!-- Time & ETA -->
                                <div id="time-info" style="display:none; margin-top:10px;">
                                    <strong>⏱️ Elapsed:</strong> <span id="elapsed">0s</span>
                                     {{-- |
                                    <strong>🔜 ETA:</strong> <span id="eta">Estimating...</span> --}}
                                </div>

                                <div id="progress-container">
                                    <div id="progress-bar">0%</div>
                                </div>

                                <div id="result" style="margin-top: 20px;"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery (make sure it's loaded) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(function() {
            $('.import-btn').click(function() {
                const projectKey = $(this).data('project');
                let page = 1;
                let imported = 0;
                let lastPage = null;

                let startTime = Date.now();
                let timerInterval;

                var importUrl = @json(URL::to('/import-member'));
                if (projectKey == "emis_guard") {
                    var importUrl = @json(URL::to('/import-guard'));
                }
                
                const progressBar = $('#progress-bar');
                const resultBox = $('#result');
                const progressContainer = $('#progress-container');
                const pleaseWait = $('#please-wait');

                // Map project keys to readable names
                const projectNames = {
                    avmis_member: 'AVMIS Member',
                    avmis_user: 'AVMIS User',
                    emis_ansar: 'EMIS Ansar',
                    emis_user: 'EMIS User',
                    emis_guard: 'EMIS Guard',
                    apmis_civil_employee: 'APMIS Civil Employee',
                    apmis_battalion_employee: 'APMIS Battalion Employee',
                    // Add more mappings as needed
                };

                const projectDisplayName = projectNames[projectKey] || projectKey;

                $('#import-title')
                    .hide()
                    .text(`📦 Importing ${projectDisplayName}...`)
                    .fadeIn();

                $('#please-wait').hide().fadeIn();
                $('#time-info').hide().fadeIn();

                // Start timer
                timerInterval = setInterval(() => {
                    const now = Date.now();
                    const secondsElapsed = Math.floor((now - startTime) / 1000);
                    $('#elapsed').text(`${secondsElapsed}s`);

                    if (lastPage && page > 1) {
                        const estimatedTotalSeconds = (secondsElapsed / (page - 1)) * lastPage;
                        const eta = Math.max(0, Math.round(estimatedTotalSeconds - secondsElapsed));
                        $('#eta').text(`${eta}s`);
                    } else {
                        $('#eta').text('Estimating...');
                    }
                }, 1000);

                // Disable all import buttons
                $('.import-btn')
                    .prop('disabled', true)
                    .attr('title', 'Member import in progress, please wait for next import');

                // Reset UI
                progressBar.css('width', '0%').text('0%');
                resultBox.html('');
                progressContainer.show();
                pleaseWait.show();

                async function importNextPage() {
                    try {
                        const url = `${importUrl}?page=${page}&project=${projectKey}`;
                        const response = await fetch(url);
                        const data = await response.json();

                        if (!data.status) {
                            console.error(data);
                            resultBox.html(
                                `<span style="color:red;">${data.message} <br> Error in store: ${data.error} <br> Error Response: ${data.response?.error ?? 'Unknown error'}</span>`
                            );
                            pleaseWait.hide();

                            clearInterval(timerInterval);
                            $('#import-title').fadeOut();
                            $('#please-wait').fadeOut();
                            $('#time-info').fadeOut();

                            $('.import-btn')
                                .prop('disabled', false)
                                .attr('title', '');
                            return;
                        }

                        imported += data.imported;
                        lastPage = data.last_page;

                        const percentage = Math.round((page / lastPage) * 100);
                        progressBar.css('width', `${percentage}%`).text(`${percentage}%`);

                        if (page < lastPage) {
                            page++;
                            await importNextPage();
                        } else {
                            pleaseWait.hide();
                            resultBox.html(
                                `<strong style="color:green;">✅ Import completed successfully for ${projectDisplayName}.<br>Total imported: ${imported}</strong>`
                            );

                            clearInterval(timerInterval);
                            $('#import-title').fadeOut();
                            $('#please-wait').fadeOut();
                            $('#time-info').fadeOut();

                            $('.import-btn')
                                .prop('disabled', false)
                                .attr('title', '');
                        }

                    } catch (err) {
                        console.error(err);
                        pleaseWait.hide();
                        resultBox.html(
                            `<span style="color:red;">❌ Request failed on page ${page}.<br>Error Message: ${err.message}.<br>Error: ${err.error}</span>`
                        );

                        clearInterval(timerInterval);
                        $('#import-title').fadeOut();
                        $('#please-wait').fadeOut();
                        $('#time-info').fadeOut();

                        $('.import-btn')
                            .prop('disabled', false)
                            .attr('title', '');
                    }
                }

                importNextPage();
            });

        });
    </script>
@stop
