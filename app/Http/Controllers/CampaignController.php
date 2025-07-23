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
        if(auth()->user()->role == 'admin') {
            $campaigns = Campaign::with('keywords','user')->get();
            $contextualCampaigns = ContextualCampaign::with('keywords','user')->get();
            
        }else{
            $campaigns = Campaign::with('keywords','user')->where('user_id',auth()->user()->id)->get();
            $contextualCampaigns = ContextualCampaign::with('keywords','user')->where('user_id',auth()->user()->id)->get();
            
        }
        
        
        return view('dashboard', compact('campaigns','contextualCampaigns'));
    }
    
    // ... (keep all your existing user management methods) ...
    
    public function index()
    {
        $users = User::where('role', 'user')->get();
        return view('campaign.create', compact('users'));
    }
    
    public function store(Request $request)
    {
        $campaign = new Campaign();
        $campaign->name = $request->name;
        $campaign->asin = $request->asin;
        $campaign->market_place = $request->market_place;
        $campaign->mass = $request->mass;
        $campaign->save();
        
        $campaign = new Campaign();
        $campaign->name = $request->name;
        $campaign->asin = $request->asin;
        $campaign->market_place = $request->market_place;
        $campaign->mass = $request->mass;
        $campaign->user_id = $request->user_id;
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
        
        $destination = "https://www.amazon.com/dp/{$request->asin}";
        $html = "<html><head>{$encodedScripts}<meta http-equiv=\"refresh\" content=\"1;url={$destination}\" /></head><body></body></html>";
        
        // Step 4: Save HTML to public directory and store link
        $fileName = 'campaign_' . $campaign->id . '.html';
        $filePath = public_path('campaign_pages/' . $fileName);
        
        // Ensure directory exists
        if (!file_exists(public_path('campaign_pages'))) {
            mkdir(public_path('campaign_pages'), 0777, true);
        }
        
        file_put_contents($filePath, $html);
        
        // Save link in DB
        $campaign->link = url('campaign_pages/' . $fileName);
        $campaign->save();
        return redirect(url('/dashboard'))->with('success', 'Campaign created successfully!');
    }
    
    public function edit(Request $request,$id)
    {
        $campaign = Campaign::with('keywords')->findOrFail($id);
        $users = User::where('role', 'user')->get();
        return view('campaign.edit', compact('campaign','users'));
    }
    
    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);
        
        // Update campaign fields
        $campaign->name = $request->name;
        $campaign->asin = $request->asin;
        $campaign->market_place = $request->market_place;
        $campaign->mass = $request->mass;
        $campaign->user_id = $request->user_id;
        $campaign->save();
        // Update campaign fields
        $campaign->name = $request->name;
        $campaign->asin = $request->asin;
        $campaign->market_place = $request->market_place;
        $campaign->mass = $request->mass;
        $campaign->save();
        
        // Delete old keywords
        $campaign->keywords()->delete();
        
        // Add new keywords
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
        
        // Regenerate the Google Redirect URL
        $redirectUrl = $this->generateGoogleRedirectUrl($campaign, $keywords);
        
        // Update campaign link
        $campaign->link = $redirectUrl;
        $campaign->save();
        
        return redirect(url('/dashboard'))->with('success', 'Campaign updated successfully!');
    }
    
    /**
    * Generate Google Redirect URL with proper structure
    */
    private function generateGoogleRedirectUrl($campaign, $keywords)
    {
        // Get marketplace domain mapping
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
        
        // Use the first keyword as the main search term, or generate from campaign name if no keywords
        $searchKeyword = !empty($keywords) ? $keywords[0] : str_replace(' ', '+', strtolower($campaign->name));
        $searchKeyword = str_replace(' ', '+', $searchKeyword);
        
        // Generate unique identifiers
        $gclid = $this->generateGclid($campaign);
        $maasId = $this->generateMaasId($campaign);
        $affiliateTag = $this->getAffiliateTag($campaign);
        
        // Build the URL components
        $baseUrl = "https://{$domain}/s";
        $params = [
            'k' => $searchKeyword,
            'hidden-keywords' => $campaign->asin,
            'gclid' => $gclid,
            'maas' => '%3Fmaas%3D' . $maasId,
            'tag' => $affiliateTag,
            'ref' => 'aa_' . $affiliateTag
        ];
        
        // Add mass parameter if provided
        if (!empty($campaign->mass)) {
            $params['mass'] = $campaign->mass;
        }
        
        // Build query string
        $queryString = http_build_query($params);
        
        return $baseUrl . '?' . $queryString;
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
    
    
    public function destroy($id)
    {
        $campaign = Campaign::findOrFail($id);
        $campaign->keywords()->delete(); // Delete associated keywords
        $campaign->delete(); // Delete the campaign
        
        return redirect(url('/dashboard'))->with('success', 'Campaign deleted successfully!');
    }
    
    // ... (keep all your existing user management methods) ...
}