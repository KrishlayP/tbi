<?php

namespace App\Providers;

use App\Models\Incubation;
use App\Models\IncubationProcess;
use App\Models\User;
use App\Policies\IncubationPolicy;
use App\Policies\IncubationProcessPolicy;
use DB;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Log;

/**
 * AuthServiceProvider Class
 *
 * This class defines authentication and authorization policies within the application.
 * It sets up gates for various user roles and accesses, logging gate entries and results.
 *
 * @author Rahul Tiwari
 * @copyright (c) 2023
 */
class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Incubation::class => IncubationPolicy::class,
        IncubationProcess::class => IncubationProcessPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // ------------------------------------------ Admin Gate Starts ------------------------------------------ //

        Gate::define('admin-access', function ($user) {
            // Logging gate entry
            Log::info('Checking admin access for user.', ['user_id' => $user->user_id]);

            $accessGranted = $user->role_name === 'Admin';

            // Logging gate result
            if ($accessGranted) {
                Log::info('User has admin access.', ['user_id' => $user->user_id]);
            } else {
                Log::info('User does not have admin access.', ['user_id' => $user->user_id]);
            }

            return $accessGranted;
        });

        // ------------------------------------------ Admin Gate Ends ------------------------------------------ //

        // ------------------------------------------ PIC Gate Starts ------------------------------------------ //

        Gate::define('pic-access', function ($user) {
            // Logging gate entry
            Log::info('Checking pic access for user.', ['user_id' => $user->user_id]);

            $accessGranted = $user->role_name === 'PIC';

            // Logging gate result
            if ($accessGranted) {
                Log::info('User has pic access.', ['user_id' => $user->user_id]);
            } else {
                Log::info('User does not have pic access.', ['user_id' => $user->user_id]);
            }

            return $accessGranted;
        });

        // ------------------------------------------ Approver Gate Starts ------------------------------------------ //

        // ------------------------------------------ Approver Ends ------------------------------------------ //

        // ------------------------------------------ Incubation Gate Starts ------------------------------------------ //

        // ------------------------------------------ Approver Ends ------------------------------------------ //

        // ------------------------------------------ Leave Management System Gate Starts ------------------------------------------ //

        Gate::define('internal-access', function ($user) {
            Log::info('Checking admin or incubation access for user.', ['user_id' => $user->user_id]);

            // Optimized: use role_name column directly (no DB query needed)
            // role_name is already on the users table — avoids roles() relationship DB call
            $accessGranted = $user->role_name !== 'Incubatees';

            if ($accessGranted) {
                Log::info('User has Incubatee  access.', ['user_id' => $user->user_id]);
            } else {
                Log::info('User does not have Incubatee  access.', ['user_id' => $user->user_id]);
            }

            return $accessGranted;
        });

    }
}
