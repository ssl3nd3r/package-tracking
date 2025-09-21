<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\EventService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use OpenApi\Annotations as OA;

class EventController extends Controller
{
    protected EventService $eventService;

    public function __construct(EventService $eventService)
    {
        $this->eventService = $eventService;
    }

    /**
     * @OA\Get(
     *     path="/events",
     *     summary="Get all events",
     *     tags={"Events"},
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of items per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=15)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $events = $this->eventService->getAllEvents($perPage);

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }

    /**
     * @OA\Get(
     *     path="/events/recipient/{recipientId}",
     *     summary="Get events by recipient",
     *     tags={"Events"},
     *     @OA\Parameter(
     *         name="recipientId",
     *         in="path",
     *         description="Recipient ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of items per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=15)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     * Get events by recipient
     */
    public function byRecipient(Request $request, string $recipientId): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $events = $this->eventService->getEventsByRecipient((int) $recipientId, $perPage);

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }

    /**
     * Get events by package
     */
    public function byPackage(Request $request, string $packageId): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $events = $this->eventService->getEventsByPackage((int) $packageId, $perPage);

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }

    /**
     * Get events by model
     */
    public function byModel(Request $request, string $modelId): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $events = $this->eventService->getEventsByModel((int) $modelId, $perPage);

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }

    /**
     * Get events by type
     */
    public function byType(Request $request, string $eventType): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $events = $this->eventService->getEventsByType($eventType, $perPage);

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }

    /**
     * Get events by date range
     */
    public function byDateRange(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'per_page' => 'nullable|integer|min:1|max:100'
        ]);

        $perPage = $request->get('per_page', 15);
        $events = $this->eventService->getEventsByDateRange(
            $request->start_date,
            $request->end_date,
            $perPage
        );

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }

    /**
     * @OA\Get(
     *     path="/events/stats",
     *     summary="Get event statistics",
     *     tags={"Events"},
     *     @OA\Parameter(
     *         name="package_id",
     *         in="query",
     *         description="Filter by package ID",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="recipient_id",
     *         in="query",
     *         description="Filter by recipient ID",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="model_id",
     *         in="query",
     *         description="Filter by model ID",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="start_date",
     *         in="query",
     *         description="Start date filter",
     *         required=false,
     *         @OA\Schema(type="string", format="date")
     *     ),
     *     @OA\Parameter(
     *         name="end_date",
     *         in="query",
     *         description="End date filter",
     *         required=false,
     *         @OA\Schema(type="string", format="date")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     * Get event statistics
     */
    public function stats(Request $request): JsonResponse
    {
        $filters = $request->only([
            'package_id',
            'recipient_id',
            'model_id',
            'start_date',
            'end_date'
        ]);

        $stats = $this->eventService->getEventStats($filters);

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get top performing models
     */
    public function topModels(Request $request): JsonResponse
    {
        $request->validate([
            'limit' => 'nullable|integer|min:1|max:100',
            'package_id' => 'nullable|exists:packages,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        $filters = $request->only(['package_id', 'start_date', 'end_date']);
        $limit = $request->get('limit', 10);

        $models = $this->eventService->getTopPerformingModels($limit, $filters);

        return response()->json([
            'success' => true,
            'data' => $models
        ]);
    }

    /**
     * Get recipient engagement metrics
     */
    public function recipientEngagement(string $recipientId): JsonResponse
    {
        $metrics = $this->eventService->getRecipientEngagementMetrics((int) $recipientId);

        return response()->json([
            'success' => true,
            'data' => $metrics
        ]);
    }

    /**
     * Get package performance metrics
     */
    public function packagePerformance(string $packageId): JsonResponse
    {
        $metrics = $this->eventService->getPackagePerformanceMetrics((int) $packageId);

        return response()->json([
            'success' => true,
            'data' => $metrics
        ]);
    }

    /**
     * Clean up old events (admin only)
     */
    public function cleanup(Request $request): JsonResponse
    {
        $request->validate([
            'days_old' => 'nullable|integer|min:30|max:3650'
        ]);

        $daysOld = $request->get('days_old', 365);
        $deletedCount = $this->eventService->cleanupOldEvents($daysOld);

        return response()->json([
            'success' => true,
            'message' => "Cleaned up {$deletedCount} old events",
            'deleted_count' => $deletedCount
        ]);
    }
}
