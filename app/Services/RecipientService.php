<?php

namespace App\Services;

use App\Models\Recipient;
use App\Models\Event;
use App\Models\Comment;
use App\Models\Shortlist;
use App\Models\Download;
use App\Interfaces\RecipientServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class RecipientService implements RecipientServiceInterface
{
    /**
     * Get all recipients with pagination
     */
    public function getAllRecipients(int $perPage = 15): LengthAwarePaginator
    {
        return Recipient::with(['package', 'user', 'events', 'comments', 'shortlists', 'downloads'])
            ->paginate($perPage);
    }

    /**
     * Get a recipient by ID
     */
    public function getRecipientById(int $id): ?Recipient
    {
        return Recipient::with(['package', 'user', 'events', 'comments', 'shortlists', 'downloads'])
            ->find($id);
    }

    /**
     * Create a new recipient
     */
    public function createRecipient(array $data): Recipient
    {
        return Recipient::create($data);
    }

    /**
     * Update a recipient
     */
    public function updateRecipient(int $id, array $data): ?Recipient
    {
        $recipient = Recipient::find($id);
        if (!$recipient) {
            return null;
        }

        $recipient->update($data);
        return $recipient->fresh();
    }

    /**
     * Delete a recipient
     */
    public function deleteRecipient(int $id): bool
    {
        $recipient = Recipient::find($id);
        if (!$recipient) {
            return false;
        }

        return $recipient->delete();
    }

    /**
     * Mark package as viewed by recipient
     */
    public function markPackageAsViewed(int $recipientId, ?string $ipAddress = null, ?string $userAgent = null): bool
    {
        $recipient = Recipient::find($recipientId);
        if (!$recipient) {
            return false;
        }

        DB::beginTransaction();
        try {
            // Update recipient status
            $recipient->update([
                'viewed_at' => now(),
                'status' => 'viewed'
            ]);

            // Log the event
            Event::create([
                'recipient_id' => $recipient->id,
                'package_id' => $recipient->package_id,
                'event_type' => 'view_package',
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
            ]);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Track model view
     */
    public function trackModelView(int $recipientId, int $modelId, ?string $ipAddress = null, ?string $userAgent = null): bool
    {
        $recipient = Recipient::find($recipientId);
        if (!$recipient) {
            return false;
        }

        Event::create([
            'recipient_id' => $recipient->id,
            'package_id' => $recipient->package_id,
            'model_id' => $modelId,
            'event_type' => 'view_model',
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);

        return true;
    }

    /**
     * Add model to shortlist
     */
    public function addToShortlist(int $recipientId, int $modelId): bool
    {
        $recipient = Recipient::find($recipientId);
        if (!$recipient) {
            return false;
        }

        DB::beginTransaction();
        try {
            // Check if already shortlisted
            $existing = Shortlist::where('recipient_id', $recipient->id)
                ->where('model_id', $modelId)
                ->first();

            if ($existing) {
                DB::commit();
                return true; // Already shortlisted
            }

            // Add to shortlist
            Shortlist::create([
                'recipient_id' => $recipient->id,
                'package_id' => $recipient->package_id,
                'model_id' => $modelId,
            ]);

            // Log the event
            Event::create([
                'recipient_id' => $recipient->id,
                'package_id' => $recipient->package_id,
                'model_id' => $modelId,
                'event_type' => 'shortlist_model',
            ]);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Remove model from shortlist
     */
    public function removeFromShortlist(int $recipientId, int $modelId): bool
    {
        return Shortlist::where('recipient_id', $recipientId)
            ->where('model_id', $modelId)
            ->delete() > 0;
    }

    /**
     * Track model download
     */
    public function trackModelDownload(int $recipientId, int $modelId, ?string $downloadType = 'details'): bool
    {
        $recipient = Recipient::find($recipientId);
        if (!$recipient) {
            return false;
        }

        DB::beginTransaction();
        try {
            // Record download
            Download::create([
                'recipient_id' => $recipient->id,
                'package_id' => $recipient->package_id,
                'model_id' => $modelId,
                'download_type' => $downloadType,
            ]);

            // Log the event
            Event::create([
                'recipient_id' => $recipient->id,
                'package_id' => $recipient->package_id,
                'model_id' => $modelId,
                'event_type' => 'download_model',
                'event_data' => ['download_type' => $downloadType],
            ]);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Add comment
     */
    public function addComment(int $recipientId, ?int $modelId = null, string $comment): bool
    {
        $recipient = Recipient::find($recipientId);
        if (!$recipient) {
            return false;
        }

        DB::beginTransaction();
        try {
            // Add comment
            Comment::create([
                'recipient_id' => $recipient->id,
                'package_id' => $recipient->package_id,
                'model_id' => $modelId,
                'comment' => $comment,
            ]);

            // Log the event
            Event::create([
                'recipient_id' => $recipient->id,
                'package_id' => $recipient->package_id,
                'model_id' => $modelId,
                'event_type' => $modelId ? 'comment_model' : 'comment_package',
                'event_data' => ['comment' => $comment],
            ]);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Get recipient activity
     */
    public function getRecipientActivity(int $recipientId, int $limit = 50): Collection
    {
        return Event::where('recipient_id', $recipientId)
            ->with(['package', 'model'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recipient statistics
     */
    public function getRecipientStats(int $recipientId): array
    {
        $recipient = Recipient::find($recipientId);
        if (!$recipient) {
            return [];
        }

        return [
            'total_events' => $recipient->events()->count(),
            'total_shortlists' => $recipient->shortlists()->count(),
            'total_downloads' => $recipient->downloads()->count(),
            'total_comments' => $recipient->comments()->count(),
            'viewed_models' => $recipient->events()
                ->where('event_type', 'view_model')
                ->distinct('model_id')
                ->count('model_id'),
            'last_activity' => $recipient->events()
                ->orderBy('created_at', 'desc')
                ->first()?->created_at
        ];
    }

    /**
     * Get recipients by package
     */
    public function getRecipientsByPackage(int $packageId, int $perPage = 15): LengthAwarePaginator
    {
        return Recipient::where('package_id', $packageId)
            ->with(['user', 'events', 'comments', 'shortlists', 'downloads'])
            ->paginate($perPage);
    }
}
