<?php

namespace Modules\Permission\Models;

use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    protected $guard_name = 'admin';

    protected $table = 'permissions';

    protected static function booted()
    {
        static::created(fn () => self::clearAllCaches());
        static::updated(fn () => self::clearAllCaches());
        static::deleted(fn () => self::clearAllCaches());
    }

    /**
     * Get all permissions from cache
     */
    public static function cachedPermissions()
    {
        return Cache::rememberForever('cached_permissions', function () {
            return self::latest('id')->get();
        });
    }

    /**
     * Clear permission cache only
     */
    public static function clearCache()
    {
        Cache::forget('cached_permissions');
    }

    /**
     * Clear and rebuild cache after CRUD
     */
    public static function clearAllCaches()
    {
        self::clearCache();
        self::cachedPermissions(); // rebuild cache immediately
    }
}
