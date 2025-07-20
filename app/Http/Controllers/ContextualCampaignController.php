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

        public function store(Request $request)
    {
      $campaign = new ContextualCampaign();
    $campaign->name = $request->name;
    $campaign->asin = $request->asin;
    $campaign->market_place = $request->market_place;
    $campaign->link = $request->link;
    $campaign->head_tracking = @$request->head_tracking;
    $campaign->body_tracking = @$request->body_tracking;
    $campaign->save();

    // Step 2: Save keywords + weights
    $keywords = $request->keyword ?? [];


   foreach ($keywords as $index => $keyword) {
        if ($keyword) {
            KeyWord::create([
                'contextual_id' => $campaign->id,
                'name' => $keyword,

            ]);
        }
    }
 return redirect(url('/dashboard'))->with('success', 'Campaign created successfully!');

    }


        public function edit(Request $request,$id)
    {
      $campaign = ContextualCampaign::with('keywords')->findOrFail($id);
        return view('contextual.edit', compact('campaign'));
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
    $campaign->save();

    // Step 1: Delete existing keywords linked to this contextual campaign
    KeyWord::where('contextual_id', $campaign->id)->delete();

    // Step 2: Save updated keywords
    $keywords = $request->keyword ?? [];

    foreach ($keywords as $keyword) {
        if ($keyword) {
            KeyWord::create([
                'contextual_id' => $campaign->id,
                'name' => $keyword,
            ]);
        }
    }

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
    public function show(ContextualCampaign $contextualCampaign)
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
        $campaign = ContextualCampaign::findOrFail($id);
        $campaign->keywords()->delete(); // Delete associated keywords
        $campaign->delete(); // Delete the campaign

        return redirect(url('/dashboard'))->with('success', 'Contextual Campaign deleted successfully!');
    }
}
