<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Observation extends Model
{
    protected $fillable = [
        'user_id', 'species', 'description', 'photo',
        'latitude', 'longitude', 'location_name', 'ai_model', 'verified',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusAttribute(): string
    {
        return $this->verified ? 'verified' : 'unverified';
    }
}

