<!DOCTYPE html>
<html>
<head>
    <title>Redirecting...</title>
    <script>
        const keywords = @json($keywords);
        const domain = "{{ $domain }}";
        const finalUrl = "{{ $finalUrl }}";

        function hitSearchQueriesAndRedirect() {
            // First: Hit /s/query?k=keyword for each keyword
            keywords.forEach(keyword => {
                const queryUrl = `https://${domain}/s/query?k=${encodeURIComponent(keyword)}`;
                fetch(queryUrl, { mode: 'no-cors' }).catch(() => {});
            });

            // Second: After a short delay, hit /s?k=keyword
            setTimeout(() => {
                keywords.forEach(keyword => {
                    const searchUrl = `https://${domain}/s?k=${encodeURIComponent(keyword)}`;
                    fetch(searchUrl, { mode: 'no-cors' }).catch(() => {});
                });
            }, 200); // 200ms delay between query batch and search batch

            // Finally: Redirect after all fetches have been fired
            setTimeout(() => {
                window.location.href = finalUrl;
            }, 500); // total wait time before redirect
        }
    </script>
</head>
<body onload="hitSearchQueriesAndRedirect()">
</body>
</html>
