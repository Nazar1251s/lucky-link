<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['token', 'expires_at'])]
class Link extends Model
{
    private const int LIFETIME_DAYS = 7;

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'deactivated_at' => 'datetime',
        ];
    }

    public static function issueFor(User $user): self
    {
        return $user->links()->create([
            'token' => Str::random(40),
            'expires_at' => now()->addDays(self::LIFETIME_DAYS),
        ]);
    }

    public function deactivate(): void
    {
        $this->deactivated_at = now();
        $this->save();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->whereNull('deactivated_at')->where('expires_at', '>', now());
    }

    public function getRouteKeyName(): string
    {
        return 'token';
    }

    public function resolveRouteBinding($value, $field = null): self
    {
        return static::query()->active()->where('token', $value)->firstOrFail();
    }
}
