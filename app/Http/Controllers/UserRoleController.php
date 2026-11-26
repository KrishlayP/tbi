<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\Holiday;
use App\Models\Role;
use App\Models\User;
use DB;
use Log;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

/**
 * Class UserRoleController
 *
 * This class handles various actions related to managing holidays in an application.
 * It includes functions for viewing a list of holidays, adding new holidays, updating existing holidays,
 * and deleting holidays.
 * Roles - HR can add the holidays and employees can view them
 *
 * @author Prashant Singh
 * @copyright (c) 2023
 */
class UserRoleController extends Controller
{
    /**
     * View user roles.
     *
     * @param int $userId
     * @return \Illuminate\View\View
     */
    public function viewUserRoles($userId)
    {
        try {
            $user = User::findOrFail($userId);
            $roles = Role::all();

            return view('user_roles.index', compact('user', 'roles'));
        } catch (\Exception $e) {
            Log::error('Error viewing user roles: ' . $e->getMessage());
            Toastr::error('Failed to view user roles!', 'Error');
            return redirect()->back();
        }
    }

    /**
     * Assign roles to a user.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function assignRoles(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'user_id' => 'required|exists:users,id',
                'role_ids' => 'required|array',
                'role_ids.*' => 'exists:roles,id',
            ]);

            $user = User::findOrFail($request->user_id);
            $user->roles()->sync($request->role_ids);

            Toastr::success('Roles assigned to the user successfully!', 'Success');
        } catch (\Exception $e) {
            Log::error('Error assigning roles to user: ' . $e->getMessage());
            Toastr::error('Failed to assign roles to user!', 'Error');
        }

        return redirect()->back();
    }

    /**
     * Update user roles.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateUserRoles(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'user_id' => 'required|exists:users,id',
                'role_ids' => 'required|array',
                'role_ids.*' => 'exists:roles,id',
            ]);

            $user = User::findOrFail($request->user_id);
            $user->roles()->sync($request->role_ids);

            Toastr::success('User roles updated successfully!', 'Success');
        } catch (\Exception $e) {
            Log::error('Error updating user roles: ' . $e->getMessage());
            Toastr::error('Failed to update user roles!', 'Error');
        }

        return redirect()->back();
    }

    /**
     * Delete user roles.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function deleteUserRoles(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'user_id' => 'required|exists:users,id',
            ]);

            $user = User::findOrFail($request->user_id);
            $user->roles()->detach();

            Toastr::success('User roles deleted successfully!', 'Success');
        } catch (\Exception $e) {
            Log::error('Error deleting user roles: ' . $e->getMessage());
            Toastr::error('Failed to delete user roles!', 'Error');
        }

        return redirect()->back();
    }
}
