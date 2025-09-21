<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    use HasFactory;
    protected $fillable = [
        'recipient_id',
        'package_id',
        'model_id',
        'comment',
    ];

    /**
     * Get the recipient who made this comment
     */
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(Recipient::class);
    }

    /**
     * Get the package this comment relates to
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * Get the model this comment relates to (if applicable)
     */
    public function model(): BelongsTo
    {
        return $this->belongsTo(Model::class);
    }
}
