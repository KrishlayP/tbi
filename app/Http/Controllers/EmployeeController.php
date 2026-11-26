<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\Employee;
use App\Models\department;
use App\Models\User;
use App\Models\userType;
use App\Models\positionType;
use Illuminate\Support\Carbon;
use App\Models\module_permissions;
use App\Models\UserRolePermission;
use App\Models\Userqualifications;
use App\Models\ProfileInformation;
use App\Models\PersonalInformation;
use App\Models\UserEmergencyContact;
use App\Imports\LeavesAdminImport;
use App\Imports\UserAttendanceImport;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

use Maatwebsite\Excel\Facades\Excel;
use Session;
use Auth;
use Hash;
use Log;

/**
 * Class: EmployeeController
 * 
 * Description: This class handles various actions related to employee management 
 * in an HRMS application. It includes functions for viewing, adding, updating, and deleting employees 
 * as well as searching for employees.Additionally, it provides functionality for managing departments 
 * and designations within the organization.
 * @author Prashant Singh
 * @copyright (c) 2023
 */

class EmployeeController extends Controller
{
    /** card all employee  */

    public function cardAllEmployee(Request $request)
    {
        $users = DB::table('users')
            ->join('employees', 'users.user_id', '=', 'employees.employee_id')
            ->where('employees.status', '=', 'Active')
            ->where('users.status', 'Active')
            ->where('employees.department', '!=', 'TOP')
            ->select('users.*', 'employees.position', 'users.avatar')
            
            ->get();

        $usersNotInEmployees = DB::table('users')
            ->leftJoin('employees', 'users.user_id', '=', 'employees.employee_id')
            ->whereNull('employees.employee_id')
            ->whereNotIn('users.role_name', ['PIC', 'Admin','Incubatees'])
            ->select('users.*')
            ->where('users.status', 'Active')
            ->get();
        $role_permission = DB::table('roles_permissions')->get();
        $department1 = DB::table('departments')
            ->where('active_status', 'Active')
            ->get();
        $status_user = DB::table('user_types')->get();
        $modules = DB::table('modules')->get();
        $role_names = DB::table('role_type_users')->get();
        $positions = DB::table('position_types')->get();
        $userList = DB::table('users')
            ->where('status', 'Active')
            ->get();

        $l1 = Employee::where('active_for_action', 1)->get();
        $userDepartments = [];
        $userPositions = [];
        $activeForAction = [];

        // Retrieve departments and positions from the "employees" table for each user
        foreach ($userList as $user) {
            $employee = Employee::where('employee_id', $user->user_id)->first();

            $userDepartments[$user->user_id] = $employee ? $employee->department : null;
            $userPositions[$user->user_id] = $employee ? $employee->position : null;
            $activeForAction[$user->user_id] = $employee ? $employee->active_for_action : null;
        }


        $logData = compact(
            'users',
            'l1',
            'usersNotInEmployees',
            'role_permission',
            'modules',
            'status_user',
            'department1',
            'positions',
            'role_names',
            'userList',
            'activeForAction',
            'userDepartments',

        );

        //Log::channel('logger')->info('Request inside cardAllEmployee() logdata -> ', $logData);
        return view('employees.allemployeecard', $logData);
    }
    //  manager of the selected department for Add employee
    public function getLineManagers(Request $request)
    {
        $department = $request->department;

        // Adjust the department name as necessary
        $lineManagers = Employee::where('department', $department)
            ->where('active_for_action', 1)
            ->get(['employee_id', 'name']);

        return response()->json($lineManagers);
    }
    /** card Team employee  */

