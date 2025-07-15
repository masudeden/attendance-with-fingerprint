@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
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
                        <div class="actions">

                        </div>
                    </div>
                    <div class="portlet-body">

                        <style>
                            #progress-container {
                                width: 100%;
                                background-color: #eee;
                                margin-top: 20px;
                            }

                            #progress-bar {
                                width: 0;
                                height: 30px;
                                background-color: #4CAF50;
                                text-align: center;
                                color: white;
                                line-height: 30px;
                            }
                        </style>

                        <div class="row">
                            <div class="col-md-12">
                                <button id="startImport">Start Import from AVMIS</button>
                                <div id="progress-container">
                                    <div id="progress-bar">0%</div>
                                </div>
                                <div id="result" style="margin-top:20px;"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->

    {{-- User Details Modal --}}
    <div id="userModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="userModalShow">

            </div>
        </div>

    </div>

    {{-- User OTP Setup Modal --}}
    <div id="userOtpSetupModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="userOtpSetupModalShow">

            </div>
        </div>

    </div>

    <script>
        document.getElementById('startImport').addEventListener('click', function() {
            let page = 1;
            let imported = 0;
            let lastPage = null;

            const progressBar = document.getElementById('progress-bar');
            const resultBox = document.getElementById('result');
            const importUrl = @json(URL::to('/import-member'));

            async function importNextPage() {
                try {
                    const response = await fetch(importUrl);
                    const data = await response.json();

                    if (!data.status) {
                        resultBox.innerHTML =
                            `<span style="color:red;">Failed on page ${page}: ${data.message}  <br> Error Response: ${data.response.error}</span>`;
                        return;
                    }

                    imported += data.imported;
                    lastPage = data.last_page;

                    const percentage = Math.round((page / lastPage) * 100);
                    progressBar.style.width = percentage + '%';
                    progressBar.innerText = percentage + '%';

                    if (page < lastPage) {
                        page++;
                        importNextPage();
                    } else {
                        resultBox.innerHTML = `<strong>Import completed. Total imported: ${imported}</strong>`;
                    }

                } catch (err) {
                    console.error(err);
                    resultBox.innerHTML = `<span style="color:red;">Error: ${err.message}</span>`;
                }
            }

            importNextPage();
        });
    </script>
@stop
