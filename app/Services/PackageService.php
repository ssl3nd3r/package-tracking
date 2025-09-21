<?php

namespace App\Services;

use App\Models\Package;
use App\Models\PackageVersion;
use App\Models\PackageModel;
use App\Models\Model;
use App\Interfaces\PackageServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class PackageService implements PackageServiceInterface
{
    /**
     * Get all packages with pagination
     */
    public function getAllPackages(int $perPage = 15): LengthAwarePaginator
    {
        return Package::with(['booker', 'models', 'versions', 'recipients', 'events'])
            ->paginate($perPage);
    }

    /**
     * Get a package by ID
     */
    public function getPackageById(int $id): ?Package
    {
        return Package::with(['booker', 'models', 'versions', 'recipients', 'events'])
            ->find($id);
    }

    /**
     * Create a new package
     */
    public function createPackage(array $data): Package
    {
        DB::beginTransaction();
        try {
            $package = Package::create($data);
            
            // Create initial version
            $this->createPackageVersion($package->id, $data);
            
            DB::commit();
            return $package->fresh(['booker', 'models', 'versions']);
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Update a package
     */
    public function updatePackage(int $id, array $data): ?Package
    {
        $package = Package::find($id);
        if (!$package) {
            return null;
        }

        DB::beginTransaction();
        try {
            $package->update($data);
            
            // Create new version if title or description changed
            if (isset($data['title']) || isset($data['description'])) {
                $this->createPackageVersion($package->id, $data);
            }
            
            DB::commit();
            return $package->fresh(['booker', 'models', 'versions']);
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Delete a package
     */
    public function deletePackage(int $id): bool
    {
        $package = Package::find($id);
        if (!$package) {
            return false;
        }

        return $package->delete();
    }

    /**
     * Add models to a package
     */
    public function addModelsToPackage(int $packageId, array $modelIds, ?int $versionNumber = null): bool
    {
        $package = Package::find($packageId);
        if (!$package) {
            return false;
        }

        $versionNumber = $versionNumber ?? $package->getCurrentVersionNumber();

        DB::beginTransaction();
        try {
            foreach ($modelIds as $index => $modelId) {
                PackageModel::create([
                    'package_id' => $package->id,
                    'model_id' => $modelId,
                    'version_number' => $versionNumber,
                    'sort_order' => $index + 1,
                ]);
            }
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Remove models from a package
     */
    public function removeModelsFromPackage(int $packageId, array $modelIds, ?int $versionNumber = null): bool
    {
        $package = Package::find($packageId);
        if (!$package) {
            return false;
        }

        $versionNumber = $versionNumber ?? $package->getCurrentVersionNumber();

        return PackageModel::where('package_id', $package->id)
            ->whereIn('model_id', $modelIds)
            ->where('version_number', $versionNumber)
            ->delete() > 0;
    }

    /**
     * Create a new package version
     */
    public function createPackageVersion(int $packageId, array $data): PackageVersion
    {
        $package = Package::find($packageId);
        $versionNumber = $package->getCurrentVersionNumber() + 1;

        return PackageVersion::create([
            'package_id' => $packageId,
            'version_number' => $versionNumber,
            'title' => $data['title'] ?? $package->title,
            'description' => $data['description'] ?? $package->description,
        ]);
    }

    /**
     * Get package by version
     */
    public function getPackageByVersion(int $packageId, int $versionNumber): ?Package
    {
        $package = Package::find($packageId);
        if (!$package) {
            return null;
        }

        $version = PackageVersion::where('package_id', $packageId)
            ->where('version_number', $versionNumber)
            ->first();

        if (!$version) {
            return null;
        }

        // Get models for this specific version
        $models = Model::whereHas('packageModels', function ($query) use ($packageId, $versionNumber) {
            $query->where('package_id', $packageId)
                  ->where('version_number', $versionNumber);
        })->get();

        $package->setRelation('models', $models);
        $package->setRelation('version', $version);

        return $package;
    }

    /**
     * Send package to recipients
     */
    public function sendPackage(int $packageId, array $recipientData): bool
    {
        $package = Package::find($packageId);
        if (!$package) {
            return false;
        }

        DB::beginTransaction();
        try {
            // Update package status
            $package->update(['status' => 'sent']);

            // Create recipients
            foreach ($recipientData as $recipient) {
                $package->recipients()->create([
                    'email' => $recipient['email'],
                    'name' => $recipient['name'] ?? null,
                    'user_id' => $recipient['user_id'] ?? null,
                    'sent_at' => now(),
                    'status' => 'pending',
                ]);
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Get package statistics
     */
    public function getPackageStats(int $packageId): array
    {
        $package = Package::find($packageId);
        if (!$package) {
            return [];
        }

        return [
            'total_models' => $package->models()->count(),
            'total_recipients' => $package->recipients()->count(),
            'total_events' => $package->events()->count(),
            'total_views' => $package->events()->where('event_type', 'view_package')->count(),
            'total_shortlists' => $package->shortlists()->count(),
            'total_downloads' => $package->downloads()->count(),
            'total_comments' => $package->comments()->count(),
            'recipient_status' => $package->recipients()
                ->selectRaw('status, count(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray()
        ];
    }
}
