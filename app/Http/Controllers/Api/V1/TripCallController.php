<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Services\Calls\TripCallService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** In-app voice call between a trip's rider and driver. */
class TripCallController extends Controller
{
    public function __construct(private TripCallService $calls) {}

    public function start(Request $request, Trip $trip): JsonResponse
    {
        return ApiResponse::ok($this->calls->start($request->user(), $trip), 'Calling…', 201);
    }

    public function answer(Request $request, Trip $trip): JsonResponse
    {
        return ApiResponse::ok($this->calls->answer($request->user(), $trip));
    }

    public function end(Request $request, Trip $trip): JsonResponse
    {
        $this->calls->end($request->user(), $trip);

        return ApiResponse::ok(null, 'Call ended.');
    }
}
