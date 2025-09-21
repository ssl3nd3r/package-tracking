<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageVersion extends Model
{
    protected $fillable = [
        'package_id',
        'version_number',
        'title',
        'description',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public $timestamps = false;

    /**
     * Get the package this version belongs to
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
