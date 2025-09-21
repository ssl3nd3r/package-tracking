<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipient extends Model
{
    use HasFactory;
    protected $fillable = [
        'package_id',
        'user_id',
        'email',
        'name',
        'sent_at',
        'viewed_at',
        'status',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'viewed_at' => 'datetime',
        'status' => 'string',
    ];

    /**
     * Get the package this recipient belongs to
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * Get the user (if registered)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get events for this recipient
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /**
     * Get comments from this recipient
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Get shortlists from this recipient
     */
    public function shortlists(): HasMany
    {
        return $this->hasMany(Shortlist::class);
    }

    /**
     * Get downloads from this recipient
     */
    public function downloads(): HasMany
    {
        return $this->hasMany(Download::class);
    }
}
