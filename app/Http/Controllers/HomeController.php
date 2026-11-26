<?php

namespace App\Http\Controllers;

use Brian2694\Toastr\Facades\Toastr;
use DB;
use App\Models\User;
use App\Models\Module;
use App\Models\department;
use App\Models\Employee;
use App\Models\module_permissions;
use App\Models\Form;
use App\Models\ProfileInformation;
use App\Models\PersonalInformation;
use App\Rules\MatchOldPassword;
use App\Models\UserEmergencyContact;
use App\Models\UserRolePermission;
use App\Models\IncubationProgram;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF;
use Session;
use Auth;
use Hash;
use App\Models\Event;
use Log;


/**
 * Class HomeController
 *
 * @package App\Http\Controllers
 *
 * This class handles various actions related to the application's home and dashboard pages.
 * It includes functions for displaying the main dashboard, employee dashboard, and generating PDF reports.
 *
 * @author Prashant Singh
 * @copyright (c) 2023
 */
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index()
    {
        $user = Auth::user();
        $logedin_users_email = $user->email;

        // Fetch roles once and cache in session to avoid repeated DB hits on every page
        $userRoles = Session::get('cached_user_roles');
        if (empty($userRoles)) {
            $userRoles = $user->roles()->pluck('name')->toArray();
            Session::put('cached_user_roles', $userRoles);
        }
        // Build one canonical record per application. Workflow tables can contain
        // repeated rows, so every dashboard figure must use this same population.
        $canonicalProcesses = DB::table('incubation_process')
            ->whereNotNull('startup_id')
            ->selectRaw('startup_id, MAX(department) as department, MIN(created_at) as process_created_at')
            ->groupBy('startup_id');

        $dashboardApplications = DB::query()
            ->fromSub($canonicalProcesses, 'process')
            ->join('incubation_form', 'incubation_form.id', '=', 'process.startup_id');

        $total = (clone $dashboardApplications)->count();

        $statusCounts = (clone $dashboardApplications)
            ->selectRaw("
                SUM(LOWER(TRIM(incubation_form.status)) = 'new application') as new_count,
                SUM(LOWER(TRIM(incubation_form.status)) = 'incubated')       as incubated_count,
                SUM(LOWER(TRIM(incubation_form.status)) = 'graduated')       as graduated_count,
                SUM(LOWER(TRIM(incubation_form.status)) = 'rejected')        as rejected_count
            ")->first();

        $new       = $statusCounts->new_count ?? 0;
        $incubated = $statusCounts->incubated_count ?? 0;
        $graduated = $statusCounts->graduated_count ?? 0;
        $rejected  = $statusCounts->rejected_count ?? 0;

        $allfilterDepartments = DB::table('departments')
            ->where('active_status', 'Active')
            ->get();
                                $programs = IncubationProgram::where('status', 1)->get();

        
        // Check if the user does not have the 'Incubatees' role
        if (!in_array('Incubatees', $userRoles)) {
            $domainExpression = "COALESCE(NULLIF(TRIM(SUBSTRING_INDEX(process.department, ',', 1)), ''), 'Not Assigned')";
            $domainData = (clone $dashboardApplications)
                ->selectRaw("{$domainExpression} as domain_name, COUNT(*) as total")
                ->groupBy('domain_name')
                ->orderByDesc('total')
                ->pluck('total', 'domain_name')
                ->toArray();

            // Registration year is based on application submission, not startup incorporation.
            $registrationExpression = "COALESCE(
                YEAR(incubation_form.apply_date),
                YEAR(incubation_form.created_at),
                YEAR(process.process_created_at)
            )";
            $registrationData = (clone $dashboardApplications)
                ->selectRaw("{$registrationExpression} as registration_year, COUNT(*) as total")
                ->whereRaw("{$registrationExpression} IS NOT NULL")
                ->groupBy('registration_year')
                ->orderByDesc('registration_year')
                ->pluck('total', 'registration_year')
                ->toArray();

            $statusExpression = "COALESCE(NULLIF(TRIM(incubation_form.status), ''), 'Unknown')";
            $statusData = (clone $dashboardApplications)
                ->selectRaw("{$statusExpression} as application_status, COUNT(*) as total")
                ->groupBy('application_status')
                ->orderByDesc('total')
                ->pluck('total', 'application_status')
                ->toArray();

            $buildInsight = static function (array $data): array {
                if (empty($data)) {
                    return ['label' => 'No data', 'count' => 0, 'percentage' => 0];
                }

                $count = max(array_map('intval', $data));
                $label = array_search($count, array_map('intval', $data), true);
                $total = array_sum(array_map('intval', $data));

                return [
                    'label' => (string) $label,
                    'count' => $count,
                    'percentage' => $total > 0 ? round(($count / $total) * 100, 1) : 0,
                ];
            };

            $keyInsights = [
                'domain' => $buildInsight($domainData),
                'stage' => $buildInsight($statusData),
                'registration' => $buildInsight($registrationData),
                'current_year' => [
                    'year' => now()->year,
                    'count' => (int) ($registrationData[now()->year] ?? 0),
                ],
            ];
                

            // Since the user does not have the 'Incubatees' role, return the view with these variables
            return view('dashboard.incubationdashboard', compact('total','programs', 'new', 'incubated', 'graduated', 'rejected', 'domainData', 'registrationData', 'statusData', 'keyInsights', 'userRoles', 'allfilterDepartments'));
        } else {
            // Use session-cached startup_id from login (avoids re-querying cofounder + incubation_form tables)
            $incubateeStartupId = Session::get('incubatee_startup_id');

            // Fallback: if session is empty (e.g. old session), re-query
            if (!$incubateeStartupId) {
                $startupIds = DB::table('incubation_cofounder_details')
                    ->where('email', $logedin_users_email)
                    ->pluck('startup_id');

                $incubateeStartupId = DB::table('incubation_form')
                    ->whereIn('id', $startupIds)
                    ->where('status', '!=', 'rejected')
                    ->value('id');
            }

            $incubation_details = collect();

            if ($incubateeStartupId) {
                Log::info('startup_id is', ['id' => $incubateeStartupId]);

                // Step 3: Fetch incubation details joined with incubation_process for the valid application
                $incubation_details = DB::table('incubation_form')
                    ->join('incubation_process', 'incubation_form.id', '=', 'incubation_process.startup_id')
                    ->where('incubation_process.startup_id', $incubateeStartupId)
                    ->select('incubation_form.*', 'incubation_process.*')
                    ->orderByDesc('incubation_form.id')
                    ->get();
            }

            // Return the view with incubation details specific to the user
            return view('dashboard.incubationdashboard', compact('total', 'new', 'incubated', 'graduated', 'rejected', 'userRoles', 'incubation_details', 'allfilterDepartments','programs'));
        }
    }



    /**
     * Show the employee dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */



    public function incubateesDashboard()
    {
        return view('dashboard.incubatees');
    }



    /**
     * Generate and download a PDF report.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function generatePDF(Request $request)
    {
        // Selecting PDF view
        $pdf = PDF::loadView('payroll.salaryview');
        // Download the PDF file
        return $pdf->download('pdfview.pdf');
    }
    public function getImage($filename)
    {
        $path = storage_path("app/public/uploads/images/$filename");

        if (!file_exists($path)) {
            abort(404); // File not found
        }

        return response()->file($path);
    }

    public function postStore(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required',
                'description' => 'required',
                'start_date' => 'required',
                'end_date' => '',
                'start_time' => '',
                'end_time' => '',
            ]);

            // Get the current authenticated user's ID
            $employeeId = Auth::id();

            if ($employeeId) {
                // Create a new Event instance
                $event = new Event;

                // Set event data from the request

                $event->title = $request->title;
                $event->description = $request->description;
                $event->start_date = $request->start_date;
                $event->end_date = $request->end_date;
                $event->start_time = $request->start_time;
                $event->end_time = $request->end_time;

                // Associate the event with the current employee
                $event->emp_id = $employeeId;

                // Save the event
                $event->save();

                Toastr::success('Event created successfully!');
                return view('dashboard.emdashboard');
            } else {
                Toastr::error('No authenticated employee found!', 'Error');
                return redirect()->back();
            }
        } catch (\Exception $e) {
            Toastr::error('Failed to create event :(', 'Error');
            // Log the exception
            Log::error('Error creating event: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back();
        }
    }
    public function viewDomainApplications(Request $request)
    {
        try {
           // Log::info('Request Data:', ['data' => $request->all()]);
            // Validate the request

            // Query the database
            $incubation_application = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')
                ->where('incubation_process.department', '=', $request->selectedDomain)
                ->where('incubation_process.application_status', '!=', 2)
                ->where('incubation_process.application_status', '!=', 3)
                ->where('incubation_process.application_status', '!=', 4)
                ->select('*')
                ->orderByDesc('incubation_form.id')
                ->get();


            // Filter the results and get counts for each category
            $newApplication = $incubation_application->filter(function ($item) {
                return $item->incubationManager_action == 0 && $item->department == NULL;
            });

            $pendingPortfolioManager = $incubation_application->filter(function ($item) {
                return $item->application_status == 0 && $item->incubationManager_action == 1 && $item->portfolioManager_action == 0;
            });

            $pendingforfeedbackbyVH = $incubation_application->filter(function ($item) {
                return $item->incubationManager_action == 1 && $item->feedback_status == 1 && $item->feedback_override_status == 0 && $item->application_status == 0 && $item->portfolioManager_action == 1;
            });

            $pendingPIC = $incubation_application->filter(function ($item) {
                return $item->assigned_vertical_head_action == 1 && $item->application_status == 0 && $item->feedback_override_status != 0;
            });

            $pendingLegalTeam = $incubation_application->filter(function ($item) {
                return $item->incubationManager_action == 1 && $item->feedback_status == 1 && ($item->assigned_vertical_head_action == 1 || $item->switched_vertical_head_action == 1) && $item->application_status == 1 && $item->l3_action == 1 && $item->document_satisfaction_status != 1;
            });

            $pendingLegalHead = $incubation_application->filter(function ($item) {
                return $item->incubationManager_action == 1 && $item->feedback_status == 1 && $item->assigned_vertical_head_action == 1 && $item->application_status == 1 && $item->l3_action == 1 && $item->document_satisfaction_status != 0;
            });

            $approved = $incubation_application->filter(function ($item) {
                return $item->application_status == 1;
            });

            $pendingForEEC = $incubation_application->filter(function ($item) {
                return $item->upload_document_status == 1 && $item->document_satisfaction_status == 0 && $item->eec_status == 0;
            });

            $pendingForMOM = $incubation_application->filter(function ($item) {
                return ($item->eec_status == 1 || ($item->eec_status != 1 && $item->document_satisfaction_status == 1)) && $item->mom_upload_status == 0;
            });

            $pendingForMOU = $incubation_application->filter(function ($item) {
                return $item->eec_status == 1 && $item->mom_upload_status == 1 && $item->mou_upload_status == '0' && $item->document_satisfaction_status == '1';
            });

            $pendingForFinalProcess = $incubation_application->filter(function ($item) {
                return $item->eec_status == 1 && $item->mou_upload_status == 1 && $item->status == 'New Application';
            });

            // Count the number of results in each category
            $counts = [
                'newApplication' => $newApplication->count(),
                'pendingPortfolioManager' => $pendingPortfolioManager->count(),
                'pendingforfeedbackbyVH' => $pendingforfeedbackbyVH->count(),
                'pendingPIC' => $pendingPIC->count(),
                'pendingLegalTeam' => $pendingLegalTeam->count(),
                'pendingLegalHead' => $pendingLegalHead->count(),
                'approved' => $approved->count(),
                'pendingForEEC' => $pendingForEEC->count(),
                'pendingForMOM' => $pendingForMOM->count(),
                'pendingForMOU' => $pendingForMOU->count(),
                'pendingForFinalProcess' => $pendingForFinalProcess->count(),
            ];

            // Return the counts and the applications in the response
            return response()->json([
                'status' => 'success',
                'counts' => $counts,
                'applications' => $incubation_application
            ]);
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error($e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'An error occurred'], 500);
        }
    }
}
