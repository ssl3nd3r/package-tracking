<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Recipient;
use App\Interfaces\EventServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class EventService implements EventServiceInterface
{
    /**
     * Get all events with pagination
     */
    public function getAllEvents(int $perPage = 15): LengthAwarePaginator
    {
        return Event::with(['recipient', 'package', 'model'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get events by recipient
     */
    public function getEventsByRecipient(int $recipientId, int $perPage = 15): LengthAwarePaginator
    {
        return Event::where('recipient_id', $recipientId)
            ->with(['package', 'model'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get events by package
     */
    public function getEventsByPackage(int $packageId, int $perPage = 15): LengthAwarePaginator
    {
        return Event::where('package_id', $packageId)
            ->with(['recipient', 'model'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get events by model
     */
    public function getEventsByModel(int $modelId, int $perPage = 15): LengthAwarePaginator
    {
        return Event::where('model_id', $modelId)
            ->with(['recipient', 'package'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get events by type
     */
    public function getEventsByType(string $eventType, int $perPage = 15): LengthAwarePaginator
    {
        return Event::where('event_type', $eventType)
            ->with(['recipient', 'package', 'model'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get events within date range
     */
    public function getEventsByDateRange(string $startDate, string $endDate, int $perPage = 15): LengthAwarePaginator
    {
        return Event::whereBetween('created_at', [$startDate, $endDate])
            ->with(['recipient', 'package', 'model'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get event statistics
     */
    public function getEventStats(array $filters = []): array
    {
        $query = Event::query();

        // Apply filters
        if (isset($filters['package_id'])) {
            $query->where('package_id', $filters['package_id']);
        }
        if (isset($filters['recipient_id'])) {
            $query->where('recipient_id', $filters['recipient_id']);
        }
        if (isset($filters['model_id'])) {
            $query->where('model_id', $filters['model_id']);
        }
        if (isset($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }
        if (isset($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }

        $totalEvents = $query->count();

        $eventTypes = $query->selectRaw('event_type, count(*) as count')
            ->groupBy('event_type')
            ->pluck('count', 'event_type')
            ->toArray();

        $dailyEvents = $query->selectRaw('DATE(created_at) as date, count(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get()
            ->pluck('count', 'date')
            ->toArray();

        return [
            'total_events' => $totalEvents,
            'event_types' => $eventTypes,
            'daily_events' => $dailyEvents,
            'unique_recipients' => $query->distinct('recipient_id')->count('recipient_id'),
            'unique_packages' => $query->distinct('package_id')->count('package_id'),
            'unique_models' => $query->whereNotNull('model_id')->distinct('model_id')->count('model_id'),
        ];
    }

    /**
     * Get top performing models
     */
    public function getTopPerformingModels(int $limit = 10, array $filters = []): Collection
    {
        $query = Event::query();

        // Apply filters
        if (isset($filters['package_id'])) {
            $query->where('package_id', $filters['package_id']);
        }
        if (isset($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }
        if (isset($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }

        return $query->whereNotNull('model_id')
            ->selectRaw('model_id, count(*) as event_count')
            ->with('model')
            ->groupBy('model_id')
            ->orderBy('event_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recipient engagement metrics
     */
    public function getRecipientEngagementMetrics(int $recipientId): array
    {
        $events = Event::where('recipient_id', $recipientId);

        return [
            'total_events' => $events->count(),
            'unique_models_viewed' => $events->where('event_type', 'view_model')
                ->distinct('model_id')
                ->count('model_id'),
            'models_shortlisted' => $events->where('event_type', 'shortlist_model')->count(),
            'models_downloaded' => $events->where('event_type', 'download_model')->count(),
            'comments_made' => $events->whereIn('event_type', ['comment_model', 'comment_package'])->count(),
            'first_activity' => $events->orderBy('created_at', 'asc')->first()?->created_at,
            'last_activity' => $events->orderBy('created_at', 'desc')->first()?->created_at,
        ];
    }

    /**
     * Get package performance metrics
     */
    public function getPackagePerformanceMetrics(int $packageId): array
    {
        $events = Event::where('package_id', $packageId);

        return [
            'total_events' => $events->count(),
            'unique_recipients' => $events->distinct('recipient_id')->count('recipient_id'),
            'package_views' => $events->where('event_type', 'view_package')->count(),
            'model_views' => $events->where('event_type', 'view_model')->count(),
            'shortlists' => $events->where('event_type', 'shortlist_model')->count(),
            'downloads' => $events->where('event_type', 'download_model')->count(),
            'comments' => $events->whereIn('event_type', ['comment_model', 'comment_package'])->count(),
            'engagement_rate' => $this->calculateEngagementRate($packageId),
        ];
    }

    /**
     * Calculate engagement rate for a package
     */
    private function calculateEngagementRate(int $packageId): float
    {
        $totalRecipients = Event::where('package_id', $packageId)
            ->distinct('recipient_id')
            ->count('recipient_id');

        if ($totalRecipients === 0) {
            return 0.0;
        }

        $engagedRecipients = Event::where('package_id', $packageId)
            ->whereIn('event_type', ['shortlist_model', 'download_model', 'comment_model', 'comment_package'])
            ->distinct('recipient_id')
            ->count('recipient_id');

        return round(($engagedRecipients / $totalRecipients) * 100, 2);
    }

    /**
     * Clean up old events (for maintenance)
     */
    public function cleanupOldEvents(int $daysOld = 365): int
    {
        $cutoffDate = now()->subDays($daysOld);
        
        return Event::where('created_at', '<', $cutoffDate)->delete();
    }
}
