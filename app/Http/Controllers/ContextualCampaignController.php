<?php

namespace App\Http\Controllers;

use App\Models\ContextualCampaign;
use App\Models\KeyWord;
use Illuminate\Http\Request;

class ContextualCampaignController extends Controller
{
    /**
    * Display a listing of the resource.
    */
    public function index()
    {
        return view('contextual.create');
    }

    public function edit(Request $request, $id)
    {
        $campaign = ContextualCampaign::with('keywords')->findOrFail($id);
        return view('contextual.edit', compact('campaign'));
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
        $campaign->user_id = auth()->user()->id;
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
        $campaign->user_id = auth()->user()->id;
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
    // public function generateLink($id)
    // {

    //     $campaign = ContextualCampaign::with('keywords')->findOrFail($id);

    //     // Marketplace domain map
    //     $marketplaceDomains = [
    //         'com' => 'amazon.com',
    //         'ca' => 'amazon.ca',
    //         'com.mx' => 'amazon.com.mx',
    //         'co.uk' => 'amazon.co.uk',
    //         'de' => 'amazon.de',
    //         'es' => 'amazon.es',
    //         'fr' => 'amazon.fr',
    //         'co.in' => 'amazon.in',
    //         'it' => 'amazon.it',
    //         'co.jp' => 'amazon.co.jp',
    //         'com.br' => 'amazon.com.br'
    //     ];

    //     $domain = $marketplaceDomains[$campaign->market_place] ?? 'amazon.com';
    //     // $domain = url('/');
    //     // Decide whether to use intermediate or direct product page
    //     if ($campaign->head_tracking || $campaign->body_tracking) {
    //         // Use intermediate tracking step
    //         $contextualUrl = route('contextual.campaign.execute', [
    //             'id' => $campaign->id,
    //             'token' => $this->generateSecureToken($campaign)
    //         ]);
    //     } else {
    //         // Direct product detail page
    //         $contextualUrl = "https://{$domain}/dp/{$campaign->asin}?ref=contextual_campaign_{$campaign->id}";
    //     }



    //     return response()->json([
    //         'success' => true,
    //         'campaign_link' => $contextualUrl,
    //         'campaign_name' => $campaign->name,
    //         'keywords_count' => $campaign->keywords->count()
    //     ]);
    // }

    public function generateLink($id)
{
    try {
        $campaign = ContextualCampaign::with('keywords')->findOrFail($id);

        // Check for empty link
        if (empty($campaign->link)) {
            return response()->json([
                'success' => false,
                'message' => 'Campaign link not set'
            ], 422);
        }

        $token = $this->generateSecureTokennew($campaign);

        $redirectUrl = url("/api/contextualRedirect/{$token}");

        return response()->json([
            'success' => true,
            'campaign_link' => $redirectUrl,
            'campaign_name' => $campaign->name,
            'keywords_count' => $campaign->keywords->count()
        ]);
    } catch (\Exception $e) {
        \Log::error('generateLink error', [
            'id' => $id,
            'error' => $e->getMessage(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Internal Server Error'
        ], 500);
    }
}


private function generateSecureTokennew($campaign)
{
    if ($campaign->token) {
        return $campaign->token;
    }

    // Generate token
    $token = hash('sha256', $campaign->id . $campaign->created_at . config('app.key'));

    // Save to DB
    $campaign->token = $token;
    $campaign->save();

    return $token;
}

// public function contextualRedirect($token)
// {
//     $campaign = ContextualCampaign::where('token',$token)->get()->first(); // Your logic to get the campaign from token

//     if (!$campaign || !$campaign->link) {
//         abort(404);
//     }

//     return redirect()->away($campaign->link); // This will send the user to the campaign's actual link
// }


public function contextualRedirect($token)
{
    // Fetch campaign data from the database
    $campaign = ContextualCampaign::with('keywords')->where('token', $token)->firstOrFail();

    // Extract keywords as an array
    $keywords = $campaign->keywords->pluck('name')->toArray();

    // Determine the domain based on the marketplace
    $domain = match ($campaign->market_place) {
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
        'com.br' => 'amazon.com.br',
        default => 'amazon.com'
    };

    // Final URL for redirection after processing
    $finalUrl = $campaign->link;

    // Pass data to the view
    return view('contextual.redirect', [
        'domain' => $domain,
        'keywords' => $keywords,
        'finalUrl' => $finalUrl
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
