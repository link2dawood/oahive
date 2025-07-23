<?php

namespace App\Http\Controllers;

use App\Models\ContextualCampaign;
use App\Models\KeyWord;
use App\Models\User;
use Illuminate\Http\Request;

class ContextualCampaignController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::where('role', 'user')->get();
        return view('contextual.create',compact('users'));
    }

    public function edit(Request $request, $id)
    {
        $users = User::where('role', 'user')->get();
        $campaign = ContextualCampaign::with('keywords')->findOrFail($id);
        return view('contextual.edit', compact('campaign','users'));
    }

    public function store(Request $request)
    {
        $campaign = new ContextualCampaign();
        $campaign->name = $request->name;
        $campaign->asin = $request->asin;
        $campaign->market_place = $request->market_place;
        $campaign->link = $request->link;
        $campaign->head_tracking = @$request->head_tracking;
        $campaign->body_tracking = @$request->body_tracking;
        $campaign->user_id = $request->user_id; // Assuming you have a user_id field in the form
        $campaign->save();

        // Handle keywords - check if it's string or array
        $keywordsInput = $request->keywords ?? '';

        if (is_string($keywordsInput)) {
            // If it's a comma-separated string
            $keywords = array_filter(array_map('trim', explode(',', $keywordsInput)));
        } else {
            // If it's already an array
            $keywords = is_array($keywordsInput) ? $keywordsInput : [];
        }

        foreach ($keywords as $keyword) {
            if (!empty(trim($keyword))) {
                KeyWord::create([
                    'contextual_id' => $campaign->id,
                    'name' => trim($keyword),
                ]);
            }
        }

        return redirect(url('/dashboard'))->with('success', 'Campaign created successfully!');
    }

    public function update(Request $request, $id)
    {
        $campaign = ContextualCampaign::findOrFail($id);
        $campaign->name = $request->name;
        $campaign->asin = $request->asin;
        $campaign->market_place = $request->market_place;
        $campaign->link = $request->link;
        $campaign->head_tracking = @$request->head_tracking;
        $campaign->body_tracking = @$request->body_tracking;
        $campaign->user_id = $request->user_id; // Assuming you have a user_id field in the form
        $campaign->save();

        // Delete existing keywords
        KeyWord::where('contextual_id', $campaign->id)->delete();

        // Handle keywords - check if it's string or array
        $keywordsInput = $request->keywords ?? '';

        if (is_string($keywordsInput)) {
            // If it's a comma-separated string
            $keywords = array_filter(array_map('trim', explode(',', $keywordsInput)));
        } else {
            // If it's already an array
            $keywords = is_array($keywordsInput) ? $keywordsInput : [];
        }

        foreach ($keywords as $keyword) {
            if (!empty(trim($keyword))) {
                KeyWord::create([
                    'contextual_id' => $campaign->id,
                    'name' => trim($keyword),
                ]);
            }
        }

        return redirect(url('/dashboard'))->with('success', 'Campaign updated successfully!');
    }

    /**
     * Generate contextual campaign link
     */
    public function generateLink($id)
    {
        $campaign = ContextualCampaign::with('keywords')->findOrFail($id);

        // Get marketplace domain mapping
        
        // Generate the contextual link URL
        $contextualUrl = route('contextual.campaign.execute', [
            'id' => $campaign->id,
            'token' => $this->generateSecureToken($campaign)
        ]);
        
        return response()->json([
            'success' => true,
            'campaign_link' => $contextualUrl,
            'campaign_name' => $campaign->name,
            'keywords_count' => $campaign->keywords->count()
        ]);
    }

    /**
     * Execute contextual campaign with background searches
     */
    public function executeCampaign($id, Request $request)
    {
        $campaign = ContextualCampaign::with('keywords')->findOrFail($id);
        
        // Validate token
        $expectedToken = $this->generateSecureToken($campaign);
        if ($request->get('token') !== $expectedToken) {
            abort(403, 'Invalid campaign token');
        }

        // Get marketplace domain
        $marketplaceDomains = [
            'com' => 'amazon.com',
            'ca' => 'amazon.ca',
            'com.mx' => 'amazon.com.mx',
            'co.uk' => 'amazon.co.uk',
            'de' => 'amazon.de',
            'es' => 'amazon.es',
            'fr' => 'amazon.fr',
            'co.in' => 'amazon.in',
            'it' => 'amazon.it',
            'co.jp' => 'amazon.co.jp',
            'com.br' => 'amazon.com.br'
        ];

        $domain = $marketplaceDomains[$campaign->market_place] ?? 'amazon.com';

        // Build search query from keywords
        $searchQuery = '';
        if ($campaign->keywords->count() > 0) {
            $keywordNames = $campaign->keywords->pluck('name')->toArray();
            $searchQuery = implode(' ', $keywordNames);
        } else {
            // Fallback to ASIN if no keywords
            $searchQuery = $campaign->asin;
        }

        // Build Amazon search URL
        $amazonUrl = "https://{$domain}/s?k=" . urlencode($searchQuery) . "&ref=contextual_campaign_{$campaign->id}";

        // Log the click for analytics (optional)
        $this->logCampaignClick($campaign, $request);

        // Redirect to Amazon
        return redirect()->away($amazonUrl);
        
        // Log campaign execution
        $this->logCampaignExecution($campaign, $request);
        
        // Return the contextual search page
        return view('contextual.execute', compact('campaign', 'domain'));
    }

    /**
     * API endpoint for keyword searches (used by frontend)
     */
    public function performSearch($id, Request $request)
    {
        $campaign = ContextualCampaign::findOrFail($id);

        // Generate the contextual link that can be embedded in websites
        $contextualUrl = route('contextual.campaign.view', $campaign->id);

        $campaign = ContextualCampaign::with('keywords')->findOrFail($id);
        $keyword = $request->get('keyword');
        
        // Get marketplace domain
        $marketplaceDomains = [
            'com' => 'amazon.com',
            'ca' => 'amazon.ca', 
            'com.mx' => 'amazon.com.mx',
            'co.uk' => 'amazon.co.uk',
            'de' => 'amazon.de',
            'es' => 'amazon.es',
            'fr' => 'amazon.fr',
            'co.in' => 'amazon.in',
            'it' => 'amazon.it',
            'co.jp' => 'amazon.co.jp',
            'com.br' => 'amazon.com.br'
        ];
        
        $domain = $marketplaceDomains[$campaign->market_place] ?? 'amazon.com';
        
        // Build search URL
        $searchUrl = "https://{$domain}/s?k=" . urlencode($keyword) . "&ref=contextual_search_{$campaign->id}";
        
        return response()->json([
            'success' => true,
            'search_url' => $searchUrl,
            'keyword' => $keyword
        ]);
    }

    /**
     * Generate final ASIN URL
     */
    public function getFinalUrl($id, Request $request)
    {
        $embedCode = "<!-- Contextual Campaign: {$campaign->name} -->\n";
        $embedCode .= "<script>\n";
        $embedCode .= "// Add contextual links to keywords\n";
        $embedCode .= "document.addEventListener('DOMContentLoaded', function() {\n";
        $embedCode .= "  const keywords = " . json_encode($campaign->keywords->pluck('name')->toArray()) . ";\n";
        $embedCode .= "  const contextualUrl = '{$contextualUrl}';\n";
        $embedCode .= "  \n";
        $embedCode .= "  keywords.forEach(function(keyword) {\n";
        $embedCode .= "    const regex = new RegExp('\\\\b' + keyword + '\\\\b', 'gi');\n";
        $embedCode .= "    document.body.innerHTML = document.body.innerHTML.replace(regex, \n";
        $embedCode .= "      '<a href=\"' + contextualUrl + '\" target=\"_blank\" style=\"color: #0066cc; text-decoration: underline;\">' + keyword + '</a>'\n";
        $embedCode .= "    );\n";
        $embedCode .= "  });\n";
        $embedCode .= "});\n";
        $embedCode .= "</script>\n";

        // Add tracking codes if present
        if ($campaign->head_tracking) {
            $embedCode .= "\n<!-- Head Tracking -->\n" . $campaign->head_tracking . "\n";
        }

        if ($campaign->body_tracking) {
            $embedCode .= "\n<!-- Body Tracking -->\n" . $campaign->body_tracking . "\n";
        }

        return $embedCode;
        $campaign = ContextualCampaign::findOrFail($id);
        
        // If destination URL is provided, use it
        if (!empty($campaign->link)) {
            return response()->json([
                'success' => true,
                'final_url' => $campaign->link,
                'type' => 'destination_url'
            ]);
        }
        
        // Otherwise, build ASIN URL
        $marketplaceDomains = [
            'com' => 'amazon.com',
            'ca' => 'amazon.ca', 
            'com.mx' => 'amazon.com.mx',
            'co.uk' => 'amazon.co.uk',
            'de' => 'amazon.de',
            'es' => 'amazon.es',
            'fr' => 'amazon.fr',
            'co.in' => 'amazon.in',
            'it' => 'amazon.it',
            'co.jp' => 'amazon.co.jp',
            'com.br' => 'amazon.com.br'
        ];
        
        $domain = $marketplaceDomains[$campaign->market_place] ?? 'amazon.com';
        $asinUrl = "https://{$domain}/dp/{$campaign->asin}?ref=contextual_campaign_{$campaign->id}";
        
        return response()->json([
            'success' => true,
            'final_url' => $asinUrl,
            'type' => 'asin_url'
        ]);
    }

    /**
     * Generate secure token for campaign
     */
    private function generateSecureToken($campaign)
    {

        return hash('sha256', $campaign->id . $campaign->created_at . config('app.key'));
    }

    /**
     * Log campaign execution
     */
    private function logCampaignExecution($campaign, $request)
    {
        \Log::info('Contextual Campaign Executed', [
            'campaign_id' => $campaign->id,
            'campaign_name' => $campaign->name,
            'keywords_count' => $campaign->keywords->count(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'referer' => $request->header('referer'),
            'timestamp' => now()
        ]);
    }

    public function destroy($id)
    {
        $campaign = ContextualCampaign::findOrFail($id);
        $campaign->keywords()->delete(); // Delete associated keywords
        $campaign->delete(); // Delete the campaign

        return redirect(url('/dashboard'))->with('success', 'Contextual Campaign deleted successfully!');
    }
}
