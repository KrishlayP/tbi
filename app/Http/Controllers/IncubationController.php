<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\Incubation;
use App\Models\IncubationCofounderDetail;
use App\Models\IncubationFinancialDetails;
use App\Models\IncubationProcess;
use App\Models\StartupDocument;
use App\Models\IncubationPeriod;
use App\Models\Revenue;
use App\Models\IncubationProgram;
use App\Models\Program;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Mime\Part\TextPart;
use RealRashid\SweetAlert\Facades\Alert;
use DateTime;
use App\Models\StartupStage;
use  Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Department;
use Carbon\Carbon;
use Hash;
use File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate; // Import Gate facade
use Illuminate\Support\Facades\Schema;
use App\Exports\ApprovedRejectedApplicationsExport;
use Maatwebsite\Excel\Facades\Excel;
/**
 * Class IncubationController
 *
 * @package App\Http\Controllers
 *
 * This class handles various actions related to the Incubation application and its various stages.
 *
 * @author Manshi Shukla
 * @copyright (c) 2024
 */
class IncubationController extends Controller
{
    private function logIncubationManagerSuccess(string $action, int $applicationId): void
    {
        try {
            $user = Auth::user();
            if (!$user || !$user->roles()->where('name', 'Incubation Manager')->exists()) {
                return;
            }

            Log::info(sprintf(
                'Incubation Manager: %s -> Date: %s -> Action: %s -> Application ID: %d -> Status: successful',
                $user->name,
                now()->format('Y-m-d H:i:s'),
                $action,
                $applicationId
            ));
        } catch (\Throwable $loggingException) {
            // Logging must not change the result of a committed action.
        }
    }

    public function __construct()
    {
        $this->middleware('fetch.gate.values');
    }

    public function reuploadCv(Request $request, $id)
    {
        $request->validate([
            'cv' => 'required|mimes:pdf|max:2048',
            'j' => 'required|integer',
        ]);

        $j = $request->input('j');
        $coFounder = IncubationCofounderDetail::find($id);

        if ($coFounder) {
            $file = $request->file('cv'); // Corrected input file name to 'kyc'
            $extension = $file->getClientOriginalExtension(); // Use getOriginalClientExtension() to get the file extension
            $startup_id = DB::table('incubation_cofounder_details')->where('id', $id)->first();
            $ref = DB::table('incubation_form')->where('id', $startup_id->startup_id)->first();

            $ref_no = str_replace("/", "_", $ref->incubation_ref_no);
            $filename = $ref_no . '_CV_' . $j . '.' . $extension;



            if ($coFounder->cv) {
                Storage::delete('public/uploads/incubationApplication/incubation_documents/' . $coFounder->cv);
            }
            $file->storeAs('public/uploads/incubationApplication/incubation_documents', $filename);
            $coFounder->cv = $filename;
            $coFounder->save();
            return redirect()->back()->with('success_message', 'CV re-uploaded successfully.');
        }

        return redirect()->back()->with('error_message', 'Unable to find co-founder details.');
    }
    public function reuploadKyc(Request $request, $id)
    {
        $request->validate([
            'kyc' => 'required|mimes:pdf|max:2048',
            'j' => 'required|integer',
        ]);

        $j = $request->input('j');
        $coFounder = IncubationCofounderDetail::find($id);

        if ($coFounder) {
            $file = $request->file('kyc'); // Corrected input file name to 'kyc'
            $extension = $file->getClientOriginalExtension(); // Use getOriginalClientExtension() to get the file extension
            $startup_id = DB::table('incubation_cofounder_details')->where('id', $id)->first();
            $ref = DB::table('incubation_form')->where('id', $startup_id->startup_id)->first();
            $ref_no = str_replace("/", "_", $ref->incubation_ref_no);
            $filename = $ref_no . '_KYC_' . $j . '.' . $extension;


            if ($coFounder->kyc) {
                Storage::delete('public/uploads/incubationApplication/incubation_documents/' . $coFounder->kyc);
            }
            $file->storeAs('public/uploads/incubationApplication/incubation_documents', $filename);

            $coFounder->kyc = $filename;
            $coFounder->save();
            return redirect()->back()->with('success_message', 'KYC re-uploaded successfully.');
        }
        return redirect()->back()->with('error', 'Unable to find co-founder details.');
    }



    public function index()

    {
        /*   if (!Auth::check()) {
        // Optional: redirect to login with a flash message
        Toastr::error('Session expired. Please log in again.', 'Error');
        return redirect('login'); } */
        if (!session()->exists('user_id')) {
            return redirect('login');
        }

        $startTime = microtime(true);
        $user = Auth::user();
        $user_id = Auth::user()->user_id;
        $role_name = Auth::user()->role_name;
        $logedin_users_email = Auth::user()->email;
        $logedin_users_status = Auth::user()->status;
        $loged_in_user_email = Auth::user()->role_email;
        $department = Auth::user()->department;
        $isUser = 0;
        $is_l1 = 0;
        $specifiedDepartments = [
            "AI / ML",
            "GREENTECH / CLEANTECH / SOCIALTECH / MSME",
            "MEDTECH / BIOTECH",
            "IOT / ELECTRICAL & ELECTRONICS / MANUFACTURING",
            "DEFENCE & AEROSPACE",
            "LEGAL & SECRETARIAL",
            "AGRITECH AND CSR",
            "PORTFOLIO COMPLIANCE / GOVT BUSINESS DEVELOPMENT",
            "PLATFORM-BASED COMPANY",
            "CYBERSECURITY / FINTECH",
            "QUANTUM TECHNOLOGY",
            "ENERGY STORAGE DEVICES/EVs"
        ];

        $allDepartments = DB::table('departments')
            ->where('active_status', 'Active')
            ->whereIn('department', $specifiedDepartments)
            ->pluck('department')
            ->toArray();
         
        $allfilterDepartments = collect();

        // Keep the listing payload intentionally small. These are the only fields
        // used by the stage filters, table rows and row actions on this screen.
        $applicationColumns = [
            'incubation_process.id as id',
            'incubation_process.startup_id',
            'incubation_process.application_status',
            'incubation_process.incubationManager_action',
            'incubation_process.department',
            'incubation_process.portfolioManager_action',
            'incubation_process.feedback_status',
            'incubation_process.feedback_override_status',
            'incubation_process.assigned_vertical_head_action',
            'incubation_process.switched_vertical_head_action',
            'incubation_process.l3_action',
            'incubation_process.document_satisfaction_status',
            'incubation_process.upload_document_status',
            'incubation_process.eec_status',
            'incubation_process.mom_upload_status',
            'incubation_process.mou_upload_status',
            'incubation_process.unassigned_vertical_status',
            'incubation_process.vertical_switch_status',
            'incubation_process.equity_revenue_sharing_action',
            'incubation_process.incubatee_action',
            'incubation_process.unsatifaction_reason',
            'incubation_process.l3_final_action',
            'incubation_form.incubation_ref_no',
            'incubation_form.status',
            'incubation_form.startup_name',
            'incubation_form.apply_date',
            'incubation_form.domain',
        ];

        $applicationColumns[] = Schema::hasColumn('incubation_process', 'iec_date')
            ? 'incubation_process.iec_date'
            : DB::raw('NULL as iec_date');

        $userRoles = $user->roles()->pluck('name')->toArray();
        if (empty($userRoles)) {
            return redirect()->route('logout');
        }

        if (($department !== "" && (
                $department == "AI / ML" ||
                $department == "GREENTECH / CLEANTECH / SOCIALTECH / MSME" ||
                $department == "MEDTECH / BIOTECH" ||
                $department == "IOT / ELECTRICAL & ELECTRONICS / MANUFACTURING" ||
                $department == "DEFENCE & AEROSPACE" ||
                $department == "LEGAL & SECRETARIAL" ||
                $department == "AGRITECH AND CSR" ||
                $department == "PORTFOLIO COMPLIANCE / GOVT BUSINESS DEVELOPMENT" ||
                $department == "PLATFORM-BASED COMPANY" ||
                $department == "CYBERSECURITY / FINTECH" ||
                $department == "QUANTUM TECHNOLOGY" || 
                $department == "ENERGY STORAGE DEVICES/EVs"
            )) ||
            !empty(array_intersect($userRoles, ['Vertical Head', 'Portfolio Manager', 'PIC', 'Admin', 'Viewer', 'Incubation Manager']))
        ) {
            // Fetch the incubation details
            $incubation_application = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', '=', 'incubation_process.startup_id')
                ->leftJoin('program', 'incubation_form.id', '=', 'program.startup_id')
                ->where('incubation_process.application_status', '!=', 3)
                ->where('incubation_process.application_status', '!=', 4)
                ->where(function ($query) {
                    $query->where('incubation_form.status', 'New Application')
                        ->orWhere('incubation_form.status', 'Not Assigned');
                })
                ->whereNull('program.startup_id') // Ensures no record exists in program table for this startup
                ->select($applicationColumns)
                ->orderByDesc('incubation_form.id')
                ->get();

            $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();

            // Store the Incubation Manager user data in session if found
            if ($incubationManager) {

                $incubationManagerEmail = $incubationManager->email;
                session(['incubation_manager_email' => $incubationManagerEmail]);
                session(['incubation_manager_name' => $incubationManager->name]);
            }
            $incubation_details = $incubation_application->all();

            // To view all forms along with their feedback
            // dd($incubation_details);

        } else if (in_array('Incubatees', $userRoles)) {

            $allfilterDepartments = DB::table('departments')
                ->where('active_status', 'Active')
                ->get();

            // Step 1: Get all cofounders with matching email
            $cofounders = DB::table('incubation_cofounder_details')
                ->where('email', $logedin_users_email)
                ->get();

            // Step 2: Collect valid incubation_form data where status != Rejected
            $validIncubationForms = collect();
            foreach ($cofounders as $cofounder) {
                $form = DB::table('incubation_form')
                    ->where('id', $cofounder->startup_id)
                    ->where('status', '!=', 'Rejected')
                    ->first();

                if ($form) {
                    $validIncubationForms->push($form);
                }
            }


            // Step 3: Proceed only if we have a valid form
            if ($validIncubationForms->isNotEmpty()) {
                $selectedStartup = $validIncubationForms->first(); // only use the first one
                $startupId = $selectedStartup->id;


                // Step 4: Prepare all related data
                $incubation_details = DB::table('incubation_form')
                    ->join('incubation_process', 'incubation_form.id', '=', 'incubation_process.startup_id')
                    ->where('incubation_process.startup_id', $startupId)
                    ->select('*')
                    ->orderByDesc('incubation_form.id')
                    ->get();

                $incubation_process_details = DB::table('incubation_process')
                    ->where('startup_id', $startupId)
                    ->get();

                $applicationTimeline = $this->buildApplicationTimeline(
                    $selectedStartup,
                    $incubation_process_details->first() ?? (object) [],
                    !empty(getProgramsById($startupId))
                );

                $startup_founders = DB::table('incubation_form')
                    ->rightJoin('incubation_cofounder_details', 'incubation_form.id', '=', 'incubation_cofounder_details.startup_id')
                    ->where('incubation_cofounder_details.startup_id', $startupId)
                    ->select('*')
                    ->orderByDesc('incubation_form.id')
                    ->get();

                $company_details = DB::table('incubation_form')
                    ->where('id', $startupId)
                    ->select('incubation_form.*')
                    ->get();

                $incubation_period_details = DB::table('incubation_period')
                    ->where('startup_id', $startupId)
                    ->select('incubation_period.*')
                    ->get();

                $incubation_financials = DB::table('incubation_financials')
                    ->where('startup_id', $startupId)
                    ->get();

                $graduationCertificate = DB::table('startup_documents')
                    ->where('startup_id', $startupId)
                    ->value('graduation_certificate');
                $graduationCertificateExists = !empty($graduationCertificate)
                    && Storage::exists(
                        'public/uploads/incubationApplication/startup_documents/' . basename($graduationCertificate)
                    );

                // Step 5: Return view with original variable names so Blade doesn't break
                return view('incubation.incubateedashboard', compact(
                    'incubation_details',
                    'incubation_financials',
                    'incubation_process_details',
                    'startup_founders',
                    'department',
                    'userRoles',
                    'allDepartments',
                    'company_details',
                    'allfilterDepartments',
                    'incubation_period_details',
                    'graduationCertificateExists',
                    'applicationTimeline'
                ));
            }

            // Fallback if no valid forms found
            return view('incubation.incubateedashboard')->with('error', 'No data found');


            //}   

        } else {
          //  Log::info("Request Data----------------------------------------------------------------");

            $incubation_application = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', '=', 'incubation_process.startup_id')
                ->leftJoin('program', 'incubation_form.id', '=', 'program.startup_id')
                ->where('incubation_process.department', '=', $department)
                ->whereNull('program.startup_id') // Exclude records present in program
                ->select($applicationColumns)
                ->orderByDesc('incubation_form.id')
                ->get();
        }
        if (!in_array('Incubatees', $userRoles)) {

            $count = $incubation_application
                ->whereNotIn('application_status', [2, 3, 4])
                ->count();
        } else {
            $count = '';
        }
        if (!in_array('Incubatees', $userRoles)) {
            // Filter the results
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
                return  $item->assigned_vertical_head_action == 1 && $item->application_status == 0 && $item->feedback_override_status != 0;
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
                return $item->eec_status == 1 && $item->mou_upload_status == 1 &&  $item->status == 'New Application';
            });
            // dd( $incubation_details);
            // Convert the collections to arrays if needed
            $newApplication = $newApplication->values()->all();
            $pendingPortfolioManager = $pendingPortfolioManager->values()->all();
            $pendingforfeedbackbyVH = $pendingforfeedbackbyVH->values()->all();
            // $pendingPIC = $pendingPIC->values()->all();
            $pendingPIC = $pendingPIC->sortByDesc('apply_date');
            $pendingLegalTeam = $pendingLegalTeam->values()->all();
            $pendingLegalHead = $pendingLegalHead->values()->all();
            $approved = $approved->values()->all();
            $pendingForEEC = $pendingForEEC->values()->all();
            $pendingForMOM = $pendingForMOM->values()->all();
            $pendingForMOU = $pendingForMOU->values()->all();
            $pendingForFinalProcess = $pendingForFinalProcess->values()->all();
            // dd($incubation_details);
            $endTime = microtime(true);
            $executionTime = ($endTime - $startTime) * 1000;  // Calculate execution time in milliseconds
            $isAssignedVertical = []; // Initialize as an empty array
            $isVerticalAssignable = []; // Initialize as an empty array

            foreach ($incubation_application as $item) {
                // Logic to determine isAssignedVertical and isVerticalAssignable
                $isAssignedVertical[$item->id] = ($item->incubationManager_action == 1 && $item->unassigned_vertical_status == 1 && $item->feedback_status == 0 && $item->application_status == 0);
                $isVerticalAssignable[$item->id] = ($department == 'PORTFOLIO COMPLIANCE / GOVT BUSINESS DEVELOPMENT' || ($department == 'TOP' || $role_name == 'PIC') || $is_l1 == 1 || $isUser == 0);
                $incubationManager_action = $item->incubationManager_action;
                // dd($item->feedback1);

            }
            $programs = IncubationProgram::where('status', 1)->orderBy('name')->pluck('name');
            $startupIds = $incubation_application->pluck('startup_id')->filter()->unique()->values();
            $documentsByStartup = StartupDocument::query()
                ->whereIn('startup_id', $startupIds)
                ->select(['startup_id', 'pitch_deck'])
                ->get()
                ->groupBy('startup_id');

            // Keep rows without an uploaded pitch deck renderable without issuing
            // fallback queries from the Blade loop.
            $startupIds->each(function ($startupId) use ($documentsByStartup) {
                if (!$documentsByStartup->has($startupId)) {
                    $documentsByStartup->put($startupId, collect([(object) ['pitch_deck' => '']]));
                }
            });