    public function cardTeamEmployee(Request $request)
    {
        $positions = DB::table('position_types')->get();
        $role_names = DB::table('role_type_users')->get();


        // Fetch department for the current user based on the employee_id
        $userDept = DB::table('employees')
            ->where('employee_id', Session::get('user_id'))
            ->select('department', 'position')
            ->first();

        $userDepartment = $userDept->department;
        $userPosition = $userDept->position;

        $depts = DB::table('departments')
            ->where('assign_to_position', $userPosition)
            ->pluck('department')
            ->toArray();

        // Display error message
        if ($userDepartment == "TOP") {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', '=', 'employees.employee_id')
                ->whereIn('employees.department', $depts)
                ->where('employees.status', 'Active') // Adding condition for status
                ->select('users.*', 'employees.position')
                ->get();
        }
        else {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', '=', 'employees.employee_id')
                ->where('employees.department', $userDepartment)
                ->where('employees.status', 'Active') // Adding condition for status
                ->select('users.*', 'employees.position')
                ->get();
        }


        $userList = DB::table('users')->get();


        return view('employees.teamemployeecard', compact('users', 'positions', 'role_names', 'userList'));
    }


    /** all employee list */
    public function listAllEmployee()
    {
        $positions = DB::table('position_types')->get();
        $role_names = DB::table('role_type_users')->get();

        $users = DB::table('users')
            ->join('employees', 'users.user_id', '=', 'employees.employee_id')
            ->where('employees.status', '=', 'Active')
            ->where('users.status', 'Active')
            ->where('employees.department', '!=', 'TOP')
            ->select('users.*', 'employees.position', 'employees.department', 'employees.reporting_manager')
            ->get();

        $role_permission = DB::table('roles_permissions')->get();
        $department1 = DB::table('departments')->where('active_status', 'Active')->get();
        $status_user = DB::table('user_types')->get();
        $modules = DB::table('modules')->get();
        $userList = DB::table('users')->where('users.status', 'Active')->get();
        $userDepartments = [];
        $userPositions = [];
        $activeForAction = [];
        $l1 = Employee::where('active_for_action', 1)->get();
// dd($l1->employeeid);
        $usersNotInEmployees = DB::table('users')
            ->leftJoin('employees', 'users.user_id', '=', 'employees.employee_id')
            ->whereNull('employees.employee_id')
            ->whereNotIn('users.role_name', ['PIC', 'Admin','Incubatees'])
            ->select('users.*')
            ->where('users.status', 'Active')
            ->get();
        // Retrieve departments and positions from the "employees" table for each user
        foreach ($userList as $user) {
            $employee = Employee::where('employee_id', $user->user_id)->first();

            $userDepartments[$user->user_id] = $employee ? $employee->department : null;
            $userPositions[$user->user_id] = $employee ? $employee->position : null;
            $activeForAction[$user->user_id] = $employee ? $employee->active_for_action : null;
        }

        return view('employees.employeelist', compact('users','l1', 'role_permission', 'usersNotInEmployees', 'modules', 'status_user', 'department1', 'positions', 'role_names', 'userList', 'activeForAction', 'userDepartments'));
    }
    /** Team employee list */
    public function listTeamEmployee()
    {
        $positions = DB::table('position_types')->get();
        $role_names = DB::table('role_type_users')->get();


        // Fetch department for the current user based on the employee_id
        $userDept = DB::table('employees')
            ->where('employee_id', Session::get('user_id'))
            ->select('department', 'position')
            ->first();

        $userDepartment = $userDept->department;
        $userPosition = $userDept->position;

        $depts = DB::table('departments')
            ->where('assign_to_position', $userPosition)
            ->pluck('department')
            ->toArray();

        // Display error message
        if ($userDepartment == "TOP") {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', '=', 'employees.employee_id')
                ->whereIn('employees.department', $depts)
                ->where('employees.status', 'Active')
                ->select('users.*', 'employees.position', 'employees.department')
                ->get();
        }
        else {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', '=', 'employees.employee_id')
                ->where('employees.department', $userDepartment)
                ->where('employees.status', 'Active')
                ->select('users.*', 'employees.position', 'employees.department')
                ->get();
        }


        $userList = DB::table('users')->get();


        return view('employees.teamemployeelist', compact('users', 'positions', 'role_names', 'userList'));
    }


    /** save new employee record */

