<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ContextualCampaignController;

use Illuminate\Support\Facades\Route;




Route::get('/proxy', function () {
    $url = request()->get('url'); // Get the URL to proxy

    // Make the request to the provided URL
    try {
        $response = Http::withHeaders([
            'referer' => 'https://oahive.com',
        ])->get($url);

        // Return the response from the external server (Amazon in this case)
        return response($response->body(), $response->status())
            ->header('Content-Type', 'application/json');
    } catch (\Exception $e) {
        return response("Error fetching URL", 500);
    }
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
 // Add these routes to your existing contextual campaign routes
    // Route::get('/contextual/campaign/view/{id}', [ContextualCampaignController::class, 'viewOnAmazon'])->name('contextual.campaign.view');
    // Route::get('/contextual/campaign/link/{id}', [ContextualCampaignController::class, 'generateContextualLink'])->name('contextual.campaign.link');
    Route::get('/api/contextualRedirect/{token}', [ContextualCampaignController::class, 'contextualRedirect'])->name('contextual.redirect');

    // Contextual Campaign Execution Routes
    Route::get('/contextual/campaign/execute/{id}', [ContextualCampaignController::class, 'executeCampaign'])->name('contextual.campaign.execute');
    Route::get('/contextual/campaign/search/{id}', [ContextualCampaignController::class, 'performSearch'])->name('contextual.campaign.search');
    Route::get('/contextual/campaign/final/{id}', [ContextualCampaignController::class, 'getFinalUrl'])->name('contextual.campaign.final');
    Route::get('/contextual/campaign/link/{id}', [ContextualCampaignController::class, 'generateLink'])->name('contextual.campaign.link');
// Add this route for Google campaign link generation
    Route::get('/campaign/link/{id}', [CampaignController::class, 'generateCampaignLink'])->name('campaign.link');
    Route::get('/campaign/redirect/{id}', [CampaignController::class, 'redirectViaGoogle'])
    ->name('campaign.redirect');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/', function () {
        return redirect('/dashboard');
    });
    Route::get('/dashboard', [CampaignController::class, 'dashboard'])->name('dashboard');

    Route::get('/create/campaign', [CampaignController::class, 'index'])->name('create.campaign');
    Route::post('store/campaign', [CampaignController::class, 'store'])->name('campaign.store');
    Route::get('/campaign/edit/{id}', [CampaignController::class, 'edit'])->name('campaign.edit');
    Route::post('/campaign/edit/{id}', [CampaignController::class, 'update'])->name('campaign.update');
    Route::get('/campaign/delete/{id}', [CampaignController::class, 'destroy'])->name('campaign.delete');
    


    Route::get('/contextual/campaign', [ContextualCampaignController::class, 'index'])->name('contextual.campaign');
    Route::post('/contextual/campaign/store', [ContextualCampaignController::class, 'store'])->name('contextual.campaign.store');
    Route::get('/contextual/campaign/edit/{id}', [ContextualCampaignController::class, 'edit'])->name('contextual.campaign.edit');
    Route::post('/contextual/campaign/edit/{id}', [ContextualCampaignController::class, 'update'])->name('contextual.campaign.update');
    Route::get('/contextual/campaign/delete/{id}', [ContextualCampaignController::class, 'destroy'])->name('contextual.campaign.delete');



    Route::get('/users', [UserController::class, 'list'])->name('admin.users');
    Route::get('/user/create', [UserController::class, 'usercreate'])->name('admin.user.create');
    Route::post('/user/store', [UserController::class, 'userstore'])->name('admin.user.store');
    Route::get('/user/edit/{id}', [UserController::class, 'useredit'])->name('admin.user.edit');
    Route::post('/user/edit/{id}', [UserController::class, 'userupdate'])->name('admin.user.update');
    Route::get('/user/delete/{id}', [UserController::class, 'userdelete'])->name('admin.user.delete');












});

require __DIR__.'/auth.php';
