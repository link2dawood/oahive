<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContextualCampaign extends Model
{
        protected $guarded = [];

    public function keywords()
    {
        return $this->hasMany(KeyWord::class, 'contextual_id');
    }
}