            return view('incubation.applicationform', compact('pendingforfeedbackbyVH', 'count', 'pendingPIC', 'pendingPortfolioManager', 'newApplication', 'approved', 'pendingForMOM', 'pendingLegalTeam', 'pendingLegalHead', 'pendingForEEC', 'pendingForMOU', 'executionTime', 'department', 'allDepartments', 'allfilterDepartments', 'userRoles', 'isUser', 'is_l1', 'incubation_details', 'pendingForFinalProcess', 'programs', 'documentsByStartup'));
        } else {
            $incubation_application;
            $userRoles;
            $pendingforfeedbackbyVH = [];
            $pendingPIC = [];
            $pendingPortfolioManager = [];
            $newApplication = [];
            $approved = [];
            $pendingForMOM = [];
            $pendingLegalTeam = [];
            $pendingLegalHead = [];
            $pendingForEEC = [];
            $pendingForMOU = [];
            $executionTime = null;
            $department = null;
            $allDepartments = [];
            $isUser = null;
            $is_l1 = null;
            $pendingForFinalProcess = [];

            $incubation_application; // Assuming this variable is already defined
            // dd($incubation_details);

            return view('incubation.applicationform', compact(
                'pendingforfeedbackbyVH',
                'pendingPIC',
                'pendingPortfolioManager',
                'newApplication',
                'approved',
                'pendingForMOM',
                'pendingLegalTeam',
                'pendingLegalHead',
                'pendingForEEC',
                'pendingForMOU',
                'executionTime',
                'department',
                'allDepartments',
                'userRoles',
                'isUser',
                'is_l1',
                'incubation_details',
                'pendingForFinalProcess',
            ));
        }
    }

    // ajax for override feedback data ---------------------Start-------------
    public function fetchOverrideFeedback($applicationId, Request $request)
    {

        // Fetch data from incubation_process
        $incubationProcessData = DB::table('incubation_process')
            ->where('startup_id', $applicationId)
            ->first();

        if (!$incubationProcessData) {
            return response()->json([
                'error' => 'Incubation process data not found'
            ], 404);
        }

        $feedback = DB::table('incubation_application_feedback')
            ->where('startup_id', $applicationId)
            ->orderBy('created_at', 'desc')
            ->first();


        if (!$feedback) {
            return response()->json([
                'error' => 'Feedback data not found'
            ], 404);
        }

        // Get Portfolio Manager Name
        $user_name = getNameByUserID($feedback->user_id);

        // Attach the name to the response
        $feedback->portfolio_manager_name = $user_name;

        return response()->json($feedback);
    }

    // ajax for override feedback data ---------------------End-------------

    /*********************************************************Assign Vertical*****************************************************/

    public function assignVertical(Request $request)
    {
             Log::info("Request Data================>".$request );

        try {
            $incubationDetails = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', '=', 'incubation_process.startup_id')
                ->where('incubation_process.id', $request->application_id)
                ->select('startup_name', 'iitk_alumni', 'startup_id')
                ->orderByDesc('incubation_form.id')
                ->get();
            $associated_program = getProgramsById($incubationDetails[0]->startup_id);

            // Log the query result

            $departmentName = $request->vertical_name;
            $company = $incubationDetails[0]->startup_name;
            $iitk_alumni = $incubationDetails[0]->iitk_alumni;
            $departmentName = $request->vertical_name;
           //  Log::info("Request Data----------------------------------------------------------------".$departmentName );

            if (!Gate::forUser($request->user())->allows('vertical-head-by-department', $departmentName) && $departmentName != 'PLATFORM-BASED COMPANY') {
                session()->flash('warning_message', 'No vertical head found for the specified department');
                return redirect()->back();
            } else if ($departmentName == '') {
                session()->flash('warning_message', 'Select department');
                return redirect()->back();
            } else if (Gate::forUser($request->user())->allows('vertical-head-by-department', $departmentName)  && $departmentName != 'PLATFORM-BASED COMPANY') {
                $verticalHeadEmail = session('vertical_head_email');
                $verticalHeadName = session('vertical_head_name');
                $verticalHeadUserId = session('vertical_head_user_id');
            } else if ($departmentName == 'PLATFORM-BASED COMPANY') {
                $verticalHeadData = getVerticalHeadNameByDept('PORTFOLIO COMPLIANCE / GOVT BUSINESS DEVELOPMENT');

                if ($verticalHeadData && is_array($verticalHeadData)) {

                    $verticalHeadName = $verticalHeadData['vertical_head_name'];
                    $verticalHeadEmail = $verticalHeadData['vertical_head_email'];
                    $verticalHeadUserId = $verticalHeadData['vertical_head_user_id'];
                }
            }

            if (Gate::allows('fetch-pic-details')) {
                $picId = session('pic_id');
                $picEmail = session('pic_email');
                $picName = session('pic_name');
                $picUserId = session('pic_user_id');
            }



            DB::beginTransaction();
            /*   if (isset($associated_program)){
                Log::info('inside programmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmm ');

                $update = [
                    'incubationManager_id' => Auth::user()->user_id,
                    'incubationManager_action' => 1,
                    'department' => $departmentName,
                    'assigned_vertical_head_id' => $verticalHeadUserId,
                    'assigned_vertical_head_action' => 1,
                    'switched_vertical_head_action' => 1,
                    'feedback_status' => 1,
                    'feedback_override_status' => 1,
                    'l3_action' => 1,
                    'equity_revenue_sharing_action' => 2,
                    'application_status' => 1
                ];

            } */
            if ($iitk_alumni == 'FEP' || isset($associated_program)) {
                Log::info('inside iitk_alumni FEP ');
                $update = [
                    'incubationManager_id' => Auth::user()->user_id,
                    'incubationManager_action' => 1,
                    'department' => $departmentName,
                    'assigned_vertical_head_id' => $verticalHeadUserId,
                    'assigned_vertical_head_action' => 1,
                    'switched_vertical_head_action' => 1,
                    'feedback_status' => 1,
                    'feedback_override_status' => 1,
                    'l3_action' => 1,
                    'equity_revenue_sharing_action' => 2,
                    'equity_revenue_sharing' => ',',
                    'application_status' => 1
                ];
            } else {
                Log::info('inside iitk_alumni ');
                $update = [
                    'incubationManager_id' => Auth::user()->user_id,
                    'incubationManager_action' => 1,
                    'department' => $departmentName,
                    'assigned_vertical_head_id' => $verticalHeadUserId,
                ];
            }

            DB::table('incubation_process')->where('id', $request->application_id)->update($update);
            $update_domain = [
                'domain' => $departmentName,
            ];

            DB::table('incubation_form')->where('incubation_ref_no', $request->ref_no)->update($update_domain);

            DB::commit();

            $this->logIncubationManagerSuccess('assign_vertical', (int) $incubationDetails[0]->startup_id);

            $mail_data = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $verticalHeadUserId,
                'for_id' =>  $incubationDetails[0]->startup_id,
                'name_to' => $verticalHeadName,
                'email_to' => $verticalHeadEmail,
                /*                 'email_cc1' => $picEmail,
 */
                'email_subject' => 'DONOTREPLY - Vertical has been assigned for Incubation Application - ' . $request->ref_no,
                'email_body' => "Dear $verticalHeadName,<br><br> Incubation Application Reference No - $request->ref_no for $company has been assigned to you. Please do needful action by clicking the following link: https://incubate.siicincubator.com/ <br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];

            DB::table('mail_data')->insert($mail_data);

            $token = Str::random(60);

            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request, $company) {
                $toAddress = (string) $mail_data['email_to'];

                $message->to($toAddress);
                $message->bcc('it-dev@iitkfirst.com');
                $message->subject($mail_data['email_subject']);

                $textPart = new TextPart("
Dear {$mail_data['name_to']},

We hope this message finds you well.

We are excited to inform you that an Incubation Application Reference No. {$request->ref_no} for {$company} has been assigned to you.
Your immediate attention is kindly requested.

Please take the necessary action by accessing the following link: https://incubate.siicincubator.com/

Warm Regards,
Team SIIC
            ");

                $message->setBody($textPart);
                // $message->cc($mail_data['email_cc1']);
            });

            session()->forget(['vertical_head_email', 'vertical_head_name', 'vertical_head_user_id']);

            DB::commit();

            session()->flash('success_message', 'Assigned Vertical successfully:');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back();
        }
    }



    /******************************************************** switch Vertical *********************************************/

    public function switchVertical(Request $request)
    {
     //   Log::info("Request Data: ", $request->all());

        try {
            $incubationDetails = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')
                ->where('incubation_process.startup_id', $request->application_id)
                ->select('*')
                ->orderByDesc('incubation_form.id')
                ->get();
Log::info('Incubation Details:', $incubationDetails->toArray());
 if ($incubationDetails->isEmpty()) {

            Log::info("No Incubation Details Found for ID: " . $request->application_id);

            // Extract year from ref_no → format: SIIC/STRAPP/2022/00001
            preg_match('/STRAPP\/(\d{4})/', $request->ref_no, $match);

            $year = isset($match[1]) ? intval($match[1]) : null;

            if ($year && $year <= 2023) {

                Log::info("REF NO belongs to year <= 2023. Updating only domain.");

                $updated = DB::table('incubation_form')
                    ->where('incubation_ref_no', $request->ref_no)
                    ->update([
                        'domain' => $request->vertical_name1
                    ]);

                if ($updated > 0) {
                    $this->logIncubationManagerSuccess('switch_vertical', (int) $request->application_id);
                }

                session()->flash('success_message', 'Vertical switched successfully.');
                return redirect()->back();
            }

            // If not <= 2023
            session()->flash('warning_message', 'No records found for this application.');
            return redirect()->back();
        }
            $company = $incubationDetails[0]->startup_name;
            $departmentName = $request->vertical_name1;
          //   Log::info("Request Data-===============================".$departmentName );

               if (!Gate::forUser($request->user())->allows('vertical-head-by-department', $departmentName) && $departmentName != 'PLATFORM-BASED COMPANY') {
                session()->flash('warning_message', 'No vertical head found for the specified department');
                return redirect()->back();
            } else if ($departmentName == '') {
                session()->flash('warning_message', 'Select department');
                return redirect()->back();
            } else if (Gate::forUser($request->user())->allows('vertical-head-by-department', $departmentName)  && $departmentName != 'PLATFORM-BASED COMPANY') {
                $verticalHeadEmail = session('vertical_head_email');
                $verticalHeadName = session('vertical_head_name');
                $verticalHeadUserId = session('vertical_head_user_id');
            } else if ($departmentName == 'PLATFORM-BASED COMPANY') {
                $verticalHeadData = getVerticalHeadNameByDept('PORTFOLIO COMPLIANCE / GOVT BUSINESS DEVELOPMENT');

                if ($verticalHeadData && is_array($verticalHeadData)) {

                    $verticalHeadName = $verticalHeadData['vertical_head_name'];
                    $verticalHeadEmail = $verticalHeadData['vertical_head_email'];
                    $verticalHeadUserId = $verticalHeadData['vertical_head_user_id'];
                }
            }

            if (Gate::allows('fetch-pic-details')) {
                // Retrieve the PIC details from the session
                $picId = Session::get('pic_id');
                $picEmail = Session::get('pic_email');
                $picName = Session::get('pic_name');
                $picUserId = Session::get('pic_user_id');
            }
            $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();

            // Store the Incubation Manager user data in session if found
            if ($incubationManager) {

                $incubationManagerMail = $incubationManager->email;
            }
            DB::beginTransaction();

            // Update incubation_process table using the helper method
            $this->updateIncubation_assignVertical(
                $request->application_id,
                $request->vertical_name1,
                $verticalHeadUserId,
                $request->reason
            );

            $update_domain = [
                'domain' => $request->vertical_name1,
            ];

            DB::table('incubation_form')->where('incubation_ref_no', $request->ref_no)->update($update_domain);

            // Prepare mail data
            $mail_data = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $verticalHeadUserId,
                'for_id' => $incubationDetails[0]->startup_id,
                'name_to' => $verticalHeadName,
                'email_to' => $verticalHeadEmail,
                'email_cc1' => $incubationManagerMail, // Adjust as needed
                'email_cc2' => $picEmail,
                'email_subject' => 'DONOTREPLY - New Vertical has been updated for Incubation Application -' . $request->ref_no,
                'email_body' => "Dear $verticalHeadName,<br><br> Incubation Application Reference No - $request->ref_no for $company has been assigned to you. Please do needful action by clicking the following link: https://incubate.siicincubator.com/ <br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];

            // Insert mail data into mail_data table
            $mailId = DB::table('mail_data')->insertGetId($mail_data);

            // Generate token for email
            $token = Str::random(60);

            // Send email
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request, $company) {
                $message->to($mail_data['email_to']);
                //$message->bcc('it-dev@iitkfirst.com');
                $message->bcc('it-dev@iitkfirst.com');
                $message->subject($mail_data['email_subject']);

                // Create a plain text part for the email body
                $textPart = new TextPart("
Dear {$mail_data['name_to']},
                    
Greetings!

We're thrilled to inform you that an Incubation Application Reference No. {$request->ref_no} for {$company} has been allocated to you. 
Your prompt action is needed. Kindly proceed by clicking the following link: https://incubate.siicincubator.com/ 

If you encounter any issues or require assistance, please do not hesitate to contact us. Your collaboration is highly appreciated.

Best Regards,
Team SIIC
                ");

                $message->setBody($textPart);
                $message->cc($mail_data['email_cc1'], $mail_data['email_cc2']);
            });

            DB::commit();

            $this->logIncubationManagerSuccess('switch_vertical', (int) $request->application_id);

            // Flash success message and redirect back
            session()->flash('success_message', 'Switched Vertical successfully.');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Switch Vertical Exception: " . $e->getMessage());
            return redirect()->back();
        }
    }

    private function updateIncubation_assignVertical($id, $verticalName, $assignedVerticalHeadId, $reason)
    {
        $processData = DB::table('incubation_process')
            ->where('startup_id', $id)
            ->select('department', 'switched_vertical_head_id', 'reason_for_switch')
            ->first();

        $existingDepartment = $processData->department;
        $switchedVerticalHeadId = $processData->switched_vertical_head_id;
        $reasonForSwitch = $processData->reason_for_switch;

        // Append the new value to the existing department (assuming ',' is your separator)
        $updatedDepartment = $existingDepartment ? $existingDepartment . ',' . $verticalName : $verticalName;
        $updatedVerticalHeadId = $switchedVerticalHeadId ? $switchedVerticalHeadId . ',' . $assignedVerticalHeadId : $assignedVerticalHeadId;
        $updatedReasonForSwitch = $reasonForSwitch ? $reasonForSwitch . ',#,' . $reason : $reason;
      //       Log::info("Request Data================++++++++++++++++".$updatedDepartment);

        // dd($assignedVerticalHeadId);
        // Update the incubation_process record
        DB::table('incubation_process')
            ->where('startup_id', $id)
            ->update([
                'department' => $updatedDepartment,
                'reason_for_switch' => $updatedReasonForSwitch,
                'switched_vertical_head_id' => $assignedVerticalHeadId,
                'vertical_switch_status' => "1",
                'unassigned_vertical_status' => "1",
            ]);
    }

    ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    public function buildApplicationTimeline($application, $process, bool $isProgramApplication): array
    {
        $resolveApprover = static function ($identifier): ?string {
            if (empty($identifier) || $identifier === '0') {
                return null;
            }

            $user = User::query()
                ->where('user_id', $identifier)
                ->orWhere('email', $identifier)
                ->when(is_numeric($identifier), fn ($query) => $query->orWhere('id', $identifier))
                ->first();

            return $user?->name;
        };

        $isComplete = static fn ($value): bool => in_array((string) $value, ['1', '2'], true);
        try {
            $submitterName = DB::table('incubation_cofounder_details')
                ->where('startup_id', $application->id)
                ->whereNotNull('name')
                ->where('name', '!=', '')
                ->orderBy('id')
                ->value('name');
        } catch (\Throwable $exception) {
            $submitterName = null;
        }

        $submitterName = $submitterName
            ?: $resolveApprover($application->email_id ?? null)
            ?: ($application->startup_name ?? 'Applicant');
        try {
            $mailHistory = DB::table('mail_data')
                ->where('for_id', $application->id)
                ->orWhere('email_subject', 'like', '%' . $application->incubation_ref_no . '%')
                ->get();
        } catch (\Throwable $exception) {
            $mailHistory = collect();
        }

        $findStepMail = static function (array $patterns) use ($mailHistory) {
            return $mailHistory
                ->filter(function ($mail) use ($patterns) {
                    $subject = strtolower((string) ($mail->email_subject ?? ''));
                    foreach ($patterns as $pattern) {
                        if (str_contains($subject, strtolower($pattern))) {
                            return true;
                        }
                    }
                    return false;
                })
                ->sortByDesc(fn ($mail) => $mail->created_date ?? $mail->updated_date ?? '')
                ->first();
        };
        $verticalApprover = $resolveApprover(
            !empty($process->switched_vertical_head_id)
                ? $process->switched_vertical_head_id
                : ($process->assigned_vertical_head_id ?? null)
        );

        if ($isProgramApplication) {
            $steps = [
                [
                    'label' => 'Incubation Manager',
                    'description' => 'Application reviewed and business vertical assigned.',
                    'complete' => $isComplete($process->incubationManager_action ?? 0),
                    'approver' => $resolveApprover($process->incubationManager_id ?? null),
                    'mail_patterns' => ['terms & conditions', 'you are selected', 'vertical has been assigned'],
                ],
                [
                    'label' => 'Legal Team & Agreement',
                    'description' => 'Legal documents reviewed and agreement completed.',
                    'complete' => $isComplete($process->mou_upload_status ?? 0),
                    'approver' => null,
                    'mail_patterns' => ['agreement uploaded', 'documents verified'],
                ],
                [
                    'label' => 'Onboarding',
                    'description' => 'Final approval and startup onboarding completed.',
                    'complete' => $isComplete($process->incubation_certificate_action ?? 0),
                    'approver' => $resolveApprover($process->final_l3_id ?? null),
                    'mail_patterns' => ['welcome to siic', 'application approved'],
                ],
            ];
        } else {
            $steps = [
                [
                    'label' => 'Application Submitted',
                    'description' => 'Application submitted to SIIC.',
                    'complete' => true,
                    'approver' => $submitterName,
                    'actor_label' => 'Submitted by',
                    'date' => $application->apply_date ?? $application->date_created ?? null,
                    'mail_patterns' => ['confirmation'],
                ],
                [
                    'label' => 'Vertical Assignment',
                    'description' => 'Incubation Manager assigned the application to the relevant vertical.',
                    'complete' => $isComplete($process->incubationManager_action ?? 0),
                    'approver' => $resolveApprover($process->incubationManager_id ?? null),
                    'mail_patterns' => ['vertical has been assigned', 'new vertical has been updated'],
                ],
                [
                    'label' => 'Portfolio Manager Review',
                    'description' => 'Initial portfolio review completed.',
                    'complete' => $isComplete($process->portfolioManager_action ?? 0),
                    'approver' => $resolveApprover($process->portfolioManager_id ?? null),
                    'mail_patterns' => ['portfolio manager review', 'portfolio review'],
                ],
                [
                    'label' => 'Vertical Head Review',
                    'description' => 'Domain evaluation and feedback completed.',
                    'complete' => $isComplete($process->assigned_vertical_head_action ?? 0)
                        || $isComplete($process->switched_vertical_head_action ?? 0),
                    'approver' => $verticalApprover,
                    'mail_patterns' => ['review feedback has been submitted'],
                ],
                [
                    'label' => 'IEC',
                    'description' => 'IEC scheduled for the assigned date.',
                    'complete' => !empty($process->iec_date),
                    'approver' => 'Incubation Manager',
                    'actor_label' => 'Scheduled by',
                    'date' => $process->iec_date ?? null,
                    'mail_patterns' => [],
                ],
                [
                    'label' => 'Incubation Manager Approval',
                    'description' => 'Incubation recommendation approved.',
                    'complete' => $isComplete($process->l3_action ?? 0),
                    'approver' => $resolveApprover($process->l3_id ?? null),
                    'mail_patterns' => ['incubation application accepted', 'equity and revenue sharing'],
                ],
                [
                    'label' => 'Applicant T&C Acceptance',
                    'description' => 'Applicant accepted the proposed equity and revenue sharing terms.',
                    'complete' => (string) ($process->equity_revenue_sharing_action ?? 0) === '2',
                    'approver' => $submitterName,
                    'actor_label' => 'Accepted by',
                    'mail_patterns' => ['equity and revenue sharing'],
                ],
                [
                    'label' => 'Applicant Document Upload',
                    'description' => 'Applicant uploaded the required startup and legal documents.',
                    'complete' => (string) ($process->upload_document_status ?? 0) === '1',
                    'approver' => $submitterName,
                    'actor_label' => 'Uploaded by',
                    'mail_patterns' => ['documents uploaded by applicants', 'documents uploaded by applicant'],
                ],
                [
                    'label' => 'Legal Verification',
                    'description' => 'Legal requirements and requested documents reviewed.',
                    'complete' => (string) ($process->document_satisfaction_status ?? 0) === '1',
                    'approver' => null,
                    'mail_patterns' => ['documents have been verified', 'documents verified'],
                ],
                [
                    'label' => 'EEC',
                    'description' => 'EEC review and recommendation completed.',
                    'complete' => $isComplete($process->eec_status ?? 0),
                    'approver' => null,
                    'mail_patterns' => ['moved for eec', 'eec meeting', 'eec review'],
                ],
                [
                    'label' => 'MoM',
                    'description' => 'Minutes of Meeting uploaded.',
                    'complete' => $isComplete($process->mom_upload_status ?? 0),
                    'approver' => null,
                    'mail_patterns' => ['mom uploaded'],
                ],
                [
                    'label' => 'Agreement',
                    'description' => 'Incubation agreement uploaded and completed.',
                    'complete' => $isComplete($process->mou_upload_status ?? 0),
                    'approver' => null,
                    'mail_patterns' => ['agreement uploaded'],
                ],
                [
                    'label' => 'Final Approval',
                    'description' => 'Final incubation approval completed.',
                    'complete' => (string) ($process->l3_final_action ?? 0) === '1',
                    'approver' => $resolveApprover($process->final_l3_id ?? null),
                    'mail_patterns' => ['application approved'],
                ],
                [
                    'label' => 'Startup Onboarding',
                    'description' => 'Startup marked as incubated and onboarding completed.',
                    'complete' => strcasecmp((string) ($application->status ?? ''), 'Incubated') === 0
                        || $isComplete($process->incubation_certificate_action ?? 0),
                    'approver' => $resolveApprover($process->final_l3_id ?? null),
                    'mail_patterns' => ['application approved', 'welcome to siic'],
                ],
            ];
        }

        foreach ($steps as &$step) {
            $step['actor_label'] = $step['actor_label'] ?? 'Approved by';
            $mail = $findStepMail($step['mail_patterns'] ?? []);
            if ($mail) {
                $step['date'] = $mail->created_date ?? $mail->updated_date ?? ($step['date'] ?? null);
                $step['approver'] = $step['approver'] ?: $resolveApprover($mail->sender_id ?? null);
            }
            unset($step['mail_patterns']);
        }
        unset($step);

        $currentIndex = collect($steps)->search(fn ($step) => !$step['complete']);
        $allComplete = $currentIndex === false;
        $currentIndex = $allComplete ? count($steps) - 1 : $currentIndex;
        $applicationStartedAt = $application->apply_date ?? $application->date_created ?? null;
        $previousDatedStep = $currentIndex > 0
            ? collect(array_slice($steps, 0, $currentIndex))->reverse()->first(fn ($step) => !empty($step['date']))
            : null;
        $previousStepDate = $previousDatedStep['date'] ?? $applicationStartedAt;
        $currentSince = $previousStepDate
            ?? $steps[$currentIndex]['date']
            ?? $process->updated_at
            ?? $applicationStartedAt
            ?? null;
        $currentSinceCarbon = null;

        if ($currentSince) {
            try {
                $currentSinceCarbon = Carbon::parse($currentSince);
            } catch (\Throwable $exception) {
                $currentSinceCarbon = null;
            }
        }

        $parseTimelineDate = static function ($value): ?Carbon {
            if (empty($value)) {
                return null;
            }
            try {
                return Carbon::parse($value)->startOfDay();
            } catch (\Throwable $exception) {
                return null;
            }
        };
        $stepEnteredAt = $parseTimelineDate($applicationStartedAt);

        foreach ($steps as $index => &$step) {
            $step['complete'] = $allComplete || $index < $currentIndex;
            $step['number'] = $index + 1;
            $step['state'] = $step['complete'] ? 'complete' : ($index === $currentIndex ? 'current' : 'pending');
            $step['date'] = $step['date'] ?? null;
            $completedAt = $parseTimelineDate($step['date']);
            $step['entered_at'] = $stepEnteredAt?->toDateString();
            $step['duration_days'] = null;

            if ($step['state'] === 'complete' && $stepEnteredAt && $completedAt && !$completedAt->lessThan($stepEnteredAt)) {
                $step['duration_days'] = $stepEnteredAt->diffInDays($completedAt);
            } elseif ($step['state'] === 'current') {
                $durationStartedAt = $stepEnteredAt ?? $currentSinceCarbon?->copy()->startOfDay();
                if ($durationStartedAt && !$durationStartedAt->isFuture()) {
                    $step['entered_at'] = $durationStartedAt->toDateString();
                    $step['duration_days'] = $durationStartedAt->diffInDays(now()->startOfDay());
                }
            }

            if ($step['state'] === 'current') {
                $step['date'] = $currentSinceCarbon?->toDateString();
            }

            if ($step['complete'] && $completedAt) {
                $stepEnteredAt = $completedAt;
            }
        }
        unset($step);

        return [
            'type' => $isProgramApplication ? 'Program Application' : 'Direct Application',
            'program' => $isProgramApplication ? getProgramsById($application->id) : null,
            'steps' => $steps,
            'current_step' => $steps[$currentIndex]['label'],
            'completed' => collect($steps)->where('complete', true)->count(),
            'remaining' => collect($steps)->where('complete', false)->count(),
            'total' => count($steps),
            'days_in_current_step' => $currentSinceCarbon ? $currentSinceCarbon->startOfDay()->diffInDays(now()->startOfDay()) : null,
            'all_complete' => $allComplete,
        ];
    }

    public function searchApplicationTimeline(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:150',
            'application_id' => 'nullable|integer|min:1',
        ]);

        if ($request->filled('application_id')) {
            $application = DB::table('incubation_form')->where('id', $request->integer('application_id'))->first();

            if (!$application) {
                return response()->json(['message' => 'Application not found.'], 404);
            }

            $process = DB::table('incubation_process')->where('startup_id', $application->id)->first() ?? (object) [];
            $programName = getProgramsById($application->id);

            return response()->json([
                'application' => [
                    'id' => $application->id,
                    'reference' => $application->incubation_ref_no,
                    'name' => $application->startup_name,
                    'type' => $programName ? 'Program Application' : 'Direct Application',
                ],
                'timeline' => $this->buildApplicationTimeline($application, $process, !empty($programName)),
            ]);
        }

        $search = trim((string) $request->input('q', ''));
        if (mb_strlen($search) < 2) {
            return response()->json(['results' => []]);
        }

        $applications = DB::table('incubation_form')
            ->select('id', 'incubation_ref_no', 'startup_name')
            ->where(function ($query) use ($search) {
                $query->where('incubation_ref_no', 'like', '%' . $search . '%')
                    ->orWhere('startup_name', 'like', '%' . $search . '%');

                if (ctype_digit($search)) {
                    $query->orWhere('id', (int) $search);
                }
            })
            ->orderByDesc('id')
            ->limit(10)
            ->get()
            ->map(function ($application) {
                $isProgram = !empty(getProgramsById($application->id));
                return [
                    'id' => $application->id,
                    'reference' => $application->incubation_ref_no,
                    'name' => $application->startup_name,
                    'type' => $isProgram ? 'Program Application' : 'Direct Application',
                    'steps' => $isProgram ? 3 : 14,
                ];
            });

        return response()->json(['results' => $applications]);
    }

    public function assignIecDate(Request $request)
    {
        $validated = $request->validate([
            'application_ids' => 'required|array|min:1|max:200',
            'application_ids.*' => 'required|integer|min:1|distinct',
            'iec_date' => 'required|date_format:Y-m-d',
        ]);

        $user = $request->user();
        if (!$user || !$user->roles()->where('name', 'Incubation Manager')->exists()) {
            return response()->json(['message' => 'Only an Incubation Manager can assign an IEC date.'], 403);
        }

        if (!Schema::hasColumn('incubation_process', 'iec_date')) {
            return response()->json(['message' => 'IEC date database field is missing. Please add the iec_date column first.'], 503);
        }

        $applicationIds = collect($validated['application_ids'])->map(fn ($id) => (int) $id)->unique()->values();
        $updated = DB::table('incubation_process')
            ->whereIn('startup_id', $applicationIds)
            ->update([
                'iec_date' => $validated['iec_date'],
                'updated_at' => now(),
            ]);

        return response()->json([
            'message' => $updated . ' application(s) assigned to the IEC date successfully.',
            'updated' => $updated,
            'iec_date' => $validated['iec_date'],
        ]);
    }

    public function viewApplicationDetails($incubation_ref_no)
    {

        $logedin_users_email = Auth::user()->email;

        $user = Auth::user();
        $is_incubatee = 0;
        $userRoles = $user->roles()->pluck('name')->toArray();
        $user_id = Auth::user()->user_id;
        $department = Auth::user()->department;
        $incubation_application = DB::table('incubation_form')->where('id', $incubation_ref_no)->first();
        $incubationManager = User::whereHas('roles', function ($query) {
            $query->where('name', 'Incubation Manager');
        })->first();
        $incubationcofounder = DB::table('incubation_cofounder_details')
            ->where('email', $logedin_users_email)
            ->first();

        $department = Auth::user()->department;

        $incubation_application = DB::table('incubation_form')->where('id', $incubation_ref_no)->first();
        $incubationManager = User::whereHas('roles', function ($query) {
            $query->where('name', 'Incubation Manager');
        })->first();

        // Prepare file paths
        $basePath = storage_path('app/public/uploads/incubationApplication/startup_documents/');
        $legalPath = storage_path('app/public/uploads/incubationApplication/legal_documents/');
        $incubation_Path = storage_path('app/public/uploads/incubationApplication/incubation_documents/');
        //Log::info('File Path: -------------------------------------------------');

        $documents = [
            'Declaration of Non-Disqualification' => 'annexure_1.pdf',
            'Annexure 2 Draft Board Resolution' => 'annexure_2.pdf',
            'DPIIT Certificate' => 'INFORMATION.pdf',
            'Project Details' => 'eec_info.pdf',
            'Draft Incubation Agreement' => 'draft_agreement.docx',
            'Article Of Association' => 'AOA.pdf',
            'Memorandum Of Association' => 'MOA.pdf',
            'Certificate of Incorporation' => 'COI.pdf',
            'MGT-7 field form under ROC' => 'mgt_fields.pdf',
            'KYC of Directors' => 'KYC.pdf',
            'INC-20A filed form along with challan' => 'INC_20.pdf',
            'Declaration Paid-up' => 'declr_paidup.pdf',
            'MoM' => 'MOM.pdf',
            'MoU' => 'MOU.pdf'
        ];

        $fileStatuses = [];
        foreach ($documents as $label => $fileName) {
            // Determine the correct path based on document type
            if ($label === 'DPIIT Certificate') {
                $path = $incubation_Path;
            } elseif ($label === 'MoM' || $label === 'MoU') {
                $path = $legalPath;
            } else {
                $path = $basePath;
            }

            $filePath = $path . str_replace('/', '_', $incubation_application->incubation_ref_no) . "_{$fileName}";
            //Log::info('File Path: -------------------------------------------------' . $filePath);

            $fileStatuses[$label] = file_exists($filePath);
        }



        try {

            //Previous code details page
            /*   $incubation_financials   = DB::table('incubation_financials')->where('startup_id', $incubation_application->id)->get();
            $cofounder_details   = DB::table('incubation_cofounder_details')->where('startup_id', $incubation_application->id)->get();
            $incubation_details = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')
                ->join('incubation_cofounder_details', 'incubation_form.id', 'incubation_cofounder_details.startup_id')
                ->join('incubation_financials', 'incubation_form.id', 'incubation_financials.startup_id')
                ->select('incubation_form.*', 'incubation_cofounder_details.*', 'incubation_financials.*')->where('incubation_process.startup_id', $incubation_application->id)->get();
            $application_details = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')->where('incubation_process.startup_id', $incubation_application->id)->get();  */


            ////////////////////////////MAnshi incubatee dashboard//////////////////////////
            $incubation_details = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')
                ->where('incubation_process.startup_id', '=', $incubation_application->id)
                ->select('*')
                ->orderByDesc('incubation_form.id')
                ->get();
            //Log::error("Switch Vertical Exception--------------------------------------------: " . $incubation_details);


            $incubation_process_details = DB::table('incubation_process')
                ->where('startup_id', $incubation_application->id)
                ->get();
            $timelineProcess = $incubation_process_details->first();
            $applicationTimeline = $this->buildApplicationTimeline(
                $incubation_application,
                $timelineProcess ?? (object) [],
                !empty(getProgramsById($incubation_application->id))
            );
            $equityrevenue = DB::table('incubation_process')
                ->where('startup_id', $incubation_application->id)
                ->select('equity_revenue_sharing')
                ->first(); // Retrieve a single record

            $equityPercent = null;
            $revenuePercent = null;

            if ($equityrevenue && $equityrevenue->equity_revenue_sharing) {

                // Split the value into parts
                $parts = explode(',', $equityrevenue->equity_revenue_sharing);
                //  Log::info('Extracted counter from file name:====================================', ['counter' => $equityrevenue->equity_revenue_sharing]);

                if (count($parts) === 2) {
                    // Extract and trim values
                    $equityPercent = trim($parts[0]);
                    $revenuePercent = trim($parts[1]);
                }
                Log::info('Extracted counter from file name:', ['counter' => $equityPercent, 'counter1' => $revenuePercent]);
            }

            $startup_founders = DB::table('incubation_form')
                ->rightJoin('incubation_cofounder_details', 'incubation_form.id', '=', 'incubation_cofounder_details.startup_id')
                ->where('incubation_cofounder_details.startup_id', '=', $incubation_application->id)
                ->select('*')
                ->orderByDesc('incubation_form.id')
                ->get();
            $company_details = DB::table('incubation_form')
                ->where('incubation_form.id', '=', $incubation_application->id)
                ->select('incubation_form.*')
                ->get();

            $incubation_period_details = DB::table('incubation_period')
                ->where('incubation_period.startup_id', '=', $incubation_application->id)
                ->select('incubation_period.*')
                ->get();
            $incubation_financials   = DB::table('incubation_financials')->where('startup_id', $incubation_application->id)->get();
            $application_details = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')->where('incubation_process.startup_id', $incubation_application->id)->get();
            $graduationCertificate = DB::table('startup_documents')
                ->where('startup_id', $incubation_application->id)
                ->value('graduation_certificate');

            $graduationCertificateExists = !empty($graduationCertificate)
                && Storage::exists(
                    'public/uploads/incubationApplication/startup_documents/' . basename($graduationCertificate)
                );

            return view('incubation.incubateedashboard', compact('incubation_details', 'incubation_financials', 'equityPercent', 'revenuePercent', 'incubation_process_details', 'incubationcofounder', 'startup_founders', 'department', 'userRoles', 'application_details', 'company_details', 'incubation_period_details', 'graduationCertificateExists', 'applicationTimeline'));
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back();
        }
    }
    public function incubation_docReview($incubation_ref_no)
    {
        $logedin_users_email = Auth::user()->email;

        $user = Auth::user();
        $is_incubatee = 0;
        $userRoles = $user->roles()->pluck('name')->toArray();
        $user_id = Auth::user()->user_id;
        $department = Auth::user()->department;
        $incubation_application = DB::table('incubation_form')->where('id', $incubation_ref_no)->first();
        $incubationManager = User::whereHas('roles', function ($query) {
            $query->where('name', 'Incubation Manager');
        })->first();
        $incubationcofounder = DB::table('incubation_cofounder_details')
            ->where('email', $logedin_users_email)
            ->first();
        $department = Auth::user()->department;

        $incubation_application = DB::table('incubation_form')->where('id', $incubation_ref_no)->first();
        $incubationManager = User::whereHas('roles', function ($query) {
            $query->where('name', 'Incubation Manager');
        })->first();

        // Prepare file paths
        $basePath = storage_path('app/public/uploads/incubationApplication/startup_documents/');
        $legalPath = storage_path('app/public/uploads/incubationApplication/legal_documents/');
        $incubation_Path = storage_path('app/public/uploads/incubationApplication/incubation_documents/');

        $documents = [
            'Declaration of Non-Disqualification' => 'annexure_1.pdf',
            'Annexure 2 Draft Board Resolution' => 'annexure_2.pdf',
            'DPIIT Certificate' => 'INFORMATION.pdf',
            'Draft Incubation Agreement' => 'draft_agreement.docx',
            'Project Details' => 'eec_info.pdf',
            'Article Of Association' => 'AOA.pdf',
            'Memorandum Of Association' => 'MOA.pdf',
            'Certificate of Incorporation' => 'COI.pdf',
            'MGT-7 field form under ROC' => 'mgt_fields.pdf',
            'AOC-4' => 'AOC_4.pdf',
            'KYC of Directors' => 'KYC.pdf',
            'INC-20A filed form along with challan' => 'INC_20.pdf',
            'Declaration Paid-up' => ['declr_paidup.docx', 'declr_paidup.pdf'], // Check both formats
            'MoM' => 'MOM.pdf',
            'MoU' => 'MOU.pdf'
        ];

        $fileStatuses = [];

        foreach ($documents as $label => $fileName) {
            // Determine the correct path based on document type
            if ($label === 'DPIIT Certificate') {
                $path = $incubation_Path;
            } elseif ($label === 'MoM' || $label === 'MoU') {
                $path = $legalPath;
            } else {
                $path = $basePath;
            }

            // Handle multiple possible formats
            if (is_array($fileName)) {
                $filePath1 = $path . str_replace('/', '_', $incubation_application->incubation_ref_no) . "_{$fileName[0]}";
                $filePath2 = $path . str_replace('/', '_', $incubation_application->incubation_ref_no) . "_{$fileName[1]}";
                $fileStatuses[$label] = file_exists($filePath1) || file_exists($filePath2);
            } else {
                $filePath = $path . str_replace('/', '_', $incubation_application->incubation_ref_no) . "_{$fileName}";
                \Log::info("File Path Checked for '{$label}': " . $filePath); // Optional debug log
                $fileStatuses[$label] = file_exists($filePath);
                \Log::info("File Path Checked for=============== '{$fileStatuses[$label]}': "); // Optional debug log

            }
        }

        try {

            //Previous code details page
            $incubation_financials   = DB::table('incubation_financials')->where('startup_id', $incubation_application->id)->get();
            $cofounder_details   = DB::table('incubation_cofounder_details')->where('startup_id', $incubation_application->id)->get();
            $incubation_details = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')
                ->join('incubation_cofounder_details', 'incubation_form.id', 'incubation_cofounder_details.startup_id')
                ->join('incubation_financials', 'incubation_form.id', 'incubation_financials.startup_id')
                ->select('incubation_form.*', 'incubation_cofounder_details.*', 'incubation_financials.*')->where('incubation_process.startup_id', $incubation_application->id)->get();
            $application_details = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')->where('incubation_process.startup_id', $incubation_application->id)->get();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            //  Toastr::error('Unable to fetch Records:)', 'Error');
            return redirect()->back();
        }

        return view('incubation.details', compact('incubationManager', 'application_details', 'userRoles', 'incubation_details', 'cofounder_details', 'department', 'is_incubatee',  'incubation_financials', 'fileStatuses'));
    }

    /*************Rate Application OR Feedback ********************************************************************************************/
    public function rateApplication(Request $request)
    {

       // Log::info("Request Data: ", $request->all());
        try {

            $Update_equity_revenue_sharing = $this->Update_equity_revenue_sharing($request);
            $insertData = $this->prepareInsertData($request);
            $updateData =  [
                'feedback_status' => 1,
                'portfolioManager_action' => 1,
                'portfolioManager_id' => Auth::user()->user_id,
                'switched_vertical_head_action' => 1,
            ];

            DB::table('startup_product_stage')->insert([
                'startup_id' => $request->application_id,
                'stage_name' => $request->companystage ?? null,
                'created_at' => now(), // Optional: Add timestamp if your table has a created_at column
                'updated_at' => now()  // Optional: Add timestamp if your table has an updated_at column
            ]);

            // ✅ Insert into startup_stage table using model
            StartupStage::create([
                'startup_id' => $request->application_id,
                'stage_name' => $request->startup_value, // use startup_value as stage_name
                'focus_keyarea' => null,                 // set null (or map if you have data)
            ]);


            $this->uip_rateApplication($request->application_id, $updateData, $Update_equity_revenue_sharing);
            $this->insertFeedback($insertData);

            $update_domain = [
                'portfolio_manager' => Auth::user()->name,
            ];

            DB::table('incubation_form')->where('incubation_ref_no', $request->ref_no)->update($update_domain);

            DB::commit();

            session()->flash('success_message', 'Feedback submitted successfully :');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            session()->flash('error_message', 'Feedback submission failed :)');

            return redirect()->back();
        }
    }

    private function Update_equity_revenue_sharing(Request $request)
    {
        return [
            'equity_revenue_sharing' => $request->equity_sharing . "," . $request->revenue_sharing,
        ];
    }


    private function prepareInsertData(Request $request)
    {
        $user = Auth::user();
        $user_id = $user->user_id;

        // Get the user's role IDs
        $userRoleIds = $user->roles()->pluck('roles.id')->toArray();
        
        $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();

            // Store the Incubation Manager user data in session if found
            if ($incubationManager) {
        $incubationManagerEmail = $incubationManager->email;

        // ✅ Log incubation manager details
        Log::info('Incubation Manager found', [
            'email' => $incubationManagerEmail,
            'user_email' =>  $user->email?? null,
        ]);
    }
        // Choose ONE role (if multiple exist, use the first one)
        $selectedRoleId = $userRoleIds[0] ?? null;

        if($user->email == $incubationManagerEmail){
            $selectedRoleId = 3;
             Log::info('User is Incubation Manager, overriding role', [
            'user_id' => $user_id,
            'email'   => $user->email,
            'new_role_id' => $selectedRoleId,
        ]);
        }
   
        // Final payload
        $data = [
            'startup_id' => $request->application_id,
            'user_id' => $user_id,
            'user_role' => $selectedRoleId,
            'feedback1' => $request->rating1,
            'feedback2' => $request->rating2,
            'feedback3' => $request->rating3,
            'feedback4' => $request->rating4,
            'feedback5' => $request->rating5,
            'feedback6' => $request->rating6,
            'feedback7' => $request->rating7,
            'feedback8' => $request->rating8,
            'feedback9' => $request->rating9,
            'feedback10' => $request->rating10,
            'comment' => $request->feedback,
        ];

        return $data;
    }

    private function uip_rateApplication($id, $updateData, $Update_equity_revenue_sharing)
    {
        // dd($id);
        DB::table('incubation_process')->where('startup_id', $id)->update($updateData);
    }

    private function insertFeedback($insertData)
    {
        DB::table('incubation_application_feedback')->insert($insertData);
    }

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    public function overrideFeedback(Request $request)
    {

        try {
          //  Log::info("Request Data:111111111111111111111 ", $request->all());
            DB::beginTransaction();
            $incubationDetails = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')
                ->where('incubation_process.startup_id', $request->application_id)
                ->select('*')
                ->orderByDesc('incubation_form.id')
                ->get();

            $company = $incubationDetails[0]->startup_name;

            $updateIncubationProcessData = $this->prepareUpdateIncubationProcessData();

            $updateFeedbackData = $this->prepareUpdateFeedbackData($request);


            $this->uip_overrideFeedback($request->application_id, $updateIncubationProcessData);
            $this->updateFeedback($request->application_id, $updateFeedbackData);


            $user = Auth::user();
            $userRoles = $user->roles()->pluck('name')->toArray();
            if (in_array('Vertical Head', $userRoles)) {
                /* if (Gate::allows('fetch-pic-details')) {
                    // Retrieve the PIC details from the session
                    // $picId = Session::get('pic_id');
                    $picEmail = Session::get('pic_email');
                    $picName = Session::get('pic_name');
                    $picUserId = Session::get('pic_user_id');
                } */

              /*   $incubationManager = User::whereHas('roles', function ($query) {
                    $query->where('name', 'Incubation Manager');
                })->first();

                if ($incubationManager) {

                    $incubationManagerEmail = $incubationManager->email;
                    $incubationManagerName = $incubationManager->name;
                    $incubationManagerID = $incubationManager->user_id;
                }

                $mail_data = [
                    'sender_id' => Auth::user()->user_id,
                    'to_id' => $incubationManagerID,
                    'for_id' =>  $request->application_id,
                    'name_to' =>  $incubationManagerName,
                    'email_to' => $incubationManagerEmail,
                    'email_subject' => 'DONOTREPLY - Review Feedback has been submitted by Vertical For Incubation Application -' . $request->ref_no,
                    'email_body' => "Dear $incubationManagerName ,<br><br>Feedback given by the vertical Head.<br>Please Review Application Reference No - $request->ref_no for $company <br>Please Do the needful.<br><br>Kind Regards,<br>Team SIIC",
                    'email_send_status' => "0",
                ];

                DB::table('mail_data')->insert($mail_data);

                $token = Str::random(60);

                Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request, $company) {

                    $toAddress = (string) $mail_data['email_to'];

                    $message->to($toAddress);
                    $message->bcc('it-dev@iitkfirst.com');
                    $message->subject($mail_data['email_subject']);

                    // Create a plain text part for the email body
                    $textPart = new TextPart("
    Dear {$mail_data['name_to']},
    
    We hope this message finds you well.
    
    You've been assigned Feedback provided by the Vertical Head with Application Reference No. $request->ref_no for {$company}. 
    Your prompt attention to this matter is greatly appreciated. 
    
    Please take necessary action by accessing the following link: https://incubate.siicincubator.com/
    
    Should you require any assistance or have inquiries, please feel free to reach out to us. Your cooperation is valuable to us.
    
    Warm Regards,
    Team SIIC
    ");
                    $message->setBody($textPart);
                }); */
            }
            DB::commit();

            //Alert::success('Feedback override successful :', 'Success')->persistent(true);
            session()->flash('success_message', 'Feedback override successful :');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            session()->flash('error_message', 'Feedback override failed');
            return redirect()->back();
        }
    }

    private function prepareUpdateIncubationProcessData()
    {
        $user = Auth::user();
        $userRoles = $user->roles()->pluck('name')->toArray();
        if ($userRoles[0] == 'PIC') {
            return [
                'feedback_override_status' => 2,
                'l3_action' => 1,
            ];
        } else {

            return [
                'feedback_override_status' => 1,
                'assigned_vertical_head_action' => 1,

            ];
        }
    }

    private function prepareUpdateFeedbackData(Request $request)
    {

        $user = Auth::user();
        $user_id = $user->user_id;
        $verticalHeadEmail=null;
        $verticalHeadData = getVerticalHeadNameByDept('PORTFOLIO COMPLIANCE / GOVT BUSINESS DEVELOPMENT');
        // Get the user's role IDs
        $userRoleIds = $user->roles()->pluck('roles.id')->toArray();
        // Choose ONE role (if multiple exist, use the first one)
        $selectedRoleId = $userRoleIds[0] ?? null;
         if ($verticalHeadData && is_array($verticalHeadData)) {

            $verticalHeadEmail = $verticalHeadData['vertical_head_email'];
        }

        if($user->email==$verticalHeadEmail){
            $selectedRoleId=2;
        }

        return [
            'startup_id' => $request->application_id,
            'user_id' => $user_id,
            'user_role' => $selectedRoleId,
            'feedback1' => $request->rating1,
            'feedback2' => $request->rating2,
            'feedback3' => $request->rating3,
            'feedback4' => $request->rating4,
            'feedback5' => $request->rating5,
            'feedback6' => $request->rating6,
            'feedback7' => $request->rating7,
            'feedback8' => $request->rating8,
            'feedback9' => $request->rating9,
            'feedback10' => $request->rating10,
            'comment' => $request->feedback,
        ];
    }
    //uip-update incubation process
    private function uip_overrideFeedback($startup_id, $updateData)
    {
        // dd($startup_id);
        DB::table('incubation_process')->where('startup_id', $startup_id)->update($updateData);
    }

    private function updateFeedback($id, $updateData)
    {
        $startup_id = DB::table('incubation_process')->where('startup_id', $id)->first();
        // dd($startup_id->startup_id);
        DB::table('incubation_application_feedback')->insert($updateData);

        // DB::table('incubation_application_feedback')->where('startup_id', $id)->update($updateData);
    }
    ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


    /******************************************EEC****************************************/
    public function eec(Request $request)
    {

        try {
            $incubationDetails = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')
                ->where('incubation_process.id', $request->application_id)
                ->select('*')
                ->orderByDesc('incubation_form.id')
                ->get();

            $company = $incubationDetails[0]->startup_name;

            DB::beginTransaction();
            // $application_id = $request->application_id;
            $verticalName = DB::table('incubation_process')
                ->where('id', $request->application_id)
                ->first();


            $department = $verticalName->department;

            // Check if $department contains commas
            if (strpos($department, ',') !== false) {
                $departmentValues = explode(',', $department);
                $lastDepartment = end($departmentValues); // Get the last department value
            } else {
                $lastDepartment = $department; // No commas, use the department as is
            }

            if (Gate::forUser($request->user())->allows('vertical-head-by-department', $lastDepartment)) {
                // If access is granted, retrieve information from session
                $verticalHeadEmail = session('vertical_head_email');
                $verticalHeadName = session('vertical_head_name');
                $verticalHeadUserId = session('vertical_head_user_id');
            }

            $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();

            // Store the Incubation Manager user data in session if found
            if ($incubationManager) {

                $incubationManagerEmail = $incubationManager->email;
            }
            // dd($record);
            $update = ['eec_status' => 1];
            DB::update('UPDATE incubation_process SET eec_status = ? WHERE startup_id = ?', [$update['eec_status'], $verticalName->startup_id]);


            // $record->eec_status= 1;
            $mail_data = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $verticalHeadUserId,
                'for_id' => $incubationDetails[0]->startup_id,
                'name_to' => $verticalHeadName,
                'email_to' => $verticalHeadEmail,
                'email_cc1' => $incubationManagerEmail,
                'email_subject' => 'DONOTREPLY -  Application -' . $request->ref_no . ' Moved for EEC',
                'email_body' => "Dear $verticalHeadName,<br><br>Application With Reference number  - $request->ref_no for $company has been mover for EEC'.Please take action as needed by clicking on following link: https://incubate.siicincubator.com/ <br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];
            $sent_mail = DB::table('mail_data')->insert($mail_data);

            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request, $company) {

                $toAddress = (string) $mail_data['email_to'];

                $message->to($toAddress);
                $message->bcc('it-dev@iitkfirst.com');
                $message->subject($mail_data['email_subject']);

                $textPart = new TextPart("
            Dear {$mail_data['name_to']},

            Greetings!

            We're pleased to inform you that the uploaded documents for Application Reference No. $request->ref_no for $company have been successfully verified.

            We kindly request you to conduct an EEC meeting and take necessary actions as per the requirements by accessing the following link: https://incubate.siicincubator.com/

            If you require any assistance or have any queries regarding this process, please do not hesitate to contact us. Your cooperation is highly appreciated.

            Best Regards,
            Team SIIC
            ");

                $message->setBody($textPart);
                $message->cc($mail_data['email_cc1']);
            });
            ////////////////End Mail Send //////////////////////// 

            DB::commit();

            session()->flash('success_message', 'Successfully moved to EEC');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back();
        }
    }
    /******************************************L3 Approval function****************************************/

    public function approve(Request $request)
    {

        try {
            $incubationDetails = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')
                ->where('incubation_process.id', $request->application_id)
                ->select('*')
                ->orderByDesc('incubation_form.id')
                ->get();

            $company = $incubationDetails[0]->startup_name;
            DB::beginTransaction();
            // dd($request->application_id);

            $verticalName = DB::table('incubation_process')
                ->where('id', $request->application_id)
                ->first();
            $applicant = DB::table('incubation_cofounder_details')
                ->where('startup_id', $verticalName->startup_id)
                ->select('email', 'name')
                ->first();
            $applicantDetails = DB::table('users')
                ->where('email', $applicant->email)
                ->first();
            if (Gate::forUser($request->user())->allows('vertical-head-by-department', $verticalName->department)) {
                // If access is granted, retrieve information from session
                $verticalHeadEmail = session('vertical_head_email');
                $verticalHeadName = session('vertical_head_name');
                $verticalHeadUserId = session('vertical_head_user_id');
            }
            if (Gate::allows('fetch-pic-details')) {
                // Retrieve the PIC details from the session
                $picId = Session::get('pic_id');
                $picEmail = Session::get('pic_email');
                $picName = Session::get('pic_name');
                $picUserId = Session::get('pic_user_id');
            }
            // dd($applicantDetails->user_id);
            $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();

            // Store the Incubation Manager user data in session if found
            if ($incubationManager) {

                $incubationManagerEmail = $incubationManager->email;
            }
            $update = [
                'application_status' => 1,
                'l3_id' => $picEmail, // Ensure $picEmail is the correct value you want to update with
                'l3_action' => 1,
            ];

            $affectedRows = DB::table('incubation_process')
                ->where('id', $request->application_id)
                ->update($update);

            DB::commit();
            $this->logIncubationManagerSuccess('approve', (int) $incubationDetails[0]->startup_id);
            // dd($request->application_id);
            $mailData = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $applicantDetails->user_id,
                'for_id' => $incubationDetails[0]->startup_id,
                'name_to' => $applicantDetails->name,
                'email_to' => $applicantDetails->email,
                'email_cc1' => $incubationManagerEmail,
                'email_cc2' => $verticalHeadEmail ?? null,
                'email_subject' => 'DONOTREPLY - Incubation Application Accepted -' . $request->ref_no,
                'email_body' => "Dear $applicantDetails->name,<br><br>Your application has been accepted successfully.<br>Please register yourself with $applicantDetails->email email-id if not registered and upload the needed documents required for further processing.<br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];
            $sent_mail = DB::table('mail_data')->insert($mailData);

            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request, $company) {
                $toAddress = (string) $mailData['email_to'];

                $message->to($toAddress);
                $message->bcc('it-dev@iitkfirst.com');
                $message->subject($mailData['email_subject']);

                $textPart = new TextPart("
            Dear {$mailData['name_to']},
    
            We trust this message finds you well.
    
            We are pleased to inform you that your application with Incubation Application Reference No. $request->ref_no for $company has been successfully accepted. 
    
            kindly upload the necessary documents required for further processing by clicking on the following link: https://incubate.siicincubator.com/
    
            For any queries or assistance during the registration process, please do not hesitate to contact us. Your cooperation in this matter is highly appreciated.
    
            Warm Regards,
            Team SIIC
            ");
                $message->setBody($textPart);
            });

            DB::commit();

            session()->flash('success_message', 'Application Approved successfully for document upload.');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back();
        }
    }



    /////////////////////////////////////////////End Approval //////////////////////////////////////////////////////////////////////////

    public function reject(Request $request)
    {

        try {
            $verticalName = DB::table('incubation_process')
                ->where('id', $request->application_id)
                ->first();

            // dd($request->application_id);
            $applicant = DB::table('incubation_cofounder_details')
                ->where('startup_id', $verticalName->startup_id)
                ->select('email', 'name')
                ->first();

            $applicantDetails = DB::table('users')
                ->where('email', $applicant->email)
                ->first();
            $verticalData = DB::table('incubation_process')
                ->where('id', $request->application_id)
                ->first();

            $department = $verticalData->department;

            // Determine the last department value if multiple are present
            if (strpos($department, ',') !== false) {
                $departmentValues = explode(',', $department);
                $lastDepartment = end($departmentValues);
            } else {
                $lastDepartment = $department;
            }
            // dd($applicantDetails->name);
            if (Gate::forUser($request->user())->allows('vertical-head-by-department', $verticalName->department)) {
                // If access is granted, retrieve information from session
                $verticalHeadEmail = session('vertical_head_email');
                $verticalHeadName = session('vertical_head_name');
                $verticalHeadUserId = session('vertical_head_user_id');
            }
            if (Gate::allows('fetch-pic-details')) {
                // Retrieve the PIC details from the session
                $picId = Session::get('pic_id');
                $picEmail = Session::get('pic_email');
                $picName = Session::get('pic_name');
                $picUserId = Session::get('pic_user_id');
            }
            if (Gate::allows('get-portfolio-vertical-head')) {
                // Retrieve the portfolio_vertical details from the session
                $portfolioEmail = Session::get('portfolio_vertical_head_email');
            }

            $updateData = [
                'application_status' => 2,
                'l3_id' => $picUserId,
                'l3_action' => 2,
                'reason_for_rejection' => $request->reason
            ];

            DB::beginTransaction();

            DB::table('incubation_process')
                ->where('id', $request->application_id)
                ->update($updateData);
            $process =  DB::table('incubation_process')
                ->where('id', $request->application_id)
                ->first();
            $updateForm = [
                'status' => 'Rejected', // Ensure vertical is also updated
                'domain' => $lastDepartment,
            ];

            $FounderEmail_id = getFoundersEmailByStartupId($request->application_id);
            User::whereIn('email', $FounderEmail_id)->update(['status' => 'Inactive']);


            DB::table('incubation_form')->where('id', $process->startup_id)->update($updateForm);
            DB::commit();

            $this->logIncubationManagerSuccess('reject', (int) $process->startup_id);

            // Send rejection email
            // dd( $applicantDetails);
            // Build mail data
            $mailData = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $applicantDetails->user_id,
                'for_id' => $request->application_id,
                'name_to' => $applicantDetails->name,
                'email_to' => $applicantDetails->email,
                /*                 'email_cc1' => $portfolioEmail,
 */
                'email_cc2' => $verticalHeadEmail,
                'email_subject' => 'DONOTREPLY - Incubation Application Rejected - ' . $request->ref_no,
                'email_body' => "Dear {$applicantDetails->name},<br><br>Your application has been rejected.<br> Reason For Rejection: {$request->reason}.<br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];

            // Insert mail data
            DB::table('mail_data')->insert($mailData);

            // Send email
            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request) {
                $toAddress = (string) $mailData['email_to'];
                $message->to($toAddress);
                $message->bcc('it-dev@iitkfirst.com', $mailData['email_cc2']);
                $message->subject($mailData['email_subject']);
                //  $message->cc($mailData['email_cc2']);

                // Create a plain text part for the email body
                $textPart = new TextPart("
    Dear Startup
    
    We thank you for taking the time to apply for the Incubation Program at SIIC, IIT Kanpur.
    The evaluation committee has appreciated your effort. 
    However, it recommended that your company in its form did not match the SIIC expectations.
    
    While we understand that this probably is not the news you were hoping for, please do not be discouraged.
    
    We wish you the very best in all your future endeavors.
    
    
    Kind Regards,
    Team SIIC
    ");
                $message->setBody($textPart);
            });

            ////Alert::success('Application Rejected', 'Success')->persistent(true);
            session()->flash('success_message', 'Application Rejected.');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back();
        }
    }
    public function not_applicable(Request $request, $variableName)
    {
         Log::info("Request Data:------------------------- ", $request->all()); // Log all request data

        // Log::info('Not Applicable Process: ' . $variableName.$request->application_id);

        try {
            DB::beginTransaction();

            $incubationDetails = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', '=', 'incubation_process.startup_id')
                ->where('incubation_process.startup_id', $request->application_id)
                ->select('incubation_form.id as form_id', 'incubation_process.startup_id')
                ->first();

            // Check if incubation details were found
            if (!$incubationDetails) {
                throw new \Exception("No matching record found for application_id: " . $request->application_id);
            }

            // Determine the update data based on the variable name
            if ($variableName == 'incubationManager') {
                $updateData = [
                    'application_status' => 3,
                    'incubationManager_id' => Auth::user()->user_id,
                    'incubationManager_action' => 1,
                    'reason_for_rejection' => $request->reason

                ];

                // Update the incubation_form table
                $updateDetails = [
                    'status' => 'Rejected',
                    'domain' => 'NA'
                ];
                $FounderEmail_id = getFoundersEmailByStartupId($request->application_id);
                User::whereIn('email', $FounderEmail_id)->update(['status' => 'Inactive']);
            } elseif ($variableName == 'afterEEC') {

                $updateData = [
                    'application_status' => 4,
                    'incubationManager_id' => Auth::user()->user_id,
                    'incubationManager_action' => 1,
                    'reason_for_rejection' => $request->reason
                ];
                // Set default update details for incubation_form if applicable
                $updateDetails = [
                    'status' => 'Rejected',
                    'domain' => 'NA'
                ];
                $FounderEmail_id = getFoundersEmailByStartupId($request->application_id);
                User::whereIn('email', $FounderEmail_id)->update(['status' => 'Inactive']);
            } else {
                throw new \Exception("Invalid variable name: " . $variableName);
            }

            // Update the incubation_process table using application_id
            DB::table('incubation_process')
                ->where('startup_id', $request->application_id)
                ->update($updateData);

            // Update the incubation_form table using form_id
            if (!empty($updateDetails)) {
                DB::table('incubation_form')
                    ->where('id', $incubationDetails->form_id)
                    ->update($updateDetails);
            }

            DB::commit();

            $this->logIncubationManagerSuccess('not_applicable', (int) $request->application_id);

            if ($variableName === 'afterEEC') {
                try {
                    $this->sendEmailAfterEEC($request);
                } catch (\Throwable $mailException) {
                    Log::warning('After EEC rejection email could not be sent.', [
                        'application_id' => $request->application_id,
                        'error' => $mailException->getMessage(),
                    ]);
                }
            }

            session()->flash('success_message', 'Application Rejected.');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back()->withErrors(['error_message' => 'An error occurred. Please try again.']);
        }
    }


    private function sendEmailAfterEEC($request)
    {
        $applicantDetails = $this->getApplicantDetails($request->application_id);
        // $verticalsL1 = $this->getVerticalL1($request->application_id);
        $verticalName = DB::table('incubation_form')
            ->where('id', $request->application_id)
            ->value('domain');
        $applicantDetails = DB::table('incubation_cofounder_details')
            ->where('startup_id', $request->application_id)
            ->select('email', 'name')
            ->first();
//Log::info("Request Data:----=======================================>>>>>>- ", ['verticalName' => $verticalName]);

        // dd($applicantDetails->name);
       if (Gate::forUser($request->user())->allows('vertical-head-by-department', $verticalName)  && $verticalName != 'PLATFORM-BASED COMPANY') {
                $verticalHeadEmail = session('vertical_head_email');
                
            } else if ($verticalName == 'PLATFORM-BASED COMPANY') {
                $verticalHeadData = getVerticalHeadNameByDept('PORTFOLIO COMPLIANCE / GOVT BUSINESS DEVELOPMENT');

                if ($verticalHeadData && is_array($verticalHeadData)) {

                    $verticalHeadEmail = $verticalHeadData['vertical_head_email'];
                }
            }

        if (Gate::allows('fetch-pic-details')) {
            // Retrieve the PIC details from the session
            $picId = Session::get('pic_id');
            $picEmail = Session::get('pic_email');
            $picName = Session::get('pic_name');
            $picUserId = Session::get('pic_user_id');
        }
        if (Gate::allows('get-portfolio-vertical-head')) {
            $portfolioEmail = Session::get('portfolio_vertical_head_email');
        }


        // Build mail data
        $mailData = [
            'sender_id' => Auth::user()->user_id,
            'to_id' => $request->application_id,
            'for_id' => $request->application_id,
            'name_to' => $applicantDetails->name,
            'email_to' => $applicantDetails->email,
            /*             'email_cc1' => $portfolioEmail,
 */
            'email_cc2' =>  $verticalHeadEmail,
            'email_subject' => 'DONOTREPLY - Incubation Application Rejected - ' . $request->ref_no,
            'email_body' => "Dear {$applicantDetails->name},<br><br>Your application has been rejected.<br> Reason For Rejection: {$request->reason}.<br><br>Kind Regards,<br>Team SIIC",
            'email_send_status' => "0",
        ];

        // Insert mail data
        DB::table('mail_data')->insert($mailData);

        // Send email
        $token = Str::random(60);
        Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request) {
            $toAddress = (string) $mailData['email_to'];
            $message->to($toAddress);
            $message->bcc('it-dev@iitkfirst.com');
            $message->subject($mailData['email_subject']);
            /*             $message->cc($mailData['email_cc1'], $mailData['email_cc2']);
 */
            $message->cc($mailData['email_cc2']);

            // Create a plain text part for the email body
            $textPart = new TextPart("
Dear {$mailData['name_to']},

We regret to inform you that your application has been rejected.The committee has recognized and appreciated the effort you have put into your application.

However, it's recommended that your company, in its current form, did not match the SIIC expectations. 

We appreciate your interest in SIIC and wish you continued success in your journey.

Warm Regards,
Team SIIC
");
            $message->setBody($textPart);
        });
    }
    public function saveMultiRejectionReason(Request $request)
    {

        // Begin a database transaction
        DB::beginTransaction();

        try {
            $reference_id = DB::table('incubation_form')
                ->where('id', $request->application_id)
                ->value('incubation_ref_no');

            $applicationId = $request->input('application_id');
            $rejectionReason = $request->input('rejection_reason');
            $documents = $request->input('documents');

            $documentComments = [];

            // Collect document comments
            foreach ($documents as $document) {
                $documentKey = 'comment_' . str_replace(' ', '_', $document);
                $documentComments[$document] = $request->input($documentKey);
            }

            // Fetch the existing value of reason_for_rejection
            $existingRejectionReason = DB::table('incubation_process')
                ->where('startup_id', $applicationId)
                ->value('unsatifaction_reason');

            $existingComments = [];

            // Parse the existing comments if any
            if ($existingRejectionReason) {
                $existingCommentsArray = explode(', ', $existingRejectionReason);
                foreach ($existingCommentsArray as $comment) {
                    list($doc, $text) = explode(':', $comment);
                    $existingComments[$doc] = $text;
                }
            }

            // Update the existing comments with new values
            foreach ($documentComments as $document => $comment) {
                $existingComments[$document] = $comment;
            }

            // Convert updated comments back to a string
            $updatedCommentsString = '';
            foreach ($existingComments as $document => $comment) {
                $updatedCommentsString .= $document . ':' . $comment . ', ';
            }
            $updatedCommentsString = rtrim($updatedCommentsString, ', ');

            // Update the reason_for_rejection column in the incubation_process table
            DB::table('incubation_process')
                ->where('startup_id', $applicationId)
                ->update([
                    'unsatifaction_reason' => $updatedCommentsString,
                    'document_satisfaction_status' => '2'
                ]);

            // Fetch co-founder details
            $coFounderEmails = DB::table('incubation_cofounder_details')
                ->where('startup_id', $applicationId)
                ->pluck('email');

            $coFounderDetails = DB::table('users')
                ->whereIn('email', $coFounderEmails)
                ->get(['user_id', 'name', 'email']);

            foreach ($coFounderDetails as $coFounder) {
                $coFounderName = $coFounder->name;
                $coFounderEmail = $coFounder->email;
                $coFounderUserId = $coFounder->user_id;

                // Prepare mail data
                $mailData = [
                    'sender_id' => Auth::user()->user_id,
                    'to_id' => $coFounderUserId,
                    'for_id' => $applicationId,
                    'name_to' => $coFounderName,
                    'email_to' => $coFounderEmail,
                    'email_subject' => 'DONOTREPLY - Request for the document - ' . $reference_id,
                    'email_body' => "Dear " . $coFounderName . ",<br><br> Incubation Application Reference No - " . $reference_id . " has been assigned to you. We request you to re-upload the documents as per the comments below:<br><br>" .
                        "<strong>Documents and Comments:</strong><br>" .
                        nl2br($updatedCommentsString) . "<br><br>" .
                        "Please take necessary action by clicking the following link: https://incubate.siicincubator.com/ <br><br>Kind Regards,<br>Team SIIC",
                    'email_send_status' => "0",
                ];

                // Insert mail data into the database
                DB::table('mail_data')->insert($mailData);

                // Send email
                $token = Str::random(60);
                Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request, $updatedCommentsString) {
                    $message->to($mailData['email_to']);
                    $message->bcc('it-dev@iitkfirst.com');
                    $message->subject($mailData['email_subject']);
                    // Format the comments with newline characters
                    $formattedComments = str_replace(', ', "\n", $updatedCommentsString);

                    // Create text part with formatted comments
                    $textPart = new TextPart("
Dear {$mailData['name_to']},

We hope this message finds you well.

Incubation Application Reference No. {$request->ref_no} has been assigned to you. We request you to re-upload the documents as per the comments below:

Documents and Comments:
{$formattedComments}

Please take the necessary action by accessing the following link: https://incubate.siicincubator.com/

Warm Regards,
Team SIIC
", 'text/html');

                    $message->setBody($textPart);

                    // Add CC recipients if provided in mailData
                    if (!empty($mailData['email_cc1'])) {
                        $message->cc($mailData['email_cc1']);
                    }
                    if (!empty($mailData['email_cc2'])) {
                        $message->cc($mailData['email_cc2']);
                    }
                });
            }

            // Commit the transaction
            DB::commit();

            // Redirect back with success message
            session()->flash('success_message', 'Request Submitted Successfully.');

            return redirect()->back();
        } catch (\Exception $e) {
            // Rollback the transaction
            DB::rollBack();

            // Redirect back with error message
            return redirect()->back()->with('error_message', 'Failed to process request.');
        }
    }
    public function satisfied(Request $request)
    {
        try {

            $incubationDetails = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')
                ->where('incubation_process.id', $request->application_id)
                ->select('*')
                ->orderByDesc('incubation_form.id')
                ->get();

            $company = $incubationDetails[0]->startup_name;
            DB::beginTransaction();
            // Fetch necessary data
            // $portfolioEmail = $this->getPortfolioEmail();
            // $verticals_l1 = $this->getVerticalL1($request->id);
            $verticalName = DB::table('incubation_process')
                ->where('id', $request->application_id)
                ->value('department');
            // dd($verticalName);
            $verticalName = DB::table('incubation_process')
                ->where('id', $request->application_id)
                ->first();

            $department = $verticalName->department;

            // Check if $department contains commas
            if (strpos($department, ',') !== false) {
                $departmentValues = explode(',', $department);
                $lastDepartment = end($departmentValues); // Get the last department value
            } else {
                $lastDepartment = $department; // No commas, use the department as is
            }
            if (Gate::forUser($request->user())->allows('vertical-head-by-department', $lastDepartment)) {
                // If access is granted, retrieve information from session
                $verticalHeadEmail = session('vertical_head_email');
                $verticalHeadName = session('vertical_head_name');
                $verticalHeadUserId = session('vertical_head_user_id');
            }
            // Debugging Step: Check if $verticalHeadEmail is null or empty
            if (empty($verticalHeadEmail)) {
                Log::warning("Warning Triggered: Vertical Head Email is missing for application ID: " . $request->application_id);
                session()->flash('warning_message', 'Assigning a domain to this startup by the incubation manager is necessary.');
                return redirect()->back();
            }


            $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();

            // Store the Incubation Manager user data in session if found
            if ($incubationManager) {

                $incubationManagerMail = $incubationManager->email;
            }

            $update = [
                'document_satisfaction_status' =>  1,
                'eec_status' => 1,
            ];

            $update = DB::table('incubation_process')->where('id', $request->application_id)->update($update);

            // Send email to Vertical head portfolio team for EEC Meeting
            $mail_data = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $verticalHeadUserId,
                'for_id' =>  $incubationDetails[0]->startup_id,
                'name_to' => $verticalHeadName,
                'email_to' => $verticalHeadEmail,
                'email_cc1' => $incubationManagerMail,
                'email_subject' => 'DONOTREPLY - Documents have been verified For Incubation Application -' . $request->ref_no,
                'email_body' => "Dear $verticalHeadName,<br><br>Uploaded documents are verified for Application Reference No - $request->ref_no for $company.Please take action as needed by clicking on following link: https://incubate.siicincubator.com/ <br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];
            $sent_mail = DB::table('mail_data')->insert($mail_data);

            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request, $company) {

                $toAddress = (string) $mail_data['email_to'];

                $message->to($toAddress);
                $message->bcc('it-dev@iitkfirst.com');
                $message->subject($mail_data['email_subject']);

                // Create a plain text part for the email body
                $textPart = new TextPart("
            Dear {$mail_data['name_to']},

            Greetings!

            We're pleased to inform you that the uploaded documents for Application Reference No. $request->ref_no for $company have been successfully verified.

            We kindly request you to take necessary actions as per the requirements by accessing the following link: https://incubate.siicincubator.com/

            If you require any assistance or have any queries regarding this process, please do not hesitate to contact us. Your cooperation is highly appreciated.

            Best Regards,
            Team SIIC
            ");

                $message->setBody($textPart);
                $message->cc($mail_data['email_cc1']);
            });
            ////////////////End Mail Send ////////////////////////
            DB::commit();
            session()->flash('status', 'Data submitted successfully!');
            session()->flash('status_type', 'success');
            session()->flash('success_message', 'Satisfied. Request sent successfully');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            //  session()->flash('error_message', 'Request submition failed');
            return redirect()->back();
        }
    }
    ////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    public function unsatisfied(Request $request)
    {
        try {

            $startup_id = DB::table('incubation_form')
                ->where('incubation_ref_no', $request->ref_no)
                ->value('id');
            /*   $rejectedDocuments = $request->input('reject_check');
            $rejectedDocumentsString = implode(', ', $rejectedDocuments);*/
            // Validate the request data
            $request->validate([
                /* 'document_checkbox' => 'required|array', // Validate that at least one checkbox is checked
            'document_checkbox.*' => 'required|in:on', // Validate each checkbox value */
                'annexure_1' => 'nullable|string', // Validate other inputs if needed
                'annexure_2' => 'nullable|string',
                'info_file' => 'nullable|string',
                'eec_info' => 'nullable|string', // Validate other inputs if needed
                'draft_agreement' => 'nullable|string', // Validate other inputs if needed
                'aoa_input' => 'nullable|string', // Validate other inputs if needed
                'moa_input' => 'nullable|string',
                'coi_input' => 'nullable|string',
                'mgt_input' => 'nullable|string',
                'board_resolution_input' => 'nullable|string',
                'decleration_input' => 'nullable|string',
                'kyc_input' => 'nullable|string',
                'pitch_input' => 'nullable|string',
                'inc_input' => 'nullable|string',
                'declr_paidup' => 'nullable|string',

            ]);

            // Process the form data
            /*   $selectedCheckboxes = $request->input('document_checkbox'); */
            $reasons = [
                'Declaration of Non-Disqualification' => $request->input('annexure_1'),
                'DPIIT Certificate' => $request->input('info_file'),
                'Annexure 2' => $request->input('annexure_2'),
                'project_details' => $request->input('eec_info'),
                'Draft Incubation Agreement' => $request->input('draft_agreement'),
                'Article Of Association' => $request->input('aoa_input'),
                'Memorandum Of Association' => $request->input('moa_input'),
                'Certificate of Incorporation' => $request->input('coi_input'),
                'MGT-7 field form under ROC' => $request->input('mgt_input'),
                'Board Resolution' => $request->input('board_resolution_input'),
                'Declaration' => $request->input('decleration_input'),
                'KYC of Directors' => $request->input('kyc_input'),
                'Pitch Deck' => $request->input('pitch_input'),
                'INC-20A filed form along with challan' => $request->input('inc_input'),
                'Declaration Paid-up' => $request->input('declr_paidup'),


                // Add more reasons as needed
            ];
            $reasonsAsString = '';

            foreach ($reasons as $key => $value) {
                if (!empty($value)) {
                    $reasonsAsString .= "[" . $key . "] => " . $value . ", ";
                }
            }

            $nonEmptyValues = [];

            foreach ($reasons as $key => $value) {
                if (!empty($value)) {
                    $nonEmptyValues[$key] = $value;
                }
            }
            //print_r($nonEmptyValues);
            // Remove the trailing comma and space if present
            $reasonsAsString = rtrim($reasonsAsString, ', ');

            /*   echo $reasonsAsString; */

            DB::beginTransaction();


            // Fetch necessary data
            if (Gate::allows('get-portfolio-vertical-head')) {
                // Retrieve the portfolio_vertical details from the session

                $portfolioEmail = Session::get('portfolio_vertical_head_email');
            }
            $applicantDetails = DB::table('incubation_cofounder_details')
                ->where('startup_id', $startup_id)
                ->select('email', 'name')
                ->first();

            $update = [
                'document_satisfaction_status' =>  '2',
                'unsatifaction_reason' =>  $reasonsAsString,
                'upload_document_status' =>  0,

            ];

            $update = DB::table('incubation_process')->where('id', $startup_id)->update($update);
            // dd($applicantDetails->name);
            // Send mail to startup cc VH and portfolio team
            $mail_data = [
                'sender_id' => Auth::user()->user_id,
                'to_id' =>  $startup_id,
                'for_id' =>  $startup_id,
                'name_to' =>  $applicantDetails->name,
                'email_to' => $applicantDetails->email,
                'email_cc1' => $portfolioEmail,
                'email_subject' => 'DONOTREPLY -  Unsatisfied with the uploaded Documents For Incubation Application -' . $request->ref_no,
                'email_body' => "Dear $applicantDetails->name,<br><br>We are not satisfied with the documents.<br>Please re-upload the documents for processing.<br>click on following link: https://incubate.siicincubator.com/ <br><br>Kind Regards,\nTeam SIIC",
                'email_send_status' => "0",
            ];

            $body = "";
            foreach ($nonEmptyValues as $key => $value) {
                $body .= "$key => $value" . PHP_EOL;
            }
            $sent_mail = DB::table('mail_data')->insert($mail_data);
            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request, $body) {

                $toAddress = (string) $mail_data['email_to'];

                $message->to($toAddress);
                $message->bcc('it-dev@iitkfirst.com');
                $message->subject($mail_data['email_subject']);

                // Create a plain text part for the email body
                $textPart = new TextPart("
            Dear {$mail_data['name_to']},

            We hope this message finds you well.

            We're not satisfied with the uploaded documents for Application Reference No. $request->ref_no.

            Please re-upload the required documents:

            $body

            by clicking on the following link: https://incubate.siicincubator.com/

            Should you require any assistance or have any inquiries regarding this process, please feel free to reach out to us. 

            Warm Regards,
            Team SIIC
            ");

                $message->setBody($textPart);
                $message->cc($mail_data['email_cc1']);
            });

            DB::commit();

            session()->flash('success_message', 'Unsatisfied. Request sent successfully.');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back();
        }
    }

    /******************************************************************Upload MoM*****************************************************/
    public function uploadmom(Request $request)
    {
        try {

            $incubationDetails = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')
                ->where('incubation_process.id', $request->application_id)
                ->select('*')
                ->orderByDesc('incubation_form.id')
                ->get();

            $company = $incubationDetails[0]->startup_id;

            DB::beginTransaction();

            // $LegalDetails = $this->getLegalDetails();
            if (Gate::allows('legal-team')) {
                // Retrieve the portfolio_vertical details from the session

                $legal_team_head_id = Session::get('legal_team_head_id');
                $legal_team_head_email = Session::get('legal_team_head_email');
                $legal_team_head_user_id = Session::get('legal_team_head_user_id');
                $legal_team_head_name = Session::get('legal_team_head_name');
            }
            // dd($legal_team_head_name);
            $appRefNoCleaned = str_replace('/', '_', $request->ref_no);
            $file = $request->file('upload_mom');

            // $uploadPath = 'assets/incubationApplication/';
            if ($request->hasFile('upload_mom') && $request->file('upload_mom')->isValid()) {
                $extension = $file->extension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename = $pathWithoutDomain . '/' . $appRefNoCleaned . '_MOM' . '.' . $extension;
            }

            $update = [
                'mom_upload_status' =>  1,
            ];


            $update = DB::table('incubation_process')->where('id', $request->application_id)->update($update);

            $filename = $appRefNoCleaned . '_MOM' . '.' . $extension;

            $file->storeAs('public/uploads/incubationApplication/legal_documents', $appRefNoCleaned . '_MOM' . '.' . $extension);

            $startupDocument = StartupDocument::updateOrCreate(
                ['startup_id' => $incubationDetails[0]->startup_id], // Assuming startup_id is the foreign key related to the application_id
                ['mom' => $filename]
            );
            DB::commit();

            // Send mail to startup cc VH and portfolio team
            $mail_data = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $legal_team_head_user_id,
                'for_id' => $request->application_id,
                'name_to' => $legal_team_head_name,
                'email_to' => $legal_team_head_email,
                'email_subject' => 'DONOTREPLY - MoM Uploaded For Incubation Application -' . $request->ref_no,
                'email_body' => "Dear $legal_team_head_name,<br><br>MoM has been uploaded for Incubation Application Reference No - $request->ref_no for $company.Please do needful action by clicking the following link: https://incubate.siicincubator.com/ <br><br>Kind Regards,\nTeam SIIC",
                'email_send_status' => "0",
            ];

            $sent_mail = DB::table('mail_data')->insert($mail_data);
            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request, $company) {

                $toAddress = (string) $mail_data['email_to'];

                $message->to($toAddress);
                $message->bcc('it-dev@iitkfirst.com');
                $message->subject($mail_data['email_subject']);

                // Create a plain text part for the email body
                $textPart = new TextPart("
Dear {$mail_data['name_to']},

Greetings!

We're pleased to inform you that the Minutes of Meeting (MoM) for Incubation Application Reference No. $request->ref_no for $company has been successfully uploaded.

Kindly proceed with the necessary actions by clicking on the following link: https://incubate.siicincubator.com/

If you have any questions or require further assistance, please do not hesitate to contact us. Your cooperation is highly appreciated.

Best Regards,
Team SIIC
");

                $message->setBody($textPart);
                //    $message->cc($mail_data['email_cc1'], $mail_data['email_cc2']);
            });

            //Alert::success('MoM Uploaded successfully', 'Success')->persistent(true);
            session()->flash('success_message', 'MoM Uploaded successfully.');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back();
        }
    }

    /******************************************************************Upload MoU*****************************************************/


    public function uploadmou(Request $request)
    {
        try {
            Log::info('uploadmou: Incoming Request Data', ['data' => $request->all()]);

            $incubationDetails = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')
                ->where('incubation_process.startup_id', $request->application_id)
                ->select('*')
                ->orderByDesc('incubation_form.id')
                ->get();

            if ($incubationDetails->isEmpty()) {
                Log::error("uploadmou: No incubation details found for application_id: " . $request->application_id);
                return redirect()->back()->with('error_message', 'Record not found');
            }

            $company = $incubationDetails[0]->startup_name;
            $equity_revenue = $incubationDetails[0]->equity_revenue_sharing;
            Log::info('uploadmou: Equity Revenue Sharing Raw Data', ['data' => $equity_revenue]);

            DB::beginTransaction();

            // Retrieve the PIC details from the session if allowed
            if (Gate::allows('fetch-pic-details')) {
                $picId = Session::get('pic_id');
                $picEmail = Session::get('pic_email');
                $picName = Session::get('pic_name');
                $picUserId = Session::get('pic_user_id');
            }

            $appRefNoCleaned = str_replace('/', '_', $request->ref_no);

            if ($request->hasFile('upload_mou') && $request->file('upload_mou')->isValid()) {
                $file = $request->file('upload_mou');
                $extension = $file->extension();
                $filename = 'public/uploads/incubationApplication/legal_documents/' . $appRefNoCleaned . '_MOU' . '.' . $extension;

                // Store original
                $file->storeAs('public/uploads/incubationApplication/legal_documents', $appRefNoCleaned . '_MOU' . '.' . $extension);

                // Store renamed version
                $mou_filename = $appRefNoCleaned . '_MOU_1' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/legal_documents', $mou_filename);

                Log::info("uploadmou: MOU Files stored successfully as $filename and $mou_filename");
            } else {
                Log::error("uploadmou: Invalid or missing MOU file.");
                return redirect()->back()->with('error_message', 'Invalid or missing MOU file.');
            }

            // Update startup_document
            $startupDocument = StartupDocument::updateOrCreate(
                ['startup_id' => $request->application_id],
                ['incubation_agreement' => 'storage/uploads/incubationApplication/legal_documents/' . $mou_filename]
            );
            Log::info("uploadmou: StartupDocument updated or created", ['startup_id' => $request->application_id]);

            $equity_values = array_map('trim', explode(',', $equity_revenue));

            if (count($equity_values) !== 2) {
                Log::error("uploadmou: Invalid equity_revenue format (not 2 values)", ['data' => $equity_revenue]);
                throw new \Exception("Invalid equity and revenue format. Please check the data.");
            }

            // Convert empty values to null
            $equity = $equity_values[0] === '' ? null : $equity_values[0];
            $revenue = $equity_values[1] === '' ? null : $equity_values[1];

            $IncubationPeriod = IncubationPeriod::updateOrCreate(
                ['startup_id' => $request->application_id],
                [
                    'agreement_date' => $request->start_date,
                    'expiry_date' => $request->end_date,
                    'agreement_file' => $mou_filename,
                    'equity' => $equity,
                    'revenue' => $revenue
                ]
            );

            Log::info("uploadmou: IncubationPeriod updated or created", ['startup_id' => $request->application_id]);

            $year = date('Y', strtotime($request->year));

            $incubation = Incubation::find($request->application_id);
            if ($incubation) {
                $incubation->date_of_incorporate = $request->year;
                $incubation->year_of_incorporation = $year;
                $incubation->applicant_type = 'Company';
                if (empty($request->end_date)) {
                    $incubation->iitk_alumni = 'FEP';
                }
                $incubation->save();
                Log::info("uploadmou: Incubation record updated", ['id' => $request->application_id]);
            } else {
                Log::error("uploadmou: Incubation record not found for update", ['id' => $request->application_id]);
                return response()->json(['error' => 'Record not found'], 404);
            }

            DB::table('incubation_process')->where('startup_id', $request->application_id)->update([
                'mou_upload_status' => 1,
            ]);
            Log::info("uploadmou: Incubation process updated", ['startup_id' => $request->application_id]);

            DB::commit();
            $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();

            // Store the Incubation Manager user data in session if found
            if ($incubationManager) {
                $incubationManagerUser_id = $incubationManager->user_id;
                $incubationManager_email = $incubationManager->email;
                $incubationManager_name = $incubationManager->name;
            }

            // Prepare and send mail
            $mail_data = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $incubationManagerUser_id,
                'for_id' => $incubationDetails[0]->startup_id,
                'name_to' => $incubationManager_name,
                'email_to' => $incubationManager_email,
                'email_subject' => 'DONOTREPLY - Agreement Uploaded For Incubation Application-' . $request->ref_no,
                'email_body' => "Dear $incubationManager_name,<br><br>Please do the needful action for final approval Application Reference No - $request->ref_no for $company. Click on the following link: https://incubate.siicincubator.com/ <br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];

            DB::table('mail_data')->insert($mail_data);
            Log::info("uploadmou: Mail data inserted", $mail_data);

            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request, $company) {
                $message->to($mail_data['email_to']);
                $message->bcc('it-dev@iitkfirst.com');
                $message->subject($mail_data['email_subject']);

                $textPart = new \Symfony\Component\Mime\Part\TextPart("
    Dear {$mail_data['name_to']},
    
    Greetings!
    
    We kindly request your prompt action for the final approval of Application Reference No. {$request->ref_no} for $company.
    
    Please proceed by clicking on the following link: https://incubate.siicincubator.com/
    
    Should you require any assistance or have any questions, please feel free to reach out to us. Your cooperation is greatly appreciated.
    
    Warm Regards,  
    Team SIIC
    ");
                $message->setBody($textPart);
            });

            session()->flash('success_message', 'Agreement uploaded successfully.');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("uploadmou: Exception caught", ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            session()->flash('error_message', 'Agreement Upload Failed');
            return redirect()->back();
        }
    }



    public function upload_documents(Request $request)
    {

        try {
            $updateDocument = StartupDocument::where('startup_id', $request->application_id)->first();

            $incubationDetails = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')
                ->where('incubation_process.startup_id', $request->application_id)
                ->select('*')
                ->orderByDesc('incubation_form.id')
                ->get();

            $company = $incubationDetails[0]->startup_name;
            DB::beginTransaction();

            if (Gate::allows('legal-team')) {

                $legal_team_head_id = Session::get('legal_team_head_id');
                $legal_team_head_email = Session::get('legal_team_head_email');
                $legal_team_head_user_id = Session::get('legal_team_head_user_id');
                $legal_team_head_name = Session::get('legal_team_head_name');
            }
            $verticalName = DB::table('incubation_process')
                ->where('startup_id', $request->application_id)
                ->first();

            $department = $verticalName->department;

            // Check if $department contains commas
            if (strpos($department, ',') !== false) {
                $departmentValues = explode(',', $department);
                $lastDepartment = end($departmentValues); // Get the last department value
            } else {
                $lastDepartment = $department; // No commas, use the department as is
            }
            if (Gate::forUser($request->user())->allows('vertical-head-by-department', $lastDepartment)) {
                // If access is granted, retrieve information from session
                $verticalHeadEmail = session('vertical_head_email');
                $verticalHeadName = session('vertical_head_name');
                $verticalHeadUserId = session('vertical_head_user_id');
            }
            if (Gate::allows('fetch-pic-details')) {
                // Retrieve the PIC details from the session
                $picId = Session::get('pic_id');
                $picEmail = Session::get('pic_email');
                $picName = Session::get('pic_name');
                $picUserId = Session::get('pic_user_id');
            }
            if (Gate::allows('get-portfolio-vertical-head')) {
                // Retrieve the portfolio_vertical details from the session

                $portfolioEmail = Session::get('portfolio_vertical_head_email');
            }


            // Annexure 1 file upload
            $appRefNoCleaned = str_replace('/', '_', $request->ref_no);
            $file = $request->file('annexure_1');
            if ($request->hasFile('annexure_1') && $request->file('annexure_1')->isValid()) {
                $extension = $file->getClientOriginalExtension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/startup_documents/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename =  $pathWithoutDomain . '/' . $appRefNoCleaned . '_annexure_1' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_annexure_1' . '.' . $extension);
                $updateDocument->declaration_of_non_disqualification = $filename;

                Log::info("Inside Declaration_of_Non-Disqualification file upload");
            } else {
                Log::error('Declaration_of_Non-Disqualification file upload Failed. Error code: ');
            }

            // Annexure 2 file upload
            $file = $request->file('annexure_2');
            if ($request->hasFile('annexure_2') && $request->file('annexure_2')->isValid()) {
                $extension = $file->getClientOriginalExtension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/startup_documents/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename = $pathWithoutDomain . '/' . $appRefNoCleaned . '_annexure_2' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_annexure_2' . '.' . $extension);
                $updateDocument->annexure2_draft_board_resolution = $filename;
            } else {
                Log::error('annexure_2 file upload Failed. Error code: ');
            }

            // DPIIT Certificate 
            $file = $request->file('info_file');
            if ($request->hasFile('info_file') && $request->file('info_file')->isValid()) {
                $extension = $file->getClientOriginalExtension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/incubation_documents/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename = $pathWithoutDomain . '/' . $appRefNoCleaned . '_INFORMATION' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/incubation_documents', $appRefNoCleaned . '_INFORMATION' . '.' . $extension);
                $updateDocument->additional_info_file = $filename;
            } else {
                Log::error('annexure_2 file upload Failed. Error code: ');
            }
            // EEC Meeting file upload
            $file = $request->file('eec_info');
            if ($request->hasFile('eec_info') && $request->file('eec_info')->isValid()) {
                $extension = $file->getClientOriginalExtension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/startup_documents/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename = $pathWithoutDomain . '/' . $appRefNoCleaned .  '_eec_info' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned .  '_eec_info' . '.' . $extension);
                $updateDocument->project_details = $filename;
            } else {
                Log::error('eec_info file upload Failed. Error code: ');
            }
            // Draft Agreement file upload
            $file = $request->file('draft_agreement');
            if ($request->hasFile('draft_agreement') && $request->file('draft_agreement')->isValid()) {
                $extension = $file->getClientOriginalExtension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/startup_documents/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename =  $pathWithoutDomain . '/' . $appRefNoCleaned . '_draft_agreement' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_draft_agreement' . '.' . $extension);
                $updateDocument->draft_incubation_agreement = $filename;
            } else {
                Log::error('draft_agreement file upload Failed. Error code: ');
            }
            // Artical Of Association file upload
            $file = $request->file('aoa_upload');
            if ($request->hasFile('aoa_upload') && $request->file('aoa_upload')->isValid()) {
                $extension = $file->getClientOriginalExtension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/startup_documents/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename =  $pathWithoutDomain . '/' . $appRefNoCleaned . '_AOA' . '.'  . $extension;
                $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_AOA' . '.'  . $extension);
                $updateDocument->article_of_association = $filename;
            } else {
                Log::error('Article_Of_Association file upload Failed. Error code: ');
            }


            // Memorendom of association file upload
            $file = $request->file('upload_moa');
            if ($request->hasFile('upload_moa') && $request->file('upload_moa')->isValid()) {
                $extension = $file->getClientOriginalExtension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/startup_documents/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename =  $pathWithoutDomain . '/' . $appRefNoCleaned . '_MOA' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_MOA' . '.' . $extension);
                $updateDocument->memorandum_of_association = $filename;

                Log::info("Inside Memorandum_Of_Association file upload");
            } else {
                Log::error('File Memorandum_Of_Association Upload Failed. Error code: ');
            }


            //Certificate of Incorporation file upload
            $file = $request->file('upload_coi');
            if ($request->hasFile('upload_coi') && $request->file('upload_coi')->isValid()) {
                $extension = $file->getClientOriginalExtension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/startup_documents/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename = $pathWithoutDomain . '/' .  $appRefNoCleaned . '_COI' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_COI' . '.' . $extension);
                $updateDocument->certificate_of_incorporation = $filename;

                Log::info("Inside Certificate_of_Incorporation function");
            } else {
                Log::error('File Certificate_of_Incorporation Upload Failed. Error code: ');
            }

             //Certificate of Incorporation file upload
            $file = $request->file('aoc_fields');
            if ($request->hasFile('aoc_fields') && $request->file('aoc_fields')->isValid()) {
                $extension = $file->getClientOriginalExtension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/startup_documents/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename = $pathWithoutDomain . '/' .  $appRefNoCleaned . '_AOC_4' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_AOC_4' . '.' . $extension);
                $updateDocument->aoc = $filename;

                Log::info("Inside aoc_fields function");
            } else {
                Log::error('File AOC-4 Upload Failed. Error code: ');
            }


            //MGT-7 field form under ROC file upload
            $file = $request->file('mgt_fields');
            if ($request->hasFile('mgt_fields') && $request->file('mgt_fields')->isValid()) {
                $extension = $file->getClientOriginalExtension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/startup_documents/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename = $pathWithoutDomain . '/' . $appRefNoCleaned . '_mgt_fields' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_mgt_fields' . '.' . $extension);
                $updateDocument->mgt_field_form_under_roc = $filename;

                Log::info("Inside MGT-7 field form under ROC file upload");
            } else {
                Log::error('MGT-7 field form under ROC file upload Failed. Error code: ');
            }

            //KYC of Directors file upload
            $file = $request->file('upload_kyc');
            if ($request->hasFile('upload_kyc') && $request->file('upload_kyc')->isValid()) {
                $extension = $file->getClientOriginalExtension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/startup_documents/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename = $pathWithoutDomain . '/' . $appRefNoCleaned . '_KYC' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_KYC' . '.' . $extension);
                $updateDocument->kyc_of_directors = $filename;
            } else {
                Log::error('KYC file upload Failed. Error code: ');
            }


            //INC-20A filed form along with challan file upload
            $file = $request->file('upload_inc');
            if ($request->hasFile('upload_inc') && $request->file('upload_inc')->isValid()) {
                $extension = $file->getClientOriginalExtension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/startup_documents/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename =  $pathWithoutDomain . '/' . $appRefNoCleaned . '_INC_20' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_INC_20' . '.' . $extension);
                $updateDocument->inc_form = $filename;
            } else {
                Log::error('INC-20A file upload Failed. Error code: ');
            }

            //Declaration-Paid up file upload
            $file = $request->file('declr_paidup');
            if ($request->hasFile('declr_paidup') && $request->file('declr_paidup')->isValid()) {
                $extension = $file->getClientOriginalExtension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/startup_documents/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename =  $pathWithoutDomain . '/' . $appRefNoCleaned . '_declr_paidup' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_declr_paidup' . '.' . $extension);
                $updateDocument->declaration_paid_up = $filename;
            } else {
                Log::error('Declaration Paid-up file upload Failed. Error code: ');
            }

            $updateDocument->save();

            $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();
            $filesPresent = false;
            $fileKeys = [
                'annexure_1',
                'info_file',
                'annexure_2',
                'eec_info',
                'draft_agreement',
                'aoa_upload',
                'upload_moa',
                'upload_coi',
                'mgt_fields',
                'upload_kyc',
                'upload_inc',
                'aoc_fields',
                'declr_paidup'
            ];

            foreach ($fileKeys as $fileKey) {
                if ($request->hasFile($fileKey)) {
                    $filesPresent = true; // Set flag if any file is present
                    break; // No need to check further if at least one file is present
                }
            }

            if (!$filesPresent) {
                session()->flash('warning_message', 'Upload at least one document.');
                return redirect()->back();
            }
            // Store the Incubation Manager user data in session if found
            if ($incubationManager) {

                $incubationManager_email = $incubationManager->email;
            }
            $update = [
                'upload_document_status' =>  1,
                'document_satisfaction_status' =>  0,
            ];

            $update = DB::table('incubation_process')->where('startup_id', $request->application_id)->update($update);

            // Send mail L3 for final Approval
            $mail_data = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $legal_team_head_user_id,
                'for_id' => $incubationDetails[0]->startup_id,
                'name_to' => $legal_team_head_name,
                'email_to' => $legal_team_head_email,
                /*  'email_cc1' => $verticalHeadEmail,
                'email_cc2' => $incubationManager_email, */
                'email_subject' => 'DONOTREPLY - Documents Uploaded By Applicants for -' . $request->ref_no,
                'email_body' => "Dear $legal_team_head_name,<br><br>I have uploaded the documents for $company .Please do the needful action by clicking the following link: https://incubate.siicincubator.com/ <br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];

            $sent_mail = DB::table('mail_data')->insert($mail_data);
            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request, $company) {

                $toAddress = (string) $mail_data['email_to'];

                $message->to($toAddress);
                $message->bcc('it-dev@iitkfirst.com');
                $message->subject($mail_data['email_subject']);

                // Create a plain text part for the email body
                $textPart = new TextPart("
            Dear {$mail_data['name_to']},

            Greetings!

            The applicant has successfully uploaded the necessary documents for $company. 

            Kindly take the required action by clicking on the following link: https://incubate.siicincubator.com/

            If you require any further information or assistance, please feel free to contact us. Your cooperation is highly appreciated.

            Warm Regards,
            Team SIIC
            ");

                $message->setBody($textPart);
                //    $message->cc($mail_data['email_cc1'], $mail_data['email_cc2']);
            });
            DB::commit();

            // //Alert::success('Document Upload Successfully.', 'Success')->persistent(true);
            session()->flash('success_message', 'Document Upload Successfully.');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back();
        }
    }
    public function finalapproval(Request $request)
    {
        //Log::error("Database Query Exception: ". $request->application_id);
        try {
            DB::beginTransaction();
            //Legal Teams details
            //    $dateOfIncorporation = Incubation::where('id', $request->application_id)->pluck('date_of_incorporate')->first();

            $verticalName = DB::table('incubation_process')
                ->where('startup_id', $request->application_id)
                ->value('department');
            $verticalName = DB::table('incubation_process')
                ->where('startup_id', $request->application_id)
                ->first();

            $department = $verticalName->department;

            // Check if $department contains commas
            if (strpos($department, ',') !== false) {
                $departmentValues = explode(',', $department);
                $lastDepartment = end($departmentValues); // Get the last department value
            } else {
                $lastDepartment = $department; // No commas, use the department as is
            }

            if (Gate::forUser($request->user())->allows('vertical-head-by-department', $lastDepartment)) {
                // If access is granted, retrieve information from session
                $verticalHeadEmail = session('vertical_head_email');
                $verticalHeadName = session('vertical_head_name');
                $verticalHeadUserId = session('vertical_head_user_id');
            }

            $applicationDetails = DB::table('incubation_process')
                ->where('startup_id', $request->application_id)
                ->first();
            $applicantDetails = DB::table('incubation_cofounder_details')
                ->where('startup_id', $applicationDetails->startup_id)
                ->select('email', 'name')
                ->first();
            $applicant_name = $applicantDetails->name;
            $applicant_email = $applicantDetails->email;
            if (Gate::allows('legal-team')) {
                // Retrieve the portfolio_vertical details from the session

                $legal_team_head_id = Session::get('legal_team_head_id');
                $legal_team_head_email = Session::get('legal_team_head_email');
                $legal_team_head_user_id = Session::get('legal_team_head_user_id');
                $legal_team_head_name = Session::get('legal_team_head_name');
            }
            $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();
            $year = now()->year;
            $internal_appRefNo = 'SIIC/INCU/' . $year . '/';
            $global_appRefNo = 'INCU/' . $year . '/';
            $lastRefNo = DB::table('incubation_master')->latest('id')->value('global_reference_no');

            if ($lastRefNo) {
                $expLastRefNo = explode("/", $lastRefNo);
                // If the year is the same...
                $incrementedValue = str_pad((int)$expLastRefNo[3] + 1, 5, '0', STR_PAD_LEFT);
                $internal_appRefNo .= $incrementedValue;
                $global_appRefNo .= $incrementedValue;
            } else {
                // If there are no records in the table...
                $internal_appRefNo .= '00001';
                $global_appRefNo .= '00001';
            }

            // Send mail L3 for final Approval
            $mail_data = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $request->application_id,
                'for_id' => $request->application_id,
                'name_to' => $applicant_name,
                'email_to' => $applicant_email,
                'email_cc1' => $verticalHeadEmail,
                'email_cc2' => $incubationManager->email,
                'email_cc3' => $legal_team_head_email,
                'email_subject' => 'DONOTREPLY - Application Approved-' . $request->ref_no,
                'email_body' => "Dear $applicant_name,<br><br>Your Application has been approved successfully.<br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];

            $sent_mail = DB::table('mail_data')->insert($mail_data);
            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request) {

                $toAddress = (string) $mail_data['email_to'];

                $message->to($toAddress);
                $message->bcc('oasiic@iitk.ac.in1')
                    ->bcc('it-dev@iitkfirst.com');
                $message->subject($mail_data['email_subject']);

                // Create a plain text part for the email body
                $textPart = new TextPart("
            Dear {$mail_data['name_to']},

            We're thrilled to inform you that your application has been successfully approved!

            Should you have any questions or require further assistance, please feel free to reach out to us. We're here to help.

            Warm Regards,
            Team SIIC
            ");
                $message->setBody($textPart);
                $message->cc($mail_data['email_cc1'], $mail_data['email_cc2'], $mail_data['email_cc3']);
            });
            // //Generate final Global and internal referance number.........

            $update = [
                'l3_final_action' =>  1,
                'final_l3_id' =>   Auth::user()->user_id,

            ];

            //////////////////////////////////////////
            $date1 = date('Y-m-d');
            $timestamp1 = strtotime($date1);
            $curr_year = date('Y', $timestamp1);

            /*  $date = $dateOfIncorporation;
            $timestamp = strtotime($date);
            $year = date('Y', $timestamp);
            $month = date('m', $timestamp);
    
            if ($month >= 4) {
                $financialYearStart = $year;
                $financialYearEnd = $year + 1;
            } else {
                $financialYearStart = $year - 1;
                $financialYearEnd = $year;
            }
    
            $financial_year=$financialYearStart . '-' . $financialYearEnd; */

            ///////////////////////////////////
            $updateForm = [
                'status' =>  'Incubated',
                'year_of_incubation' => date('Y')
            ];

            $IncubationPeriod = IncubationPeriod::updateOrCreate(
                ['startup_id' => $request->application_id], // Assuming startup_id is the foreign key related to the application_id
                ['year_of_incubation' => $curr_year]
            );
            /////////////////////////////////////////////////////////////////////
            $dateOfIncorporation = Incubation::where('id', $request->application_id)->pluck('date_of_incorporate')->first();
            if ($dateOfIncorporation) {
                $currentYear = date('Y');
                $currentMonth = date('m');

                // Calculate the financial year start based on the date_of_incorporation
                $timestamp = strtotime($dateOfIncorporation);
                $year = date('Y', $timestamp);
                $month = date('m', $timestamp);

                // Determine the starting financial year
                if ($month >= 4) {
                    $financialYearStart = $year;
                    $financialYearEnd = $year + 1;
                } else {
                    $financialYearStart = $year - 1;
                    $financialYearEnd = $year;
                }

                // Loop through financial years from the starting year to the current financial year
                while ($financialYearStart <= $currentYear) {
                    $financial_year = $financialYearStart . '-' . $financialYearEnd;

                    // Insert or update revenue data for each financial year
                    $revenue = Revenue::updateOrCreate(
                        [
                            'startup_id' => $request->application_id, // Assuming startup_id is the foreign key
                            'financial_year' => 'FY ' . $financial_year
                        ],

                    );

                    // Move to the next financial year
                    $financialYearStart++;
                    $financialYearEnd++;
                }
            }

            $update = DB::table('incubation_process')->where('startup_id', $request->application_id)->update($update);
            $update = DB::table('incubation_form')->where('id', $verticalName->startup_id)->update($updateForm);
            $insert = [
                'global_reference_no' => $internal_appRefNo,
                'internal_reference_no' => $global_appRefNo,
                'application_id' => $request->application_id,
            ];

            $insert = DB::table('incubation_master')->insert($insert);
            DB::commit();

            $this->logIncubationManagerSuccess('final_approval', (int) $request->application_id);

            //Alert::success('Application Finally Approved Successfully.', 'Success')->persistent(true);
            session()->flash('success_message', 'Application Finally Approved Successfully.');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            session()->flash('error_message', 'Application Final Approval failed');
            return redirect()->back();
        }
    }

    public function finalreject(Request $request)
    {

        // Fetch the vertical department
        $verticalData = DB::table('incubation_process')
            ->where('id', $request->application_id)
            ->first();

        if (!$verticalData) {
            // Handle the case where no data is found
            session()->flash('error_message', 'Application not found.');
            return redirect()->back();
        }

        $department = $verticalData->department;

        // Determine the last department value if multiple are present
        if (strpos($department, ',') !== false) {
            $departmentValues = explode(',', $department);
            $lastDepartment = end($departmentValues);
        } else {
            $lastDepartment = $department;
        }

        // Check permissions and retrieve session data if allowed
        if (Gate::forUser($request->user())->allows('vertical-head-by-department', $lastDepartment)) {
            $verticalHeadEmail = session('vertical_head_email');
            $verticalHeadName = session('vertical_head_name');
            $verticalHeadUserId = session('vertical_head_user_id');
        }

        // Fetch applicant details
        $applicantDetails = DB::table('incubation_cofounder_details')
            ->where('startup_id', $verticalData->startup_id)
            ->select('email', 'name')
            ->first();

        if (!$applicantDetails) {
            session()->flash('error_message', 'Applicant details not found.');
            return redirect()->back();
        }

        // Check legal team permissions and retrieve session data if allowed
        if (Gate::allows('legal-team')) {
            $legal_team_head_email = Session::get('legal_team_head_email');
        }

        // Get Incubation Manager's email
        $incubationManager = User::whereHas('roles', function ($query) {
            $query->where('name', 'Incubation Manager');
        })->first();

        $incubationManagerMail = $incubationManager ? $incubationManager->email : null;

        DB::beginTransaction();

        try {
            // Update the incubation process table
            $updateProcess = [
                'l3_final_action' => 2,
                'final_l3_id' => Auth::user()->user_id,
                'application_status' => '2', // Add this line to update the status to 'Rejected'
                'reason_for_rejection' => $request->reason

            ];
            $update = DB::table('incubation_process')->where('id', $request->startup_id)->update($updateProcess);
            DB::commit();

            // Update the incubation form table with 'Rejected' status
            $updateForm = [
                'status' => 'Rejected',
                'domain' => $lastDepartment, // Ensure vertical is also updated
            ];
            $FounderEmail_id = getFoundersEmailByStartupId($request->application_id);
            User::whereIn('email', $FounderEmail_id)->update(['status' => 'Inactive']);

            DB::table('incubation_form')->where('id', $verticalData->startup_id)->update($updateForm);

            // Prepare mail data
            // $mail_data = [
            //     'sender_id' => Auth::user()->user_id,
            //     'to_id' => $request->application_id,
            //     'for_id' => $request->application_id,
            //     'name_to' => $applicantDetails->name,
            //     'email_to' => $applicantDetails->email,
            //     'email_cc1' => $incubationManagerMail,
            //     'email_cc2' => $verticalHeadEmail ?? null,
            //     'email_cc3' => $legal_team_head_email ?? null,
            //     'email_subject' => 'DONOTREPLY - Incubation Application Rejected -' . $request->ref_no,
            //     'email_body' => "Dear {$applicantDetails->name},\n\nYour application has been rejected.\nReason For Rejection: {$request->reason}.\n\nKind Regards,\nTeam SIIC",
            //     'email_send_status' => "0",
            // ];

            // // Insert mail data
            // DB::table('mail_data')->insert($mail_data);

            // $token = Str::random(60);
            // Mail::send([], [], function ($message) use ($mail_data) {
            //     $toAddress = (string) $mail_data['email_to'];

            //     // Set recipient and bcc addresses
            //     $message->to($toAddress)
            //         ->bcc('oasiic@iitk.ac.in')
            //         ->bcc('it-dev@iitkfirst.com')
            //         ->subject($mail_data['email_subject']);

            //     // Create a plain text part for the email body

            //   $textPart = new TextPart("
            //   Dear {$mail_data['name_to']},

            //  We regret to inform you that your application has been rejected.

            //  If you need clarification or have any queries, please do not hesitate to contact us. We appreciate your understanding.

            //   Warm Regards,
            //   Team SIIC
            //   ");
            //       $message->setBody($textPart);

            //     // Add CC recipients if they exist
            //     $ccAddresses = array_filter([$mail_data['email_cc1'], $mail_data['email_cc2'], $mail_data['email_cc3']]);
            //     if (!empty($ccAddresses)) {
            //         $message->cc($ccAddresses);
            //     }
            // });
            // Send mail L3 for final Approval
            $mail_data = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $request->application_id,
                'for_id' => $request->application_id,
                'name_to' => $applicantDetails->name,
                'email_to' => $applicantDetails->email,
                'email_cc1' => $verticalHeadEmail,
                'email_cc2' => $incubationManager->email,
                'email_cc3' => $legal_team_head_email,
                'email_subject' => 'DONOTREPLY -Incubation Application Rejected-' . $request->ref_no,
                'email_body' => "Dear {$applicantDetails->name},\n\nYour application has been rejected.\nReason For Rejection: {$request->reason}.\n\nKind Regards,\nTeam SIIC",
                'email_send_status' => "0",
            ];

            $sent_mail = DB::table('mail_data')->insert($mail_data);
            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request) {

                $toAddress = (string) $mail_data['email_to'];

                $message->to($toAddress);
                $message->bcc('oasiic@iitk.ac.in1')
                    ->bcc('it-dev@iitkfirst.com');
                $message->subject($mail_data['email_subject']);

                // Create a plain text part for the email body
                $textPart = new TextPart("
Dear {$mail_data['name_to']},


We regret to inform you that your application has been rejected.

If you need clarification or have any queries, please do not hesitate to contact us. We appreciate your understanding.

Warm Regards,
Team SIIC
");
                $message->setBody($textPart);
                $message->cc($mail_data['email_cc1'], $mail_data['email_cc2'], $mail_data['email_cc3']);
            });
            DB::commit();

            $this->logIncubationManagerSuccess('final_rejection', (int) $verticalData->startup_id);

            session()->flash('success_message', 'Application Rejected.');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back();
        }
    }

    public function exportApprovedRejected(Request $request)
    {
        abort_unless(
            $request->user() && strtolower($request->user()->email) === 'pradeepk@iitkfirst.com',
            403
        );

        $validated = $request->validate([
            'from_month' => ['required', 'date_format:Y-m'],
            'to_month' => ['required', 'date_format:Y-m', 'after_or_equal:from_month'],
            'domain_filter' => ['nullable', 'boolean'],
            'eec_filter' => ['nullable', 'boolean'],
            'iec_filter' => ['nullable', 'boolean'],
            'domain' => ['nullable', 'required_if:domain_filter,1', 'string', 'max:255'],
        ]);

        $fromDate = Carbon::createFromFormat('Y-m', $validated['from_month'])->startOfMonth();
        $toDate = Carbon::createFromFormat('Y-m', $validated['to_month'])->endOfMonth();
        $filterByDomain = $request->boolean('domain_filter');
        $filterByEec = $request->boolean('eec_filter');
        $filterByIec = $request->boolean('iec_filter');
        $domain = $filterByDomain ? trim($validated['domain']) : null;
        $filterLabel = $domain ? Str::slug($domain, '_') : 'all_domains';

        if ($filterByEec) {
            $filterLabel .= '_eec_completed';
        }

        if ($filterByIec) {
            $filterLabel .= '_iec_completed';
        }

        $filename = sprintf(
            '%s_applications_from_%s_to_%s.xlsx',
            $filterLabel,
            $fromDate->format('Y_m'),
            $toDate->format('Y_m')
        );

        return Excel::download(
            new ApprovedRejectedApplicationsExport($fromDate, $toDate, $domain, $filterByEec, $filterByIec),
            $filename
        );
    }

    public function incubationApplication()
    {
        $programs = IncubationProgram::where('status', 1)->get();

        return view('incubation.incubationApplications', compact('programs'));
    }

    public function applicationsubmit1(Request $request)
    {

        try {
            $request->merge([
                'company_pan_number' => strtoupper(trim((string) $request->company_pan_number)),
                'cin_field' => strtoupper(trim((string) $request->cin_field)),
                'company_name' => trim((string) $request->company_name),
                'website_link' => trim((string) $request->website_link),
                'video_url_link' => trim((string) $request->video_url_link),
                'partner_pan' => array_map(fn ($value) => strtoupper(trim((string) $value)), $request->input('partner_pan', [])),
                'partner_email' => array_map(fn ($value) => strtolower(trim((string) $value)), $request->input('partner_email', [])),
            ]);

            $request->validate([
                'applicant_type' => 'required|in:Company,Individual',
                'images' => 'nullable|image|mimes:png,jpg,jpeg|max:512',
                'company_name' => 'required|string|max:250',
                'cin_field' => ['nullable', 'required_if:applicant_type,Company', 'regex:/^[A-Z0-9]{21}$/'],
                'company_pan_number' => ['nullable', 'required_if:applicant_type,Company', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/'],
                'company_full_address' => 'required|string|max:450',
                'already_incubated' => 'required|in:yes,no',
                'year' => 'nullable|required_if:already_incubated,yes|date|before_or_equal:today',
                'incubated_name' => 'nullable|required_if:already_incubated,yes|string|max:250',
                'iitk_alumni' => 'required|in:Alumni,FEP,External',
                'already_incubated_program' => 'required|in:yes,no',
                'program_name' => 'nullable|required_if:already_incubated_program,yes|string|max:255|exists:incubation_program,name',
                'website_link' => 'nullable|url:http,https|max:450',

                'partner_name' => 'required|array|min:2|max:10',
                'partner_name.*' => 'required|string|max:250',
                'partner_contactNumber' => 'required|array|min:2|max:10',
                'partner_contactNumber.*' => ['required', 'regex:/^[6-9][0-9]{9}$/', 'distinct'],
                'partner_email' => 'required|array|min:2|max:10',
                'partner_email.*' => 'required|email:rfc|max:255|distinct',
                'partner_pan' => 'required|array|min:2|max:10',
                'partner_pan.*' => ['required', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/', 'distinct', 'unique:incubation_cofounder_details,pan_no'],
                'partner_linkedIn' => 'nullable|array|max:10',
                'partner_linkedIn.*' => 'nullable|url:http,https|max:500',
                'partner_cv' => 'required|array|min:2|max:10',
                'partner_cv.*' => 'required|file|mimes:pdf|max:1024',
                'partner_kyc' => 'required|array|min:2|max:10',
                'partner_kyc.*' => 'required|file|mimes:pdf|max:1024',

                'problem_headline' => 'required|string|max:450',
                'solution_description' => 'required|string|max:3000',
                'company_vision' => 'required|string|max:1500',
                'business_model' => 'required|string|max:1500',
                'intellectual_property' => 'required|string|max:500',
                'business_potential' => 'required|string|max:500',
                'company_sectors' => 'required|string|max:500',
                'investment_interest' => 'required|string|max:1500',
                'exit_offer' => 'required|string|max:3000',
                'suitable_reason' => 'required|string|max:1500',
                'source' => 'nullable|array|max:20',
                'source.*' => 'nullable|string|max:250',
                'equity' => 'nullable|array|max:20',
                'equity.*' => 'nullable|integer|min:0|max:9999999999',
                'debt' => 'nullable|array|max:20',
                'debt.*' => 'nullable|integer|min:0|max:9999999999',
                'grant' => 'nullable|array|max:20',
                'grant.*' => 'nullable|integer|min:0|max:9999999999',
                'specific_support_needed' => 'required|string|max:1500',
                'video_url_link' => 'required|url:http,https|max:1500',
                'presentation_file' => 'required|file|mimes:pdf|max:5120',
                'info_file' => 'required|file|mimes:pdf|max:3072',
            ], [
                'cin_field.regex' => 'Please enter a valid 21-character CIN.',
                'company_pan_number.regex' => 'Please enter a valid company PAN (for example, ABCDE1234F).',
                'partner_pan.*.regex' => 'Each founder PAN must be in the format ABCDE1234F.',
                'partner_pan.*.unique' => 'This founder PAN is already registered with an incubation application.',
                'partner_pan.*.distinct' => 'Each founder must have a different PAN.',
                'partner_contactNumber.*.regex' => 'Each founder contact number must be a valid 10-digit Indian mobile number.',
                'partner_contactNumber.*.distinct' => 'Each founder must have a different contact number.',
                'partner_email.*.distinct' => 'Each founder must have a different email address.',
                'partner_cv.*.max' => 'Each founder CV must not exceed 1 MB.',
                'partner_kyc.*.max' => 'Each founder KYC file must not exceed 1 MB.',
                'video_url_link.url' => 'Please enter a valid video URL beginning with http:// or https://.',
                'website_link.url' => 'Please enter a valid website URL beginning with http:// or https://.',
            ]);

            $founderCount = count($request->input('partner_name', []));
            foreach (['partner_contactNumber', 'partner_email', 'partner_pan', 'partner_cv', 'partner_kyc'] as $founderField) {
                $fieldValues = in_array($founderField, ['partner_cv', 'partner_kyc'], true)
                    ? $request->file($founderField, [])
                    : $request->input($founderField, []);
                if (count($fieldValues) !== $founderCount) {
                    throw ValidationException::withMessages([
                        $founderField => 'Please complete all details for every founder.',
                    ]);
                }
            }

            $i = 0;
            $noc_file = null;
            $info_file = null;
            $coFounders = [];
            $newFileName = null;
            $company_logo_filename = null;
            $year = now()->year;
            $month = now()->format('m');
            $application_status = 0;
            $apply_date = date("Y-m-d");
            $noc_filename = null;
            $presentation_filename = null;
            $info_filename = null;
            // Log::info("inside IncubationController-->controller applicationsubmit-->function");

            //*********************Generate Referance number******************************************************//
            $appRefNo = 'SIIC/STRAPP/' . $year . '/';
            $lastRefNo = Incubation::latest('id')->value('incubation_ref_no');

            if ($lastRefNo) {
                $expLastRefNo = explode("/", $lastRefNo);
                // If the year is the same...
                if ($year == $expLastRefNo[2]) {
                    $incrementedValue = str_pad((int) $expLastRefNo[3] + 1, 5, '0', STR_PAD_LEFT);
                    $appRefNo .= $incrementedValue;
                } else {
                    // If the current year is different or the last entry is from the previous year...
                    $appRefNo .= '00001';
                }
            } else {
                // If there are no records in the table......
                $appRefNo .= '00001';
            }

            //*********************End Generate Referance number******************************************************//

            //***********************Move files to the appropriate folders after successful database insertion************//

            $appRefNoCleaned = str_replace('/', '_', $appRefNo);


            $company_logo = $request->file('images');
            if ($company_logo !== null && $company_logo->isValid()) {
                $extension = $company_logo->extension();
                $company_logo_filename = $appRefNoCleaned . '_Company_Logo' . '.' . $extension;
                $company_logo->storeAs('public/uploads/incubationApplication/incubation_documents', $company_logo_filename);
            }

            // Move CV files
            $cvFiles = $request->file('partner_cv');
            $kycFiles = $request->file('partner_kyc');

            // Move NOC file
            $file = $request->file('incubated_noc');
            if ($file !== null && $file->isValid()) {
                $extension = $file->extension();
                $noc_filename = $appRefNoCleaned . '_NOC' . '.' .  $extension;
            }

            // Move Presentation file
            $presentationFile = $request->file('presentation_file');
            if ($presentationFile !== null && $presentationFile->isValid()) {
                $extension = $presentationFile->extension();
                $presentation_filename =  $appRefNoCleaned . '_PRESENTATION'  . '.' . $extension;
            }

            // Move Information file
            $infoFile = $request->file('info_file');
            if ($infoFile !== null && $infoFile->isValid()) {
                $extension = $infoFile->extension();
                $info_filename =  $appRefNoCleaned  . '_INFORMATION' . "." .  $extension;
            }
            //*********************** End Move files to the appropriate folders after successful database insertion************//

            $pdfPath = asset('public/storage/uploads/incubationApplication/');
            $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
            if ($file !== null && $file->isValid()) {

                $noc_file = $pathWithoutDomain . '/' . $noc_filename;
            }
            $presentation_file = $pathWithoutDomain . '/' . $presentation_filename;
            if ($infoFile !== null && $infoFile->isValid()) {

                $info_file = $pathWithoutDomain . '/' . $info_filename;
            }

            DB::beginTransaction();
            //********** Post Fields************//
            $Incubation = new Incubation;
            $Incubation->incubation_ref_no   = $appRefNo;
            $Incubation->already_incubated  = $request->already_incubated;
            $Incubation->status  = 'New Application';
            $Incubation->applicant_type = $request->applicant_type;
            $Incubation->apply_date  = $apply_date;
            $Incubation->incubated_name  = $request->incubated_name;
            /*             $Incubation->incubated_noc  = $noc_filename;
 */
            $Incubation->incubated_details  = $request->incubated_details;
            $Incubation->cin  = $request->cin_field;
            $Incubation->company_pan = $request->company_pan_number;
            $Incubation->startup_name  = $request->company_name;
            $Incubation->mobile_number  = $request->contact_number;
            $Incubation->registered_office_address  = $request->company_full_address;
            $Incubation->city  = $request->city;
            /*             $Incubation->state  = $request->state;
 */
            $Incubation->pincode  = $request->pincode;
            $Incubation->problem_headline  = $request->problem_headline;
            $Incubation->solution_description  = $request->solution_description;
            $Incubation->company_vision  = $request->company_vision;
            $Incubation->business_model  = $request->business_model;
            $Incubation->intellectual_property  = $request->intellectual_property;
            $Incubation->potential_of_business  = $request->business_potential;
            $Incubation->sector  = $request->company_sectors;
            $Incubation->investment_interest  = $request->investment_interest;
            $Incubation->exit_offer  = $request->exit_offer;
            $Incubation->suitable_reason  = $request->suitable_reason;
            //$Incubation->stage_of_startup  = '';
            $Incubation->amount_funding_raised  = $request->amount_funding_raised;
            $Incubation->received_debt_equity  = $request->received_debt_equity;
            $Incubation->amount_debt_equity  = $request->amount_debt_equity;
            $Incubation->specific_support_needed  = $request->specific_support_needed;
            $Incubation->video_url_link  = $request->video_url_link;
            //   $Incubation->presentation_file = $presentation_filename;
            //  $Incubation->information_file = $info_filename;
            //   $Incubation->year_of_incorporation = $request->year;
            $Incubation->date_of_incorporate = $request->year ?: null;
            $Incubation->year_of_incorporation = $request->year
                ? date('Y', strtotime($request->year))
                : null;

            $Incubation->website = $request->website_link;
            $Incubation->company_logo = $company_logo_filename;
            $Incubation->iitk_alumni = $request->iitk_alumni;

            $Incubation->save();

            //Get last Id of Application submitted;
            $id = $Incubation->id;
            $insert = [
                'startup_id' => $id,
            ];
            $insert = DB::table('incubation_process')->insert($insert);

            //*********************** */ Insert co-founder details using Eloquent*************************************
            /*   $messages = [
                'partner_pan.*.unique' => 'Pan No - :input has already been taken.',
                'partner_pan.*.regex' => 'Pan No - :input format is invalid. Please enter a valid PAN number.',
            ];
            $request->validate([
                'partner_pan.*' => 'required|string|max:10|unique:incubation_cofounder_details,pan_no|regex:/[A-Z]{5}\d{4}[A-Z]/',
            ], $messages); */

            $cvFiles = $request->file('partner_cv');
            $kycFiles = $request->file('partner_kyc');

            if ($cvFiles !== null && is_array($cvFiles)) {
                foreach ($cvFiles as $index => $cvFile) {
                    if ($cvFile !== null && $cvFile->isValid()) {
                        $extension = $cvFile->extension();

                        if (isset($kycFiles[$index]) && $kycFiles[$index]->isValid()) {
                            $kycFile_extension = $kycFiles[$index]->extension();
                            $newFileName = $appRefNoCleaned . '_CV_' . ($index + 1) . '.' . $extension;
                            $kycFileName = $appRefNoCleaned . '_KYC_' . ($index + 1) . '.' . $kycFile_extension;

                            $coFounder = [
                                'name' => $request->partner_name[$index],
                                'contact_number' => $request->partner_contactNumber[$index],
                                'email' => $request->partner_email[$index],
                                'pan_no' => $request->partner_pan[$index],
                                'cv' => $newFileName,
                                'kyc' => $kycFileName,
                                'linkedin_profile_url' => $request->partner_linkedIn[$index] ?? null,
                            ];
                            $coFounders[] = $coFounder;

                            // Move the file to the desired location
                            $cvFile->storeAs('public/uploads/incubationApplication/incubation_documents', $newFileName);
                            $kycFiles[$index]->storeAs('public/uploads/incubationApplication/incubation_documents', $kycFileName);
                            $presentationFile->storeAs('public/uploads/incubationApplication/incubation_documents', $presentation_filename);
                        }
                    }
                }
            }


            foreach ($coFounders as $coFounder) {
                $coFounder['startup_id'] =  $id;
                IncubationCofounderDetail::create($coFounder);
            }
            //******************End Insert co-founder details using Eloquent**********************************************//

            //*********************** */Insert In Incubation Financials***************************************************//
            $fundingSources = $request->input('source', []);
            for ($j = 0; $j < count($fundingSources); $j++) {
                $equityAmount = (int) $request->input("equity.$j", 0);
                $debtAmount = (int) $request->input("debt.$j", 0);
                $grantAmount = (int) $request->input("grant.$j", 0);
                if (!$fundingSources[$j] && $equityAmount === 0 && $debtAmount === 0 && $grantAmount === 0) {
                    continue;
                }
                $data = [
                    'startup_id' => $id,
                    'source' => $fundingSources[$j],
                    'equity' => $equityAmount,
                    'debt' => $debtAmount,
                    'fund_grant' => $grantAmount,
                ];
                Log::info("Inside Incubation Financials foreach" . $request->partner_email[0]);

                // Insert the data into the database
                IncubationFinancialDetails::create($data);
            }

            //******************End Insert co-founder details using Eloquent**********************************************//
            StartupDocument::create([
                'startup_id' => $id,
                'pitch_deck' => $presentation_file,
                'additional_info_file' => $info_file,
            ]);
            IncubationPeriod::create([
                'startup_id' => $id,

            ]);

            if ($request->already_incubated_program == 'yes') {

                Program::create([
                    'startup_id' => $id,
                    'name' => $request->program_name,
                ]);
                // Find and update records where startup_id matches the given $id
                /*  IncubationProcess::where('startup_id', $id)->update([
                    'department' => "Not Assigned",
                    //'assigned_vertical_head_id' => $verticalHeadUserId, // Uncomment if needed
                    'assigned_vertical_head_action' => 1,
                    'switched_vertical_head_action' => 1,
                    'feedback_status' => 1,
                    'feedback_override_status' => 1,
                    'l3_action' => 1,
                    'equity_revenue_sharing_action' => 2,
                    'equity_revenue_sharing' => ',',
                    'application_status' => 1
                ]); */

                // Find and update records where startup_id matches the given $id
                Incubation::where('id', $id)->update([
                    'domain' => "Not Assigned",
                ]);
            }


            //////////////////////////////Send MAil///////////////////////////


            $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();

            // Store the Incubation Manager user data in session if found
            if ($incubationManager) {
                $incubationManagerUser_id = $incubationManager->user_id;
                $incubationManager_email = $incubationManager->email;
                $incubationManager_name = $incubationManager->name;
            }


            // dd($incubationManager_email);

            $existingUser = User::where('email', $request->partner_email[0])->first();

            if (!$existingUser) {
                Log::info("before toastr " . $request->partner_email[0]);
                $this->insertUser($request);
            } elseif (($existingUser && $existingUser->status === 'Inactive')) {
                User::where('email', $request->partner_email[0])->update([
                    'status' => 'Active',
                    'name' => $request->partner_name[0]
                ]);
            }

            $partner = User::where('email', $request->partner_email[0])->first();


            $mail_data = [
                'sender_id' => $id,
                'to_id' => $partner->user_id,
                'for_id' => $id,
                'name_to' => $request->partner_name[0],
                'email_to' => $request->partner_email[0],
                'email_subject' => 'DONOTREPLY - Incubation Application -' . $appRefNo . '- Confirmation',
                'email_body' => "Dear <b>" . $request->partner_name[0] . ",</b><br><br>Your application has been submitted successfully for processing.<br>Application Reference No - $appRefNo.<br>To check the status of your application, you can log in using the following credentials:
                    - Email: {$request->partner_email[0]}
                    - Password: {$request->partner_contactNumber[0]}" . "<br>Click the following link to log in and check the status: https://incubate.siicincubator.com/ <br>If you encounter any issues or have any queries, please feel free to contact us. Your cooperation is appreciated.<br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];

            $sent_mail = DB::table('mail_data')->insert($mail_data);
            $token = Str::random(60);
            try {
                if (app()->environment('local')) {
                    Log::info('Application confirmation email skipped in local environment.', [
                        'application_reference' => $appRefNo,
                        'recipient' => $mail_data['email_to'],
                    ]);
                } else {
                    Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request, $appRefNo) {

                        $toAddress = (string) $mail_data['email_to'];

                        $message->to($toAddress);
                        $message->bcc('it-dev@iitkfirst.com');

                        $message->subject($mail_data['email_subject']);

                        // Create a plain text part for the email body
                        $textPart = new TextPart("
Dear {$mail_data['name_to']},

We are pleased to confirm that your application has been successfully submitted for processing with Application Reference No. $appRefNo.

To check the status of your application, you can log in using the following credentials:
- Email: {$request->partner_email[0]}
- Password: {$request->partner_contactNumber[0]}

Click the following link to log in and check the status: https://incubate.siicincubator.com/

If you encounter any issues or have any queries, please feel free to contact us. Your cooperation is appreciated.

Kind Regards,
Team SIIC
");

                        $message->setBody($textPart);
                    });
                }
            } catch (\Throwable $mailException) {
                Log::warning('Application saved, but applicant confirmation email could not be sent.', [
                    'application_reference' => $appRefNo,
                    'error' => $mailException->getMessage(),
                ]);
            }

            // Send email to portfolio team
            $mail_data = [
                'sender_id' => $id,
                'to_id' => $incubationManagerUser_id,
                'for_id' => $id,
                'name_to' => $incubationManager_name,
                'email_to' => $incubationManager_email,
                'email_subject' => 'DONOTREPLY - Incubation Application -' . $appRefNo . '- Confirmation',
                'email_body' => "Dear <b>$incubationManager_name,</b><br><br>An application Reference No - $appRefNo  has been submitted. You are requested to take action as needful by click at https://incubate.siicincubator.com/ <br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];


            $sent_mail = DB::table('mail_data')->insert($mail_data);

            $token = Str::random(60);
            try {
                if (app()->environment('local')) {
                    Log::info('Incubation Manager notification email skipped in local environment.', [
                        'application_reference' => $appRefNo,
                        'recipient' => $mail_data['email_to'],
                    ]);
                } else {
                    Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request, $appRefNo) {

                        $toAddress = (string) $mail_data['email_to'];

                        $message->to($toAddress);

                        $message->subject($mail_data['email_subject']);

                        $textPart = new TextPart("
Dear {$mail_data['name_to']},

An Incubation application with Reference No. $appRefNo has been submitted. 

You are requested to take the necessary action by logging in [here] https://incubate.siicincubator.com/

If you have any questions or need further assistance, please feel free to contact us. Your cooperation is appreciated.

Kind Regards,
Team SIIC
");

                        $message->setBody($textPart);
                    });
                }
            } catch (\Throwable $mailException) {
                Log::warning('Application saved, but Incubation Manager email could not be sent.', [
                    'application_reference' => $appRefNo,
                    'error' => $mailException->getMessage(),
                ]);
            }

            /*  if ($company_logo !== null && $company_logo->isValid()) {
                $file->storeAs('public/uploads/incubationApplication', $company_logo_filename);
            } */
            DB::commit();
            // Move NOC file
            if ($file !== null && $file->isValid()) {

                $file->storeAs('public/uploads/incubationApplication/incubation_documents', $noc_filename);
            }
            // Move Presentation file

            $presentationFile->storeAs('public/uploads/incubationApplication/incubation_documents', $presentation_filename);

            // Move Information file
            if ($infoFile !== null && $infoFile->isValid()) {
                $infoFile->storeAs('public/uploads/incubationApplication/incubation_documents',  $info_filename);
            }
        } catch (ValidationException $e) {

            $errorsString = '';

            foreach ($e->errors() as $fieldErrors) {
                foreach ($fieldErrors as $error) {
                    $errorsString .= $error . ', ';
                }
            }

            // Remove the trailing comma and space
            $errorsString = rtrim($errorsString, ', ');

            Log::error("Validation error in input field: " . $errorsString);
            session()->flash('error_message', $errorsString);
            // Retrieve input data
            $inputData = $request->all();
            return redirect()->back()->withErrors($e->errors())->withInput($inputData);
        } catch (\Illuminate\Database\QueryException $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            // Check if it's a duplicate entry error
            /*  if (strpos($e->getMessage(), 'Integrity constraint violation') !== false) {
                // Extract the duplicate entry value from the error message
                $errorMessage = $e->getMessage();
                $startPos = strpos($errorMessage, "'");
                $endPos = strpos($errorMessage, "'", $startPos + 1);
                $duplicateValue = substr($errorMessage, $startPos + 1, $endPos - $startPos - 1);

                // Create a user-friendly message
                $userFriendlyMessage = "The value '{$duplicateValue}' already exists. Please enter a unique value.";

                // Log the error
                Log::error($userFriendlyMessage);

                // Flash the user-friendly message to the session
                session()->flash('error_message', $userFriendlyMessage);
                $inputData = $request->all();
                return redirect()->back()->withErrors($e->getMessage())->withInput($inputData);
            } */ //else {
            // Handle other query exceptions
            $errorMessage = (($e->errorInfo[1] ?? null) === 1062)
                ? 'This application contains information that is already registered. Please check the founder PAN and email details.'
                : 'We could not save the application. Please verify all entered information and try again.';
            Log::error($errorMessage);
            session()->flash('error_message', $errorMessage);
            Log::error("Database Query Exception: " . $e->getMessage());

            return redirect()->back()->withInput($request->except([
                'images', 'partner_cv', 'partner_kyc', 'presentation_file', 'info_file',
            ]));
            //  }
        } catch (\Exception $e) {
            // Handle other exceptions
            $errorMessage = 'An unexpected error occurred.';
            Log::error($errorMessage);
            session()->flash('error_message', $errorMessage);
            Log::error("An Error Exception: " . $e->getMessage());

            DB::rollback();
            return redirect()->back();
        }
        $programs = IncubationProgram::where('status', 1)->get();

        // Log::info("before final Application has been submitted successfully");
        session()->flash('success_message', 'Application has been submitted successfully.');
        return view('incubation.incubationApplications', compact('programs'));
    }
    /**
     * Show the incubations dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function incubationDashboard()
    {
        // Get the count of records in the incubation_form table
        $applicationsReceived = DB::table('incubation_form')->count();

        // Pass the count to the view
        return view('incubation.incubationdashboard', compact('applicationsReceived'));
    }

    public function addUser(Request $request, $db)
    {
        try {

            $user = $this->insertUser($request);
            DB::commit();

            return redirect()->back()->with('success_message', 'Application has been submitted successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back()->withErrors(['error_message' => 'An error occurred.']);
        }
    }
    public function uploadSelectedDocuments(Request $request)
    {
        try {
            Log::info('Request Data:', ['data' => $request->all()]);

            // Fetch incubation details
            $incubationDetails = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.application_id')
                ->where('incubation_process.id', $request->application_id)
                ->select('*')
                ->orderByDesc('incubation_form.id')
                ->get();

            $company = $incubationDetails[0]->company_name;
            $appRefNoCleaned = str_replace('/', '_', $request->ref_no);

            // Define the file keys and their respective upload paths
            $fileKeys = [
                'annexure_1' => 'Annexure_1',
                'info_file' =>  'INFORMATION',
                'annexure_2' => 'Annexure_2',
                'project_details' => 'eec_info',
                'draft_agreement' => 'Draft_Agreement',
                'aoa_upload' => 'AOA',
                'upload_moa' => 'MOA',
                'upload_coi' => 'COI',
                'mgt_fields' => 'MGT_Fields',
                'upload_kyc' => 'KYC',
                'upload_inc' => 'INC_20',
                'declr_paidup' => 'declr_paidup',
            ];

            $filesPresent = false;

            foreach ($fileKeys as $inputName => $fileLabel) {

                if ($request->hasFile($inputName)) {
                    $files = $request->file($inputName);

                    // Check if it is an array of files
                    if (is_array($files)) {
                        foreach ($files as $file) {
                            if ($file->isValid()) {
                                $extension = $file->extension();
                                $filename = $appRefNoCleaned . '_' . $fileLabel . '.' . $extension;
                                $file->storeAs('public/uploads/incubationApplication/startup_documents', $filename);
                                $filesPresent = true;
                            } else {
                                Log::error("{$fileLabel} file upload failed. Error code: " . $file->error());
                            }
                        }
                    } else {
                        // Single file upload
                        if ($files->isValid()) {
                            $extension = $files->extension();
                            $filename = $appRefNoCleaned . '_' . $fileLabel . '.' . $extension;
                            $files->storeAs('public/uploads/incubationApplication/startup_documents', $filename);
                            $filesPresent = true;
                        } else {
                            Log::error("{$fileLabel} file upload failed. Error code: " . $files->error());
                        }
                    }
                }
            }

            if (!$filesPresent) {
                session()->flash('warning_message', 'Upload at least one document.');
                return redirect()->back();
            }

            // Send notification email
            $this->sendNotificationEmail($request, $company);

            session()->flash('success_message', 'Document Upload Successfully.');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back();
        }
    }


    private function sendNotificationEmail(Request $request, $company)
    {
        //   $appRefNoCleaned = str_replace('/', '_', $request->ref_no);

        $legal_team_head_id = Session::get('legal_team_head_id');
        $legal_team_head_email = Session::get('legal_team_head_email');
        $legal_team_head_user_id = Session::get('legal_team_head_user_id');
        $legal_team_head_name = Session::get('legal_team_head_name');

        $verticalHeadEmail = session('vertical_head_email');
        $verticalHeadName = session('vertical_head_name');
        $incubationManager = User::whereHas('roles', function ($query) {
            $query->where('name', 'Incubation Manager');
        })->first();
        $incubationManager_email = $incubationManager ? $incubationManager->email : '';

        $mail_data = [
            'sender_id' => Auth::user()->user_id,
            'to_id' => $legal_team_head_user_id,
            'for_id' => $request->application_id,
            'name_to' => $legal_team_head_name,
            'email_to' => $legal_team_head_email,
            'email_cc1' => $verticalHeadEmail,
            'email_cc2' => $incubationManager_email,
            'email_subject' => 'DONOTREPLY - Documents Uploaded By Applicants for - ' . $request->ref_no,
            'email_body' => "Dear $legal_team_head_name,<br><br>I have uploaded the documents for $company. Please take the required action by clicking the following link: https://incubate.siicincubator.com/ <br><br>Kind Regards,<br>Team SIIC",
            'email_send_status' => "0",
        ];

        DB::table('mail_data')->insert($mail_data);
        $token = Str::random(60);
        Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data) {
            $toAddress = (string) $mail_data['email_to'];
            $message->to($toAddress);
            //  $message->bcc('it-dev@iitkfirst.com');
            $message->bcc('it-dev@iitkfirst.com');
            $message->subject($mail_data['email_subject']);

            $textPart = new TextPart("
            Dear {$mail_data['name_to']},

            Greetings!

            The applicant has successfully uploaded the necessary documents for {$mail_data['name_to']}. 

            Kindly take the required action by clicking on the following link: https://incubate.siicincubator.com/

            If you require any further information or assistance, please feel free to contact us. Your cooperation is highly appreciated.

            Warm Regards,
            Team SIIC
        ");

            $message->setBody($textPart);
            $message->cc($mail_data['email_cc1'], $mail_data['email_cc2']);
        });
    }



    private function insertUser(Request $request)
    {


        $image_name = "photo_defaults.jpg";
        // Log::info("Inside insertUser function after applicationsubmit1 and addUser  function call.");
        $dt = Carbon::now();
        $user = new User;
        $user->name = $request->partner_name['0'];
        $user->email = $request->partner_email['0'];
        $user->join_date = $dt;
        $user->phone_number = $request->partner_contactNumber['0'];
        $user->role_name = 'Incubatees';
        $user->status = 'Active';
        $user->avatar = $image_name;

        // Set the password to the contact number
        $user->password = Hash::make($request->partner_contactNumber['0']);

        $user->save();
        $user->roles()->attach('4');


        return $user;
    }

    //////////////////////////////////////////////Functions are being used in the process//////////////////////////////////////////////////


    private function getApplicantDetails($id)
    {
        return DB::table('incubation_cofounder_details')
            ->where('startup_id', $id)
            ->select('email', 'name')
            ->first();
    }

    public function startup_PDF($filename)

    {
        //  Log::info('@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@', ['applicationId' => $applicationId]);

        // print_r($filename);  echo"------------------";
        // return;
        $path = 'public/uploads/incubationApplication/startup_documents/' . $filename;
        // Check if the file exists
        if (!Storage::exists($path)) {
            abort(404);
        }

        $file = Storage::get($path);
        $type = Storage::mimeType($path);

        $response = response()->make($file, 200);
        $response->header("Content-Type", $type);

        return $response;
    }

    public function downloadGraduationCertificate($startupId)
    {
        $filename = DB::table('startup_documents')
            ->where('startup_id', $startupId)
            ->value('graduation_certificate');

        if (empty($filename)) {
            abort(404, 'Graduation certificate not found.');
        }

        $filename = basename($filename);
        $path = 'public/uploads/incubationApplication/startup_documents/' . $filename;

        if (!Storage::exists($path)) {
            abort(404, 'Graduation certificate file not found.');
        }

        return Storage::download($path, $filename);
    }

    public function legal_PDF($filename)
    {
        $path = 'public/uploads/incubationApplication/legal_documents/' . $filename;
        // Check if the file exists
        if (!Storage::exists($path)) {
            abort(404);
        }

        $file = Storage::get($path);
        $type = Storage::mimeType($path);

        $response = response()->make($file, 200);
        $response->header("Content-Type", $type);

        return $response;
    }

    public function saveRejectionReason(Request $request)
    {
        //Log::info('Application ID---------------------------------------------:----------------------------');

        $validatedData = $request->validate([
            'application_id' => 'required|integer',
            'rejection_reason' => 'nullable|string',
            'doc_name' => 'required|string' // Validate document name as required
        ]);

        $applicationId = $validatedData['application_id'];
        $rejectionReason = $validatedData['rejection_reason'] ?? '';
        $docName = $validatedData['doc_name'];

        // Construct the formatted reason
        //Log::info('Application ID:----------------------------', ['applicationId' => $request->ref_no]);
        $id = IncubationProcess::where('startup_id', $applicationId)->value('id');
        // dd($id);

        $coFounderDetails = IncubationCofounderDetail::where('startup_id', $applicationId)->get(['name', 'email']);
        $coFounderNames = [];
        $coFounderEmails = [];
        $coFounderUserIds = [];

        foreach ($coFounderDetails as $coFounderDetail) {
            $coFounderNames[] = $coFounderDetail->name;
            $coFounderEmails[] = $coFounderDetail->email;

            $coFounder = DB::table('users')
                ->where('email', $coFounderDetail->email)
                ->value('user_id'); // Fetch the 'user_id' column

            if ($coFounder) {
                $coFounderUserIds[] = $coFounder;
            } else {
                $coFounderUserIds[] = null; // Handle the case where the user is not found
            }

            //    Log::info('Co-Founder Details:', ['name' => $coFounderDetail->name, 'email' => $coFounderDetail->email]);
        }

        $formattedReason = "$docName: $rejectionReason";

        try {
            DB::beginTransaction();

            // Fetch the existing rejection reasons from incubation_process table
            $existingReasons = DB::table('incubation_process')
                ->where('startup_id', $applicationId)
                ->value('unsatifaction_reason');

            // Split existing reasons into an array and check for existing doc_name
            $reasonsArray = $existingReasons ? explode(', ', $existingReasons) : [];
            $updatedReasonsArray = [];
            $docFound = false;

            foreach ($reasonsArray as $reason) {
                if (strpos($reason, "$docName:") === 0) {
                    $updatedReasonsArray[] = $formattedReason;
                    $docFound = true;
                } else {
                    $updatedReasonsArray[] = $reason;
                }
            }

            if (!$docFound) {
                $updatedReasonsArray[] = $formattedReason;
            }

            // Combine the updated reasons back into a single string
            $combinedReasons = implode(', ', $updatedReasonsArray);

            // Update the incubation_process table with the new formatted reasons
            DB::table('incubation_process')
                ->where('startup_id', $applicationId)
                ->update([
                    'unsatifaction_reason' => $combinedReasons,
                    'document_satisfaction_status' => '2' // Assuming this indicates unsatisfied status
                ]);

            DB::commit();
            if (Gate::allows('legal-team')) {
                // Retrieve the portfolio_vertical details from the session

                $legal_team_head_id = Session::get('legal_team_head_id');
                $legal_team_head_email = Session::get('legal_team_head_email');
                $legal_team_head_user_id = Session::get('legal_team_head_user_id');
                $legal_team_head_name = Session::get('legal_team_head_name');
            }
            if (!empty($coFounderEmails)) {
                // Select the first co-founder dynamically
                $firstIndex = 0; // First co-founder in the list

                //   Log::info('Co-Founder Details:', ['name' => $coFounderEmails[$firstIndex], 'email' => $coFounderEmails[$firstIndex]]);

                if ($coFounderUserIds[$firstIndex] !== null) {
                    $mailData = [
                        'sender_id' => Auth::user()->user_id,
                        'to_id' => $coFounderUserIds[$firstIndex], // Use the first co-founder's user_id
                        'for_id' => $applicationId,
                        'name_to' => $coFounderNames[$firstIndex],
                        'email_to' => $coFounderEmails[$firstIndex],
                        'email_subject' => 'DONOTREPLY - Request for the document - ' . $request->ref_no,
                        'email_body' => "Dear " . $coFounderNames[$firstIndex] . ",<br><br> Incubation Application Reference No - " . $request->ref_no . " has been assigned to you. Please take necessary action by clicking the following link: https://incubate.siicincubator.com/ <br><br>Kind Regards,<br>Team SIIC",
                        'email_send_status' => "0",
                    ];

                    // Insert mail data into database
                    DB::table('mail_data')->insert($mailData);

                    $token = Str::random(60);

                    Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request, $formattedReason) {
                        $message->to($mailData['email_to']);
                        $message->bcc('it-dev@iitkfirst.com');
                        $message->subject($mailData['email_subject']);

                        $textPart = new TextPart("
            Dear {$mailData['name_to']},
            
            We hope this message finds you well.
            
            Incubation Application Reference No. {$request->ref_no} has been assigned to you. We request you to re-upload the documents as per the comments below:
            
            Documents and Comments:
            {$formattedReason}
            
            Please take the necessary action by accessing the following link: https://incubate.siicincubator.com/
            
            Warm Regards,
            Team SIIC
            ", 'text/html');

                        $message->setBody($textPart);

                        // Add CC recipients if provided in mailData
                        if (!empty($mailData['email_cc1'])) {
                            $message->cc($mailData['email_cc1']);
                        }
                        if (!empty($mailData['email_cc2'])) {
                            $message->cc($mailData['email_cc2']);
                        }
                    });
                }
            }

            DB::commit();
            session()->flash('success_message', 'Request Submitted Successfully.');

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to save rejection reasons:', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error_message', 'Failed to save rejection reasons: ' . $e->getMessage());
        }
    }


    // for multiple inputs ---------------Start 
    public function requestDocuments(Request $request, $application_id)
    {
        try {
            DB::beginTransaction();

            // Retrieve the documents from the request
            $documents = $request->input('documents');

            // Fetch the existing rejection reasons from incubation_process table
            $existingReasons = DB::table('incubation_process')
                ->where('application_id', $application_id)
                ->value('unsatifaction_reason');

            // Combine existing reasons and new documents, ensuring no duplicates
            $combinedReasons = $existingReasons ? $existingReasons . ', ' . $documents : $documents;

            // Update the incubation_process table with combined reasons
            DB::table('incubation_process')
                ->where('application_id', $application_id)
                ->update([
                    'unsatifaction_reason' => $combinedReasons,
                ]);

            DB::commit(); // Commit transaction if all operations succeed

            session()->flash('success_message', 'Request Submitted Successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'error' => 'Failed to process documents request: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function uploadedviewDocument($filename)
    {

        // Decode the filename to handle URL-encoded characters
        $filename = urldecode($filename);

        // Relative path within the 'storage/app/public' directory
        $relativePath = 'uploads/incubationApplication/incubation_documents/' . $filename;

        // Absolute path to the file
        $absolutePath = storage_path('app/public/' . $relativePath);

        // Log for debugging
        Log::info('Checking file at absolute path:', ['absolutePath' => $absolutePath, 'filename' => $filename]);

        // Check if the file exists
        if (file_exists($absolutePath)) {
            return response()->file($absolutePath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
            ]);
        } else {
            Log::error('File not found at path:', ['path' => $absolutePath]);
            abort(404, 'File not found');
        }
    }



    public function uploadedviewDocument1(Request $request)
    {

        $presentationFileName = $request->input('presentation_file_name');
        $pitchdeck = $request->input('pitchdeck');

        // Log for debugging
        Log::info('Received pitchdeck and filename:', ['pitchdeck' => $pitchdeck, 'filename' => $presentationFileName]);

        // Decryption logic, file retrieval, and path construction
        $key = hash('sha256', basename($pitchdeck));
        $iv = '1234567890abcdef';  // IV should match the one used during encryption
        $filename = $this->customDecrypt($presentationFileName, $key, $iv);

        // File path
        $path = storage_path('app/public/uploads/incubationApplication/incubation_documents/' . $filename);

        if (file_exists($path)) {
            return response()->file($path);
        } else {
            return response()->json(['error' => 'File not found'], 404);
        }
    }

    private function customDecrypt($data, $key, $iv)
    {
        return openssl_decrypt(base64_decode($data), 'AES-256-CBC', $key, 0, $iv);
    }


    public function viewDocument($filename)
    {
        // Determine the path based on the filename
        if (str_contains($filename, '_MOM') || str_contains($filename, 'MOU')) {
            $path = 'public/uploads/incubationApplication/legal_documents/' . $filename;
        } elseif (str_contains($filename, 'INFORMATION')) {
            $path = 'public/uploads/incubationApplication/incubation_documents/' . $filename;
        } else {
            $path = 'public/uploads/incubationApplication/startup_documents/' . $filename;
        }


        // Check if the file exists
        if (Storage::exists($path)) {
            // Get the file extension
            $extension = pathinfo($filename, PATHINFO_EXTENSION);

            // Determine the content type based on the file extension
            switch ($extension) {
                case 'pdf':
                    $contentType = 'application/pdf';
                    break;
                case 'docx':
                    $contentType = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
                    break;
                default:
                    abort(415, 'Unsupported file type');
            }

            // Read the file content
            $file = Storage::get($path);

            // Return the file as a response with inline disposition
            return response($file)
                ->header('Content-Type', $contentType)
                ->header('Content-Disposition', 'inline; filename="' . $filename . '"');
        } else {
            // Handle the case where the file is not found
            abort(404, 'File not found');
        }
    }


    public function viewLegalDocument($filename)
    {
        // Adjust the path to your file based on your application's storage
        $path = 'public/uploads/incubationApplication/legal_documents/' . $filename;
        // Check if the file exists
        if (Storage::exists($path)) {
            // Read the file content
            $file = Storage::get($path);

            // Return the file as response with inline disposition and PDF content type
            return response($file)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="' . $filename . '"')
                ->header('Content-Height', 600); // Specify the height of the embedded viewer
        }
        if (!Storage::exists($path)) {
            abort(404);
        } else {
            // Handle the case where the file is not found
            abort(404, 'File not found');
        }
    }

    public function show($id)
    {
        // Fetch documents or related content based on $id (application ID)
        $documents = DB::table('incubation_process')
            ->where('id', $id)

            ->get();

        // Return JSON response
        return response()->json([
            'documents' => $documents
        ]);
    }



    public function submitComment(Request $request)
    {
        Log::info('Request Data:', ['data' => $request->all()]);
        $validated = $request->validate([
            'application_id' => 'required|integer',
            'reason' => 'required|string'
        ]);

        $applicationId = $validated['application_id'];

        // Remove newlines from the incoming reason to remove
        $reasonToRemove = preg_replace("/\r\n|\r|\n/", ' ', $validated['reason']);
        $reasonToRemove = trim($reasonToRemove);

        // Fetch the document record from the database
        $document = DB::table('incubation_process')
            ->where('startup_id', $applicationId)
            ->first();

        if ($document) {
            // Parse the unsatifaction_reason column
            $reasons = explode(',', $document->unsatifaction_reason);
            $updatedReasons = [];

            Log::info('reasons', ['reasons' => $reasons]);

            foreach ($reasons as $reason) {
                // Trim and clean up newlines
                $trimmedReason = trim(preg_replace("/\r\n|\r|\n/", ' ', $reason));

                Log::info('trimmedReason', ['trimmedReason' => $trimmedReason]);

                if ($trimmedReason !== $reasonToRemove) {
                    $updatedReasons[] = $trimmedReason;
                }
            }

            // Join the updated reasons back into a string
            $updatedReasonString = implode(', ', $updatedReasons);
            Log::info('updatedReasonString', ['updatedReasonString' => $updatedReasonString, 'updatedReasons' => $updatedReasons]);

            // Update the record in the database
            DB::table('incubation_process')
                ->where('startup_id', $applicationId)
                ->update([
                    'unsatifaction_reason' => $updatedReasonString
                ]);

            return response()->json(['success' => true, 'message' => 'Comment processed and removed']);
        } else {
            return response()->json(['success' => false, 'message' => 'Document not found'], 404);
        }
    }


    public function fetchPdf($filename)
    {

        // Ensure no extra .pdf is appended
        $filePath = 'uploads/incubationApplication/incubation_documents/' . $filename;

        // Check if the file exists
        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File not found');
        }

        // Return the file
        return response()->file(storage_path('app/public/' . $filePath));
    }


    public function requestedFileUpload(Request $request)
    {
        $validated = $request->validate([
            'startup_id' => 'required|integer',
            'reason' => 'required|string',
            'file' => 'required|file|max:10240', // Adjust max file size as needed
        ]);

        $applicationId = $validated['startup_id'];
        $reason = $validated['reason'];
        $file = $request->file('file');

        // Rename the file based on reason and move it to storage
        $fileName = $this->renameAndMoveFile($file, $reason, $applicationId);

        // Further logic to store file details in database or perform other actions

        return response()->json(['success' => true, 'message' => 'File uploaded successfully']);
    }

    private function renameAndMoveFile($file, $reason, $applicationId)
    {
        // Fetch the application details to get the reference number
        $application = DB::table('incubation_form')
            ->where('id', $applicationId)
            ->first();

        if (!$application) {
            throw new \Exception("Application not found with ID: {$applicationId}");
        }

        // Extract reference number from application details and replace '/' with '_'
        $referenceNumber = str_replace('/', '_', $application->incubation_ref_no);

        // Original file name and reason processing
        $originalFileName = $file->getClientOriginalName();
        $reasonBeforeColon = explode(':', $reason)[0]; // Get text before ':'
        $cleanedReason = str_replace(' ', '_', trim($reasonBeforeColon));

        // Generate new file name with reference number prefix and timestamp
        $newFileName = $referenceNumber . '_' . $cleanedReason .  '.' . $file->getClientOriginalExtension();

        // Move the file to storage path
        $path = $file->storeAs('uploads/incubationApplication/startup_documents', $newFileName, 'public');

        return $newFileName;
    }



    public function equity_sharing(Request $request)
    {
        Log::info('Request Data:', ['data' => $request->all()]);
        try {
            $incubationDetails = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')
                ->where('incubation_process.id', $request->application_id)
                ->select('*')
                ->orderByDesc('incubation_form.id')
                ->get();

            $company = $incubationDetails[0]->startup_name;
            DB::beginTransaction();

            $equity_revenue_sharing = $request->equity_value . ',' . $request->revenue;

            $application = DB::table('incubation_process')->where('id', $request->application_id)->first();
            $cofounder = DB::table('incubation_cofounder_details')->where('startup_id', $application->startup_id)->first();
            $cofounderUser = DB::table('users')->where('email', $cofounder->email)->first();

            if (!$application) {
                DB::rollback();
                session()->flash('error_message', 'Application not found.');
                return redirect()->back();
            }

            $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();

            // Store the Incubation Manager user data in session if found
            if ($incubationManager) {

                $incubationManagerEmail = $incubationManager->email;
                session(['incubation_manager_email' => $incubationManagerEmail]);
                session(['incubation_manager_name' => $incubationManager->name]);
            }

            $equity_revenue_sharing_action = $request->input('equity_revenue_sharing_action') === 'approve' ? 2 : ($request->input('equity_revenue_sharing_action') === 'reject' ? 3 : 1);

            // Apply the specific condition if the action is "approve" (equity_revenue_sharing_action == 2)
            //  if ($equity_revenue_sharing_action == 2) {
            if (Gate::allows('fetch-pic-details')) {
                $picId = Session::get('pic_id');
                $picEmail = Session::get('pic_email');
                $picName = Session::get('pic_name');
                $picUserId = Session::get('pic_user_id');
            }
            // }

            if ($equity_revenue_sharing_action == 2 || $equity_revenue_sharing_action == 1) {
                $update_process = [
                    'application_status' => 1,
                    'l3_id' => $incubationManagerEmail, // Ensure $picEmail is the correct value you want to update with
                    'l3_action' => 1,
                    'equity_revenue_sharing' => $equity_revenue_sharing,
                    'equity_revenue_sharing_action' => $equity_revenue_sharing_action,
                    'iec_mom_status' => 1,
                ];
                DB::table('incubation_process')->where('startup_id', $application->startup_id)->update($update_process);
            } elseif ($equity_revenue_sharing_action == 3) {
                $update_process = [
                    'application_status' => 0,
                    'l3_id' => 0, // Ensure $picEmail is the correct value you want to update with
                    'l3_action' => 0,
                    'equity_revenue_sharing_action' => $equity_revenue_sharing_action,
                ];
                DB::table('incubation_process')->where('startup_id', $application->startup_id)->update($update_process);
            }

            $appRefNoCleaned = str_replace('/', '_', $request->ref_no);
            $file = $request->file('iec_mom');

            // initialize filename
            $filename = null;

            if ($request->hasFile('iec_mom') && $file->isValid()) {
                $extension = $file->getClientOriginalExtension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename = $pathWithoutDomain . '/' . $appRefNoCleaned . '_IEC_MOM' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/legal_documents', $appRefNoCleaned . '_IEC_MOM' . '.' . $extension);
                Log::info("Inside IEC MOM file upload" . $incubationDetails[0]->startup_id);
                $startupDocument = StartupDocument::updateOrCreate(
                    ['startup_id' => $incubationDetails[0]->startup_id],
                    ['IEC_MoM' => $filename] // will be NULL if no file
                );
            } else {
                Log::error('File IEC MOM Upload Failed.');
            }


            /*  */
            DB::commit();

            $message = $equity_revenue_sharing_action == 2 ? 'Approved' : ($equity_revenue_sharing_action == 3 ? 'Rejected' : 'Submitted');
            if (Gate::allows('fetch-pic-details')) {
                $picId = Session::get('pic_id');
                $picEmail = Session::get('pic_email');
                $picName = Session::get('pic_name');
                $picUserId = Session::get('pic_user_id');
            }

            $user = Auth::user();
            $userRoles = $user->roles()->pluck('name')->toArray();
           // Log::error('=======================' . implode(', ', $userRoles));
            if ($userRoles[0] != 'Incubation Manager' && $equity_revenue_sharing_action == 2) {
               // Log::error('@@@@@@@@000000' . implode(', ', $userRoles));

                $sender = $picUserId;
                $send_to_Name = $cofounderUser->name;
                $send_to = $cofounderUser->user_id;
                $sender_to_Email = $cofounderUser->email;
            } elseif ($userRoles[0] != 'Incubation Manager') {
               // Log::error('@@@@@@@@@@11111' . implode(', ', $userRoles));

                $sender = $cofounderUser->user_id;
                $send_to = $picUserId;
                $send_to_Name = $picName;
                $sender_to_Email = $picEmail;
            } else {
               // Log::error('@@@@@@@@@@222' . implode(', ', $userRoles));

                $sender = $picUserId;
                $send_to_Name = $cofounderUser->name;
                $send_to = $cofounderUser->user_id;
                $sender_to_Email = $cofounderUser->email;
            }

            $mail_data = [
                'sender_id' => $sender,
                'to_id' => $send_to,
                'for_id' => $incubationDetails[0]->startup_id,
                'name_to' => $send_to_Name,
                'email_to' => $sender_to_Email,
                'email_cc1' => $incubationManagerEmail,
                'email_subject' => 'DONOTREPLY - Equity And Revenue Sharing For Incubation Application-' . $request->ref_no,
                'email_body' => "Dear $send_to_Name,<br><br>Please do the needful action for  Equity And Revenue Sharing for Application Reference No - $request->ref_no for $company .click on the following link: https://incubate.siicincubator.com/ <br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];

            $sent_mail = DB::table('mail_data')->insert($mail_data);

            $token = Str::random(60);

            // Sample dynamic data
            function formatEquityRevenueSharing($value)
            {
                // Split the string by comma
                $parts = explode(',', $value);

                if (count($parts) === 2) {
                    // Extract values
                    $equityPercent = trim($parts[0]);
                    $revenuePercent = trim($parts[1]);

                    // Construct the formatted string
                    return "{$equityPercent}% equity";
                }

                // Return original if format does not match
                return $value;
            }

            // Format the dynamic equity and revenue sharing
            $formattedEquityRevenueSharing = formatEquityRevenueSharing($equity_revenue_sharing);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request, $company, $equity_revenue_sharing_action, $equity_revenue_sharing, $formattedEquityRevenueSharing) {
                if ($equity_revenue_sharing_action != 3) {


                    $toAddress = (string) $mail_data['email_to'];

                    $message->to($toAddress);
                    $message->to(session('incubation_manager_email'));
                    $message->bcc('it-dev@iitkfirst.com');
                    $message->subject($mail_data['email_subject']);
                    if ($equity_revenue_sharing_action == 1) {

                      $textPart = new TextPart(
    "Dear {$mail_data['name_to']},

Thank you for your application for incubation at SIIC, IIT Kanpur.

We are pleased to inform you that your application bearing Ref. No. {$request->ref_no} is under review. As per our committee's preliminary screening, your business idea seems viable and the following terms were proposed for the incubation:

• Equity – {$request->equity_value}% Equity to FIRST
• Mode of incubation: Physical

Please communicate your acceptance or rejection through the SIIC portal by clicking on the following link: https://incubate.siicincubator.com/.

Should you choose to accept the terms and conditions, we shall acknowledge such acceptance and proceed to the next critical review under the Evaluation Committee, upon which the final decision of incubation rests.

Your response to the terms is critical and awaited before your review under the Evaluation Committee meeting.

For any assistance, feel free to reach us out at " . session('incubation_manager_email') . ".

Warm Regards,
Team SIIC, IIT Kanpur"
);

                    } elseif ($equity_revenue_sharing_action == 2) {
                        $textPart = new TextPart(
                            "Dear {$mail_data['name_to']},
                    
Thank you for accepting the terms and conditions of the incubation program at SIIC, IIT Kanpur.
                    
We are pleased to inform you that your application with Incubation Application Reference No. $request->ref_no for $company has been successfully accepted.
                    
As part of the next steps, please upload the required startup documents on the SIIC portal by clicking the following link: https://incubate.siicincubator.com/.

For any assistance, please reach out to us. We are happy to assist you.

Warm Regards,
Team SIIC"
                        );
                    }
                } else {
                    $toAddress = (string) $mail_data['email_to'];

                    //  $message->to(Session::get('pic_email'));$incubationManagerEmail
                    $IM_name = session('incubation_manager_name');
                    $message->to(session('incubation_manager_email'));
                    $message->bcc('it-dev@iitkfirst.com');
                    $message->subject($mail_data['email_subject']);
                    $textPart = new TextPart(
                        "Dear $IM_name,
                    
We regret to inform you that the application with Incubation Application Reference No. $request->ref_no for $company has rejected the terms and conditions of the incubation program at SIIC, IIT Kanpur.

Please review the situation and take the required actions as soon as possible. To proceed, Please review the situation and reconsider the sharing terms or reject the application based on your evaluation.


Warm Regards,
Team SIIC"
                    );
                }
                $message->setBody($textPart);
                //  $message->cc($mail_data['email_cc1']);
            });

            session()->flash('success_message', "Response Submitted successfully.");
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("Database Query Exception: " . $e->getMessage());
            session()->flash('error_message', 'An error occurred while submitting the response.');
            return redirect()->back();
        }
    }
    public function checkCin(Request $request)
{
    $cin = $request->input('cin');

    $query = Incubation::where('cin', $cin);

    // ✅ Skip the 3-month condition if startup_name is TOEHO AI TECHNOLOGY PRIVATE LIMITED
    $query->when(true, function ($q) {
        $q->where(function ($subQuery) {
            $subQuery->where('startup_name', '!=', 'TOEHO AI TECHNOLOGY PRIVATE LIMITED')
                     ->where('apply_date', '>=', Carbon::now()->subMonths(3));
        });
    });

    $exists = $query->exists();

    return response()->json(['exists' => $exists]);
}


    private function mapReasonToShortForm($reason)
    {
        // Define mapping of reasons to short forms
        $mapping = [
            'declaration_of_non_disqualification' => 'annexure_1',
            'DPIIT_Certificate' => 'INFORMATION',
            'annexure_2_draft_board_resolution' => 'annexure_2',
            'project_details' => 'project_details',
            'draft_incubation_agreement' => 'draft_agreement',
            'article_of_association' => 'AOA',
            'memorandum_of_association' => 'MOA',
            'certificate_of_incorporation' => 'COI',
            'mgt-7_field_form_under_roc' => 'mgt_fields',
            'kyc_of_directors' => 'KYC',
            'inc-20a_filed_form_along_with_challan' => 'INC_20',
            'declaration_paid_up' => 'declr_paidup',

        ];

        // Convert the reason to lower case and replace spaces with underscores
        $cleanedReason = strtolower(str_replace(' ', '_', $reason));

        // Check if the reason exists in the mapping and return the short form, otherwise return the original reason
        return $mapping[$cleanedReason] ?? $reason;
    }

    public function checkPanEmail(Request $request)
    {
        $panNo = $request->input('pan_no');
        $email = $request->input('email');

        // Default values
        $founder_exists = false;
        $recent_application = false;

        // Fetch all cofounder records by email
        $cofounders = IncubationCofounderDetail::where('email', $email)->get();

        if ($cofounders->isNotEmpty()) {
            $startupIds = $cofounders->pluck('startup_id')->unique();

            // Check if any related Incubation has status not rejected
            $founder_exists = Incubation::whereIn('id', $startupIds)
                ->whereRaw('LOWER(status) != ?', ['rejected'])
                ->exists();

            // Check if any of the related startups has a recent application (within 3 months)
            $recent_application = Incubation::whereIn('id', $startupIds)
                ->where('apply_date', '>=', Carbon::now()->subMonths(3))
                ->exists();
        }

        return response()->json([
            'founder_exists' => $founder_exists,
            'recent_application' => $recent_application
        ]);
    }

    public function showImage($filename)
    {
        // Construct the full path to the image using the storage path
        $path = storage_path('app/public/uploads/incubationApplication/incubation_documents/' . $filename);

        // Check if the file exists
        if (!file_exists($path)) {
            return abort(404, 'File not found.');
        }

        // Get the file's MIME type
        $mimeType = mime_content_type($path);

        // Serve the file with the correct MIME type
        return response()->file($path, [
            'Content-Type' => $mimeType
        ]);
    }
    public function move_documents(Request $request)
    {
        try {
            DB::beginTransaction();

            // Log the entire request data for debugging
            // Log::info('Request Data:', ['data' => $request->all()]);

            // Retrieve application data

            // Define file renaming mappings
            $fileMappings = [
                'declaration_of_non-disqualification' => 'annexure_1.pdf',
                'dpiit_certificate' => 'INFORMATION.pdf',
                'article_of_association' => 'AOA.pdf',
                'project_details' => 'eec_info.pdf',
                'annexure_2_draft_board_resolution' => 'annexure_2.pdf',
                'draft_incubation_agreement' => 'draft_agreement.docx',
                'memorandum_of_association' => 'MOA.pdf',
                'mgt-7_field_form_under_roc' => 'mgt_fields.pdf',
                'aoc-4' => 'AOC_4.pdf',
                'inc-20a_filed_form_along_with_challan' => 'INC_20.pdf',
                'certificate_of_incorporation' => 'COI.pdf',
                'kyc_of_directors' => 'KYC.pdf',
                'declaration_paid-up' => 'declr_paidup.pdf'

            ];

            // Define the destination path
            $destinationPath = 'uploads/incubationApplication/startup_documents/';
            $filesMoved = false;

            // Check if 'files' is present in the request
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                $reasonIds = $request->input('reason_ids');

                foreach ($files as $index => $file) {
                    if ($file->isValid()) {
                        // Extract the number and the meaningful part of the reasonId
                        $parts = explode('_', $reasonIds[$index], 2);
                        $id = $parts[0]; // The number part
                        $reasonId = $parts[1] ?? null; // The rest part

                        // Log the extracted ID
                        Log::info('Extracted ID:', ['id' => $id]);
                        $incubationApplication = DB::table('incubation_form')->where('id', $id)->first();
                        $appRefNoCleaned = str_replace('/', '_', $incubationApplication->incubation_ref_no);
                        $newFileName = $fileMappings[$reasonId] ?? null;
                        Log::info('Refrence number :', ['id' => $id, 'filename' => $newFileName, 'reasonIds' => $reasonIds, 'x' => $reasonId]);

                        if ($newFileName) {

                            // Change path if filename ends with 'dpiit_certificate'
                            if (Str::endsWith($newFileName, 'INFORMATION.pdf')) {
                                //Log::error('-----------------------------------------------------------------:');

                                $destinationPath = 'uploads/incubationApplication/incubation_documents/';
                            }
                            // Construct the new filename with $appRefNoCleaned prefix
                            $filename = $appRefNoCleaned . '_' . $newFileName;

                            // Move the file using storeAs
                            $file->storeAs($destinationPath, $filename, 'public');

                            $filesMoved = true;
                            Log::info('File moved successfully:', ['original_name' => $file->getClientOriginalName(), 'destination' => $destinationPath . $filename]);
                        } else {
                            Log::error('File mapping not found for reasonId:', ['reasonId' => $reasonId]);
                        }
                    } else {
                        Log::error('File upload failed or file is invalid for reasonId:', ['reasonId' => $reasonIds[$index]]);
                    }
                }
            } else {
                Log::error('No files found in request.');
            }

            if (!$filesMoved) {
                session()->flash('warning_message', 'No files were moved. Please upload at least one document.');
                DB::rollback();
                return redirect()->back();
            }

            // $LegalDetails = $this->getLegalDetails();
            if (Gate::allows('legal-team')) {
                // Retrieve the portfolio_vertical details from the session

                $legal_team_head_id = Session::get('legal_team_head_id');
                $legal_team_head_email = Session::get('legal_team_head_email');
                $legal_team_head_user_id = Session::get('legal_team_head_user_id');
                $legal_team_head_name = Session::get('legal_team_head_name');
            }

            $verticalHeadEmail = session('vertical_head_email');
            $verticalHeadName = session('vertical_head_name');
            $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();
            $incubationManager_email = $incubationManager ? $incubationManager->email : '';
            /*     Log::info('echo ids', [
                'sender_id' =>Auth::user()->user_id,
                'legal_team_head_user_id' => $legal_team_head_user_id,
                'id' => $id,
                'legal_team_head_name' => $legal_team_head_name,
                'legal_team_head_email' => $legal_team_head_email
            ]); */
            DB::beginTransaction();

            try {
                $mail_data = [
                    'sender_id' => Auth::user()->user_id,
                    'to_id' => $legal_team_head_user_id,
                    'for_id' => $id,
                    'name_to' => $legal_team_head_name,
                    'email_to' => $legal_team_head_email,
                    'email_subject' => 'DONOTREPLY - Documents Uploaded By Applicants for - ' . $incubationApplication->incubation_ref_no,
                    'email_body' => "Dear $legal_team_head_name,<br><br>I have uploaded the documents. Please do the needful action by clicking the following link: https://incubate.siicincubator.com/ .<br><br>Kind Regards,<br>Team SIIC",
                    'email_send_status' => 0,
                ];

                // Insert data
                $sent_mail = DB::table('mail_data')->insert($mail_data);

                if ($sent_mail) {
                    Log::info('Data inserted successfully into mail_data table.');
                    DB::commit(); // Commit the transaction
                } else {
                    Log::error('Data insertion failed without exception.');
                    DB::rollback(); // Rollback the transaction if insert fails
                }
            } catch (\Exception $e) {
                DB::rollback();
                Log::error('Exception occurred while inserting data: ' . $e->getMessage());
            }


            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request) {

                $toAddress = (string) $mail_data['email_to'];

                $message->to($toAddress);
                $message->bcc('it-dev@iitkfirst.com');
                // $message->bcc('manshi.agnihotri@gmail.com');

                $message->subject($mail_data['email_subject']);

                // Create a plain text part for the email body
                $textPart = new TextPart("
Dear {$mail_data['name_to']},

Greetings!

The applicant has successfully uploaded the necessary documents. 

Kindly take the required action by clicking on the following link: https://incubate.siicincubator.com/ 

If you require any further information or assistance, please feel free to contact us. Your cooperation is highly appreciated.

Warm Regards,
Team SIIC
            ");

                $message->setBody($textPart);
                //   $message->cc($mail_data['email_cc1'], $mail_data['email_cc2']);
            });

            DB::commit();
            session()->flash('success_message', 'Documents moved successfully.');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Exception occurred:', ['exception' => $e->getMessage()]);
            session()->flash('error_message', 'An error occurred while moving documents.');
            return redirect()->back();
        }
    }

    public function downloadFile()
    {
        Log::info('dOWNLOAD FILE METHOD');
        $filePath = 'uploads/incubationApplication/AGREEMENT_FORMS.zip';

        if (Storage::disk('public')->exists($filePath)) {
            $file = storage_path('app/public/' . $filePath);

            $response = new StreamedResponse(function () use ($file) {
                $handle = fopen($file, 'rb');
                while (!feof($handle)) {
                    echo fread($handle, 1024);
                    flush();
                }
                fclose($handle);
            });

            $response->headers->set('Content-Type', 'application/zip');
            $response->headers->set('Content-Disposition', 'attachment; filename="AGREEMENT_FORMS.zip"');
            $response->headers->set('Content-Transfer-Encoding', 'binary');

            return $response;
        }

        return response()->json(['error' => 'File not found.'], 404);
    }


    public function filterByDepartment(Request $request)
    {
        $departmentId = $request->get('department_id');

        // Fetch the data based on department
        if ($departmentId) {
            $filteredData = Department::where('department_id', $departmentId)->get();
        } else {
            $filteredData = Department::all(); // Fetch all data if no category is selected
        }

        // Return the view or JSON response
        return response()->json([
            'html' => view('partials.table', compact('filteredData'))->render()  // Assuming you have a partial for the table
        ]);
    }
}
