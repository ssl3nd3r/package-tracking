<?php

namespace App\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;

interface EventServiceInterface
{
    public function getAllEvents(int $perPage = 15): LengthAwarePaginator;
    public function getEventsByRecipient(int $recipientId, int $perPage = 15): LengthAwarePaginator;
    public function getEventsByPackage(int $packageId, int $perPage = 15): LengthAwarePaginator;
    public function getEventsByModel(int $modelId, int $perPage = 15): LengthAwarePaginator;
    public function getEventsByType(string $eventType, int $perPage = 15): LengthAwarePaginator;
    public function getEventsByDateRange(string $startDate, string $endDate, int $perPage = 15): LengthAwarePaginator;
}