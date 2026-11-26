<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Session;
use App\Models\UserRole;
use App\Models\User;
use App\Models\Department;
use App\Models\Role;


use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Log;
use DB;

class RoleServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */

    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->defineGates();
        $this->registerPolicies();
        
        Gate::define('fetch-pic-users', function ($user) {
            return $user->hasRole('PIC');
        });
    }
    

    /** 
     * Define the application's gates.
     *
     * @return void
     */

protected function defineGates()
{

Gate::define('vertical-head-by-department', function ($user, $departmentName) {
    Log::info('Checking vertical head for department: ' . $departmentName);

    // Step 1: Fetch all active users from the department
    $usersInDepartment = User::where('department', $departmentName)
        ->where('status', 'Active')
        ->get();

    // Step 2: Get assigned position for this department (example: "Vertical Head")
    $assignToPosition = DB::table('departments')
        ->where('department', $departmentName)
        ->value('assign_to_position');

    Log::info('Assign to position for department: ' . $assignToPosition);

    // Step 3: Among those, find the active user who has the Vertical Head role
    $verticalHeadUser = $usersInDepartment->filter(function ($user) use ($assignToPosition) {
        return $user->roles->contains('name', $assignToPosition);
    })->first();

    if ($verticalHeadUser) {
        // Store info in session
        session([
            'vertical_head_email'   => $verticalHeadUser->email,
            'vertical_head_name'    => $verticalHeadUser->name,
            'vertical_head_user_id' => $verticalHeadUser->user_id,
        ]);

        Log::info('Vertical head found: ' . $verticalHeadUser->name);

        return true; // Gate passes
    }

    Log::warning('No vertical head found for department: ' . $departmentName);
    return false; // Gate fails
});

    

    Gate::define('admin-role', function ($user) {
        return Gate::check('possess-role', 'Admin');
    });

    Gate::define('pic-role', function ($user) {
        return Gate::check('possess-role', 'PIC');
    });

    Gate::define('vertical-head-role', function ($user) {
        // Check if the user has the 'Vertical Head' role
        if (Gate::check('possess-role', 'Vertical Head')) {
            // Retrieve the department associated with the user
            $department = $user->department;

            // Retrieve the assign_to_position for the department
            $assignToPosition = Department::where('department', $department)->value('assign_to_position');
            if ($assignToPosition) {
                // Store session data
                Session::put('assign_to_position', $assignToPosition);
            }
            // Return an array containing the department and assign_to_position
            return [
                'department' => $department,
                'assign_to_position' => $assignToPosition
            ];
        }

        // If user doesn't have the 'Vertical Head' role, return false
        return false;
    });

    Gate::define('portfolio-manager', function ($user) {
        // Check if the user has the 'Portfolio Manager' role
        Log::info('Vertical Head Role: check2');
    
        if ($user->hasRole('Portfolio Manager')) {
            // Get the department of the portfolio manager
            $department = $user->department;
    
            // Log the department name
            if ($department) {
                Log::info('User Department: ' . $department->name);
            } else {
                Log::info('User Department is null');
            }
    
            // Fetch the vertical head role from the same department
            $verticalHeadRole = Role::where('department_id', optional($department)->id)
                                    ->where('name', 'Vertical Head')
                                    ->first();
    
            // Log the vertical head value
            if ($verticalHeadRole) {
                Log::info('Vertical Head Role: ' . $verticalHeadRole->name);
                return $verticalHeadRole;
            }
        }
    
        // If the user is not a portfolio manager or the vertical head role is not found, return false
        return false;
    });
    

    Gate::define('role-incubatees', function ($user) {
        // Check if the user has the 'Incubatees' role
        return $user->roles()->where('name', 'Incubatees')->exists();
    });

    Gate::define('top-management', function ($user) {
        // Check if the user has the 'Top Management' role
        return $user->hasRole('Top Management');
    });

    // Define portfolio-vertical-head gates 
      Gate::define('get-portfolio-vertical-head', function ($user) {
        // Log to check if the gate is being entered
        Log::info('Entering get-portfolio-vertical-head gate.');
    
        // Find the user who belongs to the specified department and has the role of 'Vertical Head'
        $verticalHead = User::where('department', 'PORTFOLIO COMPLIANCE / GOVT BUSINESS DEVELOPMENT')
            ->whereHas('roles', function ($query) {
                $query->where('name', 'Vertical Head');
            })->first();
    
        // Log the query and result for debugging
        Log::info('Vertical Head Query:', [
            'query' => [
                'department' => 'PORTFOLIO COMPLIANCE / GOVT BUSINESS DEVELOPMENT',
                'role' => 'Vertical Head'
            ],
            'result' => $verticalHead
        ]);
    
        // Store the vertical head data in session if found
        if ($verticalHead) {
            // Store session data
            Session::put('portfolio_vertical_head_id', $verticalHead->id);
            Session::put('portfolio_vertical_head_user_id', $verticalHead->user_id);
            Session::put('portfolio_vertical_head_email', $verticalHead->email);
            Session::put('portfolio_vertical_head_name', $verticalHead->name);
    
          
        }
    
        // Check if the user is a vertical head and return true if found
        $isVerticalHead = $verticalHead !== null;
        Log::info('Exiting get-portfolio-vertical-head gate. Is Vertical Head: ' . ($isVerticalHead ? 'Yes' : 'No'));
        return $isVerticalHead;
    });

    Gate::define('fetch-pic-users', function ($user) {
        return $user->hasRole('PIC');
    });

    Gate::define('fetch-pic-details', function ($user) {
        // Log to check if the gate is being entered
        Log::info('Entering fetch-pic-details gate.');

        // Find the user who is the PIC
        $picUser = User::whereHas('roles', function ($query) {
            $query->where('name', 'PIC');
        })->first();

        // Store the PIC user data in session if found
        if ($picUser) {
            Session::put('pic_id', $picUser->id);
            Session::put('pic_email', $picUser->email);
            Session::put('pic_name', $picUser->name);
            Session::put('pic_user_id', $picUser->user_id);
        }

        // Log the found PIC user or log the absence
        Log::info('PIC User: ' . ($picUser ? $picUser->email : 'Not found'));

        // Return true if a PIC user is found
        return $picUser !== null;
    });

// incubation manager ---------start 

Gate::define('fetch-incubation-manager', function ($user) {
    return $user->hasRole('Incubation Manager');
});

Gate::define('fetch-incubationManager-details', function ($user) {
    // Log to check if the gate is being entered
    Log::info('Entering fetch-incubationManager-details gate.');

    try {
        // Find the user who is the Incubation Manager
        $incubationManager = User::whereHas('roles', function ($query) {
            $query->where('name', 'Incubation Manager');
        })->first();

        // Store the Incubation Manager user data in session if found
        if ($incubationManager) {
            Session::put('incubationManager_id', $incubationManager->id);
            Session::put('incubationManagerUser_id', $incubationManager->user_id);
            Session::put('incubationManager_email', $incubationManager->email);
            Session::put('incubationManager_name', $incubationManager->name);
        }

        // Log the found Incubation Manager user or log the absence
        Log::info('Incubation Manager User: ' . ($incubationManager ? $incubationManager->email : 'Not found'));

        // Return true if an Incubation Manager user is found
        return $incubationManager !== null;
    } catch (\Exception $e) {
        // Log any exception that occurs
        Log::error('Error in fetch-incubationManager-details gate: ' . $e->getMessage());
        return false;
    }
});

// incubation manager --------------End







    Gate::define('legal-team', function ($user) {
    
        // Find the user who belongs to the specified department and has the role of 'Vertical Head'
        $verticalHead = User::where('department', 'LEGAL & SECRETARIAL')
            ->whereHas('roles', function ($query) {
                $query->where('name', 'Vertical Head');
            })->first();
    
        // Log the query and result for debugging
        Log::info('Vertical Head Query:', [
            'query' => [
                'department' => 'LEGAL & SECRETARIAL',
                'role' => 'Vertical Head'
            ],
            'result' => $verticalHead
        ]);
    
        // Store the vertical head data in session if found
        if ($verticalHead) {
            // Store session data
            Session::put('legal_team_head_id', $verticalHead->id);
            Session::put('legal_team_head_user_id', $verticalHead->user_id);
            Session::put('legal_team_head_email', $verticalHead->email);
            Session::put('legal_team_head_name', $verticalHead->name);
    
          
        }
    
        // Check if the user is a vertical head and return true if found
        $isVerticalHead = $verticalHead !== null;
        return $isVerticalHead;
    });

   Gate::define('vertical-head-by-department', function ($user, $departmentName) {
    Log::info('Checking vertical head for department: ' . $departmentName);

    // Fetch all ACTIVE users from the specified department
    $usersInDepartment = User::where('department', $departmentName)
        ->where('status', 'Active')
        ->get();

    // Get L2 role assignment (if needed for logging/extra checks)
    $assignToPosition = DB::table('departments')
        ->where('department', $departmentName)
        ->value('assign_to_position');

    $l2 = User::where('role_name', $assignToPosition)
        ->where('status', 'Active')
        ->first();

    Log::info('Checking L2 for department: ' . ($l2 ? $l2->name : 'None'));

    // Among those active users, find the one with "Vertical Head" role
    $verticalHeadUser = $usersInDepartment->filter(function ($user) {
        return $user->roles->contains('name', 'Vertical Head');
    })->first();

    if ($verticalHeadUser) {
        // Store the required information in the session
        session([
            'vertical_head_email'   => $verticalHeadUser->email,
            'vertical_head_name'    => $verticalHeadUser->name,
            'vertical_head_user_id' => $verticalHeadUser->user_id,
        ]);
    } else {
        return false;
    }

    Log::info('Vertical head for department: ' . $verticalHeadUser->name);

    return $verticalHeadUser !== null;
});

    
}
   
}


