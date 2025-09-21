<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RecipientService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use OpenApi\Annotations as OA;

class RecipientController extends Controller
{
    protected RecipientService $recipientService;

    public function __construct(RecipientService $recipientService)
    {
        $this->recipientService = $recipientService;
    }

    /**
     * @OA\Get(
     *     path="/recipients",
     *     summary="Get all recipients",
     *     tags={"Recipients"},
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of items per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=15)
     *     ),
     *     @OA\Parameter(
     *         name="package_id",
     *         in="query",
     *         description="Filter by package ID",
     *         required=false,
     *         @OA\Schema(type="integer")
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
        $packageId = $request->get('package_id');

        if ($packageId) {
            $recipients = $this->recipientService->getRecipientsByPackage((int) $packageId, $perPage);
        } else {
            $recipients = $this->recipientService->getAllRecipients($perPage);
        }

        return response()->json([
            'success' => true,
            'data' => $recipients
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'package_id' => 'required|exists:packages,id',
            'user_id' => 'nullable|exists:users,id',
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:255',
            'status' => 'nullable|in:pending,viewed,completed'
        ]);

        $recipient = $this->recipientService->createRecipient($request->all());

        return response()->json([
            'success' => true,
            'data' => $recipient,
            'message' => 'Recipient created successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $recipient = $this->recipientService->getRecipientById((int) $id);

        if (!$recipient) {
            return response()->json([
                'success' => false,
                'message' => 'Recipient not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $recipient
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'package_id' => 'sometimes|required|exists:packages,id',
            'user_id' => 'nullable|exists:users,id',
            'email' => 'sometimes|required|email|max:255',
            'name' => 'nullable|string|max:255',
            'status' => 'nullable|in:pending,viewed,completed'
        ]);

        $recipient = $this->recipientService->updateRecipient((int) $id, $request->all());

        if (!$recipient) {
            return response()->json([
                'success' => false,
                'message' => 'Recipient not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $recipient,
            'message' => 'Recipient updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $deleted = $this->recipientService->deleteRecipient((int) $id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Recipient not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Recipient deleted successfully'
        ]);
    }

    /**
     * @OA\Post(
     *     path="/recipients/{id}/view-package",
     *     summary="Mark package as viewed by recipient",
     *     tags={"Recipients"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Recipient ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Package marked as viewed",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Package marked as viewed")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Recipient not found"
     *     )
     * )
     * Mark package as viewed
     */
    public function viewPackage(Request $request, string $id): JsonResponse
    {
        $viewed = $this->recipientService->markPackageAsViewed(
            (int) $id,
            $request->ip(),
            $request->userAgent()
        );

        if (!$viewed) {
            return response()->json([
                'success' => false,
                'message' => 'Recipient not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Package marked as viewed'
        ]);
    }

    /**
     * Track model view
     */
    public function viewModel(Request $request, string $id, string $modelId): JsonResponse
    {
        $tracked = $this->recipientService->trackModelView(
            (int) $id,
            (int) $modelId,
            $request->ip(),
            $request->userAgent()
        );

        if (!$tracked) {
            return response()->json([
                'success' => false,
                'message' => 'Recipient not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Model view tracked'
        ]);
    }

    /**
     * Add model to shortlist
     */
    public function shortlistModel(Request $request, string $id, string $modelId): JsonResponse
    {
        $request->validate([
            'model_id' => 'required|exists:models,id'
        ]);

        $added = $this->recipientService->addToShortlist((int) $id, (int) $modelId);

        if (!$added) {
            return response()->json([
                'success' => false,
                'message' => 'Recipient not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Model added to shortlist'
        ]);
    }

    /**
     * Remove model from shortlist
     */
    public function unshortlistModel(Request $request, string $id, string $modelId): JsonResponse
    {
        $removed = $this->recipientService->removeFromShortlist((int) $id, (int) $modelId);

        if (!$removed) {
            return response()->json([
                'success' => false,
                'message' => 'Model not found in shortlist'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Model removed from shortlist'
        ]);
    }

    /**
     * Track model download
     */
    public function downloadModel(Request $request, string $id, string $modelId): JsonResponse
    {
        $request->validate([
            'download_type' => 'nullable|in:details,portfolio,contact'
        ]);

        $tracked = $this->recipientService->trackModelDownload(
            (int) $id,
            (int) $modelId,
            $request->get('download_type', 'details')
        );

        if (!$tracked) {
            return response()->json([
                'success' => false,
                'message' => 'Recipient not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Model download tracked'
        ]);
    }

    /**
     * Add comment
     */
    public function addComment(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'comment' => 'required|string',
            'model_id' => 'nullable|exists:models,id'
        ]);

        $added = $this->recipientService->addComment(
            (int) $id,
            $request->get('model_id'),
            $request->comment
        );

        if (!$added) {
            return response()->json([
                'success' => false,
                'message' => 'Recipient not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Comment added successfully'
        ]);
    }

    /**
     * Get recipient activity
     */
    public function activity(Request $request, string $id): JsonResponse
    {
        $limit = $request->get('limit', 50);
        $activity = $this->recipientService->getRecipientActivity((int) $id, $limit);

        return response()->json([
            'success' => true,
            'data' => $activity
        ]);
    }

    /**
     * Get recipient statistics
     */
    public function stats(string $id): JsonResponse
    {
        $stats = $this->recipientService->getRecipientStats((int) $id);

        if (empty($stats)) {
            return response()->json([
                'success' => false,
                'message' => 'Recipient not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
