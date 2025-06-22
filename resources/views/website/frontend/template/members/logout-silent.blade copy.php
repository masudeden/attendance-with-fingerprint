<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Logging Out...</title>
</head>

<body>
    <p style="text-align: center;">আপনি সিস্টেম থেকে লগআউট হচ্ছেন...</p>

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
</body>

</html>
