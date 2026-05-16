<?php

namespace App\Auth;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Cache;

/**
 * Wraps the default Eloquent user provider with a 5-minute file-cache layer
 * so every page load doesn't fire a SELECT on the users table.
 *
 * Cache is busted explicitly whenever user data changes (profile update,
 * onboarding complete, role change, etc.) by calling User::bustAuthCache($id).
 */
class CachedUserProvider extends EloquentUserProvider
{
    private const TTL = 300; // 5 minutes

    /** Called on every request to load the auth user from their session ID. */
    public function retrieveById($identifier): ?Authenticatable
    {
        return Cache::remember(
            self::cacheKey($identifier),
            self::TTL,
            fn () => parent::retrieveById($identifier)
        );
    }

    /** Called when the "remember me" cookie is used. */
    public function retrieveByToken($identifier, $token): ?Authenticatable
    {
        // bypass cache for remember-token lookups (less frequent, needs fresh data)
        return parent::retrieveByToken($identifier, $token);
    }

    public static function cacheKey(int|string $id): string
    {
        return "auth.user.{$id}";
    }

    public static function bust(int|string $id): void
    {
        Cache::forget(self::cacheKey($id));
    }
}