    public function saveRecord(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email',

            'gender' => 'required|string|max:255',
            'employee_id' => 'required|string|max:255',

            'position' => 'required|string|max:255',
            'reporting_manager' => 'required|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            $employee = new Employee;
            $employee->name = $request->name;
            $employee->email = $request->email;
            $employee->birth_date = $request->birthDate;
            $employee->gender = $request->gender;
            $employee->employer_name = $request->employer_name;
            $employee->employee_id = $request->employee_id;
            $employee->employee_role = $request->employee_role;
            $employee->position = $request->position;
            $employee->joining_date = $request->joining_date;
            $employee->status = 'Active';


            // $employee->department = $request->department;
            if (in_array($request->position, ["CHIEF EXECUTIVE OFFICER", "CHIEF OPERATING OFFICER", "CHIEF FINANCIAL OFFICER"])) {
                // Update departments table if the condition is met
                DB::table('departments')
                    ->where('department', $request->department)
                    ->update(['assign_to_position' => $request->position]);
                $employee->department = "TOP";
                $employee->active_for_action = 1;
            }
            else {
                $employee->department = $request->department;
            }
            $employee->reporting_manager = $request->reporting_manager;

            foreach ($request->modules as $moduleId => $permissions) {
                $module_permissions = new module_permissions;
                $module_permissions->employee_id = $request->employee_id;
                // $module_permissions->role_permission = $role_permission;

                $module_permissions->module_permission = $moduleId;
                $module_permissions->read = in_array('read', $permissions) ? 'Y' : 'N';
                $module_permissions->write = in_array('write', $permissions) ? 'Y' : 'N';
                $module_permissions->create = in_array('create', $permissions) ? 'Y' : 'N';
                $module_permissions->delete = in_array('delete', $permissions) ? 'Y' : 'N';
                $module_permissions->import = in_array('import', $permissions) ? 'Y' : 'N';
                $module_permissions->export = in_array('export', $permissions) ? 'Y' : 'N';
                $module_permissions->save();
            }

            $employee->save();
            DB::commit();
            // Alert::success('Employee added successfully', 'Success');
            session()->flash('success_message', 'Employee added successfully');

            return redirect()->route('all/employee/card');
        } catch (\Exception $e) {
            // dd($e->getMessage());
            DB::rollback();
            Log::error('Add new employee failed', ['error' => $e->getMessage()]);
            session()->flash('error_message', 'An error occurred.');

            return redirect()->back();
        }
    }
    /** view edit record */
    public function viewRecord($employee_id)
    {
        $permission = DB::table('employees')
            ->join('module_permissions', 'employees.employee_id', 'module_permissions.employee_id')
            ->select('employees.*', 'module_permissions.*')->where('employees.employee_id', $employee_id)->get();
        $employees = DB::table('employees')->where('employee_id', $employee_id)->get();
        return view('employees.edit.editemployee', compact('employees', 'permission'));
    }
    /** updateEmployee record */
    public function updateEmployee(Request $request)
    {
        $employee_id = $request->user_id;

        DB::beginTransaction();

        try {
            $updateEmployee = [
                'position' => $request->position,
                'department' => $request->department,
                'reporting_manager' => $request->reporting_manager,
                'status' => $request->status,
                'employer_name' => $request->employer_name,
                'resignation_date' => $request->resignation_date,
                'last_working_date' => $request->last_working_date,
            ];
            $profileInformation_update  = ProfileInformation::where('user_id', $request->user_id)->update([

                'department' => $request->department,
                'reports_to' => $request->reporting_manager,
            ]);
            // Optionally, you can update the department based on the position
            if (in_array($request->position, ["CHIEF EXECUTIVE OFFICER", "CHIEF OPERATING OFFICER", "CHIEF FINANCIAL OFFICER"])) {
                DB::table('departments')
                    ->where('department', $request->department)
                    ->update(['assign_to_position' => $request->position]);
            }
            Employee::where('employee_id', $employee_id)->update($updateEmployee);
            DB::commit();
            session()->flash('success_message', 'Employee record updated successfully :)');
        } catch (\Exception $e) {
            \Log::error($e);
            DB::rollback();
            
            session()->flash('error_message', 'An error occurred.');
        }

        return redirect()->back();
    }


    /** update record employee */
    public function updateRecord(Request $request)
    {
        DB::beginTransaction();
        try {

            // update table Employee
            $updateEmployee = [
                'id' => $request->id,
                'name' => $request->name,
                'email' => $request->email,
                'birth_date' => $request->birth_date,
                'gender' => $request->gender,
                'employee_id' => $request->employee_id,
                'reporting_manager' => $request->reporting_manager,
            ];

            // update table user
            $updateUser = [
                'id' => $request->id,
                'name' => $request->name,
                'email' => $request->email,
            ];

            // update table module_permissions
            for ($i = 0; $i < count($request->id_permission); $i++) {
                $UpdateModule_permissions = [
                    'employee_id' => $request->employee_id,
                    'module_permission' => $request->permission[$i],
                    'id' => $request->id_permission[$i],
                    'read' => $request->read[$i],
                    'write' => $request->write[$i],
                    'create' => $request->create[$i],
                    'delete' => $request->delete[$i],
                    'import' => $request->import[$i],
                    'export' => $request->export[$i],
                ];
                module_permissions::where('id', $request->id_permission[$i])->update($UpdateModule_permissions);
            }

            User::where('id', $request->id)->update($updateUser);
            Employee::where('id', $request->id)->update($updateEmployee);

            DB::commit();
            session()->flash('success_message', 'updated record successfully :)');

            session()->flash('error_message', 'An error occurred.');
            return redirect()->route('all/employee/card');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('error_message', 'An error occurred.');
            return redirect()->back();
        }
    }




    /** update Role records */

    public function updateRole(Request $request)
    {
        $user_id = $request->user_id;
        DB::beginTransaction();

        try {

            // Toastr::error($user_id, 'Error');
            DB::commit();
            Toastr::success('User updated successfully :)', 'Success');
            return redirect()->route('userManagement');
        } catch (\Exception $e) {
            \Log::error('Error updating user: ' . $e->getMessage());
            DB::rollback();
            Toastr::error('User update failed :(', 'Error');
            return redirect()->back();
        }
    }
    /** update Module records */


    public function updateModule(Request $request)
    {
        $user_id = $request->user_id;
        DB::beginTransaction();

        try {
            // Update or insert into module_permissions table
            $modulePermissions = $request->input('modules');
            foreach ($modulePermissions as $moduleId => $permissions) {
                module_permissions::updateOrInsert(
                    ['employee_id' => $user_id, 'module_id' => $moduleId],
                    [
                        'read' => in_array('read', $permissions),
                        'write' => in_array('write', $permissions),
                        'create' => in_array('create', $permissions),
                        'delete' => in_array('delete', $permissions),
                        'import' => in_array('import', $permissions),
                        'export' => in_array('export', $permissions),
                    ],
                );
            }

            // Update or insert into user_role_permission table
            $userRolePermissionData = [
                'user_id' => $user_id,
                'phone' => $request->input('phone'),
                'position' => $request->input('position'),
                'role_permission' => $request->input('role_permission'),
                'department' => $request->input('department'),
            ];

            UserRolePermission::updateOrInsert(
                ['user_id' => $user_id],
                $userRolePermissionData,
            );

            DB::commit();
            Toastr::success('User updated successfully :)', 'Success');
            return redirect()->route('userManagement');
        } catch (\Exception $e) {
            \Log::error('Error updating user: ' . $e->getMessage());
            DB::rollback();
            Toastr::error('User update failed :(', 'Error');
            return redirect()->back();
        }
    }

    /** delete record */
    public function deleteRecord($employee_id)
    {
        DB::beginTransaction();
        try {
            // Update the status value to "Disabled" instead of deleting
            Employee::where('employee_id', $employee_id)->update(['status' => 'Disabled']);
            // You may also want to update other related tables if necessary

            DB::commit();
            session()->flash('success_message', 'updated Employee Status record successfully :)');
            return redirect()->route('all/employee/card');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('error_message', 'An error occurred.');
            return redirect()->back();
        }
    }

    /** employee search */
    public function employeeSearch(Request $request)
    {
        $modules = DB::table('modules')->get();
        $department1 = DB::table('departments')->where('active_status', 'Active')->get();
        $users = DB::table('users')
            ->join('employees', 'users.user_id', 'employees.employee_id')
            ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')->get();

        $userList = DB::table('users')->get();

        // search by id
        if ($request->employee_id) {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', 'employees.employee_id')
                ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')
                ->where('employee_id', 'LIKE', '%' . $request->employee_id . '%')->get();
        }


        // search by name
        if ($request->name) {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', 'employees.employee_id')
                ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')
                ->where('users.name', 'LIKE', '%' . $request->name . '%')->get();
        }
        // search by name
        if ($request->position) {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', 'employees.employee_id')
                ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')
                ->where('employees.position', 'LIKE', '%' . $request->position . '%')->get();
        }

        // search by name and id
        if ($request->employee_id && $request->name) {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', 'employees.employee_id')
                ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')
                ->where('employee_id', 'LIKE', '%' . $request->employee_id . '%')
                ->where('users.name', 'LIKE', '%' . $request->name . '%')
                ->get();
        }
        // search by position and id
        if ($request->employee_id && $request->position) {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', 'employees.employee_id')
                ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')
                ->where('employee_id', 'LIKE', '%' . $request->employee_id . '%')
                ->where('employees.position', 'LIKE', '%' . $request->position . '%')->get();
        }
        // search by name and position
        if ($request->name && $request->position) {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', 'employees.employee_id')
                ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')
                ->where('users.name', 'LIKE', '%' . $request->name . '%')
                ->where('employees.position', 'LIKE', '%' . $request->position . '%')->get();
        }
        // search by name and position and id
        if ($request->employee_id && $request->name && $request->position) {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', 'employees.employee_id')
                ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')
                ->where('employee_id', 'LIKE', '%' . $request->employee_id . '%')
                ->where('users.name', 'LIKE', '%' . $request->name . '%')
                ->where('employees.position', 'LIKE', '%' . $request->position . '%')->get();
        }
        return view('employees.allemployeecard', compact('users', 'userList', 'department1', 'modules'));
    }

    /** list search employee */

    public function employeeListSearch(Request $request)
    {
        $modules = DB::table('modules')->get();
        $department1 = DB::table('departments')->where('active_status', 'Active')->get();
        $users = DB::table('users')
            ->join('employees', 'users.user_id', 'employees.employee_id')
            ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')->get();

        $userList = DB::table('users')->get();

        // search by id
        if ($request->employee_id) {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', 'employees.employee_id')
                ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')
                ->where('employee_id', 'LIKE', '%' . $request->employee_id . '%')->get();
        }


        // search by name
        if ($request->name) {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', 'employees.employee_id')
                ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')
                ->where('users.name', 'LIKE', '%' . $request->name . '%')->get();
        }
        // search by name
        if ($request->position) {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', 'employees.employee_id')
                ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')
                ->where('employees.position', 'LIKE', '%' . $request->position . '%')->get();
        }

        // search by name and id
        if ($request->employee_id && $request->name) {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', 'employees.employee_id')
                ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')
                ->where('employee_id', 'LIKE', '%' . $request->employee_id . '%')
                ->where('users.name', 'LIKE', '%' . $request->name . '%')
                ->get();
        }
        // search by position and id
        if ($request->employee_id && $request->position) {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', 'employees.employee_id')
                ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')
                ->where('employee_id', 'LIKE', '%' . $request->employee_id . '%')
                ->where('employees.position', 'LIKE', '%' . $request->position . '%')->get();
        }
        // search by name and position
        if ($request->name && $request->position) {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', 'employees.employee_id')
                ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')
                ->where('users.name', 'LIKE', '%' . $request->name . '%')
                ->where('employees.position', 'LIKE', '%' . $request->position . '%')->get();
        }
        // search by name and position and id
        if ($request->employee_id && $request->name && $request->position) {
            $users = DB::table('users')
                ->join('employees', 'users.user_id', 'employees.employee_id')
                ->select('users.*', 'employees.birth_date', 'employees.gender', 'employees.reporting_manager', 'employees.position')
                ->where('employee_id', 'LIKE', '%' . $request->employee_id . '%')
                ->where('users.name', 'LIKE', '%' . $request->name . '%')
                ->where('employees.position', 'LIKE', '%' . $request->position . '%')->get();
        }
        return view('employees.employeelist', compact('users', 'userList', 'department1', 'modules'));
    }

