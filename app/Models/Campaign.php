<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $guarded = [];

    public function keywords()
    {
        return $this->hasMany(KeyWord::class, 'campaign_id');
    }
}
