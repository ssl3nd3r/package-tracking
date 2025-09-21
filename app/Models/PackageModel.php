<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageModel extends Model
{
    protected $fillable = [
        'package_id',
        'model_id',
        'version_number',
        'sort_order',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public $timestamps = false;

    /**
     * Get the package this model belongs to
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * Get the model
     */
    public function model(): BelongsTo
    {
        return $this->belongsTo(Model::class);
    }
}
