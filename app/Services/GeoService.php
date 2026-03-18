<?php

namespace App\Services;

use App\Interfaces\GeoSearchHistoryRepositoryInterface;
use App\Interfaces\GeoServiceInterface;
use App\Models\GeoSearchHistory;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class GeoService implements GeoServiceInterface
{
    public function __construct(private readonly GeoSearchHistoryRepositoryInterface $geoSearchHistoryRepository)
    {
    }

    public function fetchCurrentGeo()
    {
        return $this->requestGeo('https://ipinfo.io//geo');
    }

    public function fetchGeoByIp(string $ip)
    {
        return $this->requestGeo("https://ipinfo.io/{$ip}/geo");
    }

    public function saveSearchHistory(int $userId, array $geoData)
    {
        return $this->geoSearchHistoryRepository->create($userId, $geoData);
    }

    public function getHistories(int $userId)
    {
        return $this->geoSearchHistoryRepository->listByUser($userId);
    }

    public function getHistoryById(int $userId, int $historyId)
    {
        return $this->geoSearchHistoryRepository->findUserHistoryById($userId, $historyId);
    }

    public function deleteHistories(int $userId, array $historyIds)
    {
        return $this->geoSearchHistoryRepository->deleteManyByIds($userId, $historyIds);
    }

    private function requestGeo(string $url)
    {
        try {
            $response = Http::timeout(10)->acceptJson()->get($url);
        } catch (Exception $exception) {
            throw new Exception('Geo API connection failed.');
        }

        if (! $response->successful()) {
            throw new Exception('Unable to fetch geo information.');
        }

        $data = $response->json();

        if (! is_array($data)) {
            throw new Exception('Invalid geo API response.');
        }

        return $data;
    }
}
