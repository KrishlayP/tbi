<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use DB;
use Log;
use App\Models\User;
use App\Models\Role;
use App\Models\department;
use App\Models\Employee;
use App\Models\module_permissions;
use App\Models\Userqualifications;
use App\Models\Form;
use App\Models\ProfileInformation;
use App\Models\PersonalInformation;
use App\Rules\MatchOldPassword;
use App\Models\UserEmergencyContact;
use App\Models\UserRolePermission;
use Carbon\Carbon;
use Session;
use Auth;
use Hash;
use Illuminate\Support\Facades\Gate; 

class UserManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('fetch.gate.values');
    }
    /** index page */
    public function index()
    {
        $user = Auth::user();
        $department = $user->department; 
        // dd($user);
        if ($user) {
            // Retrieve roles associated with the user
            $userRoles = $user->roles()->pluck('name')->toArray();
            
            // Check if the user has the 'Vertical Head' role
            if (in_array('Vertical Head', $userRoles)) {
                // Retrieve the department associated with the user
                $department = $user->department;
                
                // Retrieve the assign_to_position for the department
                $assign_to_position = Department::where('department', $department)->value('assign_to_position');
        
                // Display roles, department, and assign_to_position using dd
                ([
                    'Roles' => $userRoles,
                    'Department' => $department,
                    'L2' => $assign_to_position,
                ]);
            } else {
                // If the user doesn't have the 'Vertical Head' role, display only roles using dd
                ($userRoles);
            }
        }
        
        // dd($department);
        $users1 = DB::table('users')
            // ->join('employees', 'users.user_id', '=', 'employees.employee_id')
            ->select('users.*')
            ->where('users.role_name', '!=', 'Normal User')
            ->get();
        if (Session::get('role_name') == 'Admin' || (in_array('HR', $userRoles))) {
            // $users = DB::table('users')->orderBy('id', 'desc')->get();

            $users = User::with('roles')->where('status', 'Active')->orderBy('id', 'desc')->get();

            // dd($users->toArray());
            $department1 = DB::table('departments')
                ->where('active_status', 'Active')
                ->get();
            $roles = DB::table('roles')->get();

            // Initialize arrays
            $userPositions = [];
            $activeForAction = [];
            Log::info('deparment1', [$department1]);
            return view('usermanagement.user_control', compact('users', 'users1', 'department1', 'activeForAction', 'roles'));
        } else {
            return redirect()->route('home');
        }
    }



    /** get list data and search */
    public function getUsersData(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowPerPage = $request->get("length"); // total number of rows per page
        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = $columnIndex_arr[0]['column']; // Column index
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        $searchValue = $search_arr['value']; // Search value

        $users = DB::table('users');
        // $users = DB::table('users')->where('department', Session::get('department'));


        $totalRecords = $users->count();

        $user_name = $request->user_name;
        $type_role = $request->type_role;
        $type_status = $request->type_status;

        /** search for name */
        if (!empty($user_name)) {
            $users->when($user_name, function ($query) use ($user_name) {
                $query->where('name', 'LIKE', '%' . $user_name . '%');
            });
        }

        /** search for type_role */
        if (!empty($type_role)) {
            $users->when($type_role, function ($query) use ($type_role) {
                $query->where('role_name', $type_role);
            });
        }

        /** search for status */
        if (!empty($type_status)) {
            $users->when($type_status, function ($query) use ($type_status) {
                $query->where('status', $type_status);
            });
        }

        $totalRecordsWithFilter = $users->where(function ($query) use ($searchValue) {
            $query->where('name', 'like', '%' . $searchValue . '%');
            $query->orWhere('user_id', 'like', '%' . $searchValue . '%');
            $query->orWhere('email', 'like', '%' . $searchValue . '%');
            $query->orWhere('position', 'like', '%' . $searchValue . '%');
            $query->orWhere('phone_number', 'like', '%' . $searchValue . '%');
            $query->orWhere('join_date', 'like', '%' . $searchValue . '%');
            $query->orWhere('role_name', 'like', '%' . $searchValue . '%');
            $query->orWhere('status', 'like', '%' . $searchValue . '%');
            $query->orWhere('department', 'like', '%' . $searchValue . '%');
        })->count();

        if ($columnName == 'user_id') {
            $columnName = 'user_id';
        }
        $records = $users->orderBy($columnName, $columnSortOrder)
            ->where(function ($query) use ($searchValue) {
                $query->where('name', 'like', '%' . $searchValue . '%');
                $query->orWhere('user_id', 'like', '%' . $searchValue . '%');
                $query->orWhere('email', 'like', '%' . $searchValue . '%');
                $query->orWhere('position', 'like', '%' . $searchValue . '%');
                $query->orWhere('phone_number', 'like', '%' . $searchValue . '%');
                $query->orWhere('join_date', 'like', '%' . $searchValue . '%');
                $query->orWhere('role_name', 'like', '%' . $searchValue . '%');
                $query->orWhere('status', 'like', '%' . $searchValue . '%');
                $query->orWhere('department', 'like', '%' . $searchValue . '%');
            })
            ->skip($start)
            ->take($rowPerPage)
            ->get();
        $data_arr = [];
        foreach ($records as $key => $record) {
            $record->name = '<h2 class="table-avatar"><a href="' . url('employee/profile/' . $record->user_id) . '" class="name">' . '<img class="avatar" data-avatar=' . $record->avatar . ' src="' . url('/assets/images/' . $record->avatar) . '">' . $record->name . '</a></h2>';
            if ($record->role_name == 'Admin') {
                /** color role name */
                $role_name = '<span class="badge bg-inverse-danger role_name">' . $record->role_name . '</span>';
            } elseif ($record->role_name == 'Super Admin') {
                $role_name = '<span class="badge bg-inverse-warning role_name">' . $record->role_name . '</span>';
            } elseif ($record->role_name == 'Normal User') {
                $role_name = '<span class="badge bg-inverse-info role_name">' . $record->role_name . '</span>';
            } elseif ($record->role_name == 'Client') {
                $role_name = '<span class="badge bg-inverse-success role_name">' . $record->role_name . '</span>';
            } elseif ($record->role_name == 'Employee') {
                $role_name = '<span class="badge bg-inverse-dark role_name">' . $record->role_name . '</span>';
            } else {
                $role_name = 'NULL';
                /** null role name */
            }

            /** status */
            $full_status = '
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item"><i class="fa fa-dot-circle-o text-success"></i> Active </a>
                    <a class="dropdown-item"><i class="fa fa-dot-circle-o text-warning"></i> Inactive </a>
                    <a class="dropdown-item"><i class="fa fa-dot-circle-o text-danger"></i> Disable </a>
                </div>
            ';

            if ($record->status == 'Active') {
                $status = '
                    <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-dot-circle-o text-success"></i>
                        <span class="status_s">' . $record->status . '</span>
                    </a>
                    ' . $full_status . '
                ';
            } elseif ($record->status == 'Inactive') {
                $status = '
                    <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-dot-circle-o text-info"></i>
                        <span class="status_s">' . $record->status . '</span>
                    </a>
                    ' . $full_status . '
                ';
            } elseif ($record->status == 'Disable') {
                $status = '
                    <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-dot-circle-o text-danger"></i>
                        <span class="status_s">' . $record->status . '</span>
                    </a>
                    ' . $full_status . '
                ';
            } else {
                $status = '
                    <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-dot-circle-o text-dark"></i>
                        <span class="statuss">' . $record->status . '</span>
                    </a>
                    ' . $full_status . '
                ';
            }

            $data_arr[] = [
                "no" => '<span class="id" data-id = ' . $record->id . '>' . $start + ($key + 1) . '</span>',
                "name" => $record->name,
                "user_id" => '<span class="user_id">' . $record->user_id . '</span>',
                "email" => '<span class="email">' . $record->email . '</span>',
                "position" => '<span class="position">' . $record->position . '</span>',
                "phone_number" => '<span class="phone_number">' . $record->phone_number . '</span>',
                "join_date" => $record->join_date,
                "role_name" => $role_name,
                "status" => $status,
                "department" => '<span class="department">' . $record->department . '</span>',
                "action" =>
                '
                <td>
                    <div class="dropdown dropdown-action">
                        <a class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                            <i class="material-icons">more_vert</i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item userUpdate" data-toggle="modal" data-id="' . $record->id . '" data-target="#edit_user">
                                <i class="fa fa-pencil m-r-5"></i> Edit
                            </a>
                            <a class="dropdown-item userDelete" data-toggle="modal" data-id="' . $record->id . '" data-target="#delete_user">
                                <i class="fa fa-trash-o m-r-5"></i> Delete
                            </a>
                        </div>
                    </div>
                </td>
                ',
            ];
        }
        $response = [
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $data_arr,
        ];
        return response()->json($response);
    }

    /** use activity log */
    public function activityLog()
    {
        $assignedRoles = DB::table('user_roles')
            ->join('roles', 'roles.id', '=', 'user_roles.role_id')
            ->select('user_roles.user_id', DB::raw("GROUP_CONCAT(DISTINCT roles.name ORDER BY roles.name SEPARATOR ', ') as assigned_roles"))
            ->groupBy('user_roles.user_id');

        $activityLog = DB::table('user_activity_logs as logs')
            ->leftJoin('users', 'users.email', '=', 'logs.email')
            ->leftJoinSub($assignedRoles, 'assigned_role_list', function ($join) {
                $join->on('assigned_role_list.user_id', '=', 'users.id');
            })
            ->select(
                'logs.id',
                'logs.user_name',
                'logs.email',
                'logs.phone_number',
                'logs.status',
                'logs.modify_user',
                'logs.date_time'
            )
            ->selectRaw("COALESCE(NULLIF(logs.role_name, ''), assigned_role_list.assigned_roles, NULLIF(users.role_name, ''), 'Not assigned') as role_name")
            ->orderBy('logs.id', 'desc')
            ->get();
        return view('usermanagement.user_activity_log', compact('activityLog'));
    }

    /** activity log */
    public function activityLogInLogOut()
    {
        $activityLog = DB::table('activity_logs')->orderBy('id', 'desc')->get();
        return view('usermanagement.activity_log', compact('activityLog'));
    }

    /** profile user */
    public function profile()
    {
        $profile = Session::get('user_id'); // get user_id session

        $userInformation = PersonalInformation::where('user_id', $profile)->first(); // user information
        $userqualification = Userqualifications::where('user_id', $profile)->first(); // user information
        $login_user = DB::table('users')->where('user_id', $profile)->get();
        $users = DB::table('users')->get();
        $employees = DB::table('profile_information')->where('user_id', $profile)->first();
        $emp = DB::table('employees')->where('employee_id', $profile)->first();

        // Fetch reporting manager information
        $reportingManager = null;
        if (!empty($emp) && !empty($emp->reporting_manager)) {
            $reportingManager = DB::table('employees')->where('employee_id', $emp->reporting_manager)->first();
        }

        /** emergency contact in user profile */
        $emergencyContact = UserEmergencyContact::where('user_id', Session::get('user_id'))->first();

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
        return view('usermanagement.profile_user', compact('information', 'users', 'login_user', 'userInformation', 'emergencyContact', 'reportingManager', 'emp', 'userqualification'));
    }


    /** save profile information */
    public function profileInformation(Request $request)
    {
        try {
            // Begin the transaction
            DB::beginTransaction();

            if (!empty($request->images)) {
                $image_name = $request->hidden_image;
                $image = $request->file('images');

                // Check if a new image is uploaded
                if ($image != '') {
                    $image_name = rand() . '.' . $image->getClientOriginalExtension();
                    $image->move(storage_path('app/public/uploads/images'), $image_name);

                    // Remove the old image if it's not the default one
                    if ($image_name != 'photo_defaults.jpg' && $request->hidden_image != 'photo_defaults.jpg') {
                        unlink(storage_path('app/public/uploads/images') . $request->hidden_image);
                    }
                }

                // Update the user avatar
                User::where('user_id', $request->user_id)->update([
                    'avatar' => $image_name,
                ]);
            }

            // Update or create the profile information
            $information = ProfileInformation::updateOrCreate(['user_id' => $request->user_id], [
                'name' => $request->name,
                'user_id' => $request->user_id,
                'email' => $request->email,
                'birth_date' => Carbon::createFromFormat('d-m-Y', $request->birthDate)->format('Y-m-d'),
                'gender' => $request->gender,
                'address' => $request->address,
                'address_permanent' => $request->address_permanent,
                'state' => $request->state,
                'country' => $request->country,
                'pin_code' => $request->pin_code,
                'phone_number' => $request->phone_number,
                'department' => $request->department,
                'designation' => $request->designation,
                'reports_to' => $request->reports_to,
                'address_permanent' => $request->address_permanent,
                'last_qualification' => $request->last_qualification,
                'total_experience_yrs' => $request->total_experience_yrs,
            ]);

            // Commit the transaction
            DB::commit();

            // Show success message
            Toastr::success('Profile Information successfully updated :)', 'Success');

            // Redirect back to the form
            return redirect()->back();
        } catch (\Exception $e) {
            // Rollback the transaction in case of an error
            DB::rollback();

            // Show error message
            Toastr::error('Add Profile Information failed: ' . $e->getMessage(), 'Error');

            // Redirect back to the form
            return redirect()->back();
        }
    }

    public function personalInformation(Request $request)
    {
        try {
            // Begin the transaction
            DB::beginTransaction();

            // Update or create the profile information
            $information = PersonalInformation::updateOrCreate(['user_id' => $request->user_id], [
                'pan_no' => $request->pan_no,
                'adhar_no' => $request->adhar_no,
                'tel' => $request->phone_number,
                'bank_name' => $request->bank_name,
                'bank_account_no' => $request->bank_account_no,
                'ifsc_code' => $request->ifsc_code,
                'passport_no' => $request->passport_no,
                'passport_expiry_date' =>  Carbon::createFromFormat('d-m-Y', $request->passport_expiry_date)->format('Y-m-d'),
                'email_personal' => $request->email_personal,
                'nationality' => $request->nationality,
                'religion' => $request->religion,
                'marital_status' => $request->marital_status,
                'employment_of_spouse' => $request->employment_of_spouse,
                'children' => $request->children,
            ]);
            // Commit the transaction
            DB::commit();

            // Show success message
            Toastr::success('Personal Information successfully updated :)', 'Success');

            // Redirect back to the form
            return redirect()->back();
        } catch (\Exception $e) {
            // Rollback the transaction in case of an error
            DB::rollback();

            // Log the error and request data for debugging
            Log::error('Add Personal Information failed. Request data: ' . json_encode($request->all()) . '. Error: ' . $e->getMessage());

            // Show a generic error message
            Toastr::error('Add Personal Information failed. Please try again later.' . $e->getMessage(), 'Error');

            // Redirect back to the form
            return redirect()->back();
        }
    }

    public function emergencycontact(Request $request)
    {
        try {
            // Begin the transaction
            DB::beginTransaction();

            // Update or create the emergency contact information
            $emergencyContact = UserEmergencyContact::updateOrCreate(['user_id' => $request->user_id], [
                'name_primary' => $request->name_primary,
                'relationship_primary' => $request->relationship_primary,
                'phone_primary' => $request->phone_primary,
                'phone_2_primary' => $request->phone_2_primary,
                'name_secondary' => $request->name_secondary,
                'relationship_secondary' => $request->relationship_secondary,
                'phone_secondary' => $request->phone_secondary,
                'phone_2_secondary' => $request->phone_2_secondary,
            ]);

            // Commit the transaction
            DB::commit();

            // Show success message
            Toastr::success('Emergency Contact Information successfully updated :)', 'Success');

            // Redirect back to the form
            return redirect()->back();
        } catch (\Exception $e) {
            // Rollback the transaction in case of an error
            DB::rollback();

            // Log the error and request data for debugging
            Log::error('Add Emergency Contact Information failed. Request data: ' . json_encode($request->all()) . '. Error: ' . $e->getMessage());

            // Show a generic error message
            Toastr::error('Add Emergency Contact Information failed. Please try again later.', 'Error');

            // Redirect back to the form
            return redirect()->back();
        }
    }




    /** save new user */
    public function Save(Request $request)
    {
        if (empty($request->name) || empty($request->email) || empty($request->phone) || empty($request->password) || empty($request->password_confirmation)) {
            Toastr::error('Please fill in all required fields, including the image.', 'Error');
            return redirect()->back();
        }


        DB::beginTransaction();
        try {
            // dd('try');

            $existingUser = User::where('email', $request->email)
                    ->where('status', 'Active')
                    ->first();

            // dd('exist');

            if ($existingUser) {
                // Display an error message if the email is already in use using Toastr
                toastr()->error('The email address is already in use.', 'Error');
                return redirect()->back();
            }
            // dd('after exist');

            $dt = Carbon::now();
            $todayDate = $dt->toDayDateTimeString();
            // Save user information to the database
            $user = new User;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->join_date = $dt;
            $user->phone_number = $request->phone;
            $user->role_name = 'Normal User';
            $user->status = 'Active';
            $user->department = $request->department;
            $user->password = Hash::make($request->password);
            
            // dd('save');

            // Assign roles to the user
            // $user->roles()->attach($request->roles);
            // Attach roles to the user
            $selectedRoles = $request->input('selected_roles', []); // Get roles as an array or default to an empty array
            if(in_array(6, $selectedRoles)){
                $user->department = 'LEGAL & SECRETARIAL';
            }
            $user->save();
            $user->roles()->attach($selectedRoles);

            // dd('role');

            // Retrieve the last inserted row's ID
            $lastInsertedId = $user->user_id;
            // dd($lastInsertedId);
            // Rename and save the image
            $image = $lastInsertedId . '.' . $request->images->extension();
            $request->images->move(storage_path('app/public/uploads/images'), $image);

            // Update the user's avatar column with the new image name
            $user->update(['avatar' => $image]);
            DB::commit();
            Toastr::success('Create new account successfully :)', 'Success');
            return redirect()->route('userManagement');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error saving user: ' . $e->getMessage());
            Toastr::error('User add new account fail :)', 'Error');
            return redirect()->back();
        }
    }

    /** update records */
    public function update(Request $request)
    {
        $user_id = $request->user_id;
       // dd($user_id);
        DB::beginTransaction();

        try {
            $existingUser = User::where('id', $user_id)->first();

            if (!$existingUser) {
                Log::error('User not found with user_id: ' . $user_id);
                Toastr::error('User not found. Update failed :(', 'Error');
                DB::rollback();
                return redirect()->back();
            }

            $id = $existingUser->id;

            // Fetch user roles for the given user ID
            $userRoles = DB::table('user_roles')->where('user_id', $id)->get();

            // Retrieve the selected role IDs from the form submission
            $selectedRoles = $request->roles ?? [];

            // Extract the role IDs from the userRoles array
            $existingRoleIds = $userRoles->pluck('role_id')->toArray();
           
            $selectedRoles = array_map('intval', $selectedRoles); // Convert selectedRoles to integers
            $existingRoleIds = array_map('intval', $existingRoleIds); // Convert existingRoleIds to integers
            foreach ($existingRoleIds as $roleId) {
                if (!in_array($roleId, $selectedRoles)) {
                    $existingUser->roles()->detach($roleId);
                }
            }
            foreach ($selectedRoles as $roleId) {
                if (!in_array($roleId, $existingRoleIds)) {
                    $existingUser->roles()->attach($roleId);
                }
            }

            $user = User::find($id);

            if (!$user) {
                dd('User Not Found');
            }

            // Handle the image upload
            $image_name = $existingUser->avatar;
            $image = $request->file('images');

            // Check if $image is present before using it
            if (!empty($image)) {
                // Remove the old image if it's not the default one
                if ($image_name !== 'photo_defaults.jpg') {
                    unlink(storage_path('app/public/uploads/images') . $image_name);
                }

                // Upload the new image
                $image_name = rand() . '.' . $image->getClientOriginalExtension();
                $image->move(storage_path('app/public/uploads/images'), $image_name);
            }

            // Check if the existing roles include 2 or 3
            $shouldUpdateDepartment = in_array(2, $selectedRoles) || in_array(3, $selectedRoles) || in_array(6, $selectedRoles) ;

            // Determine the value for the department field
            $departmentValue = $shouldUpdateDepartment ? $request->department : null;
            Log::error('$departmentValue: ' . $departmentValue);
            //dd($departmentValue);
            // Update only specific user details in the users table
            
            $existingUser->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone_number' => $request->phone,
                'role_name' => 'Normal User',
                'avatar' => $image_name,
                'department' => $departmentValue,
                'status' => $request->status,
            ]);
            


            // Insert into user_activity_logs table
            DB::table('user_activity_logs')->insert([
                'user_name' => $request->name,
                'email' => $request->email,
                'phone_number' => $request->phone,
                'status' => $request->status,
                'role_name' => $request->role_name,
                'modify_user' => 'Update',
                'date_time' => now()->toDayDateTimeString(),
            ]);
            DB::commit();
            // session()->flash('success_message', 'User Info updated successfully :');
            Toastr::success('User Info updated successfully', 'Success');

            return redirect()->route('userManagement');
        } catch (\Exception $e) {
            Log::error('Error updating user: ' . $e->getMessage());
            DB::rollback();
            Toastr::error('Error updating user', 'Error');

            return redirect()->back();
        }
    }

    /** add module permission */
    public function module_permission(Request $request)
    {
        try {
            $user_id = $request->user_id;
            $userRolePermission = UserRolePermission::where('user_id', $user_id)->first();

            if (!$userRolePermission) {
                // Handle the case where no role_permission is found for the user
                Toastr::error('Role permission not found for user', 'Error');
                return redirect()->back();
            }

            $role_permission = $userRolePermission->role_permission;

            DB::beginTransaction();


            // Loop through modules and save permissions
            foreach ($request->modules as $moduleId => $permissions) {
                $module_permissions = new module_permissions;
                $module_permissions->employee_id = $user_id;
                $module_permissions->role_permission = $role_permission;

                $module_permissions->module_permission = $moduleId;
                $module_permissions->read = in_array('read', $permissions) ? 'Y' : 'N';
                $module_permissions->write = in_array('write', $permissions) ? 'Y' : 'N';
                $module_permissions->create = in_array('create', $permissions) ? 'Y' : 'N';
                $module_permissions->delete = in_array('delete', $permissions) ? 'Y' : 'N';
                $module_permissions->import = in_array('import', $permissions) ? 'Y' : 'N';
                $module_permissions->export = in_array('export', $permissions) ? 'Y' : 'N';
                $module_permissions->save();
            }

            DB::commit();
            Toastr::success('Create new account successfully :)', 'Success');
            return redirect()->route('userManagement');
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Error: ' . $e->getMessage(), 'Error');
            return redirect()->back();
        }
    }


    /** delete record */
    public function delete(Request $request)
    {
        DB::beginTransaction();
        try {

            $dt = Carbon::now();
            $todayDate = $dt->toDayDateTimeString();

            $activityLog = [
                'user_name' => Session::get('name'),
                'email' => Session::get('email'),
                'phone_number' => Session::get('phone_number'),
                'status' => Session::get('status'),
                'role_name' => Session::get('role_name'),
                'modify_user' => 'Delete',
                'date_time' => $todayDate,
            ];

            DB::table('user_activity_logs')->insert($activityLog);
            //dd($request);
            $user_id = $request->id; // This is the user_id passed from the request

            // Fetch the user based on user_id
            $existingUser = User::where('user_id', $user_id)->first();
            if ($request->avatar == 'photo_defaults.jpg') {
                /** remove all information user */
                
                // User::destroy($existingUser->id);
              //  PersonalInformation::destroy($request->id);
               //  UserEmergencyContact::destroy($request->id);
               $existingUser->update(['status' => 'Inactive']);
            } else {
                
                // User::destroy($existingUser->id);
                $existingUser->update(['status' => 'Inactive']);
                unlink(storage_path('app/public/uploads/images/') . $request->avatar);
                
                // PersonalInformation::destroy($request->id);
                 //UserEmergencyContact::destroy($request->id);
            }

            DB::commit();
            Toastr::success('User deleted successfully :)', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error deleting user: ' . $e->getMessage());
            Toastr::error('User deleted fail :)', 'Error');
            return redirect()->back();
        }
    }

    /** view change password */
    public function changePasswordView()
    {
        return view('settings.changepassword');
    }

    /** makeApprover */

    public function makeApprover(Request $request)
    {
        $user_id = $request->user_id;

        // Retrieve the employee with the specified employee_id
        $employee = Employee::where('employee_id', $user_id)->first();

        // Log user_id and employee details
        Log::info('User ID: ' . $user_id . ' requested to be made an approver.', ['employee_details' => $employee]);

        // Check if the employee is found
        if ($employee) {
            // Retrieve the department of the employee
            $department = $employee->department;
            //Toastr::success($user_id, 'Success');

            // Update the active_for_action column for all users in the same department
            Employee::where('department', $department)->update(['active_for_action' => 0]);

            // Update the active_for_action column for the specified employee
            Employee::where('employee_id', $user_id)->update(['active_for_action' => 1]);

            Toastr::success('User is updated successfully', 'Success');
        } else {
            Toastr::error('Employee not found with ID: ' . $user_id, 'Error');
        }

        return redirect()->back();
    }



    /** change password in db */
    public function changePasswordDB(Request $request)
    {
        $request->validate([
            'current_password' => ['required', new MatchOldPassword],
            'new_password' => ['required'],
            'new_confirm_password' => ['same:new_password'],
        ]);

        User::find(auth()->user()->id)->update(['password' => Hash::make($request->new_password)]);
        DB::commit();
        Toastr::success('Password has been changed successfully :)', 'Success');
        return redirect()->intended('home');
    }

    /** user profile Emergency Contact */
    public function emergencyContactSaveOrUpdate(Request $request)
    {
        /** validate form */
        $request->validate([
            'name_primary' => 'required',
            'relationship_primary' => 'required',
            'phone_primary' => 'required',
            'phone_2_primary' => 'required',
            'name_secondary' => 'required',
            'relationship_secondary' => 'required',
            'phone_secondary' => 'required',
            'phone_2_secondary' => 'required',
        ]);

        try {

            /** save or update to databases user_emergency_contacts table */
            $saveRecord = UserEmergencyContact::updateOrCreate(['user_id' => $request->user_id]);
            $saveRecord->name_primary = $request->name_primary;
            $saveRecord->relationship_primary = $request->relationship_primary;
            $saveRecord->phone_primary = $request->phone_primary;
            $saveRecord->phone_2_primary = $request->phone_2_primary;
            $saveRecord->name_secondary = $request->name_secondary;
            $saveRecord->relationship_secondary = $request->relationship_secondary;
            $saveRecord->phone_secondary = $request->phone_secondary;
            $saveRecord->phone_2_secondary = $request->phone_2_secondary;
            $saveRecord->save();

            DB::commit();
            Toastr::success('Add Emergency Contact successfully :)', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Add Emergency Contact fail :)', 'Error');
            return redirect()->back();
        }
    }
    /** saveUserQualifications */
    public function saveUserQualifications(Request $request)
    {
        // Validate form data
        $request->validate([
            'highschool_passout' => 'required',
            'intermediate_passout' => 'required',
            'graduation_year' => 'required',
            // Add other validation rules as needed
        ]);

        try {
            // Assuming you have a model named UserQualifications
            $saveRecord = Userqualifications::updateOrCreate(
                ['user_id' => $request->user_id],
                [
                    'highschool_passout' => Carbon::createFromFormat('d-m-Y', $request->highschool_passout)->format('Y-m-d'),
                    'intermediate_passout' => Carbon::createFromFormat('d-m-Y', $request->intermediate_passout)->format('Y-m-d'),
                    'graduation_year' => Carbon::createFromFormat('d-m-Y', $request->graduation_year)->format('Y-m-d'),
                    'post_graduation_year' => Carbon::createFromFormat('d-m-Y', $request->post_graduation_year)->format('Y-m-d'),
                    'phd' => Carbon::createFromFormat('d-m-Y', $request->phd)->format('Y-m-d'),
                    // Add other fields as needed
                ]
            );


            // Add other fields as needed

            $saveRecord->save(); // Save the changes


            DB::commit();
            Toastr::success('Qualifications saved successfully :)', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            Toastr::error('Failed to save qualifications :(' . $e->getMessage(), 'Error');
            return redirect()->back();
        }
    }
    public function saveUserExpertise(Request $request)
    {
        try {
            // Assuming you have a model named UserQualifications
            $saveRecord = Userqualifications::updateOrCreate(
                ['user_id' => $request->user_id],
                [
                    // Update additional fields if needed
                    'expertise1' => $request->expertise1,
                    'short_note_expertise_1' => $request->short_note_expertise1,
                    'expertise2' => $request->expertise2,
                    'short_note_expertise_2' => $request->short_note_expertise2,
                    'expertise3' => $request->expertise3,
                    'short_note_expertise_3' => $request->short_note_expertise3,
                    // Add other fields as needed
                ]
            );

            // Save the changes
            $saveRecord->save();

            DB::commit();
            Toastr::success('Qualifications saved successfully :)', 'Success');
            //Toastr::success($request->short_note_expertise2, 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Failed to save qualifications :(' . $e->getMessage(), 'Error');
            return redirect()->back();
        }
    }
}
