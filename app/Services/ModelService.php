<?php

namespace App\Services;

use App\Models\Model;
use App\Interfaces\ModelServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ModelService implements ModelServiceInterface
{
    /**
     * Get all models with pagination
     */
    public function getAllModels(int $perPage = 15): LengthAwarePaginator
    {
        return Model::with(['packages', 'events', 'comments', 'shortlists', 'downloads'])
            ->paginate($perPage);
    }

    /**
     * Get a model by ID
     */
    public function getModelById(int $id): ?Model
    {
        return Model::with(['packages', 'events', 'comments', 'shortlists', 'downloads'])
            ->find($id);
    }

    /**
     * Create a new model
     */
    public function createModel(array $data): Model
    {
        return Model::create($data);
    }

    /**
     * Update a model
     */
    public function updateModel(int $id, array $data): ?Model
    {
        $model = Model::find($id);
        if (!$model) {
            return null;
        }

        $model->update($data);
        return $model->fresh();
    }

    /**
     * Delete a model
     */
    public function deleteModel(int $id): bool
    {
        $model = Model::find($id);
        if (!$model) {
            return false;
        }

        return $model->delete();
    }

    /**
     * Get active models only
     */
    public function getActiveModels(): Collection
    {
        return Model::where('status', 'active')
            ->with(['packages', 'events', 'comments', 'shortlists', 'downloads'])
            ->get();
    }

    /**
     * Search models by name or email
     */
    public function searchModels(string $query, int $perPage = 15): LengthAwarePaginator
    {
        return Model::where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->with(['packages', 'events', 'comments', 'shortlists', 'downloads'])
            ->paginate($perPage);
    }

    /**
     * Get model statistics
     */
    public function getModelStats(int $modelId): array
    {
        $model = Model::find($modelId);
        if (!$model) {
            return [];
        }

        return [
            'total_packages' => $model->packages()->count(),
            'total_events' => $model->events()->count(),
            'total_comments' => $model->comments()->count(),
            'total_shortlists' => $model->shortlists()->count(),
            'total_downloads' => $model->downloads()->count(),
            'recent_activity' => $model->events()
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
        ];
    }
}
