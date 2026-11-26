<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\Incubation;
use App\Models\IncubationCofounderDetail;
use App\Models\IncubationFinancialDetails;
use Illuminate\Validation\ValidationException;
use App\Models\IncubationProcess;
use App\Models\IncubationGraduationDetails;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

use Illuminate\Support\Str;
use Symfony\Component\Mime\Part\TextPart;
use RealRashid\SweetAlert\Facades\Alert;
use DateTime;
use  Illuminate\Support\Facades\Mail;
use App\Models\User;
use Carbon\Carbon;
use Hash;
use File;
use App\Exports\IncubatedStartupsExport;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Class IncubationController
 *
 * @package App\Http\Controllers
 *
 * This class handles various actions related to the Incubation application and its various stages.
 *
 * @author Manshi Shukla
 * @copyright (c) 2023
 */
class StartupController extends Controller
{
    /** ============================
     *  GLOBAL ALLOWED DEPARTMENTS
     *  ============================ */
    private $allowedDepartments = [
        "AI / ML",
        "GREENTECH / CLEANTECH / SOCIALTECH / MSME",
        "MEDTECH / BIOTECH",
        "IOT / ELECTRICAL & ELECTRONICS / MANUFACTURING",
        "DEFENCE & AEROSPACE",
        "AGRITECH AND CSR",
        "PORTFOLIO COMPLIANCE / GOVT BUSINESS DEVELOPMENT",
        "PLATFORM-BASED COMPANY",
        "CYBERSECURITY / FINTECH",
        "QUANTUM TECHNOLOGY",
        "ENERGY STORAGE DEVICES/EVs"
    ];

    /** View graduated startups */
    public function index()
    {
        $user = Auth::user();
        $userRoles = $user->roles()->pluck('name')->toArray();

        // Fetch only allowed departments
        $allDepartments = DB::table('departments')
            ->where('active_status', 'Active')
            ->whereIn('department', $this->allowedDepartments)
            ->pluck('department')
            ->toArray();

        // Fetch graduated startups
        $graduated_startups = DB::table('incubation_form')
            ->leftJoin('program', 'program.startup_id', '=', 'incubation_form.id')
            ->where('incubation_form.status', 'Graduated')
            ->select('incubation_form.*', 'program.name as program_name')
            ->orderBy('incubation_form.created_at', 'desc')
            ->get();

        return view('startup.graduated', compact('graduated_startups', 'userRoles', 'allDepartments'));
    }

