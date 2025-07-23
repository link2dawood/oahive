<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeyWord extends Model
{
     protected $guarded = [];

    public function  campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }

        public function contextualcampaigns()
    {
        return $this->belongsTo(ContextualCampaign::class, 'contextual_id');
    }
}
