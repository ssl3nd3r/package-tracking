<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PackageService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use OpenApi\Annotations as OA;

class PackageController extends Controller
{
    protected PackageService $packageService;

    public function __construct(PackageService $packageService)
    {
        $this->packageService = $packageService;
    }

    /**
     * @OA\Get(
     *     path="/packages",
     *     summary="Get all packages",
     *     tags={"Packages"},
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
        $packages = $this->packageService->getAllPackages($perPage);

        return response()->json([
            'success' => true,
            'data' => $packages
        ]);
    }

    /**
     * @OA\Post(
     *     path="/packages",
     *     summary="Create a new package",
     *     tags={"Packages"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"title", "booker_id"},
     *             @OA\Property(property="title", type="string", example="Summer Collection 2024"),
     *             @OA\Property(property="description", type="string", example="Collection of summer fashion models"),
     *             @OA\Property(property="booker_id", type="integer", example=1),
     *             @OA\Property(property="status", type="string", enum={"draft", "sent", "archived"}, example="draft"),
     *             @OA\Property(property="model_ids", type="array", @OA\Items(type="integer"), example={1, 2, 3})
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Package created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Package created successfully")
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'booker_id' => 'required|exists:users,id',
            'status' => 'nullable|in:draft,sent,archived',
            'model_ids' => 'nullable|array',
            'model_ids.*' => 'exists:models,id'
        ]);

        $package = $this->packageService->createPackage($request->all());

        // Add models if provided
        if ($request->has('model_ids')) {
            $this->packageService->addModelsToPackage($package->id, $request->model_ids);
        }

        return response()->json([
            'success' => true,
            'data' => $package,
            'message' => 'Package created successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $package = $this->packageService->getPackageById((int) $id);

        if (!$package) {
            return response()->json([
                'success' => false,
                'message' => 'Package not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $package
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'booker_id' => 'sometimes|required|exists:users,id',
            'status' => 'nullable|in:draft,sent,archived',
            'model_ids' => 'nullable|array',
            'model_ids.*' => 'exists:models,id'
        ]);

        $package = $this->packageService->updatePackage((int) $id, $request->all());

        if (!$package) {
            return response()->json([
                'success' => false,
                'message' => 'Package not found'
            ], 404);
        }

        // Update models if provided
        if ($request->has('model_ids')) {
            // Remove all existing models and add new ones
            $this->packageService->removeModelsFromPackage($package->id, $package->models->pluck('id')->toArray());
            $this->packageService->addModelsToPackage($package->id, $request->model_ids);
        }

        return response()->json([
            'success' => true,
            'data' => $package->fresh(['models']),
            'message' => 'Package updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $deleted = $this->packageService->deletePackage((int) $id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Package not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Package deleted successfully'
        ]);
    }

    /**
     * @OA\Get(
     *     path="/packages/{id}/version/{version}",
     *     summary="Get package by specific version",
     *     tags={"Packages"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Package ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="version",
     *         in="path",
     *         description="Version number",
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
     *         description="Package or version not found"
     *     )
     * )
     * Get package by version
     */
    public function version(string $id, string $version): JsonResponse
    {
        $package = $this->packageService->getPackageByVersion((int) $id, (int) $version);

        if (!$package) {
            return response()->json([
                'success' => false,
                'message' => 'Package or version not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $package
        ]);
    }

    /**
     * @OA\Post(
     *     path="/packages/{id}/send",
     *     summary="Send package to recipients",
     *     tags={"Packages"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Package ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"recipients"},
     *             @OA\Property(
     *                 property="recipients",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="email", type="string", format="email", example="recipient@example.com"),
     *                     @OA\Property(property="name", type="string", example="John Doe"),
     *                     @OA\Property(property="user_id", type="integer", example=1)
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Package sent successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Package sent successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Package not found"
     *     )
     * )
     * Send package to recipients
     */
    public function send(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'recipients' => 'required|array|min:1',
            'recipients.*.email' => 'required|email',
            'recipients.*.name' => 'nullable|string|max:255',
            'recipients.*.user_id' => 'nullable|exists:users,id'
        ]);

        $sent = $this->packageService->sendPackage((int) $id, $request->recipients);

        if (!$sent) {
            return response()->json([
                'success' => false,
                'message' => 'Package not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Package sent successfully'
        ]);
    }

    /**
     * Add models to package
     */
    public function addModels(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'model_ids' => 'required|array|min:1',
            'model_ids.*' => 'exists:models,id',
            'version_number' => 'nullable|integer|min:1'
        ]);

        $added = $this->packageService->addModelsToPackage(
            (int) $id, 
            $request->model_ids, 
            $request->version_number
        );

        if (!$added) {
            return response()->json([
                'success' => false,
                'message' => 'Package not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Models added to package successfully'
        ]);
    }

    /**
     * Remove models from package
     */
    public function removeModels(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'model_ids' => 'required|array|min:1',
            'model_ids.*' => 'exists:models,id',
            'version_number' => 'nullable|integer|min:1'
        ]);

        $removed = $this->packageService->removeModelsFromPackage(
            (int) $id, 
            $request->model_ids, 
            $request->version_number
        );

        if (!$removed) {
            return response()->json([
                'success' => false,
                'message' => 'Package not found or no models to remove'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Models removed from package successfully'
        ]);
    }

    /**
     * Get package statistics
     */
    public function stats(string $id): JsonResponse
    {
        $stats = $this->packageService->getPackageStats((int) $id);

        if (empty($stats)) {
            return response()->json([
                'success' => false,
                'message' => 'Package not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
