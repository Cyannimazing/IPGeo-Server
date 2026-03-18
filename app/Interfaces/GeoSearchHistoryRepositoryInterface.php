<?php

namespace App\Interfaces;

use App\Models\GeoSearchHistory;
use Illuminate\Support\Collection;

interface GeoSearchHistoryRepositoryInterface
{
    public function create(int $userId, array $geoData);

    public function listByUser(int $userId);

    public function findUserHistoryById(int $userId, int $historyId);

    public function deleteManyByIds(int $userId, array $historyIds);
}
