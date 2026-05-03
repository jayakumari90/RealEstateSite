<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'license_number',
        'experience'
    ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }
}
