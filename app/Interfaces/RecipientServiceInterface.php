<?php

namespace App\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Recipient;

interface RecipientServiceInterface
{
    public function getAllRecipients(int $perPage = 15): LengthAwarePaginator;
    public function getRecipientById(int $id): ?Recipient;
    public function createRecipient(array $data): Recipient;
    public function updateRecipient(int $id, array $data): ?Recipient;
    public function deleteRecipient(int $id): bool;
}