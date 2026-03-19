<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\ShortUrl;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     * Use this method to bind implementations to interfaces or set up singletons.
     */
    public function register(): void
    {
        // Add custom service bindings here if necessary in the future
    }

    /**
     * Bootstrap any application services.
     * This is an ideal location to specify authorization gates, event listeners,
     * and other components that must fire when the application boots.
     */
    public function boot(): void
    {
        /**
         * Authorization Gate: 'create-short-urls'
         * Determines if a user has the right to provision new Short URLs.
         * Only Admins and Members are permitted; SuperAdmins are strictly monitors.
         */
        Gate::define('create-short-urls', function (User $user) {
            return $user->isAdmin() || $user->isMember();
        });

        /**
         * Authorization Gate: 'view-short-urls'
         * Enforces strict tenancy isolation for viewing Short URLs.
         * - SuperAdmins possess global visibility.
         * - Admins possess visibility confined to their organization (Company).
         * - Members possess visibility restricted to their personal creations.
         */
        Gate::define('view-short-urls', function (User $user, ShortUrl $shortUrl) {
            if ($user->isSuperAdmin()) {
                return true;
            }
            
            if ($user->isAdmin()) {
                return $user->company_id === $shortUrl->company_id;
            }
            
            return $user->id === $shortUrl->user_id;
        });

        /**
         * Authorization Gate: 'invite-users'
         * Determines whether a user has the clearance to dispatch invitations.
         */
        Gate::define('invite-users', function (User $user) {
            return $user->isSuperAdmin() || $user->isAdmin();
        });
    }
}
