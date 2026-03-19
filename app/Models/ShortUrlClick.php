<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShortUrlClick extends Model
{
    /**
     * Disable standard timestamps as we utilize a custom 'created_at'.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'short_url_id',
        'ip_address',
        'user_agent',
        'created_at'
    ];

    /**
     * Date casting for analytics comparison.
     */
    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * The Short URL associated with this specific click event.
     */
    public function shortUrl(): BelongsTo
    {
        return $this->belongsTo(ShortUrl::class);
    }
}
