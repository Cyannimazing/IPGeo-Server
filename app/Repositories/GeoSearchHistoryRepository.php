<?php

namespace App\Repositories;

use App\Interfaces\GeoSearchHistoryRepositoryInterface;
use App\Models\GeoSearchHistory;
use Illuminate\Support\Collection;

class GeoSearchHistoryRepository implements GeoSearchHistoryRepositoryInterface
{
    public function create(int $userId, array $geoData)
    {
        return GeoSearchHistory::query()->create([
            'user_id' => $userId,
            'ip' => $geoData['ip'] ?? '',
            'city' => $geoData['city'] ?? null,
            'region' => $geoData['region'] ?? null,
            'country' => $geoData['country'] ?? null,
            'loc' => $geoData['loc'] ?? null,
            'postal' => $geoData['postal'] ?? null,
            'timezone' => $geoData['timezone'] ?? null,
            'raw_response' => $geoData,
        ]);
    }

    public function listByUser(int $userId)
    {
        return GeoSearchHistory::query()
            ->where('user_id', $userId)
            ->latest()
            ->get();
    }

    public function findUserHistoryById(int $userId, int $historyId)
    {
        return GeoSearchHistory::query()
            ->where('user_id', $userId)
            ->where('id', $historyId)
            ->first();
    }

    public function deleteManyByIds(int $userId, array $historyIds)
    {
        return GeoSearchHistory::query()
            ->where('user_id', $userId)
            ->whereIn('id', $historyIds)
            ->delete();
    }
}
