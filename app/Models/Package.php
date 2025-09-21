<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'booker_id',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    /**
     * Get the booker who created this package
     */
    public function booker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'booker_id');
    }

    /**
     * Get the models in this package
     */
    public function models(): BelongsToMany
    {
        return $this->belongsToMany(Model::class, 'package_models')
            ->withPivot('version_number', 'sort_order', 'created_at')
            ->withTimestamps();
    }

    /**
     * Get package versions
     */
    public function versions(): HasMany
    {
        return $this->hasMany(PackageVersion::class);
    }

    /**
     * Get package models pivot records
     */
    public function packageModels(): HasMany
    {
        return $this->hasMany(PackageModel::class);
    }

    /**
     * Get recipients for this package
     */
    public function recipients(): HasMany
    {
        return $this->hasMany(Recipient::class);
    }

    /**
     * Get events for this package
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /**
     * Get comments on this package
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Get shortlists for this package
     */
    public function shortlists(): HasMany
    {
        return $this->hasMany(Shortlist::class);
    }

    /**
     * Get downloads for this package
     */
    public function downloads(): HasMany
    {
        return $this->hasMany(Download::class);
    }

    /**
     * Get the latest version of this package
     */
    public function latestVersion()
    {
        return $this->versions()->orderBy('version_number', 'desc')->first();
    }

    /**
     * Get the current version number
     */
    public function getCurrentVersionNumber(): int
    {
        $latest = $this->latestVersion();
        return $latest ? $latest->version_number : 1;
    }
}
