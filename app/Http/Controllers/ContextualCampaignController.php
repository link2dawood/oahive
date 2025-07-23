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
     * Redirect to Amazon search with campaign keywords
     */
    public function viewOnAmazon($id, Request $request)
    {
        $campaign = ContextualCampaign::with('keywords')->findOrFail($id);

        // Get marketplace domain mapping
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
    }

    /**
     * Generate contextual link for embedding
     */
    public function generateContextualLink($id)
    {
        $campaign = ContextualCampaign::findOrFail($id);

        // Generate the contextual link that can be embedded in websites
        $contextualUrl = route('contextual.campaign.view', $campaign->id);

        return response()->json([
            'success' => true,
            'contextual_link' => $contextualUrl,
            'campaign_name' => $campaign->name,
            'keywords' => $campaign->keywords->pluck('name')->toArray(),
            'embed_code' => $this->generateEmbedCode($campaign, $contextualUrl)
        ]);
    }

    /**
     * Generate embed code for the contextual link
     */
    private function generateEmbedCode($campaign, $contextualUrl)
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
    }

    /**
     * Log campaign clicks for analytics
     */
    private function logCampaignClick($campaign, $request)
    {
        // You can implement click tracking here
        // For example, store in database, send to analytics service, etc.

        \Log::info('Contextual Campaign Click', [
            'campaign_id' => $campaign->id,
            'campaign_name' => $campaign->name,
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
