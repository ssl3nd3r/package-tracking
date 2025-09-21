<?php

namespace App\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Model;

interface ModelServiceInterface
{
    public function getAllModels(int $perPage = 15): LengthAwarePaginator;
    public function getModelById(int $id): ?Model;
    public function createModel(array $data): Model;
    public function updateModel(int $id, array $data): ?Model;
    public function deleteModel(int $id): bool;
}