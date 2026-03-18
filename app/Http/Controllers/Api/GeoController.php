<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Geo\DeleteHistoriesRequest;
use App\Http\Requests\Geo\SearchGeoRequest;
use App\Http\Resources\GeoHistoryResource;
use App\Http\Resources\GeoInfoResource;
use App\Interfaces\GeoServiceInterface;
use App\Models\GeoSearchHistory;
use Exception;
use Illuminate\Http\Request;

class GeoController extends Controller
{
    public function __construct(private readonly GeoServiceInterface $geoService)
    {
    }

    public function current(Request $request)
    {
        try {
            $geoData = $this->geoService->fetchCurrentGeo();
        } catch (Exception $exception) {
            return response()->json(['message' => $exception->getMessage()], 500);
        }

        $this->geoService->saveSearchHistory((int) $request->user()->id, $geoData);

        return response()->json([
            'data' => new GeoInfoResource($geoData),
        ]);
    }

    public function search(SearchGeoRequest $request)
    {
        try {
            $geoData = $this->geoService->fetchGeoByIp($request->validated('ip'));
        } catch (Exception $exception) {
            return response()->json(['message' => $exception->getMessage()], 500);
        }

        $history = $this->geoService->saveSearchHistory((int) $request->user()->id, $geoData);

        return response()->json([
            'data' => new GeoInfoResource($geoData),
            'history' => new GeoHistoryResource($history),
        ]);
    }

    public function history(Request $request)
    {
        $histories = $this->geoService->getHistories((int) $request->user()->id);

        return response()->json([
            'data' => GeoHistoryResource::collection($histories),
        ]);
    }

    public function showHistory(Request $request, GeoSearchHistory $history)
    {
        if ((int) $history->user_id !== (int) $request->user()->id) {
            return response()->json(['message' => 'History not found.'], 404);
        }

        return response()->json([
            'data' => new GeoInfoResource($history->raw_response ?? []),
        ]);
    }

    public function deleteHistories(DeleteHistoriesRequest $request)
    {
        $deleted = $this->geoService->deleteHistories((int) $request->user()->id, $request->validated('history_ids'));

        return response()->json([
            'message' => 'Selected histories deleted.',
            'deleted_count' => $deleted,
        ]);
    }
}
