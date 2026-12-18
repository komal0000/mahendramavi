<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class McpToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'token_hash',
        'token_prefix',
        'user_id',
        'abilities',
        'is_active',
        'last_used_at',
        'expires_at',
        'revoked_at',
        'last_used_ip',
    ];

    protected $hidden = [
        'token_hash',
    ];

    protected $casts = [
        'abilities' => 'array',
        'is_active' => 'boolean',
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function generate(User $user, string $name, ?array $abilities = ['*'], ?CarbonInterface $expiresAt = null): array
    {
        $plain = 'mcp_' . Str::random(40);
        $model = static::create([
            'name' => $name,
            'token_hash' => hash('sha256', $plain),
            'token_prefix' => substr($plain, 0, 12),
            'user_id' => $user->id,
            'abilities' => $abilities ?? ['*'],
            'is_active' => true,
            'expires_at' => $expiresAt,
        ]);

        return ['model' => $model, 'plainText' => $plain];
    }

    public static function findValid(string $plainText): ?self
    {
        $hash = hash('sha256', trim($plainText));
        $token = static::with('user')->where('token_hash', $hash)->first();

        if (!$token || !$token->is_active || $token->revoked_at !== null) {
            return null;
        }
        if ($token->expires_at && $token->expires_at->isPast()) {
            return null;
        }
        if (!$token->user || (int) $token->user->role !== 1) {
            return null;
        }

        return $token;
    }

    public function allowsTool(string $toolName): bool
    {
        $abilities = $this->abilities ?? ['*'];
        if (in_array('*', $abilities, true)) {
            return true;
        }

        return in_array($toolName, $abilities, true);
    }
}
