<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting...</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .loader {
            border-top-color: #3498db;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="text-center p-8 bg-white rounded-lg shadow-xl max-w-sm w-full">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">You are being redirected</h1>
        <p class="text-gray-600 mb-6">Please wait while we take you to your destination.</p>
        
        <!-- Loading Spinner -->
        <div class="loader ease-linear rounded-full border-4 border-t-4 border-gray-200 h-12 w-12 mx-auto mb-6"></div>

        <p class="text-sm text-gray-500">
            If you are not redirected automatically, 
            <a href="#" id="fallback-link" class="text-blue-600 hover:underline">click here</a>.
        </p>
    </div>

    <script>

        const destinationUrl = "{{ $amazonUrl }}"; 
        const redirectDelay = 2000;
        document.addEventListener("DOMContentLoaded", function () {
            const fallbackLink = document.getElementById('fallback-link');
            if (fallbackLink) {
                fallbackLink.href = destinationUrl;
            }
            setTimeout(() => {
                window.location.replace(destinationUrl);
            }, redirectDelay);
        });
    </script>
</body>
</html>
