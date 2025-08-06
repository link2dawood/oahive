<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\User;
use App\Models\KeyWord;
use Illuminate\Http\Request;
use App\Models\ContextualCampaign;
use Illuminate\Support\Facades\Hash;

class CampaignController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function dashboard()
    {
        $campaigns = Campaign::with('keywords')->where('user_id',auth()->user()->id)->get();
        $contextualCampaigns = ContextualCampaign::with('keywords')->where('user_id',auth()->user()->id)->get();

        return view('dashboard', compact('campaigns','contextualCampaigns'));
    }

    // ... (keep all your existing user management methods) ...

    public function index()
    {
        return view('campaign.create');
    }
    public function redirectViaGoogle($id, Request $request)
{
    $campaign = Campaign::with('keywords')->findOrFail($id);

    // Get search keyword (first one)
    $keyword = $campaign->keywords->first()?->name ?? $campaign->name;

    // Build Amazon destination URL
    $amazonUrl = $campaign->link; // Already contains ?k=...&gclid=...&maas=...

    // Build fake Google query URL for display simulation (does not really search Google)
    $googleQuery = "https://www.google.com/search?q=" . urlencode($keyword);

    return view('campaign.redirect', compact('googleQuery', 'amazonUrl', 'keyword'));
}

    public function store(Request $request)
    {
        $campaign = new Campaign();
        $campaign->name = $request->name;
        $campaign->asin = $request->asin;
        $campaign->market_place = $request->market_place;
        $campaign->mass = $request->mass;
        $campaign->user_id = auth()->user()->id;
        $campaign->save();

        // Save keywords + weights
        $keywords = $request->keyword ?? [];
        $weights = $request->weight ?? [];

        foreach ($keywords as $index => $keyword) {
            if ($keyword) {
                KeyWord::create([
                    'campaign_id' => $campaign->id,
                    'name' => $keyword,
                    'value' => $weights[$index] ?? null,
                ]);
            }
        }

        // Generate the Google Redirect URL using the new logic
        $redirectUrl = $this->generateGoogleRedirectUrl($campaign, $keywords);
   
        // Save the redirect URL as the campaign link
        $campaign->link = $redirectUrl;
        $campaign->save();
    
        return redirect(url('/dashboard'))->with('success', 'Campaign created successfully!');
    }

    // public function update(Request $request, $id)
    // {
    //     $campaign = Campaign::findOrFail($id);

    //     // Update campaign fields
    //     $campaign->name = $request->name;
    //     $campaign->asin = $request->asin;
    //     $campaign->market_place = $request->market_place;
    //     $campaign->mass = $request->mass;
    //     $campaign->user_id = auth()->user()->id;
    //     $campaign->save();

    //     // Delete old keywords
    //     $campaign->keywords()->delete();

    //     // Add new keywords
    //     $keywords = $request->keyword ?? [];
    //     $weights = $request->weight ?? [];

    //     foreach ($keywords as $index => $keyword) {
    //         if ($keyword) {
    //             KeyWord::create([
    //                 'campaign_id' => $campaign->id,
    //                 'name' => $keyword,
    //                 'value' => $weights[$index] ?? null,
    //             ]);
    //         }
    //     }

    //     // Regenerate the Google Redirect URL
    //     $redirectUrl = $this->generateGoogleRedirectUrl($campaign, $keywords);

    //     // Update campaign link
    //     $campaign->link = $redirectUrl;
    //     $campaign->save();

    //     return redirect(url('/dashboard'))->with('success', 'Campaign updated successfully!');
    // }
    public function update(Request $request, $id)
    {
        // 1) Validate
        $data = $request->validate([
            'name'                    => 'required|string|max:255',
            'asin'                    => 'required|string|max:50',
            'market_place'            => 'required|string',
            'mass'                    => 'nullable|string|max:100',
            'existing_keyword.*.name' => 'nullable|string|max:255',
            'existing_keyword.*.value'=> 'nullable|integer|min:1',
            'deleted_keywords'        => 'nullable|array',
            'deleted_keywords.*'      => 'integer',
            'new_keyword.*'           => 'nullable|string|max:255',
            'new_weight.*'            => 'nullable|integer|min:1',
        ]);

        // 2) Update Campaign core fields
        $campaign = Campaign::findOrFail($id);
        $campaign->update([
            'name'         => $data['name'],
            'asin'         => $data['asin'],
            'market_place' => $data['market_place'],
            'mass'         => $data['mass'] ?? null,
        ]);

        // 3) Delete any keywords the user removed
        if (!empty($data['deleted_keywords'])) {
            KeyWord::whereIn('id', $data['deleted_keywords'])->delete();
        }

        // 4) Update existing keywords
        foreach ($data['existing_keyword'] ?? [] as $kwId => $kw) {
            if (trim($kw['name'] ?? '') !== '') {
                KeyWord::where('id', $kwId)
                       ->update([
                            'name'  => $kw['name'],
                            'value' => $kw['value'] ?? null,
                       ]);
            }
        }

        // 5) Insert brand-new keywords
        foreach ($data['new_keyword'] ?? [] as $idx => $name) {
            if (trim($name) !== '') {
                KeyWord::create([
                    'campaign_id' => $campaign->id,
                    'name'        => $name,
                    'value'       => $data['new_weight'][$idx] ?? null,
                ]);
            }
        }

        // 6) Regenerate your redirect link
        $allKW = $campaign->keywords()->pluck('name')->all();
        $campaign->link = $this->generateGoogleRedirectUrl($campaign, $allKW);
        $campaign->save();

        return redirect()->route('dashboard')
                         ->with('success', 'Campaign updated successfully!');
    }

    /**
     * Generate Google Redirect URL with proper structure
     */
   private function generateGoogleRedirectUrl($campaign, $keywords)
{
    $marketplaceDomains = [
        'com' => 'www.amazon.com',
        'ca' => 'www.amazon.ca',
        'com.mx' => 'www.amazon.com.mx',
        'co.uk' => 'www.amazon.co.uk',
        'de' => 'www.amazon.de',
        'es' => 'www.amazon.es',
        'fr' => 'www.amazon.fr',
        'co.in' => 'www.amazon.in',
        'it' => 'www.amazon.it',
        'co.jp' => 'www.amazon.co.jp',
        'com.br' => 'www.amazon.com.br'
    ];

    $domain = $marketplaceDomains[$campaign->market_place] ?? 'www.amazon.com';

    // Prepare Amazon search URL
    $searchKeyword = !empty($keywords) ? $keywords[0] : str_replace(' ', '+', strtolower($campaign->name));
    $gclid = $this->generateGclid($campaign);

    $params = [
        'k' => $searchKeyword,
        'hidden-keywords' => $campaign->asin,
        'gclid' => $gclid,
    ];

    if (!empty($campaign->mass)) {
        $maasId = $this->generateMaasId($campaign);
        $affiliateTag = $this->getAffiliateTag($campaign);
        $params['maas'] = "?maas={$maasId}";
        $params['tag'] = $affiliateTag;
        $params['ref'] = 'aa_' . $affiliateTag;
    }

    // Step 1: Build the Amazon URL
    $amazonUrl = "https://{$domain}/s?" . http_build_query($params);

    // Step 2: Encode the Amazon URL into a Google redirect wrapper
    $googleRedirectUrl = "https://www.google.com/url?url=" . urlencode($amazonUrl) . "&sa=t";

    return $amazonUrl;
}



    /**
     * Generate unique GCLID for campaign tracking
     */
    private function generateGclid($campaign)
    {
        // Generate a unique GCLID-like identifier
        // In a real implementation, this would come from Google Ads
        $timestamp = time();
        $campaignHash = substr(md5($campaign->id . $campaign->name), 0, 8);
        return "3C1clS3H3rNCycFmUoXXZj3pG6DdBB3afI6RXZY8AkF0XEQL51hH{$campaignHash}{$timestamp}";
    }

    /**
     * Generate MAAS ID for Amazon attribution
     */
    private function generateMaasId($campaign)
    {
        // Generate a MAAS-style identifier
        $campaignHash = substr(md5($campaign->id . $campaign->asin), 0, 20);
        return "maas_adg_{$campaignHash}_afap_abs";
    }

    /**
     * Get affiliate tag for the campaign
     */
    private function getAffiliateTag($campaign)
    {
        // You can customize this based on your affiliate setup
        // For now, using a default tag
        return 'maas';
    }

    /**
     * Generate campaign link for copying (same as existing link)
     */
    public function generateCampaignLink($id)
    {
        $campaign = Campaign::with('keywords')->findOrFail($id);

        return response()->json([
            'success' => true,
            'campaign_link' => $campaign->link,
            'campaign_name' => $campaign->name,
            'keywords_count' => $campaign->keywords->count()
        ]);
    }

    public function edit(Request $request, $id)
    {
        $campaign = Campaign::with('keywords')->findOrFail($id);
        return view('campaign.edit', compact('campaign'));
    }

    public function destroy($id)
    {
        $campaign = Campaign::findOrFail($id);
        $campaign->keywords()->delete(); // Delete associated keywords
        $campaign->delete(); // Delete the campaign

        return redirect(url('/dashboard'))->with('success', 'Campaign deleted successfully!');
    }

    // ... (keep all your existing user management methods) ...
}
