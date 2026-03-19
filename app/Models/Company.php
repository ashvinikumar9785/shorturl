<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * Class Company
 *
 * Represents an organizational tenant within the application, effectively creating
 * a boundary for users and their related domain entities (like Short URLs).
 *
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Company extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name'
    ];

    /**
     * The users associated with this company tenant.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * The short URLs provisioned under this company scope.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function shortUrls(): HasMany
    {
        return $this->hasMany(ShortUrl::class);
    }

    /**
     * All click analytics events for all short URLs belonging to this company.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough
     */
    public function shortUrlClicks(): HasManyThrough
    {
        return $this->hasManyThrough(ShortUrlClick::class, ShortUrl::class);
    }

    /**
     * The pending invitations targeting this company scope.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }
}
