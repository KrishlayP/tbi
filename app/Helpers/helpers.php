<?php

use App\Models\Stages;
use App\Models\Department;
use App\Models\StartupDocument;
use App\Models\IncubationCofounderDetail;
use App\Models\IncubationProcess;
use Illuminate\Support\Facades\DB;
use App\Models\Revenue;
use App\Models\Program;
use App\Models\Equity;
use App\Models\Mentor;
use App\Models\Award;
use App\Models\Patent;
use App\Models\Copyright;
use App\Models\GrantAgreement;
use App\Models\IncubationPeriod;
use App\Models\User;
use Illuminate\Http\Request;




if (!function_exists('getDetailsById')) {
    /**
     * Get details from the specified table by ID.
     *
     * @param  int  $id
     * @return \App\Models\Department|null
     */
    function getDetailsOfDepartmentById($id)
    {
        return Department::find($id);
    }
    function getDetailsOfStageById($id)
    {
        return Stages::find($id);
    }
    function getDocumentById($id)
    {
        return StartupDocument::where('startup_id', $id)->get();
    }
    function getFoundersEmailByStartupId($startup_id)
    {
        return IncubationCofounderDetail::where('startup_id', $startup_id)->pluck('email');
    }
    function getFinacialYearByStartupId($startup_id)
    {
        return Revenue::where('startup_id', $startup_id)->get();
    }
    function getEquityByStartupId($startup_id)
    {
        return Equity::where('startup_id', $startup_id)->get();
    }
    function getMentorByStartupId($startup_id)
    {
        return Mentor::where('startup_id', $startup_id)->get();
    }
    function getAwardsByStartupId($startup_id)
    {
        return Award::where('startup_id', $startup_id)->get();
    }
    function getPatentByStartupId($startup_id)
    {
        return Patent::where('startup_id', $startup_id)->get();
    }
    function getCopyrightByStartupId($startup_id)
    {
        return Copyright::where('startup_id', $startup_id)->get();
    }
    function getAgreementDetails($startup_id)
    {
        return IncubationPeriod::where('startup_id', $startup_id)->orderBy('id', 'desc')->get();
    }
    function getNameByUserID($user_id)
    {
        return User::where('user_id', $user_id)->pluck('name')->first();
    }
    function getRoRByStartupId($startup_id)
    {
        return IncubationProcess::where('startup_id', $startup_id)->pluck('reason_for_rejection')->first();
    }
    function getProgramsById($startup_id)
    {
        return Program::where('startup_id', $startup_id)->pluck('name')->first();
    }
    function getGrantAgrmtBystartuId($startup_id)
    {
        return GrantAgreement::where('startup_id', $startup_id)->get();
    }

    function getApplicantDetailsByID($startup_id)
    {

        return IncubationCofounderDetail::where('startup_id', $startup_id)->select('email', 'name')->get();
    }
   function getVerticalHeadNameByDept($dept_name)
{
    $verticalHeadUser = User::where('department', $dept_name)
        ->whereHas('roles', function ($query) {
            $query->where('name', 'Vertical Head');
        })
        ->latest('id') // get last inserted user
        ->first();

    if ($verticalHeadUser) {
        return [
            'vertical_head_email' => $verticalHeadUser->email,
            'vertical_head_name' => $verticalHeadUser->name,
            'vertical_head_user_id' => $verticalHeadUser->user_id,
        ];
    } else {
        return false;
    }
}
    function customEncrypt($data, $key, $iv)
    {
        return base64_encode(openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv));
    }
    function getAgreementDates($startup_id)
    {
        //  print_r($startup_id);

        $agreementData = IncubationPeriod::where('startup_id', $startup_id)
            ->selectRaw('MIN(agreement_date) as start_date, MAX(expiry_date) as end_date')
            ->first();

        // Get the last inserted row for that startup_id (assuming higher ID means more recent)
        $lastRecord = IncubationPeriod::where('startup_id', $startup_id)
            ->orderByDesc('id') // or 'agreement_date' if you prefer
            ->first();

        if (!$agreementData || (!$agreementData->start_date && !$agreementData->end_date)) {
            return null;
        }
         if (is_null($lastRecord?->expiry_date)) {
            $agreementData->end_date = null;
        }

        return $agreementData;
        
    }

        // If the last row's expiry_date is null, override the end_date to be null
        function getIncubationApplicationsWithProgram($department = null)
        {
            $query = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', '=', 'incubation_process.startup_id')
                ->join('program', 'incubation_form.id', '=', 'program.startup_id')
                ->where('incubation_process.application_status', '!=', 3)
                ->where('incubation_process.application_status', '!=', 4)
                ->where(function ($q) {
                    $q->where('incubation_form.status', 'New Application')
                        ->orWhere('incubation_form.status', 'Not Assigned');
                });

            if ($department) {
                $query->where('incubation_process.department', '=', $department);
            }

            return $query
                ->select('incubation_form.*', 'incubation_process.*', 'program.name as program_name')
                ->orderByDesc('incubation_form.id')
                ->get();
        }


        function getFeedbackMap()
        {
            $feedback = DB::table('incubation_application_feedback')
                ->join('incubation_form', 'incubation_application_feedback.startup_id', '=', 'incubation_form.id')
                ->join('program', 'incubation_form.id', '=', 'program.startup_id')
                ->select('incubation_application_feedback.*', 'incubation_form.*', 'program.name as program_name')
                ->get();

            return $feedback->keyBy('startup_id');
        }


        function mergeFeedback($detail, $feedbackMap)
        {
            $feedback = $feedbackMap->get($detail->id);
            if ($feedback) {
                foreach ($feedback as $key => $value) {
                    if (strpos($key, 'feedback') === 0 || $key === 'comment') {
                        $detail->$key = $value;
                    }
                }
            }
            return $detail;
        }


        function handleIncubateeDashboard($email, $department, $userRoles, $allDepartments, $allfilterDepartments)
        {
            $cofounder = DB::table('incubation_cofounder_details')->where('email', $email)->first();
            if (!$cofounder) return view('incubation.incubateedashboard')->with('error', 'No data found');

            $startupId = $cofounder->startup_id;

            $incubation_details = DB::table('incubation_form')
                ->join('incubation_process', 'incubation_form.id', 'incubation_process.startup_id')
                ->where('incubation_process.startup_id', $startupId)
                ->select('*')->orderByDesc('incubation_form.id')->get();

            $company_details = DB::table('incubation_form')->where('id', $startupId)->get();
            $incubation_financials = DB::table('incubation_financials')->where('startup_id', $startupId)->get();
            $incubation_process_details = DB::table('incubation_process')->where('startup_id', $startupId)->get();
            $applicationTimeline = app(\App\Http\Controllers\IncubationController::class)
                ->buildApplicationTimeline(
                    $incubation_details->first(),
                    $incubation_process_details->first() ?? (object) [],
                    !empty(getProgramsById($startupId))
                );
            $startup_founders = DB::table('incubation_form')
                ->rightJoin('incubation_cofounder_details', 'incubation_form.id', '=', 'incubation_cofounder_details.startup_id')
                ->where('incubation_cofounder_details.startup_id', $startupId)
                ->orderByDesc('incubation_form.id')->get();
            $incubation_period_details = DB::table('incubation_period')->where('startup_id', $startupId)->get();
            $graduationCertificate = DB::table('startup_documents')
                ->where('startup_id', $startupId)
                ->value('graduation_certificate');
            $graduationCertificateExists = !empty($graduationCertificate)
                && \Illuminate\Support\Facades\Storage::exists(
                    'public/uploads/incubationApplication/startup_documents/' . basename($graduationCertificate)
                );

            return view('incubation.incubateedashboard', compact(
                'incubation_details',
                'incubation_financials',
                'incubation_process_details',
                'cofounder',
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

          function forceHttps(string $url, Request $request): string
    {
        if ($request->isSecure() && strpos($url, 'http:') === 0) {
            return preg_replace('/^http:/i', 'https:', $url);
        }
        return $url;
    }
       
    }