    /** View centralised startups */
    public function centralised()
    {
        $user = Auth::user();
        $userRoles = $user->roles()->pluck('name')->toArray();

        // Fetch only allowed departments
        $allDepartments = DB::table('departments')
    ->where('active_status', 'Active')
    ->whereIn('department', $this->allowedDepartments)
    ->distinct()
    ->pluck('department')
    ->toArray();


        // Fetch startups for centralised view
        $centralised_startups = DB::table('incubation_form')
            ->leftJoin('program', 'program.startup_id', '=', 'incubation_form.id')
            ->where(function ($query) {
                $query->where('incubation_form.status', 'Incubated')
                    ->orWhere('incubation_form.iitk_alumni', '=', 'FEP');
            })
            ->whereNotIn('incubation_form.status', ['New Application', 'Graduated'])
            ->orderBy('incubation_form.created_at', 'desc')
            ->select('incubation_form.*', 'program.name as program_name')
            ->get();

        return view('startup.centralised', compact('centralised_startups', 'userRoles', 'allDepartments'));
    }

  
    public function exportIncubatedStartups()
    {
        return Excel::download(
            new IncubatedStartupsExport(),
            'incubated-startups-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function rejected()
    {
        $user = Auth::user();
        $userRoles = $user->roles()->pluck('name')->toArray();

        $centralised_startups = DB::table('incubation_form')
            ->where('status', 'rejected')
            ->orderBy('created_at', 'desc')
            ->get();

        $startupIds = $centralised_startups->pluck('id');
        $rejectionReasons = DB::table('incubation_process')
            ->whereIn('startup_id', $startupIds)
            ->whereNotNull('reason_for_rejection')
            ->orderByDesc('id')
            ->get(['startup_id', 'reason_for_rejection'])
            ->unique('startup_id')
            ->pluck('reason_for_rejection', 'startup_id');

        $currentYear = now()->year;
        $currentMonth = now()->month;
        $rejectedStats = [
            'total' => $centralised_startups->count(),
            'year' => $centralised_startups->filter(function ($startup) use ($currentYear) {
                return $startup->apply_date && Carbon::parse($startup->apply_date)->year === $currentYear;
            })->count(),
            'month' => $centralised_startups->filter(function ($startup) use ($currentYear, $currentMonth) {
                if (!$startup->apply_date) return false;
                $date = Carbon::parse($startup->apply_date);
                return $date->year === $currentYear && $date->month === $currentMonth;
            })->count(),
            'domains' => $centralised_startups->pluck('domain')
                ->filter(fn ($domain) => filled($domain))
                ->map(fn ($domain) => trim((string) $domain))
                ->unique()
                ->count(),
        ];

        $departments = DB::table('departments')->get();

        return view('startup.rejected', compact('centralised_startups', 'rejectionReasons', 'rejectedStats', 'departments', 'userRoles'));
    }

    /** View startup details */
    public function viewDetails($startup_id, $hashFragment)
    {
        try {
            if ($hashFragment == 'centralised') {
                $startups = DB::table('centralised')
                    ->where('id', $startup_id)
                    ->whereIn('status', ['Incubated', 'Re-Incubated'])
                    ->orderByDesc('id')
                    ->get();
            } else {
                $startups = DB::table('graduated')
                    ->where('id', $startup_id)
                    ->whereIn('status', ['Incubated', 'Re-Incubated'])
                    ->orderByDesc('id')
                    ->get();
            }

            return view('startup.startupdetails', compact('startups', 'hashFragment'));
        } catch (\Exception $e) {
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back();
        }
    }

  public function filterResults(Request $request)
{
    $allfilterDepartments = DB::table('departments')
        ->where('active_status', 'Active')
        ->get();

    $programs = DB::table('program')->select('name')->distinct()->get();

    $centralised_startups = DB::table('incubation_form')
        ->join('program', 'incubation_form.id', '=', 'program.startup_id')
        ->select(
            'incubation_form.*',
            'program.name as program_name'
        )
        ->orderBy('incubation_form.created_at', 'desc')

        ->when($request->category, fn ($q) =>
            $q->where('incubation_form.domain', $request->category)
        )

        ->when($request->year, fn ($q) =>
            $q->whereYear('incubation_form.apply_date', $request->year)
        )

        ->when($request->month, fn ($q) =>
            $q->whereMonth('incubation_form.apply_date', $request->month)
        )

        ->when($request->status, fn ($q) =>
            $q->where('incubation_form.status', $request->status)
        )

        ->when($request->program_name, fn ($q) =>
            $q->where('program.name', $request->program_name)
        )

        ->distinct()
        ->get();

    return view('startup.filtered', compact(
        'centralised_startups',
        'allfilterDepartments',
        'programs'
    ));
}


    public function expired()
    {
        $user = Auth::user();
        $userRoles = $user->roles()->pluck('name')->toArray();

        // Fetch allowed departments
        $allDepartments = DB::table('departments')
            ->where('active_status', 'Active')
            ->whereIn('department', $this->allowedDepartments)
            ->pluck('department')
            ->toArray();

        // Expiry logic
        $subQuery = DB::table('incubation_period')
            ->select('startup_id', DB::raw('MAX(expiry_date) as latest_expiry_date'))
            ->groupBy('startup_id');

        DB::table('incubation_form')
            ->joinSub($subQuery, 'latest_period', fn($join) =>
                $join->on('incubation_form.id', '=', 'latest_period.startup_id'))
            ->where('latest_period.latest_expiry_date', '<', now()->toDateString())
            ->whereNotIn('incubation_form.status', ['Graduated', 'Rejected'])
            ->update(['status' => 'Expired']);

        $expired_startups = DB::table('incubation_form')
            ->leftJoin('program', 'program.startup_id', '=', 'incubation_form.id')
            ->where('incubation_form.status', 'Expired')
            ->where(function ($q) {
                $q->where('incubation_form.iitk_alumni', '!=', 'FEP')
                  ->orWhereNull('incubation_form.iitk_alumni');
            })
            ->select('incubation_form.*', 'program.name as program_name')
            ->orderBy('incubation_form.created_at', 'desc')
            ->get();

        return view('startup.expired', compact('expired_startups', 'allDepartments', 'userRoles'));
    }


    public function graduateStartup(Request $request)
    {
        $user = Auth::user();
        $user_id = $user->user_id;

        $startupId = $request->input('id');
        $notes = $request->input('graduate_notes');

        Log::info('Graduation Request', [
            'startup_id' => $startupId,
            'graduate_notes' => $notes
        ]);

        try {
            if (!$startupId) {
                Log::error('Startup ID missing.');
                return redirect()->back()->with('error', 'Startup not found.');
            }

            // Fetch startup with program name
            $startup = DB::table('incubation_form')
                ->leftJoin('program', 'program.startup_id', '=', 'incubation_form.id')
                ->where('incubation_form.id', $startupId)
                ->select('incubation_form.incubation_ref_no', 'program.name as program_name')
                ->first();

            if (!$startup) {
                Log::error('Startup reference not found.');
                return redirect()->back()->with('error', 'Startup reference not found.');
            }

            // Check for invalid program name
            /*    if (is_null($startup->program_name) || $startup->program_name === 'NA') {
                Log::warning('Graduation not allowed: Startup not associated with a valid program.', [
                    'startup_id' => $startupId,
                    'program_name' => $startup->program_name
                ]);
                return redirect()->back()->with('error', 'Graduation not allowed: Startup is not part of a valid program.');
            } */

            // Update incubation status to graduated
            DB::table('incubation_form')
                ->where('id', $startupId)
                ->update(['status' => 'graduated']);

            // Update graduation certificate flag
            IncubationProcess::where('startup_id', $startupId)->update([
                'graduation_certificate_action' => '1'
            ]);

            // Handle uploaded documents
            if ($request->hasFile('graduate_documents')) {
                $documents = $request->file('graduate_documents');
                $ref_no = str_replace("/", "_", $startup->incubation_ref_no);

                foreach ($documents as $document) {
                    $extension = $document->getClientOriginalExtension();
                    $filename = $ref_no . '_GRADUATION_CERTIFICATE.' . $extension;

                    $document->storeAs('public/uploads/incubationApplication/startup_documents', $filename);

                    DB::table('startup_documents')->updateOrInsert(
                        ['startup_id' => $startupId],
                        [
                            'graduation_certificate' => $filename,
                            'updated_at' => now(),
                        ]
                    );

                    IncubationGraduationDetails::create([
                        'startup_id' => $startupId,
                        'user_id' => $user_id,
                        'graduation_date' => now()->toDateString(),
                        'graduation_comment' => $notes,
                        'graduation_document' => $filename,
                        'legal_team_action' => 1,
                        'legal_team_id' => $user->user_id,
                        'incubation_ref_no' => $ref_no,
                    ]);

                    Log::info('Graduation certificate uploaded and recorded.', [
                        'startup_id' => $startupId,
                        'filename' => $filename,
                        'program_name' => $startup->program_name
                    ]);
                }
            }

            session()->flash('success_message', 'Graduation Process Completed successfully.');
            return redirect()->back();
        } catch (\Exception $e) {
            Log::error('Graduation process failed.', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()->with('error', 'An error occurred during the graduation process.');
        }
    }



public function downloadGrantTemplate(Request $request)
{
    $program = $request->input('program');

    Log::info("Grant Download Hit Controller", [
        'program_received' => $program
    ]);

    $files = [
        'C3ihub - Cohort 6' => 'uploads/incubationApplication/C3I-HubAGREEMENT_FORMS.zip',
        'SBI Foundation LEAP Innovators for Bharat' => 'uploads/incubationApplication/SBI_AGREEMENT_FORMS.zip',
    ];

    $filePath = $files[$program] ?? 'uploads/incubationApplication/Default_Agreement_Forms.zip';
    $fullPath = storage_path('app/public/' . $filePath);

    if (Storage::disk('public')->exists($filePath)) {
        return response()->download($fullPath, 'Grant_Agreement_Forms.zip', [
            'Content-Type' => 'application/zip'
        ]);
    }

    return response()->json(['error' => 'File not found'], 404);
}




}
