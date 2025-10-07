@extends('website.frontend.template.members.layouts.default')
@section('content')

    <div class="page-content dashboard-page-content">

        @include('includes.flash')

        <div class="row">
            <div class="col-md-12">
                <div class="attendance-block">
                    <div class="col-md-2" style="display: flex;">
                        <div class="imformation">
                            <p style="text-align: center; color: #AA100C; font-size: 20px; font-weight: 600">Logout...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <script>
        const logoutUrls = @json($logoutUrls);
        const redirectUrl = "{{ $redirectUrl }}";

        function loadImage(url) {
            return new Promise((resolve) => {
                const img = new Image();
                img.onload = img.onerror = () => resolve(); // continue even on error
                img.src = url;
            });
        }

        async function logoutFromAllProjectsSequentially() {
            for (const url of logoutUrls) {
                await loadImage(url);
            }

            // All done, redirect to sign-in
            window.location.href = redirectUrl;
        }

        logoutFromAllProjectsSequentially();

        // Fallback redirect after timeout in case something stalls
        setTimeout(() => {
            window.location.href = redirectUrl;
        }, 5000);
    </script>


@stop
