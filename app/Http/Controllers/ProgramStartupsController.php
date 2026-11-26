<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Incubation;
use App\Models\IncubationProcess;
use App\Models\MailData;
use App\Models\IncubationProgram;
use App\Models\StartupDocument;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use App\Models\IncubationPeriod;
use Symfony\Component\Mime\Part\TextPart;
use Illuminate\Support\Facades\Session;
use Symfony\Component\Mime\Part\HtmlPart;




/**
 * Class ProgramStartupsController
 *
 * @package App\Http\Controllers
 *
 * This class handles various actions related to the application's home and dashboard pages.
 * It includes functions for displaying the main dashboard, employee dashboard, and generating PDF reports.
 *
 * @author Manshi Shukla
 * @copyright (c) 2023
 */
class ProgramStartupsController extends Controller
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
        $startTime = microtime(true);
        $user = Auth::user();

        $user_id     = $user->user_id;
        $role_name   = $user->role_name;
        $email       = $user->email;
        $role_email  = $user->role_email;
        $department  = $user->department;
        $userRoles   = $user->roles()->pluck('name')->toArray();

        if (empty($userRoles)) return redirect()->route('logout');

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

        $allfilterDepartments = DB::table('departments')
            ->where('active_status', 'Active')
            ->get();

        $isPrivilegedUser = in_array($department, $specifiedDepartments) ||
            array_intersect($userRoles, ['Vertical Head', 'Portfolio Manager', 'PIC', 'Admin', 'Viewer', 'Incubation Manager']);

        $programs = IncubationProgram::where('status', 1)->orderBy('name')->get();
        $incubation_details = [];
        $incubation_application = collect();

        if ($isPrivilegedUser) {

            $incubation_application = getIncubationApplicationsWithProgram();
            $feedbackMap = getFeedbackMap();

            $mergedData = $incubation_application->map(
                fn($detail) =>
                mergeFeedback($detail, $feedbackMap)
            );

            $incubation_details = $mergedData->toArray();
        } elseif (in_array('Incubatees', $userRoles)) {
            return handleIncubateeDashboard($email, $department, $userRoles, $allDepartments, $allfilterDepartments);
        } else {

            $incubation_application = getIncubationApplicationsWithProgram($department);
        }

        $count = !in_array('Incubatees', $userRoles)
            ? DB::table('incubation_form')
            ->join('incubation_process', 'incubation_form.id', '=', 'incubation_process.startup_id')
            ->join('program', 'incubation_form.id', '=', 'program.startup_id')
            ->whereNotIn('incubation_process.application_status', [2, 3, 4])
            ->count()
            : '';

        $newApplication = $pendingLegalTeam = $pendingForFinalProcess = collect();

        if (!in_array('Incubatees', $userRoles)) {
         $newApplication = $incubation_application->filter(function ($item) {
    return (

        // Condition Group 1: New application not yet acted on
        (
            $item->incubationManager_action == 0 &&
            !$item->department
        )

        // Condition Group 2: Rejected after equity sharing action = 3
        || (
            $item->incubationManager_action != 1 &&
            $item->equity_revenue_sharing_action == 3 &&
            in_array($item->application_status, [0]) &&
            !empty($item->reason_for_rejection)
        )

        // Condition Group 3: Pending T&C by startup
        || (
            $item->incubationManager_action == 0 &&
            in_array($item->application_status, [1]) &&
            $item->equity_revenue_sharing_action == 1
        )

        // Condition Group 4: Fully approved flow but document not uploaded (no incubationManager_action check here)
        || (
            (
                $item->assigned_vertical_head_action == 1 ||
                $item->switched_vertical_head_action == 1
            ) &&
            $item->incubationManager_action == 0 &&
            $item->application_status == 0 &&
            $item->l3_action == 1 &&
            $item->mom_upload_status == '1' &&
            $item->equity_revenue_sharing_action == 2 &&
            $item->upload_document_status == '0'
        )
          || (
            (
                $item->assigned_vertical_head_action == 1 ||
                $item->switched_vertical_head_action == 1
            ) &&
            $item->incubationManager_action == 1 &&
            $item->application_status == 1 &&
            $item->l3_action == 1 &&
            $item->mom_upload_status == '1' &&
            $item->equity_revenue_sharing_action == 2 &&
            $item->upload_document_status == '0'
        )
    );
});

            $pendingLegalTeam = $incubation_application->filter(
                fn($item) =>
                $item->incubationManager_action == 1 &&
                    $item->feedback_status == 1 &&
                    $item->equity_revenue_sharing_action == 2 &&
                    $item->application_status == 1 &&
                    $item->l3_action == 1 &&
                    $item->mom_upload_status == '1' &&
                    $item->mou_upload_status == '0' &&
                    $item->upload_document_status == '1' 
            );

            $pendingForFinalProcess = $incubation_application->filter(
                fn($item) =>
               
                    $item->mou_upload_status == 1 &&
                    $item->incubation_certificate_action != 1 &&
                    $item->status == 'New Application'
            );

            $executionTime = (microtime(true) - $startTime) * 1000;

            $isAssignedVertical = $incubation_application->mapWithKeys(
                fn($item) =>
                [$item->id => (
                    $item->incubationManager_action == 1 &&
                    $item->unassigned_vertical_status == 1 &&
                    $item->feedback_status == 0 &&
                    $item->application_status == 0
                )]
            );

            $isVerticalAssignable = $incubation_application->mapWithKeys(
                fn($item) =>
                [$item->id => (
                    $department === 'PORTFOLIO COMPLIANCE / GOVT BUSINESS DEVELOPMENT' ||
                    $department === 'TOP' ||
                    $role_name === 'PIC'
                )]
            );

            return view('program.programapplication', compact(
                'count',
                'newApplication',
                'pendingLegalTeam',
                'executionTime',
                'department',
                'allDepartments',
                'allfilterDepartments',
                'userRoles',
                'incubation_details',
                'pendingForFinalProcess',
                'programs'
            ));
        }


        // For Incubatees (fallback)
        return view('program.programapplication', compact(
            'newApplication',
            'pendingLegalTeam',
            'department',
            'allDepartments',
            'userRoles',
            'incubation_details',
            'pendingForFinalProcess',
            'programs'
        ));
    }

    public function moveToProgram(Request $request)
    {
        abort_unless($request->user() && strtolower($request->user()->email) === 'pradeepk@iitkfirst.com', 403);

        $data = $request->validate([
            'application_id' => 'required|integer|exists:incubation_form,id',
            'program_name' => 'required|string|max:255|exists:incubation_program,name',
        ]);

        DB::transaction(function () use ($data) {
            DB::table('program')->updateOrInsert(
                ['startup_id' => $data['application_id']],
                ['name' => $data['program_name'], 'updated_at' => now(), 'created_at' => now()]
            );

            IncubationProcess::where('startup_id', $data['application_id'])->update([
                'incubationManager_id' => null,
                'incubationManager_action' => 0,
                'department' => null,
                'portfolioManager_action' => 0,
                'portfolioManager_id' => null,
                'assigned_vertical_head_action' => 0,
                'assigned_vertical_head_id' => 0,
                'switched_vertical_head_action' => 0,
                'switched_vertical_head_id' => 0,
                'feedback_status' => 0,
                'feedback_override_status' => 0,
                'unassigned_vertical_status' => 0,
                'vertical_switch_status' => 0,
                'l3_id' => 0,
                'l3_action' => 0,
                'application_status' => 0,
                'equity_revenue_sharing' => null,
                'equity_revenue_sharing_action' => 0,
                'upload_document_status' => 0,
                'eec_status' => 0,
                'request_document' => null,
                'incubatee_action' => 0,
                'document_satisfaction_status' => 0,
                'mom_upload_status' => 0,
                'mou_upload_status' => 0,
                'l3_final_action' => 0,
                'final_l3_id' => null,
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Application moved to program and reset to Incubation Manager stage.');
    }

    public function changeProgram(Request $request)
    {
        abort_unless(
            $request->user() && strtolower($request->user()->email) === 'pradeepk@iitkfirst.com',
            403
        );

        $data = $request->validate([
            'application_id' => 'required|integer|exists:program,startup_id',
            'program_name' => 'required|string|max:255|exists:incubation_program,name',
        ]);

        DB::table('program')
            ->where('startup_id', $data['application_id'])
            ->update([
                'name' => $data['program_name'],
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Program changed successfully. Application stage was not changed.');
    }

    public function programdetails(Request $request)
    {
        $user = Auth::user();
        $userRoles = $user->roles()->pluck('name')->toArray();
        $users = User::whereHas('roles', function ($query) {
            $query->whereIn('role_id', [2, 3]);
        })->select('name', 'id')->get();

       $programs = IncubationProgram::with('manager')
    ->withCount(['applications as applications_count'])
    ->orderBy('created_at', 'desc')
    ->get();

        return view('program.programdetails', compact('user', 'userRoles', 'users', 'programs'));
    }

    public function programApplications(Request $request)
    {
        $data = $request->validate([
            'program_id' => 'nullable|integer|exists:incubation_program,id',
        ]);

        $program = !empty($data['program_id'])
            ? IncubationProgram::select('id', 'name')->findOrFail($data['program_id'])
            : null;

        $applications = DB::table('program')
            ->join('incubation_form', 'program.startup_id', '=', 'incubation_form.id')
            ->when($program, function ($query) use ($program) {
                $query->where('program.name', $program->name);
            })
            ->select([
                'incubation_form.id',
                'incubation_form.incubation_ref_no',
                'incubation_form.startup_name',
                'incubation_form.apply_date',
                'program.name as program_name',
            ])
            ->orderByDesc('incubation_form.apply_date')
            ->get();

        return response()->json([
            'program' => $program ? $program->name : 'All Programs',
            'applications' => $applications,
        ]);
    }

    public function update(Request $request, $id)
    {
        $program = IncubationProgram::findOrFail($id);

        // ✅ Validate the input
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'manager_id'  => 'nullable|exists:users,id',
            'status'      => 'required|in:0,1',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'avatar'      => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // ✅ Sanitize program name for file usage
        $programName = $request->name;
        $slugifiedName = preg_replace('/[^A-Za-z0-9\-]/', '_', strtolower($programName));

        // ✅ Handle avatar upload (if any)
        if ($request->hasFile('avatar')) {
            // Delete old avatar if it exists
            if ($program->avatar && Storage::disk('public')->exists('uploads/program_logo/' . $program->avatar)) {
                Storage::disk('public')->delete('uploads/program_logo/' . $program->avatar);
            }

            $file = $request->file('avatar');
            $extension = $file->getClientOriginalExtension();
            $timestamp = time();
            $filename = "{$slugifiedName}_{$timestamp}.{$extension}";

            $file->storeAs('uploads/program_logo', $filename, 'public');
            $data['avatar'] = $filename;
        }

        // ✅ Update program with validated data
        $program->update($data);

        session()->flash('success_message', 'Program updated successfully.');
        return redirect()->back()->with('success', 'Program updated successfully.');
    }

    public function destroy($id)
    {
        $program = IncubationProgram::findOrFail($id);

        // Optional: delete associated avatar file
        if ($program->avatar && \Storage::disk('public')->exists($program->avatar)) {
            \Storage::disk('public')->delete($program->avatar);
        }

        $program->delete();
        session()->flash('success_message', 'Program successfully created.');

        return redirect()->back()->with('success', 'Program deleted successfully.');
    }


    public function addProgram(Request $request)
    {
        Log::info("Request Data: ", $request->all());
        try {
            // Step 1: Validation
            $validated = $request->validate([
                'program_name'   => 'required|string|max:255',
                'program_manager' => 'nullable|exists:users,id',
                'description'    => 'required|string',
                'start_date'     => 'nullable|date',
                'end_date'       => 'nullable|date|after_or_equal:start_date',
                'avatar'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'status'         => 'nullable|in:on,1,0',
            ]);

            Log::info('Validation passed.', $validated);

            // Step 2: Prepare data
            $programName = $request->program_name;
            $slugifiedName = preg_replace('/[^A-Za-z0-9\-]/', '_', strtolower($programName)); // Sanitize filename

            $data = [
                'name'        => $programName,
                'manager_id'  => $request->program_manager,
                'description' => $request->description,
                'start_date'  => $request->start_date,
                'end_date'    => $request->end_date,
                'status'      => $request->has('status') ? 1 : 0,
            ];

            // Step 3: Handle avatar
        /*     if ($request->hasFile('avatar')) {
                $avatarFile = $request->file('avatar');
                $extension = $avatarFile->getClientOriginalExtension();
                $timestamp = time();
                $avatarFileName = "{$slugifiedName}_{$timestamp}.{$extension}";
                $avatarFile->storeAs('uploads/program_logo', $avatarFileName, 'public');
                $data['avatar'] = $avatarFileName;

                Log::info('Avatar uploaded.', ['filename' => $avatarFileName]);
            } */

            if ($request->hasFile('avatar')) {
                $file = $request->file('avatar');
                if ($file->isValid()) {
                    $extension = $file->extension();
                    $pdfPath = asset('public/storage/uploads/images/');
                    $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                    $filename = $programName . '_Program_Logo' . '.' . $extension;
                    $file->storeAs('public/uploads/images', $programName . '_Program_Logo' . '.' . $extension);
                    $data['avatar'] = $filename;

                }
            }

            Log::info('Final data before create:', $data);

            // Step 4: Insert into DB
            $program = IncubationProgram::create($data);

            if ($program) {
                Log::info('Program successfully created.', ['program_id' => $program->id]);
            } else {
                Log::error('Failed to insert program. Returned null.');
            }

            session()->flash('success_message', 'Program successfully created.');
            return redirect()->back()->with('success', 'Program added successfully.');
        } catch (\Exception $e) {
            Log::error('Exception while adding program.', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->with('error', 'An error occurred while adding the program.');
        }
    }


    public function assignVertical(Request $request)
    {
        try {
         //   Log::info('assignVertical request data:', $request->all());

            $request->validate([
                'application_id' => 'required|exists:incubation_process,startup_id',
                'ref_no' => 'required|string',
                'vertical_name' => 'required|string',
                'equity_value' => 'required|numeric',
               /*  'revenue' => 'required|numeric',
                'revenue_years' => 'required|integer|min:0|max:20',
                'start_year' => 'required|integer|min:2000|max:2100',
                'end_year' => 'required|integer|min:2000|max:2100|gte:start_year',
                'threshold_amount' => 'required|numeric|min:0', */
                'mode_of_incubation' => 'required|string|in:Physical,Virtual',
                'upload_mom' => 'required|file|mimes:pdf|max:2048',
            ]);

            $departmentName = $request->vertical_name;

            $incubationDetails = Incubation::with('process')
                ->whereHas('process', function ($q) use ($request) {
                    $q->where('startup_id', $request->application_id);
                })
                ->orderByDesc('id')
                ->first();

            if (!$incubationDetails) {
                Log::warning("No incubation found for application_id: {$request->application_id}");
                return redirect()->back()->with('error', 'Startup not found.');
            }

            $company = $incubationDetails->startup_name;

            if (!Gate::forUser($request->user())->allows('vertical-head-by-department', $departmentName)) {
                Log::warning("Gate denied for department: {$departmentName}, user: " . $request->user()->user_id);
                return redirect()->back()->with('warning_message', 'No vertical head found for the specified department');
            }

            // Session-based data
            $verticalHeadUserId = session('vertical_head_user_id');
            $verticalHeadName = session('vertical_head_name');
            $verticalHeadEmail = session('vertical_head_email');

            $applicantDetails = getApplicantDetailsByID($request->application_id)->first();
             
            $companyName = $applicantDetails->name ?? 'Startup';

            DB::beginTransaction();


            $appRefNoCleaned = str_replace('/', '_', $request->ref_no);

            if ($request->hasFile('upload_mom') && $request->file('upload_mom')->isValid()) {
                $file = $request->file('upload_mom');
                $filename = $appRefNoCleaned . '_IEC_MOM.' . $file->extension();
                $file->storeAs('public/uploads/incubationApplication/legal_documents', $appRefNoCleaned . '_IEC_MOM' . '.' . $file->extension());

            }

             $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();

            // Store the Incubation Manager user data in session if found
            if ($incubationManager) {

                $incubationManagerMail = $incubationManager->email;
            }

            IncubationProcess::where('startup_id', $request->application_id)->update([
                'incubationManager_id' => Auth::user()->user_id,
                'department' => $departmentName,
                'assigned_vertical_head_id' => $verticalHeadUserId,
                'assigned_vertical_head_action' => 1,
                'switched_vertical_head_action' => 1,
                'feedback_status' => 1,
                'feedback_override_status' => 1,
                'l3_action' => 1,
                'equity_revenue_sharing_action' => 1,
                'equity_revenue_sharing' => $request->equity_value . ',' . $request->revenue,
                'application_status' => 1,
                'mom_upload_status' => 1,

            ]);
            $update_domain = [
                'domain' => $departmentName,
            ];

            Incubation::where('incubation_ref_no', $request->ref_no)
            ->update([
                'domain' => $departmentName,
            ]);

            $startupDocument = StartupDocument::updateOrCreate(
                ['startup_id' => $request->application_id], // Assuming startup_id is the foreign key related to the application_id
                ['mom' => $filename]
            );
          IncubationPeriod::updateOrCreate(
    ['startup_id' => $request->application_id],   // condition

    [   // values to update or insert
        'equity' => $request->equity_value,
        'revenue' => $request->revenue,
        'revenue_years' => $request->revenue_years,
        'start_year' => $request->start_year,
        'end_year' => $request->end_year,
        'threshold_amount' => $request->threshold_amount,
        'mode_of_incubation' => $request->mode_of_incubation,
    ]
);

            // Construct email body
           $emailBody = "
Dear {$companyName},<br><br>

Thank you for your application for incubation at <strong>SIIC, IIT Kanpur</strong>.<br><br>

We are pleased to inform you that your application bearing Ref. No. <strong>{$request->ref_no}</strong> is under review. As per our committee's preliminary screening, your business idea seems viable and the following terms were proposed for the incubation:<br><br>

• Equity – <strong>{$request->equity_value}%</strong> Equity to FIRST<br>
• Mode of incubation – <strong>{$request->mode_of_incubation}</strong><br><br>

Please communicate your acceptance or rejection through the SIIC portal by clicking <a href='https://incubate.siicincubator.com/' target='_blank'>here</a>.<br><br>

Should you choose to accept the terms and conditions, we shall acknowledge such acceptance and proceed for the next critical review under the Evaluation Committee, upon which the final decision of incubation rests.<br><br>

Your response to the terms is critical and awaited before your review under the Evaluation Committee meeting.<br><br>

For any assistance, feel free to reach us at <strong>" . Auth::user()->email . "</strong>.<br><br>

Warm Regards,<br>
Team SIIC, IIT Kanpur
";


            // Build $mailData array
            $mailData = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $request->application_id,
                'for_id' => $request->application_id,
                'name_to' => $applicantDetails->name,
                'email_to' => $applicantDetails->email,
                'email_cc1' => $incubationManagerMail, // Optional if needed
                'email_cc2' => $verticalHeadEmail,
                'email_subject' => 'DONOTREPLY | Urgent : Acceptance required on Terms & Conditions | Incubation Application for ' .$company .'-'. $request->ref_no,
                'email_body' => $emailBody,
                'email_send_status' => 0,
            ];

            // Insert mail data
            DB::table('mail_data')->insert($mailData);

            // Send email if applicant email is valid
            if (!empty($mailData['email_to']) && filter_var($mailData['email_to'], FILTER_VALIDATE_EMAIL)) {
         Mail::send([], [], function ($message) use ($mailData) {
    $message->to($mailData['email_to'])
        ->bcc('it-dev@iitkfirst.com')
        ->subject($mailData['email_subject'])
        ->html($mailData['email_body']); // ✅ HTML safe

    if (!empty($mailData['email_cc1'])) {
        $message->cc($mailData['email_cc1']);
    }
    if (!empty($mailData['email_cc2'])) {
        $message->cc($mailData['email_cc2']);
    }
});
                Log::info("Email successfully sent to: {$mailData['email_to']}");
            } else {
                Log::warning("Applicant email is missing or invalid. Email not sent.", [
                    'email' => $mailData['email_to'] ?? 'null'
                ]);
            }

            session()->forget(['vertical_head_email', 'vertical_head_name', 'vertical_head_user_id']);

            DB::commit();

            return redirect()->back()->with('success_message', 'Proposed Terms & Conditions submitted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Exception in assignVertical: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Something went wrong while assigning vertical.');
        }
    }



  public function satisfied_prgm(Request $request)
{
    Log::info('uploadmou: Incoming Request Data', ['data' => $request->all()]);

    DB::beginTransaction();

    try {
        $applicationId = $request->application_id;

        // ✅ Fetch incubation details (single record expected)
        $incubationDetails = DB::table('incubation_form')
            ->join('incubation_process', 'incubation_form.id', '=', 'incubation_process.startup_id')
            ->where('incubation_process.startup_id', $applicationId)
            ->select('incubation_form.startup_name', 'incubation_process.*')
            ->orderByDesc('incubation_form.id')
            ->first();

        if (!$incubationDetails) {
            Log::warning("No incubation details found for application ID: {$applicationId}");
            session()->flash('error_message', 'Application not found.');
            return back();
        }

        // ✅ Fetch department info
        $vertical = DB::table('incubation_process')->select('department')->where('startup_id', $applicationId)->first();

        if (!$vertical) {
            Log::warning("No vertical/department found for application ID: {$applicationId}");
            session()->flash('error_message', 'Department not found for this application.');
            return back();
        }

        $department = $vertical->department;
        $departments = array_map('trim', explode(',', $department));
        $lastDepartment = end($departments);

        Log::info('Resolved Department', ['department' => $lastDepartment]);

        // ✅ Authorization check
        $verticalHeadEmail = null;
        $verticalHeadName = null;
        $verticalHeadUserId = null;

        if (Gate::forUser($request->user())->allows('vertical-head-by-department', $lastDepartment)) {
            $verticalHeadEmail = session('vertical_head_email');
            $verticalHeadName = session('vertical_head_name');
            $verticalHeadUserId = session('vertical_head_user_id');
        }

        if (empty($verticalHeadEmail)) {
            Log::warning("Vertical Head Email missing for application ID: {$applicationId}");
            session()->flash('warning_message', 'Assigning a domain to this startup by the incubation manager is necessary.');
            return back();
        }

        // ✅ Get Incubation Manager Email
        $incubationManagerMail = User::whereHas('roles', fn($q) => $q->where('name', 'Incubation Manager'))
            ->value('email');

        // ✅ Update process table
        DB::table('incubation_process')
            ->where('startup_id', $applicationId)
            ->update([
                'document_satisfaction_status' => 1,
                'eec_status' => 1,
                'updated_at' => now(),
            ]);

        // ✅ (Optional) Email sending — uncomment if needed
        /*
        $mailData = [
            'sender_id' => Auth::id(),
            'to_id' => $verticalHeadUserId,
            'for_id' => $incubationDetails->startup_id,
            'name_to' => $verticalHeadName,
            'email_to' => $verticalHeadEmail,
            'email_cc1' => $incubationManagerMail,
            'email_subject' => 'DONOTREPLY - Documents Verified For Incubation Application - ' . $request->ref_no,
            'email_body' => "Dear $verticalHeadName,<br><br>Documents for Ref. No: {$request->ref_no} ({$incubationDetails->startup_name}) verified.<br>Please take action at: https://incubate.siicincubator.com/<br><br>Regards,<br>Team SIIC",
            'email_send_status' => "0",
        ];

        DB::table('mail_data')->insert($mailData);
        */

        DB::commit();

        session()->flash('success_message', 'Satisfied. Request sent successfully');
        return back();
    } catch (\Throwable $e) {
        DB::rollBack();

        Log::error('❌ [satisfied] Failed.', [
            'error_message' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile(),
        ]);

        session()->flash('error_message', 'Request submission failed.');
        return back();
    }
}


    /******************************************************************Upload MoU*****************************************************/


    public function uploadprogram_mou(Request $request)
    {
        try {
           // Log::info('uploadmou: Incoming Request Data', ['data' => $request->all()]);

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

            DB::beginTransaction();

            $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();

            if (!$incubationManager) {
                throw new \Exception("Incubation Manager not found.");
            }

            $incubationManagerId = $incubationManager->id;
            $incubationManagerEmail = $incubationManager->email;
            $incubationManagerName = $incubationManager->name;

            $appRefNoCleaned = str_replace('/', '_', $request->ref_no);

            if ($request->hasFile('upload_mou') && $request->file('upload_mou')->isValid()) {
                $file = $request->file('upload_mou');
                $extension = $file->extension();
                $filename = 'public/uploads/incubationApplication/legal_documents/' . $appRefNoCleaned . '_MOU.' . $extension;

                $file->storeAs('public/uploads/incubationApplication/legal_documents', $appRefNoCleaned . '_MOU.' . $extension);
                $mou_filename = $appRefNoCleaned . '_MOU_1.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/legal_documents', $mou_filename);
            } else {
                throw new \Exception('Invalid or missing MOU file.');
            }

            StartupDocument::updateOrCreate(
                ['startup_id' => $request->application_id],
                ['incubation_agreement' => 'storage/uploads/incubationApplication/legal_documents/' . $mou_filename]
            );

            $equity_values = array_map('trim', explode(',', $equity_revenue));
            if (count($equity_values) !== 2) {
                throw new \Exception("Invalid equity and revenue format.");
            }

            $equity = $equity_values[0] === '' ? null : $equity_values[0];
            $revenue = $equity_values[1] === '' ? null : $equity_values[1];

            IncubationPeriod::updateOrCreate(
                ['startup_id' => $request->application_id],
                [
                    'agreement_date' => $request->start_date,
                    'expiry_date' => $request->end_date,
                    'agreement_file' => $mou_filename,
                    'equity' => $equity,
                    'revenue' => $revenue
                ]
            );

            $year = date('Y', strtotime($request->year));
            $incubation = Incubation::find($request->application_id);
            if (!$incubation) {
                throw new \Exception('Incubation record not found.');
            }

            $incubation->date_of_incorporate = $request->year;
            $incubation->year_of_incorporation = $year;
            $incubation->applicant_type = 'Company';
            if (empty($request->end_date)) {
                $incubation->iitk_alumni = 'FEP';
            }
            $incubation->save();

            DB::table('incubation_process')->where('startup_id', $request->application_id)->update([
                'mou_upload_status' => 1,
            ]);

            DB::commit();

            // 💡 FIXED THIS PART
            $mail_data = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $incubationManagerId,
                'for_id' => $incubationDetails[0]->startup_id,
                'name_to' => $incubationManagerName,
                'email_to' => $incubationManagerEmail,
                'email_subject' => 'DONOTREPLY - Agreement Uploaded For Incubation Application-' . $request->ref_no,
                'email_body' => "Dear $incubationManagerName,<br><br>Please do the needful action for final approval Application Reference No - $request->ref_no for $company. Click on the following link: https://incubate.siicincubator.com/ <br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];

            DB::table('mail_data')->insert($mail_data);
            Log::info("uploadmou: Mail data inserted", $mail_data);

            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request, $company) {
                $message->to($mail_data['email_to'], $mail_data['name_to']);
                $message->bcc('it-dev@iitkfirst.com');
                $message->subject($mail_data['email_subject']);

                $textPart = new \Symfony\Component\Mime\Part\TextPart("
Dear {$mail_data['name_to']},

Greetings!

We hope this message finds you well. Following the final approval of Application Reference No. {$request->ref_no} for {$company}, we kindly request you to upload the Incubation Certificate to complete the onboarding process.

You may upload the certificate by logging in at the following link:
https://incubate.siicincubator.com/

If you encounter any issues or need further guidance, please do not hesitate to contact us.

Thank you for your prompt attention to this matter.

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


  public function uploadCertificate(Request $request)
{
    Log::info('Approve request received', [
        'application_id' => $request->application_id,
        'ref_no' => $request->ref_no,
    ]);

    // Find the application process
    $process = IncubationProcess::where('startup_id', $request->application_id)->first();

    if ($process) {
        $process->incubation_certificate_action = 1;
        $process->save();

        Log::info('IncubationProcess updated', ['id' => $process->id]);

        // Update incubation form
        $form = Incubation::find($request->application_id);
        $startup_name = $form->startup_name;

        if ($form) {
            $form->status = 'Incubated';
            $form->year_of_incubation = date('Y');
            $form->save();

            Log::info('Incubation form updated', ['id' => $form->id]);
        }

        // Fetch applicant info
        $applicant = getApplicantDetailsByID($request->application_id)->first();
        $companyName = $applicant->name ?? 'Startup';
        $applicantEmail = $applicant->email ?? null;

        // Fetch vertical head info
         if (empty($process->switched_vertical_head_action)) {
            // No switch, use assigned vertical head
            $verticalHead = User::where('user_id', $process->assigned_vertical_head_id)->first();
        } else {
            // Switched, use switched vertical head
            $verticalHead = User::where('user_id', $process->switched_vertical_head_id)->first();
        }

        // Fallback if user not found
        $verticalHeadName = $verticalHead->name ?? 'Vertical Head';
        $verticalHeadEmail = $verticalHead->email ?? null;


        // Incubation manager info
        $incubationManagerEmail = Auth::user()->email;

        // Build email body
        $emailBody = "
            Dear Team of <strong>{$companyName}</strong>,<br><br>

            Congratulations !!!<br><br>

            We are pleased to inform you that your startup <strong>{$startup_name}</strong> has been selected for incubation at the Startup Incubation and Innovation Centre (SIIC), IIT Kanpur.<br><br>

            To support your journey with us, I am pleased to introduce you to our key point of contact:<br>
            <strong>{$verticalHeadName}</strong>,  who will be supporting you in your entrepreneurial journey.<br><br>

            We are excited to support your innovation journey and look forward to seeing your startup scale.<br><br>

            For any assistance, feel free to reach us out at <strong>{$incubationManagerEmail}</strong>.<br><br>

            Warm Regards,<br>
            Team SIIC, IIT Kanpur
        ";

        // Build email log
        $mailData = [
            'sender_id' => Auth::user()->user_id,
            'to_id' => $request->application_id,
            'for_id' => $request->application_id,
            'name_to' => $companyName,
            'email_to' => $applicantEmail,
            'email_cc1' => $incubationManagerEmail,
            'email_cc2' => $verticalHeadEmail,
            'email_subject' => 'DONOTREPLY - Welcome to SIIC, IIT Kanpur '.$startup_name,
            'email_body' => $emailBody,
            'email_send_status' => 0,
        ];

        DB::table('mail_data')->insert($mailData);

        // Send email
        if (!empty($applicantEmail) && filter_var($applicantEmail, FILTER_VALIDATE_EMAIL)) {
            Mail::send([], [], function ($message) use ($mailData) {
                $message->to($mailData['email_to'])
                        ->bcc('it-dev@iitkfirst.com')
                        ->subject($mailData['email_subject']);

                if (!empty($mailData['email_cc1'])) {
                    $message->cc($mailData['email_cc1']);
                }

                if (!empty($mailData['email_cc2'])) {
                    $message->cc($mailData['email_cc2']);
                }

                $message->setBody(new \Symfony\Component\Mime\Part\TextPart($mailData['email_body'], 'utf-8', 'html'));
            });
            session()->flash('success_message', 'Application Finally Approved Successfully.');

           // Log::info("Incubation approval email sent to: {$mailData['email_to']}");
        } else {
            Log::warning("Invalid applicant email. Email not sent.", [
                'email' => $applicantEmail ?? 'null'
            ]);
        }

        return back()->with('success', 'Incubation approved successfully and email sent.');
    }

    return back()->with('error', 'Application process not found.');
}

    public function program_equity_sharing(Request $request)
    {
        Log::info('🔵 Entered program_equity_sharing method', $request->all());
        DB::beginTransaction();

        try {
            $application = IncubationProcess::with('startup')->find($request->application_id);

            if (!$application) {
                Log::warning('❌ Application not found', ['application_id' => $request->application_id]);
                session()->flash('error_message', 'Application not found.');
                return redirect()->back();
            }

            $startup = $application->startup;
            $company = $startup->startup_name ?? 'N/A';
            $equityRevenueSharing = "{$request->equity_value},{$request->revenue}";
            Log::info('ℹ️ Equity + Revenue parsed', ['equity' => $request->equity_value, 'revenue' => $request->revenue]);

            $cofounder = $startup->cofounderDetails()->first();
            $cofounderUser = User::where('email', $cofounder->email ?? null)->first();

            if (!$cofounderUser) {
                Log::warning('❌ Cofounder user not found', ['email' => $cofounder->email ?? 'null']);
            }

            // Determine action based on form input
            $actionInput = $request->input('action');
            $action = match ($actionInput) {
                'approve' => 2,
                'reject' => 3,
                default => 1,
            };
            Log::info('🔁 Action determined', ['form_input' => $actionInput, 'action_code' => $action]);

            // Fetch PIC session details
            $picEmail = $picUserId = $picName = null;
            if (Gate::allows('fetch-pic-details')) {
                $picEmail = Session::get('pic_email');
                $picName = Session::get('pic_name');
                $picUserId = Session::get('pic_user_id');
                Log::info('✅ PIC details fetched from session', compact('picEmail', 'picName', 'picUserId'));
            }

            // Prepare data for update
            $updateData = [
                'equity_revenue_sharing_action' => $action,
            ];

            if ($action === 2) {
                // Approved
                $updateData += [
                    'application_status' => 0,
                    'equity_revenue_sharing' => $equityRevenueSharing,
                    'reason_for_rejection' => null, // clear if previously rejected
                ];
            } elseif ($action === 3) {
                // Rejected
                $updateData += [
                    'application_status' => 0,
                    'reason_for_rejection' => $request->reason_for_rejection,
                ];
                Log::info('❗ Rejection Reason Captured', ['reason' => $request->reason_for_rejection]);
            } else {
                // Submitted by PIC
                $updateData += [
                    'application_status' => 1,
                    'l3_id' => $picEmail,
                    'l3_action' => 1,
                    'equity_revenue_sharing' => $equityRevenueSharing,
                    'reason_for_rejection' => null,
                ];
            }

            Log::info('📝 Updating application', ['application_id' => $application->id, 'updateData' => $updateData]);
            $application->update($updateData);
            Log::info('✅ Application updated successfully');

            $user = auth()->user();
            $userRole = $user->roles()->pluck('name')->first();
            Log::info('👤 Current user and role', ['user_id' => $user->id, 'role' => $userRole]);

            // Determine email direction
            if ($userRole !== 'PIC' && $action === 2) {
                $sender = $picUserId;
                $sendTo = $cofounderUser->user_id;
                $sendToName = $cofounderUser->name;
                $emailTo = $cofounderUser->email;
            } elseif ($userRole !== 'PIC') {
                $sender = $cofounderUser->user_id;
                $sendTo = $picUserId;
                $sendToName = $picName;
                $emailTo = $picEmail;
            } else {
                $sender = $picUserId;
                $sendTo = $cofounderUser->user_id;
                $sendToName = $cofounderUser->name;
                $emailTo = $cofounderUser->email;
            }

            // Get Incubation Manager email
            $incubationManagerEmail = null;
            $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();
            if ($incubationManager) {
                $incubationManagerEmail = $incubationManager->email;
                $incubationManagerName = $incubationManager->name;
                Log::info('📩 Incubation Manager Email', ['email' => $incubationManagerEmail]);
            }

            $formattedSharing = $this->formatEquityRevenueSharing($equityRevenueSharing);

            $mailData = [
                'sender_id' => $sender,
                'to_id' => $sendTo,
                'for_id' => $startup->id,
                'name_to' => $sendToName,
                'email_to' => $emailTo,
                'email_cc1' => $incubationManagerEmail,
                'email_subject' => "DONOTREPLY - Equity And Revenue Sharing For Incubation Application-{$request->ref_no}",
                'email_body' => "Dear $sendToName,<br><br>Please do the needful action for Equity And Revenue Sharing for Application Reference No - {$request->ref_no} for {$company}.<br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];
            MailData::create($mailData);
            Log::info('📧 MailData created', $mailData);

            $this->sendEquityMail($action, $mailData, $company, $request->ref_no, $formattedSharing, $incubationManagerName);
            Log::info('✅ Email sent successfully');

            /*  $incubation = Incubation::find( $startup->id);
            if ($incubation) {
                $incubation->status = 'Rejected';
                
                $incubation->save();
            }  */
            DB::commit();
            session()->flash('success_message', 'Response Submitted successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error("❌ Error in equity sharing: " . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            session()->flash('error_message', 'An error occurred while submitting the response.');
        }

        return redirect()->back();
    }


    // Helper: Format equity and revenue
    private function formatEquityRevenueSharing($value)
    {
        [$equity, $revenue] = array_map('trim', explode(',', $value) + ['', '']);
        return "$equity% equity, $revenue% revenue sharing";
    }

    // Helper: Send email based on action
    private function sendEquityMail($action, $mailData, $company, $refNo, $formattedSharing, $incubationManagerName)
    {
        $token = Str::random(60);
        $portalLink = "https://incubate.siicincubator.com/";

        $subject = $mailData['email_subject'];
        $to = $mailData['email_to'];
        $cc = $mailData['email_cc1'];
        $name = $mailData['name_to'];

        $messageBody = match ($action) {
            1 => "Dear $name,\n\nThank you for applying to the incubation program at SIIC, IIT Kanpur.\n\nPlease review and agree to the terms before your application can be processed further.\n\nFIRST will hold $formattedSharing...\n\n[Rest of content as needed]",
            2 => "Dear $name,\n\nThank you for accepting the terms and conditions of the incubation program at SIIC, IIT Kanpur.\n\nYour application with reference No. $refNo for $company has been accepted.",
            3 => "Dear $incubationManagerName,\n\nWe regret to inform you that the application with reference No. $refNo for $company has rejected the terms.\n\nPlease take required actions accordingly.",
        };

        Mail::send('auth.mail', ['token' => $token], function ($message) use ($to, $subject, $messageBody, $cc, $action) {
            $message->to($action == 3 ? Session::get('pic_email') : $to)
                ->bcc('it-dev@iitkfirst.com')
                ->cc($cc)
                ->subject($subject)
                ->setBody(new TextPart($messageBody));
        });
    }

   public function acceptResponse(Request $request)
{
    //Log::info("Request Data: ", $request->all());

    $request->validate([
        'application_id' => 'required|integer|exists:incubation_process,startup_id',
    ]);

    try {
        $incubationProcess = IncubationProcess::where('startup_id', $request->application_id)->first();

        if (!$incubationProcess) {
            return back()->with('error', 'Application not found.');
        }

        // Update incubation process status
        $incubationProcess->application_status = 1;
        $incubationProcess->incubationManager_action = 1;
        $incubationProcess->updated_at = now();
        $incubationProcess->save();

        Log::info("T&C Accepted by IM for Application ID: {$request->application_id}");

        // Get applicant details
        $applicantDetails = getApplicantDetailsByID($request->application_id)->first();
        $company = $applicantDetails->name ?? 'Startup';
        $email = $applicantDetails->email ?? null;

        // Determine the correct vertical head based on whether the switch has occurred
        if (empty($incubationProcess->switched_vertical_head_action)) {
            // No switch, use assigned vertical head
            $verticalHead = User::where('user_id', $incubationProcess->assigned_vertical_head_id)->first();
        } else {
            // Switched, use switched vertical head
            $verticalHead = User::where('user_id', $incubationProcess->switched_vertical_head_id)->first();
        }
        $form = Incubation::find($request->application_id);
        $startup_name = $form->startup_name;

        // Fallback if user not found
        $verticalHeadName = $verticalHead->name ?? 'Vertical Head';
        $verticalHeadEmail = $verticalHead->email ?? null;


        // Incubation manager info
        $incubationManagerEmail = Auth::user()->email;

        // Construct email body
        $emailBody = "
            Dear <strong>{$company}</strong>,<br><br>

            Congratulations !!!<br><br>

            Your Incubation application is selected.<br><br>

            We are pleased to inform you that your application bearing Ref. No. <strong>{$request->ref_no}</strong> is selected after thorough review by Evaluation Committee. As per our committee's review, your business idea qualifies the benchmark of incubation at SIIC IIT Kanpur.<br><br>

            We request you to upload your documents promptly for completing the incubation. To upload the document through SIIC portal, please click <a href='https://incubate.siicincubator.com/' target='_blank'>here</a>.<br><br>

            Should you upload requisite documents timely, we shall proceed for execution of the Agreement and related papers for successful onboarding.<br><br>

            For any assistance, feel free to reach us out at <strong>{$incubationManagerEmail}</strong>.<br><br>

            Warm Regards,<br>
            Team SIIC, IIT Kanpur
        ";

        // Prepare email log data
        $mailData = [
            'sender_id' => Auth::user()->user_id,
            'to_id' => $request->application_id,
            'for_id' => $request->application_id,
            'name_to' => $company,
            'email_to' => $email,
            'email_cc1' => $incubationManagerEmail,
            'email_cc2' => $verticalHeadEmail,
            'email_subject' => 'DONOTREPLY - You are selected !!! | Document Upload | Incubation Application for -'. $startup_name.'-'.$request->ref_no,
            'email_body' => $emailBody,
            'email_send_status' => 0,
        ];

        // Log mail data to DB
        DB::table('mail_data')->insert($mailData);

        // Send email
        if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Mail::send([], [], function ($message) use ($mailData) {
                $message->to($mailData['email_to'])
                        ->bcc('it-dev@iitkfirst.com')
                        ->subject($mailData['email_subject']);

                if (!empty($mailData['email_cc1'])) {
                    $message->cc($mailData['email_cc1']);
                }

                if (!empty($mailData['email_cc2'])) {
                    $message->cc($mailData['email_cc2']);
                }

                $message->setBody(new \Symfony\Component\Mime\Part\TextPart($mailData['email_body'], 'utf-8', 'html'));
            });

            Log::info("Email successfully sent to: {$mailData['email_to']}");
        } else {
            Log::warning("Applicant email is missing or invalid. Email not sent.", [
                'email' => $email ?? 'null'
            ]);
        }
        session()->flash('success_message', 'Response Approved successfully:');

        return back()->with('success', 'Terms & Conditions accepted successfully and email sent.');
    } catch (\Exception $e) {
        Log::error('Accept Response Error: ' . $e->getMessage());
        return back()->with('error', 'Something went wrong while accepting.');
    }
}

    public function rejectResponse(Request $request)
    {
        Log::info("Request Data: ", $request->all());
        $request->validate([
            'application_id' => 'required|integer|exists:incubation_process,startup_id',
        ]);

        try {
            $incubationProcess = \App\Models\IncubationProcess::where('startup_id', $request->application_id)->first();
            $incubationForm = \App\Models\Incubation::find($request->application_id);

            if ($incubationProcess) {
                $incubationProcess->application_status = 3; // Rejected by IM
                $incubationProcess->updated_at = now();
                $incubationProcess->save();

                Log::info("T&C Rejected by IM for Application ID: {$request->application_id}");
            }

            if ($incubationForm) {
                $incubationForm->status = 'Rejected';
                $incubationForm->updated_at = now();
                $incubationForm->save();

                Log::info("Application status updated to Rejected in incubation_form for ID: {$request->application_id}");
            }

            return back()->with('success', 'Terms & Conditions rejected successfully.');
        } catch (\Exception $e) {
            Log::error('Reject Response Error: ' . $e->getMessage());
            return back()->with('error', 'Something went wrong while rejecting.');
        }
    }
}
