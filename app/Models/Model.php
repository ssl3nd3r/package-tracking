<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model as BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Model extends BaseModel
{
    use HasFactory;
    protected $fillable = [
        'name',
        'email',
        'phone',
        'description',
        'image_url',
        'portfolio_url',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    /**
     * Get the packages that include this model
     */
    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class, 'package_models')
            ->withPivot('version_number', 'sort_order', 'created_at')
            ->withTimestamps();
    }

    /**
     * Get the package models pivot records
     */
    public function packageModels()
    {
        return $this->hasMany(PackageModel::class);
    }

    /**
     * Get events related to this model
     */
    public function events()
    {
        return $this->hasMany(Event::class);
    }

    /**
     * Get comments on this model
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Get shortlists for this model
     */
    public function shortlists()
    {
        return $this->hasMany(Shortlist::class);
    }

    /**
     * Get downloads for this model
     */
    public function downloads()
    {
        return $this->hasMany(Download::class);
    }
}
