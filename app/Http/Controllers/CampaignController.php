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
        $campaigns = Campaign::with('keywords')->get();
        $contextualCampaigns = ContextualCampaign::with('keywords')->get();

        return view('dashboard', compact('campaigns','contextualCampaigns'));
    }


    public function list()
    {
        $users = User::where('role', 'user')->get(); // Assuming you have a role field to filter admins
        return view('users.list', compact('users'));
    }

    public function usercreate()
    {
        return view('users.create');
    }
    public function userstore(Request $request)
    {
 $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'mobile' => 'required|string|max:20|unique:users,mobile',
        'password' => 'required|string|min:6',
    ]);

    // Create user
    $user = new User();
    $user->name = $validated['name'];
    $user->email = $validated['email'];
    $user->mobile = $validated['mobile'];
    $user->password = Hash::make($validated['password']); // Always hash passwords
    $user->save();

    return redirect(url('/users'))->with('success', 'User created successfully!');

    }

    public function useredit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function userupdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'mobile' => 'required|string|max:20|unique:users,mobile,' . $user->id,
            'password' => 'nullable|string|min:6',
        ]);

        // Update user fields
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->mobile = $validated['mobile'];
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();

        return redirect(url('/users'))->with('success', 'User updated successfully!');
    }

public function userdelete($id)
{
    $user = User::findOrFail($id);

    // Delete related campaigns
    $user->campaigns()->delete();
    $user->contextualcampaigns()->delete();

    // Now delete the user
    $user->delete();

    return redirect(url('/users'))->with('success', 'User and related campaigns deleted successfully!');
}






    public function index()
    {
        return view('campaign.create');
    }

        public function store(Request $request)
    {

    $campaign = new Campaign();
    $campaign->name = $request->name;
    $campaign->asin = $request->asin;
    $campaign->market_place = $request->market_place;
    $campaign->mass = $request->mass;
    $campaign->save();

    // Step 2: Save keywords + weights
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

    $encodedScripts = collect($keywords)
        ->filter()
        ->map(function ($k) use ($request) {
            return "<script>fetch(\"https://www.amazon.{$request->market_place}/s/query?k=" . urlencode($k) . "\", {credentials: 'include', mode: 'no-cors'});</script>";
        })
        ->implode('');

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

        return view('campaign.edit', compact('campaign'));
    }

    public function update(Request $request, $id)
{
    $campaign = Campaign::findOrFail($id);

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

    // Regenerate encoded HTML with scripts
    $encodedScripts = collect($keywords)
        ->filter()
        ->map(function ($k) use ($request) {
            return "<script>fetch(\"https://www.amazon.{$request->market_place}/s/query?k=" . urlencode($k) . "\", {credentials: 'include', mode: 'no-cors'});</script>";
        })
        ->implode('');

    $destination = "https://www.amazon.com/dp/{$request->asin}";
    $html = "<html><head>{$encodedScripts}<meta http-equiv=\"refresh\" content=\"1;url={$destination}\" /></head><body></body></html>";

    // Save HTML file
    $fileName = 'campaign_' . $campaign->id . '.html';
    $filePath = public_path('campaign_pages/' . $fileName);

    if (!file_exists(public_path('campaign_pages'))) {
        mkdir(public_path('campaign_pages'), 0777, true);
    }

    file_put_contents($filePath, $html);

    // Update campaign link
    $campaign->link = url('campaign_pages/' . $fileName);
    $campaign->save();

    return redirect(url('/dashboard'))->with('success', 'Campaign updated successfully!');
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */


    /**
     * Display the specified resource.
     */
    public function show(Campaign $campaign)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */


    /**
     * Update the specified resource in storage.
     */


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $campaign = Campaign::findOrFail($id);
        $campaign->keywords()->delete(); // Delete associated keywords
        $campaign->delete(); // Delete the campaign

        return redirect(url('/dashboard'))->with('success', 'Campaign deleted successfully!');
    }
}
