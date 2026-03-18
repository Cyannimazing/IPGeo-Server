<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeoSearchHistory extends Model
{
    protected $fillable = [
        'user_id',
        'ip',
        'city',
        'region',
        'country',
        'loc',
        'postal',
        'timezone',
        'raw_response',
    ];

    protected function casts()
    {
        return [
            'raw_response' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
