<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GeoHistoryResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'ip' => $this->ip,
            'city' => $this->city,
            'region' => $this->region,
            'country' => $this->country,
            'loc' => $this->loc,
            'timezone' => $this->timezone,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
