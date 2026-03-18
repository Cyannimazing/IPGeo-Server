<?php

namespace App\Interfaces;

use App\Models\GeoSearchHistory;
use Illuminate\Support\Collection;

interface GeoServiceInterface
{
    public function fetchCurrentGeo();

    public function fetchGeoByIp(string $ip);

    public function saveSearchHistory(int $userId, array $geoData);

    public function getHistories(int $userId);

    public function getHistoryById(int $userId, int $historyId);

    public function deleteHistories(int $userId, array $historyIds);
}
