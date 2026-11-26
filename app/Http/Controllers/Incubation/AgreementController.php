<?php

namespace App\Http\Controllers\Incubation;

use App\Http\Controllers\Concerns\HandlesIncubationFiles;
use App\Http\Controllers\Controller;
use App\Models\GrantAgreement;
use App\Models\Incubation;
use App\Models\IncubationPeriod;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mime\Part\TextPart;

/**
 * Handles incubation agreements (MOU) and grant agreement documents.
 *
 * ⚠️  Known bug: satisfiedAction() currently clears ALL GrantAgreement rows —
 *      scope it to startup_id before go-live (see TODO comment in that method).
 */
class AgreementController extends Controller
{
    use HandlesIncubationFiles;

    public function __construct()
    {
        $this->middleware('fetch.gate.values');
    }

    // =========================================================================
    // MOU / Startup Agreements
    // =========================================================================

    public function store_startupAgreement(Request $request)
    {
        try {
            $validated = $request->validate([
                'agreement_start.*' => 'nullable|date',
                'agreement_end.*' => 'nullable|date|after:agreement_start.*',
                'upload_agreement.*' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
                'equity_value.*' => 'nullable|numeric',
                'revenue_value.*' => 'nullable|numeric',
                'shares.*' => 'nullable|numeric',
                'remark.*' => 'nullable|string|max:255',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Validation failed.', 'errors' => $e->errors()], 422);
        }

        DB::beginTransaction();

        try {
            $incubation = Incubation::find($request->startup_id);
            if (! $incubation) {
                throw new \Exception('Startup not found.');
            }

            $wasGraduated = strcasecmp((string) $incubation->status, 'Graduated') === 0;
            $hasActiveAgreement = collect($request->agreement_end)
                ->filter()
                ->contains(fn ($d) => Carbon::parse($d)->endOfDay()->gte(now()));

            $appRefNoCleaned = $this->cleanRefNo($request->ref_no);

            $startCount = count($request->agreement_start);
            $endCount = count($request->agreement_end);
            $fileCount = count($request->file('upload_agreement'));

            if ($startCount !== $endCount || $startCount !== $fileCount) {
                return response()->json(['message' => 'Mismatch in agreement counts, end dates, and files.'], 400);
            }

            // Determine next counter
            $lastAgreement = IncubationPeriod::where('startup_id', $request->startup_id)
                ->where('agreement_file', 'like', $appRefNoCleaned.'_MOU_%')
                ->orderBy('id', 'desc')
                ->first();

            $counter = 1;
            if ($lastAgreement) {
                preg_match('/_MOU_(\d+)\.pdf$/', $lastAgreement->agreement_file, $matches);
                $counter = isset($matches[1]) ? (int) $matches[1] + 1 : 1;
            }

            foreach ($request->agreement_start as $index => $startDate) {
                $file = $request->file('upload_agreement')[$index];
                if (! $file->isValid()) {
                    throw new \Exception('One or more uploaded files are invalid.');
                }

                $filename = $appRefNoCleaned.'_MOU_'.$counter.'.'.$file->extension();
                $file->storeAs('public/uploads/incubationApplication/legal_documents', $filename);

                $data = [
                    'startup_id' => $request->startup_id,
                    'agreement_date' => $startDate,
                    'expiry_date' => $request->agreement_end[$index],
                    'agreement_file' => $filename,
                    'equity' => $request->equity_value[$index],
                    'revenue' => $request->revenue_value[$index],
                    'share' => $request->shares[$index] ?? null,
                    'remark' => $request->remark[$index] ?? null,
                ];

                $rowCount = IncubationPeriod::where('startup_id', '>', $request->startup_id)->count();
                if ($rowCount > 1) {
                    $data['re_incubation_status'] = 1;
                }

                IncubationPeriod::create($data);
                $counter++;
            }

            $incubation->status = $wasGraduated && ! $hasActiveAgreement ? 'Graduated' : 'Incubated';
            $incubation->save();

            DB::commit();
            session()->flash('success_message', 'Agreement uploaded successfully.');

            return response()->json(['message' => 'Agreements submitted successfully!', 'success' => true], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error submitting agreements: '.$e->getMessage());

            return response()->json(['message' => 'Error submitting agreements.', 'error' => $e->getMessage()], 500);
        }
    }

    public function edit_startupAgreement(Request $request)
    {
        try {
            $validated = $request->validate([
                'agreement_start' => 'nullable|date',
                'agreement_end' => 'nullable|date|after:agreement_start',
                'upload_agreement1' => 'nullable|file|mimes:pdf|max:2048',
                'equity_value' => 'nullable|numeric',
                'revenue_value' => 'nullable|numeric',
                'remark' => 'nullable|string|max:255',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Validation failed.', 'errors' => $e->errors()], 422);
        }

        DB::beginTransaction();

        try {
            $agreementDetails = IncubationPeriod::find($request->id);
            if (! $agreementDetails) {
                return response()->json(['message' => 'Agreement record not found.'], 404);
            }

            if ($request->hasFile('upload_agreement1')) {
                $file = $request->file('upload_agreement1');
                $existing = $agreementDetails->agreement_file;
                $filename = pathinfo($existing, PATHINFO_FILENAME).'.'.$file->extension();
                $file->storeAs('public/uploads/incubationApplication/legal_documents', $filename);
            } else {
                $filename = $agreementDetails->agreement_file;
            }

            $agreementDetails->update([
                'agreement_date' => $request->agreement_start,
                'expiry_date' => $request->agreement_end,
                'agreement_file' => $filename,
                'equity' => $request->equity_value,
                'revenue' => $request->revenue_value,
                'remark' => $request->remark,
            ]);

            $incubation = Incubation::find($request->startup_id);
            if ($incubation) {
                $isGraduated = strcasecmp((string) $incubation->status, 'Graduated') === 0;
                $hasActiveAgreement = ! empty($request->agreement_end)
                    && Carbon::parse($request->agreement_end)->endOfDay()->gte(now());

                if ($isGraduated && $hasActiveAgreement) {
                    $incubation->status = 'Incubated';
                }
                $incubation->save();
            }

            DB::commit();
            session()->flash('success_message', 'Agreement updated successfully.');

            return response()->json(['message' => 'Agreement updated successfully!', 'success' => true], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating agreement: '.$e->getMessage());

            return response()->json(['message' => 'Error updating agreement.', 'error' => $e->getMessage()], 500);
        }
    }

    public function getStartupAgreements(int $startupId)
    {
        $agreements = IncubationPeriod::where('startup_id', $startupId)->get();

        return response()->json($agreements);
    }

    // =========================================================================
    // Grant Agreement
    // =========================================================================

    public function upload_grantAgreement(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'startup_id' => 'required|integer',
            'ref_no' => 'required|string',
            'board_resolution' => 'nullable|mimes:pdf|max:1024',
            'grant_agree_draft' => 'nullable|mimes:doc,docx|max:1024',
            'Cancelled_Cheque' => 'nullable|mimes:png,jpg,jpeg|max:512',
            'fellowship_agmnt' => 'nullable|mimes:doc,docx|max:1024',
            'founders_consent' => 'nullable|mimes:pdf|max:1024',
            'reupload_reason' => 'array',
        ]);

        $appRefNoCleaned = $this->cleanRefNo($request->ref_no);

        $grantAgreement = GrantAgreement::updateOrCreate(
            ['startup_id' => $request->startup_id],
            ['ref_no' => $request->ref_no]
        );

        $fileFields = ['board_resolution', 'Cancelled_Cheque', 'grant_agree_draft', 'fellowship_agmnt', 'founders_consent'];
        $documentDisplayNames = [
            'board_resolution' => 'Board Resolution',
            'Cancelled_Cheque' => 'Cancelled Cheque / Bank Proof',
            'grant_agree_draft' => 'Grant Agreement Draft',
            'fellowship_agmnt' => 'Fellowship Agreement',
            'founders_consent' => 'Founders Consent',
        ];

        $reuploadReasons = [];
        $sendMail = false;

        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $ext = $file->getClientOriginalExtension();
                $filename = $appRefNoCleaned.'_'.$field.'.'.$ext;

                try {
                    $path = $file->storeAs('public/uploads/incubationApplication/grant_agreement', $filename);
                    if ($path) {
                        $grantAgreement->$field = $filename;
                    }
                } catch (\Exception $e) {
                    Log::error('Grant file upload error: '.$filename, ['error' => $e->getMessage()]);
                }
            }

            if (! empty($request->reupload_reason[$field])) {
                $reuploadReasons[$field] = $request->reupload_reason[$field];
                $grantAgreement->document_satisfied_action = 1;
                $sendMail = true;
            }
        }

        if ($request->role_name === 'Legal Team' && $sendMail) {
            $this->sendLegalRejectionMail($request, $reuploadReasons, $documentDisplayNames, $user);
        } elseif ($request->role_name === 'Incubatees') {
            $this->sendIncubateeUploadMail($request, $user);
        }

        $grantAgreement->reupload_reason = json_encode($reuploadReasons);
        $grantAgreement->save();

        return response()->json(['message' => 'Request Submitted Successfully!']);
    }

    public function viewgrant_Document(string $filename)
    {
        $path = 'public/uploads/incubationApplication/grant_agreement/'.$filename;

        if (! Storage::exists($path)) {
            abort(404, 'File not found');
        }

        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $typeMap = [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
        ];

        $contentType = $typeMap[$ext] ?? null;
        if (! $contentType) {
            abort(415, 'Unsupported file type');
        }

        return response(Storage::get($path))
            ->header('Content-Type', $contentType)
            ->header('Content-Disposition', 'inline; filename="'.$filename.'"');
    }

    /**
     * Mark grant documents as satisfied.
     *
     * TODO: Scope this update to startup_id — currently clears ALL rows!
     * Fix: GrantAgreement::where('startup_id', $request->startup_id)->update($update_domain);
     */
    public function satisfiedAction(Request $request)
    {
        Log::warning('satisfiedAction: clearing document_satisfied_action for ALL GrantAgreements — fix scope before go-live');

        // ⚠️ BUG: missing ->where('startup_id', $request->startup_id) — preserved from original
        GrantAgreement::query()->update([
            'reupload_reason' => null,
            'document_satisfied_action' => 2,
        ]);

        return response()->json(['message' => 'Updated successfully']);
    }

    // =========================================================================
    // Private mail helpers
    // =========================================================================

    private function sendLegalRejectionMail(Request $request, array $reasons, array $displayNames, $user): void
    {
        $applicant = getApplicantDetailsByID($request->startup_id)->first();
        if (! $applicant) {
            return;
        }

        $mailData = [
            'sender_id' => Auth::user()->user_id,
            'to_id' => $request->startup_id,
            'for_id' => $user->id,
            'name_to' => $applicant->name,
            'email_to' => $applicant->email,
            'email_subject' => 'Do Not Reply - Unsatisfied with Uploaded Documents For Incubation Application - '.$request->ref_no,
            'email_body' => "Dear {$applicant->name},<br><br>We are not satisfied with the documents.<br>Please re-upload: ".url('/incubation/applicationform').'<br><br>Kind Regards,<br>Team SIIC',
            'email_send_status' => '0',
        ];

        DB::table('mail_data')->insert($mailData);

        $formattedReasons = collect($reasons)
            ->map(fn ($reason, $doc) => 'Document: '.($displayNames[$doc] ?? $doc)."\nReason: {$reason}\n")
            ->implode("\n");

        Mail::send('auth.mail', ['token' => Str::random(60)], function ($message) use ($mailData, $formattedReasons, $request) {
            $message->to((string) $mailData['email_to'])
                ->bcc('rahul.tiwari@iitkfirst.com')
                ->subject($mailData['email_subject']);
            $message->setBody(new TextPart("Dear {$mailData['name_to']},\n\nWe're not satisfied with the uploaded documents for {$request->ref_no}.\n\n{$formattedReasons}\nLink: https://incubate.siicincubator.com/\n\nWarm Regards,\nTeam SIIC"));
        });
    }

    private function sendIncubateeUploadMail(Request $request, $user): void
    {
        $legalTeamName = Session::get('legal_team_head_name');
        $legalTeamEmail = Session::get('legal_team_head_email');

        if (! $legalTeamEmail) {
            return;
        }

        $mailData = [
            'sender_id' => Auth::user()->user_id,
            'to_id' => $request->startup_id,
            'for_id' => $user->id,
            'name_to' => $legalTeamName,
            'email_to' => $legalTeamEmail,
            'email_subject' => 'Do Not Reply - Document Uploaded By Startup For Incubation Application - '.$request->ref_no,
            'email_body' => "Dear {$legalTeamName},<br><br>Documents uploaded for {$request->ref_no}. Action required: https://incubate.siicincubator.com/<br><br>Kind Regards,<br>Team SIIC",
            'email_send_status' => '0',
        ];

        DB::table('mail_data')->insert($mailData);

        Mail::send('auth.mail', ['token' => Str::random(60)], function ($message) use ($mailData, $request) {
            $message->to((string) $mailData['email_to'])
                ->bcc('rahul.tiwari@iitkfirst.com')
                ->subject($mailData['email_subject']);
            $message->setBody(new TextPart("Dear {$mailData['name_to']},\n\nThe applicant has uploaded documents for {$request->ref_no}.\n\nLink: https://incubate.siicincubator.com/\n\nWarm Regards,\nTeam SIIC"));
        });
    }
}
