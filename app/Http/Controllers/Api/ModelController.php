<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ModelService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="MediaSlide Tracking API",
 *     version="1.0.0",
 *     description="API for managing models, packages, recipients, and events"
 * )
 * @OA\Server(
 *     url="http://localhost:8000/api",
 *     description="Development server"
 * )
 */
class ModelController extends Controller
{
    protected ModelService $modelService;

    public function __construct(ModelService $modelService)
    {
        $this->modelService = $modelService;
    }

    /**
     * @OA\Get(
     *     path="/models",
     *     summary="Get all models",
     *     tags={"Models"},
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of items per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=15)
     *     ),
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search term",
     *         required=false,
     *         @OA\Schema(type="string")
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
        $search = $request->get('search');

        if ($search) {
            $models = $this->modelService->searchModels($search, $perPage);
        } else {
            $models = $this->modelService->getAllModels($perPage);
        }

        return response()->json([
            'success' => true,
            'data' => $models
        ]);
    }

    /**
     * @OA\Post(
     *     path="/models",
     *     summary="Create a new model",
     *     tags={"Models"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", example="John Doe"),
     *             @OA\Property(property="email", type="string", format="email", example="john@example.com"),
     *             @OA\Property(property="phone", type="string", example="+1234567890"),
     *             @OA\Property(property="description", type="string", example="Professional model with 5 years experience"),
     *             @OA\Property(property="image_url", type="string", format="url", example="https://example.com/image.jpg"),
     *             @OA\Property(property="portfolio_url", type="string", format="url", example="https://example.com/portfolio"),
     *             @OA\Property(property="status", type="string", enum={"active", "inactive"}, example="active")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Model created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Model created successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url|max:500',
            'portfolio_url' => 'nullable|url|max:500',
            'status' => 'nullable|in:active,inactive'
        ]);

        $model = $this->modelService->createModel($request->all());

        return response()->json([
            'success' => true,
            'data' => $model,
            'message' => 'Model created successfully'
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/models/{id}",
     *     summary="Get a specific model by ID",
     *     tags={"Models"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Model ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Model not found"
     *     )
     * )
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $model = $this->modelService->getModelById((int) $id);

        if (!$model) {
            return response()->json([
                'success' => false,
                'message' => 'Model not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $model
        ]);
    }

    /**
     * @OA\Put(
     *     path="/models/{id}",
     *     summary="Update a model",
     *     tags={"Models"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Model ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="John Doe"),
     *             @OA\Property(property="email", type="string", format="email", example="john@example.com"),
     *             @OA\Property(property="phone", type="string", example="+1234567890"),
     *             @OA\Property(property="description", type="string", example="Professional model with 5 years experience"),
     *             @OA\Property(property="image_url", type="string", format="url", example="https://example.com/image.jpg"),
     *             @OA\Property(property="portfolio_url", type="string", format="url", example="https://example.com/portfolio"),
     *             @OA\Property(property="status", type="string", enum={"active", "inactive"}, example="active")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Model updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Model updated successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Model not found"
     *     )
     * )
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url|max:500',
            'portfolio_url' => 'nullable|url|max:500',
            'status' => 'nullable|in:active,inactive'
        ]);

        $model = $this->modelService->updateModel((int) $id, $request->all());

        if (!$model) {
            return response()->json([
                'success' => false,
                'message' => 'Model not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $model,
            'message' => 'Model updated successfully'
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/models/{id}",
     *     summary="Delete a model",
     *     tags={"Models"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Model ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Model deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Model deleted successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Model not found"
     *     )
     * )
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $deleted = $this->modelService->deleteModel((int) $id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Model not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Model deleted successfully'
        ]);
    }

    /**
     * @OA\Get(
     *     path="/models/active",
     *     summary="Get active models only",
     *     tags={"Models"},
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
     *         )
     *     )
     * )
     * Get active models only
     */
    public function active(): JsonResponse
    {
        $models = $this->modelService->getActiveModels();

        return response()->json([
            'success' => true,
            'data' => $models
        ]);
    }

    /**
     * @OA\Get(
     *     path="/models/{id}/stats",
     *     summary="Get model statistics",
     *     tags={"Models"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Model ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Model not found"
     *     )
     * )
     * Get model statistics
     */
    public function stats(string $id): JsonResponse
    {
        $stats = $this->modelService->getModelStats((int) $id);

        if (empty($stats)) {
            return response()->json([
                'success' => false,
                'message' => 'Model not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
