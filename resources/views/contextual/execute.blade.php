<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contextual Campaign: {{ $campaign->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .loading {
            text-align: center;
            color: #666;
        }
        .progress {
            width: 100%;
            height: 20px;
            background-color: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            margin: 20px 0;
        }
        .progress-bar {
            height: 100%;
            background-color: #4CAF50;
            width: 0%;
            transition: width 0.3s ease;
        }
        .search-log {
            margin-top: 20px;
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 4px;
            background-color: #f9f9f9;
        }
        .search-item {
            padding: 5px 0;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }
        .search-item:last-child {
            border-bottom: none;
        }
        .keyword {
            font-weight: bold;
            color: #0066cc;
        }
        .status {
            color: #28a745;
        }
        .error {
            color: #dc3545;
        }
        #finalRedirect {
            display: none;
            text-align: center;
            margin-top: 20px;
        }
        .redirect-info {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
    </style>
    
    <!-- Tracking Codes -->
    @if($campaign->head_tracking)
        {!! $campaign->head_tracking !!}
    @endif
</head>
<body>
    @if($campaign->body_tracking)
        {!! $campaign->body_tracking !!}
    @endif

    <div class="container">
        <h2>Executing Contextual Campaign</h2>
        <p><strong>Campaign:</strong> {{ $campaign->name }}</p>
        <p><strong>ASIN:</strong> {{ $campaign->asin }}</p>
        <p><strong>Marketplace:</strong> {{ strtoupper($campaign->market_place) }}</p>
        
        <div class="loading" id="loadingSection">
            <p>Performing background keyword searches...</p>
            <div class="progress">
                <div class="progress-bar" id="progressBar"></div>
            </div>
            <p id="currentAction">Initializing...</p>
        </div>

        <div class="search-log" id="searchLog">
            <div class="search-item">
                <span class="status">✓</span> Campaign loaded successfully
            </div>
        </div>

        <div id="finalRedirect">
            <div class="redirect-info">
                <h3>Background searches completed!</h3>
                <p>Redirecting to your destination...</p>
            </div>
            <button onclick="performFinalRedirect()" class="btn" style="background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">
                Continue to Product
            </button>
        </div>
    </div>

    <script>
        // Campaign data
        const campaignId = {{ $campaign->id }};
        const keywords = @json($campaign->keywords->pluck('name')->toArray());
        const domain = '{{ $domain }}';
        
        let currentKeywordIndex = 0;
        let searchLog = document.getElementById('searchLog');
        let progressBar = document.getElementById('progressBar');
        let currentAction = document.getElementById('currentAction');
        
        // Function to add log entry
        function addLogEntry(message, type = 'status') {
            const logEntry = document.createElement('div');
            logEntry.className = 'search-item';
            logEntry.innerHTML = `<span class="${type}">✓</span> ${message}`;
            searchLog.appendChild(logEntry);
            searchLog.scrollTop = searchLog.scrollHeight;
        }
        
        // Function to update progress
        function updateProgress(percentage) {
            progressBar.style.width = percentage + '%';
        }
        
        // Function to perform keyword search
        async function performKeywordSearch(keyword, index) {
            try {
                currentAction.textContent = `Searching for: ${keyword}`;
                
                // Make search request
                const response = await fetch(`/contextual/campaign/search/${campaignId}?keyword=${encodeURIComponent(keyword)}`);
                const data = await response.json();
                
                if (data.success) {
                    // Create hidden iframe to perform background search
                    const iframe = document.createElement('iframe');
                    iframe.style.display = 'none';
                    iframe.src = data.search_url;
                    document.body.appendChild(iframe);
                    
                    // Log the search
                    addLogEntry(`Background search: "${keyword}" on ${domain}`, 'status');
                    
                    // Remove iframe after a short delay
                    setTimeout(() => {
                        document.body.removeChild(iframe);
                    }, 2000);
                    
                    return true;
                } else {
                    addLogEntry(`Failed to search: "${keyword}"`, 'error');
                    return false;
                }
            } catch (error) {
                addLogEntry(`Error searching: "${keyword}" - ${error.message}`, 'error');
                return false;
            }
        }
        
        // Function to perform all searches sequentially
        async function performAllSearches() {
            if (keywords.length === 0) {
                addLogEntry('No keywords found, proceeding to final destination', 'status');
                showFinalRedirect();
                return;
            }
            
            for (let i = 0; i < keywords.length; i++) {
                await performKeywordSearch(keywords[i], i);
                
                // Update progress
                const progress = ((i + 1) / keywords.length) * 90; // Reserve 10% for final step
                updateProgress(progress);
                
                // Wait between searches to simulate realistic browsing
                if (i < keywords.length - 1) {
                    await new Promise(resolve => setTimeout(resolve, 1500));
                }
            }
            
            // Complete the progress
            updateProgress(100);
            currentAction.textContent = 'All searches completed!';
            
            // Wait a moment then show final redirect
            setTimeout(showFinalRedirect, 1000);
        }
        
        // Function to show final redirect section
        function showFinalRedirect() {
            document.getElementById('loadingSection').style.display = 'none';
            document.getElementById('finalRedirect').style.display = 'block';
            addLogEntry('Ready for final redirect to destination', 'status');
        }
        
        // Function to perform final redirect
        async function performFinalRedirect() {
            try {
                const response = await fetch(`/contextual/campaign/final/${campaignId}`);
                const data = await response.json();
                
                if (data.success) {
                    addLogEntry(`Redirecting to: ${data.final_url}`, 'status');
                    
                    // Perform the redirect
                    setTimeout(() => {
                        window.location.href = data.final_url;
                    }, 500);
                } else {
                    addLogEntry('Failed to get final destination URL', 'error');
                }
            } catch (error) {
                addLogEntry(`Error: ${error.message}`, 'error');
            }
        }
        
        // Start the process when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Wait a moment for page to fully load
            setTimeout(() => {
                addLogEntry(`Starting contextual search for ${keywords.length} keywords`, 'status');
                performAllSearches();
            }, 1000);
        });
    </script>
</body>
</html>