// display employee avtar 
public function viewAvatar($avatarFileName)
{
    $path = 'uploads/users/' . $avatarFileName;

    if (Storage::disk('public')->exists($path)) {
        $file = Storage::get($path);
        $type = Storage::mimeType($path);

        $response = response()->make($file, 200);
        $response->header("Content-Type", $type);
  // Log success
  \Log::info("Avatar image $avatarFileName displayed successfully.");

  return $response;
} else {
  // Log failure
  \Log::error("Avatar image $avatarFileName not found.");

  abort(404);
}
}


    /** employee profile with all controller user */
    public function profileEmployee($user_id)
    {
       
        if ($user_id == '') {
            $profile =  Session::get('user_id');
        } else {

        $profile=$user_id;
        }
        // Fetch data from employees table
        $userInformation = PersonalInformation::where('user_id', $profile)->first(); // user information
        $userqualification = Userqualifications::where('user_id', $profile)->first(); // user information
        $login_user = DB::table('users')->where('user_id', $profile)->first();
        
        $users = DB::table('users')->get();
        $employees = DB::table('profile_information')->where('user_id', $profile)->first();
        $emp = DB::table('employees')->where('employee_id', $profile)->first();
    
        // Fetch reporting manager information
        $reportingManager = null;
        if (!empty($emp) && !empty($emp->reporting_manager)) {
            $reportingManager = DB::table('employees')->where('employee_id', $emp->reporting_manager)->first();
        }
    
        /** emergency contact in user profile */
        $emergencyContact = UserEmergencyContact::where('user_id', $profile)->first();
    
        $information = null; // Define $information variable
    
        if (empty($employees)) {
            $information = DB::table('profile_information')->where('user_id', $profile)->first();
        } else {
            $user_id = $employees->user_id;
            if ($user_id == $profile) {
                $information = DB::table('profile_information')->where('user_id', $profile)->first();
            } else {
                $information = ProfileInformation::all();
            }
        }
       
        return view('employees.employeeprofile', compact('information', 'users', 'login_user', 'userInformation', 'emergencyContact', 'reportingManager', 'emp','userqualification'));
    }

    /** page departments */
    public function index()
    {
        $positions = PositionType::whereBetween('id', [1, 4])->get();
        $userTypes = userType::all();
        $departments = DB::table('departments')->get();
        Log::info('Department');
        return view('employees.departments', compact('departments', 'positions', 'userTypes'));
    }


    public function saveRecordDepartment(Request $request)
    {
        $request->validate([
            'department' => 'required|string|max:255',
            'assign_to_position' => 'required|string|max:255',
            'active_status' => 'required|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $departmentName = $request->department;
            $existingDepartment = department::where('department', $departmentName)->first();


            if ($existingDepartment === null) {
                $newDepartment = new department;
                $newDepartment->department = $request->department;
                $newDepartment->assign_to_position = $request->assign_to_position;
                $newDepartment->active_status = $request->active_status;

                // Log the values before saving
                Log::info('Department Values before saving: ' . json_encode($newDepartment->toArray()));

                $newDepartment->save();

                DB::commit();

                Toastr::success('Added new department successfully :)', 'Success');
                return redirect()->back();
            }
            else {
                DB::rollback();
                Toastr::error('Department already exists...', 'Error');
                return redirect()->back();
            }
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to add new department: ' . $e->getMessage());
            Toastr::error('Failed to add new department :(', 'Error');
            return redirect()->back();
        }
    }



    public function updateRecordDepartment(Request $request)
    {
        DB::beginTransaction();
        try {
            // update table departments
            $department = [
                'id' => $request->id,
                'department' => $request->department,
                'assign_to_position' => $request->assign_to_position_edit,
                'active_status' => $request->active_status_edit,
            ];

            Log::info('Department Values before updating: ' . json_encode($department));

            department::where('id', $request->id)->update($department);

            DB::commit();
            Toastr::success('Updated record successfully :)', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to update department: ' . $e->getMessage());
            Toastr::error('Failed to update record :(', 'Error');
            return redirect()->back();
        }
    }


    /** delete record department */
    public function deleteRecordDepartment(Request $request)
    {
        try {
            department::destroy($request->id);
            Toastr::success('Department deleted successfully :)', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Department delete fail :)', 'Error');
            return redirect()->back();
        }
    }

    /**  VIEW/SAVE/UPDATE/DELETE - Designation Module - Rahul Tiwari - 03Dec2023 Starts */

    /**
     * View the designations page.
     *
     * @return \Illuminate\View\View
     */
    public function designationsIndex()
    {
        $position_types = DB::table('position_types')->get();
        return view('employees.designations', compact('position_types'));
    }

    /**
     * Save a new designation record.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function saveRecordDesignations(Request $request)
    {
        DB::beginTransaction();

        try {
                $request->validate([
                    'position' => 'required|string|max:255',
                ]);                
                $existingRecord = positionType::where('position', $request->position)->first();
                if ($existingRecord) {
                    Toastr::error('Designation already exists', 'Error');
                    return redirect()->back();
                }
                $position_types = new positionType();
                $position_types->position = $request->position;
                $position_types->save();
                DB::commit();
                Toastr::success('Designation created successfully!', 'Success');
                return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Could not add new designation! Please try again later..', 'Error');
            Log::error('Error saving holiday: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Update an existing designation record.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateRecordDesignations(Request $request)
    {
        Log::info('inside updateRecordDesignations');
        DB::beginTransaction();
        try {

            $position_types = [
                'id' => $request->id,
                'position' => $request->position,
            ];
            Log::info($request);
            positionType::where('id', $request->id)->update($position_types);

            DB::commit();
            Toastr::success('Designation updated successfully :)', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Designation update failed! Please try again later..', 'Error');
            Log::error('Error updating holiday: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Delete a designation record.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function deleteRecordDesignations(Request $request)
    {
        try {
            positionType::destroy($request->id);
            Toastr::success('Designation deleted successfully :)', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Designation delete failed!', 'Error');
            return redirect()->back();
        }
    }

    /**  VIEW/SAVE/UPDATE/DELETE - Designation Module - Rahul Tiwari - 03Dec2023 Ends */

    /** page time sheet */
    public function timeSheetIndex()
    {
        return view('employees.timesheet');
    }

    /** page overtime */
    public function overTimeIndex()
    {
        return view('employees.overtime');
    }

  // controller.php

  public function import(Request $request)
  {
      $table = $request->table;
  
      try {
          if ($request->hasFile('file')) {
              $originalFileName = $request->file('file')->getClientOriginalName(); // Retrieve the original file name
              $newFileName = date('Ymd') . '_' . rand(1000, 9999) . '_' . $originalFileName; // Generate the new file name
  
              // Move the uploaded file to the specified directory with the new file name
              Storage::putFileAs('public/uploads/attendance', $request->file('file'), $newFileName);
  
              if ($table == 'attendance') {
                  Excel::import(new UserAttendanceImport($newFileName), storage_path('app/public/uploads/attendance/' . $newFileName));
              } elseif ($table == 'leaves_admins') {
                  Excel::import(new LeavesAdminImport(), storage_path('app/public/uploads/leaves/' . $newFileName));
}
              session()->flash('success_message', 'Data imported successfully!');
            
          } else {
              session()->flash('error_message', 'No file was uploaded.!');
          }
      } catch (\Exception $e) {
          Toastr::error('Failed to import data: ' . $e->getMessage());
          dd($e); // Display the exception message
      }
  
      return redirect()->back();
  }
}
