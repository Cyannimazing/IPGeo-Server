<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GeoInfoResource extends JsonResource
{
    public function toArray(Request $request)
    {
        $raw = is_array($this->resource) ? $this->resource : [];

        return [
            'ip' => $raw['ip'] ?? null,
            'city' => $raw['city'] ?? null,
            'region' => $raw['region'] ?? null,
            'country' => $raw['country'] ?? null,
            'loc' => $raw['loc'] ?? null,
            'org' => $raw['org'] ?? null,
            'postal' => $raw['postal'] ?? null,
            'timezone' => $raw['timezone'] ?? null,
            'raw' => $raw,
        ];
    }
}
