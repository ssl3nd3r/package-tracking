<?php

namespace App\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Package;

interface PackageServiceInterface
{
    public function getAllPackages(int $perPage = 15): LengthAwarePaginator;
    public function getPackageById(int $id): ?Package;
    public function createPackage(array $data): Package;
    public function updatePackage(int $id, array $data): ?Package;
    public function deletePackage(int $id): bool;
}