<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\Role;
use Brian2694\Toastr\Facades\Toastr;
use Log;

class RoleController extends Controller
{

    /**
     * View the role page.
     *
     * @return \Illuminate\View\View
     */
    public function rolesIndex()
    {
        $role_names = DB::table('roles')->get();
        return view('roles.roles', compact('role_names'));
    }

    /**
     * Save a new role record.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function saveRecordRole(Request $request)
    {
        DB::beginTransaction();

        try {
                $request->validate([
                    'name' => 'required|string|max:255',
                    'description' => 'required|string|max:255',
                ]);                
                $existingRecord = Role::where('name', $request->name)->first();
                if ($existingRecord) {
                    Toastr::error('Role already exists', 'Error');
                    return redirect()->back();
                }
                $role_name = new Role();
                $role_name->name = $request->name;
                $role_name->description = $request->description;
                $role_name->save();
                DB::commit();
                Toastr::success('Role created successfully!', 'Success');
                return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Could not add new role! Please try again later..', 'Error');
            Log::error('Error saving role: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Update an existing role record.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateRecordRole(Request $request)
    {
        DB::beginTransaction();
        try {

            $role_names = [
                'id' => $request->id,
                'name' => $request->name,
                'description' => $request->description,
            ];
            Log::info($request);
            Role::where('id', $request->id)->update($role_names);

            DB::commit();
            Toastr::success('Role updated successfully :)', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Role update failed! Please try again later..', 'Error');
            Log::error('Error updating Role: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Delete a designation record.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function deleteRecordRole(Request $request)
    {
        try {
            Role::destroy($request->id);
            Toastr::success('Role deleted successfully :)', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Role delete failed!', 'Error');
            return redirect()->back();
        }
    }

}
