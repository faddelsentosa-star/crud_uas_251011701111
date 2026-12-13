<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ApiToken extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'token',
        'last_used_at',
        'expires_at',
    ];

    protected $casts = [
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Terbitkan Bearer token API baru berbasis SHA-256 untuk user terkait.
     */
    public static function issueFor(User $user, string $name = 'api-token'): array
    {
        $plainTextToken = Str::random(48);

        $record = static::create([
            'user_id' => $user->id,
            'name' => $name,
            'token' => hash('sha256', $plainTextToken),
            'expires_at' => now()->addDays(7),
        ]);

        return [
            'plainTextToken' => $plainTextToken,
            'record' => $record,
        ];
    }
}
