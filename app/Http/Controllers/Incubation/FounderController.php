<?php

namespace App\Http\Controllers\Incubation;

use App\Http\Controllers\Concerns\HandlesIncubationFiles;
use App\Http\Controllers\Controller;
use App\Models\IncubationCofounderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * Handles all founder / co-founder profile operations:
 * edit existing founder, add new co-founder, delete co-founder.
 *
 * The original method had three branches gated on $request->type.
 * They are split into private helpers here but kept behind one public endpoint
 * to match the existing route.
 */
class FounderController extends Controller
{
    use HandlesIncubationFiles;

    public function __construct()
    {
        $this->middleware('fetch.gate.values');
    }

    // =========================================================================
    // Public endpoint: POST form/editFounderProfile
    // =========================================================================

    public function update_founderProfile(Request $request)
    {
        try {
            if ($request->type === 'edit') {
                return $this->handleEdit($request);
            }

            if ($request->type === 'add') {
                return $this->handleAdd($request);
            }

            if ($request->type === 'delete') {
                return $this->handleDelete($request);
            }

            return redirect()->back()->with('error', 'Invalid operation type.');
        } catch (ValidationException $e) {
            Log::error('Founder profile validation error: '.$e->getMessage());

            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    // =========================================================================
    // Edit existing founder
    // =========================================================================

    private function handleEdit(Request $request)
    {
        $appRefNoCleaned = $this->cleanRefNo($request->ref_no);

        $validatedData = $request->validate([
            'name' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'contact_number' => 'nullable|string|max:15',
            'alternate_contact_number' => 'nullable|string|max:15',
            'pan_number' => 'nullable|string|max:10',
            'highest_qualification' => 'nullable|string|max:255',
            'work_experience' => 'nullable|string|max:255',
            'role_in_venture' => 'nullable|string|max:255',
            'domain_expertise' => 'nullable|string|max:255',
            'full_time_in_venture' => 'nullable|string|max:255',
            'linkedin_profile_url' => 'nullable|url|max:255',
            'dob' => 'nullable|date',
            'onboarding_date' => 'nullable|date',
            'address' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'din' => 'nullable|string|max:8',
            'founder_adhar' => 'nullable|mimes:pdf|max:2048',
            'founder_profile' => 'nullable|string|max:1000',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cv' => 'nullable|mimes:pdf|max:2048',
            'kyc' => 'nullable|mimes:pdf|max:2048',
        ]);

        $founderProfile = IncubationCofounderDetail::where('id', $request->id)->first();
        if (! $founderProfile) {
            Log::error('Founder profile not found', ['id' => $request->id]);

            return redirect()->back()->with('error', 'Founder not found.');
        }

        // Extract counter from existing CV filename
        $counter = $this->extractFileCounter($founderProfile->cv);

        // Determine if this is the authenticated user's own profile
        $isOwnProfile = IncubationCofounderDetail::where('id', $request->id)
            ->where('email', Auth::user()->email)
            ->where('name', Auth::user()->name)
            ->exists();

        $commonFields = [
            'fathers_name' => $validatedData['father_name'],
            'contact_number' => $validatedData['contact_number'],
            'alternate_contact' => $validatedData['alternate_contact_number'],
            'pan_no' => $validatedData['pan_number'],
            'highest_qualification' => $validatedData['highest_qualification'],
            'work_experience' => $validatedData['work_experience'],
            'domain_expertise' => $validatedData['domain_expertise'],
            'full_time_in_venture' => $validatedData['full_time_in_venture'],
            'linkedin_profile_url' => $validatedData['linkedin_profile_url'],
            'dob' => $validatedData['dob'],
            'address' => $validatedData['address'],
            'position' => $validatedData['position'],
            'din' => $validatedData['din'],
            'founder_adhar' => $validatedData['founder_adhar'] ?? null,
            'founder_profile' => $validatedData['founder_profile'] ?? null,
            'onboarding_date' => $validatedData['onboarding_date'] ?? null,
        ];

        if ($isOwnProfile) {
            $founderProfile->update($commonFields);
        } else {
            IncubationCofounderDetail::where('id', $request->id)->update(array_merge($commonFields, [
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
            ]));
            $founderProfile->refresh();
        }

        // Handle file uploads
        if ($request->hasFile('profile_image') && $request->file('profile_image')->isValid()) {
            $file = $request->file('profile_image');
            $filename = $appRefNoCleaned.'_profileImage_'.$counter.'.'.$file->extension();
            $file->storeAs('public/uploads/incubationApplication/incubation_documents', $filename);
            $founderProfile->founder_image = $filename;
        }

        if ($request->hasFile('cv') && $request->file('cv')->isValid()) {
            $file = $request->file('cv');
            $filename = pathinfo($founderProfile->cv, PATHINFO_FILENAME).'.'.$file->extension();
            $path = $file->storeAs('public/uploads/incubationApplication/incubation_documents', $filename);
            $founderProfile->cv = basename($path);
        }

        if ($request->hasFile('kyc') && $request->file('kyc')->isValid()) {
            $file = $request->file('kyc');
            $filename = pathinfo($founderProfile->kyc, PATHINFO_FILENAME).'.'.$file->extension();
            $file->storeAs('public/uploads/incubationApplication/incubation_documents', $founderProfile->kyc);
            $founderProfile->kyc = $filename;
        }

        $founderProfile->save();

        session()->flash('success_message', 'Founder profile updated successfully.');

        return redirect()->back();
    }

    // =========================================================================
    // Add new co-founder
    // =========================================================================

    private function handleAdd(Request $request)
    {
        $appRefNoCleaned = $this->cleanRefNo($request->ref_no);

        // Get counter from latest existing co-founder's CV filename
        $latestFounder = IncubationCofounderDetail::where('startup_id', $request->startup_id)
            ->orderBy('id', 'desc')
            ->first();
        $counter = $this->extractFileCounter($latestFounder?->cv ?? '');

        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:10',
            'alternate_contact' => 'nullable|string|max:10',
            'email' => 'nullable|string|email|max:255',
            'fathers_name' => 'nullable|string|max:255',
            'pan_no' => 'nullable|string|max:10',
            'highest_qualification' => 'nullable|string|max:255',
            'work_experience' => 'nullable|integer|min:0',
            'role_in_venture' => 'nullable|string|max:255',
            'domain_expertise' => 'nullable|string|max:255',
            'full_time_in_venture' => 'nullable|string|max:3',
            'position' => 'nullable|string|max:255',
            'onboarding_date' => 'nullable|date',
            'founder_image' => 'nullable|file|mimes:jpg,png,jpeg|max:2048',
            'cv' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'kyc' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'founder_adhar' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'shareholder_agreement' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $coFounder = new IncubationCofounderDetail;
        $coFounder->startup_id = $request->startup_id;
        $coFounder->name = $validated['name'];
        $coFounder->contact_number = $validated['contact_number'];
        $coFounder->alternate_contact = $validated['alternate_contact'];
        $coFounder->email = $validated['email'];
        $coFounder->fathers_name = $validated['fathers_name'];
        $coFounder->pan_no = $validated['pan_no'];
        $coFounder->highest_qualification = $validated['highest_qualification'];
        $coFounder->work_experience = $validated['work_experience'];
        $coFounder->domain_expertise = $validated['domain_expertise'];
        $coFounder->full_time_in_venture = $validated['full_time_in_venture'];
        $coFounder->position = $validated['position'];
        $coFounder->onboarding_date = $validated['onboarding_date'];

        $nextCounter = $counter + 1;

        foreach ([
            'profile_image' => ['incubation_documents', '_profileImage_'.$nextCounter],
            'shareholder_agreement' => ['incubation_documents', '_shareholder_agreement_'.$nextCounter],
            'cv' => ['incubation_documents', '_CV_'.$nextCounter],
            'kyc' => ['incubation_documents', '_KYC_'.$nextCounter],
        ] as $field => [$subDir, $suffix]) {
            if ($request->hasFile($field) && $request->file($field)->isValid()) {
                $file = $request->file($field);
                $filename = $appRefNoCleaned.$suffix.'.'.$file->extension();
                $file->storeAs('public/uploads/incubationApplication/'.$subDir, $filename);

                $column = match ($field) {
                    'profile_image' => 'founder_image',
                    'shareholder_agreement' => 'shareholder_agreement',
                    default => $field,
                };
                $coFounder->$column = $filename;
            }
        }

        $coFounder->save();

        session()->flash('success_message', 'Co-Founder added successfully.');

        return redirect()->back()->with('success', 'Co-Founder added successfully');
    }

    // =========================================================================
    // Delete co-founder
    // =========================================================================

    private function handleDelete(Request $request)
    {
        $cofounder = IncubationCofounderDetail::find($request->dropdown);
        $cofounder?->delete();

        session()->flash('success_message', 'Co-founder deleted successfully.');

        return redirect()->back();
    }

    // =========================================================================
    // Helper
    // =========================================================================

    private function extractFileCounter(string $filename): int
    {
        $base = pathinfo($filename, PATHINFO_FILENAME);
        $pos = strrpos($base, '_');

        return $pos !== false ? (int) substr($base, $pos + 1) : 0;
    }
}
