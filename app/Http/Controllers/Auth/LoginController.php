<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Auth;
use DB;
use Log;
use App\Models\User;
use Carbon\Carbon;
use Session;
use Brian2694\Toastr\Facades\Toastr;

class LoginController extends Controller {
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('guest')->except([
            'logout',
            'locked',
            'unlock',
        ]);
    }

    /** index login page */
    public function login() {  
        return view('auth.login');
    }

    /** login page to check database table users */
    public function authenticate(Request $request) {
        $associated_program=null;
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);
        try {
            $username = $request->email;
            $password = $request->password;

            $dt = Carbon::now();
            $todayDate = $dt->toDayDateTimeString();

            if(Auth::attempt(['email' => $username, 'password' => $password, 'status' => 'Active'])) {
                // Prevent session fixation after successful authentication.
                $request->session()->regenerate();
                /** get session */
                
                $user = Auth::User();
                Session::put('name', $user->name);
                Session::put('email', $user->email);
                Session::put('user_id', $user->user_id);
                Session::put('join_date', $user->join_date);
                Session::put('phone_number', $user->phone_number);
                Session::put('status', $user->status);
                Session::put('role_name', $user->role_name);
                Session::put('avatar', $user->avatar);

                // Step 1: Get all startup_ids for the logged-in user's email
                // Note: Only fetching the startup ID (not full row) to minimize data transfer
                $startupIds = DB::table('incubation_cofounder_details')
                    ->where('email', $user->email)
                    ->pluck('startup_id');

                // Step 2: Get only the ID of first valid (non-rejected) incubation_form record
                $incubateeStartupId = DB::table('incubation_form')
                    ->whereIn('id', $startupIds)
                    ->where('status', '!=', 'rejected')
                    ->value('id'); // value() fetches only 1 column — faster than first()

                if ($incubateeStartupId) {
                    $associated_program = getProgramsById($incubateeStartupId);
                }

                Session::put('associated_program', $associated_program);
                // Store startup_id in session so dashboard doesn't need to re-query
                Session::put('incubatee_startup_id', $incubateeStartupId ?? null);

                $userRoles = $user->roles()->pluck('name')->toArray();
                if (empty($userRoles)) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    Toastr::error('No Role Assigned :)', 'Error');
                    return redirect('login');
                }
                // Cache roles in session — avoids repeated DB query on every page load (sidebar, gates, etc.)
                Session::put('cached_user_roles', $userRoles);

                $activityLog = ['name' => Session::get('name'), 'email' => $username, 'description' => 'Has log in', 'date_time' => $todayDate,];
                DB::table('activity_logs')->insert($activityLog);

                Toastr::success('Login successfully :)', 'Success');
                return redirect()->intended('home');
            }
            else {
                Toastr::error('fail, WRONG USERNAME OR PASSWORD :(', 'Error');
                return redirect('login');
            }
        } catch (\Exception $e) {
            Log::info($e);
            DB::rollback();
            Toastr::error('Login Failed :(', 'Error');
            return redirect()->back();
        }
    }

    /** logout and forget session */
    public function logout(Request $request)
    {
        try {
            // Check if the user is authenticated
            if (Auth::check()) {
                $user = Auth::user();
                $userRoles = $user->roles()->pluck('name')->toArray();
    
                // If there are no roles assigned, log out and redirect
                if (empty($userRoles)) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    Toastr::error('No Role Assigned :)', 'Error');
                    return redirect('login');
                }
    
                // Log the logout activity
                $dt = Carbon::now();
                $todayDate = $dt->toDayDateTimeString();
    
                $activityLog = [
                    'name' => Session::get('name'),
                    'email' => Session::get('email'),
                    'description' => 'Has logged out',
                    'date_time' => $todayDate,
                ];
    
                DB::table('activity_logs')->insert($activityLog);
    
                // Forget session data
                $request->session()->forget(['name', 'email', 'user_id', 'join_date', 'phone_number', 'status', 'role_name', 'avatar', 'position', 'department', 'cached_user_roles', 'incubatee_startup_id', 'associated_program']);
            } /* else {
                // If no user is authenticated, redirect to login page
                Toastr::error('Session expired or user not authenticated. Please log in again.', 'Error');
            } */
    
            // Logout the user
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            // Redirect to the login page
            Toastr::success('Logged out successfully :)', 'Success');
            return redirect('login');
    
        } catch (\Exception $e) {
            // Log the error and notify the user
            Log::error('Logout error: ' . $e->getMessage());
            Toastr::error('Logout failed :(', 'Error');
            return redirect('login');
        }
    }
}

