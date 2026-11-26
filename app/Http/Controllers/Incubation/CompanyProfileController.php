<?php

namespace App\Http\Controllers\Incubation;

use App\Http\Controllers\Concerns\HandlesIncubationFiles;
use App\Http\Controllers\Controller;
use App\Models\Incubation;
use App\Models\IncubationPeriod;
use App\Models\IncubationProcess;
use App\Models\Revenue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * Handles company profile updates (name, logo, address, stage, etc.).
 */
class CompanyProfileController extends Controller
{
    use HandlesIncubationFiles;

    public function __construct()
    {
        $this->middleware('fetch.gate.values');
    }

    // =========================================================================
    // Logo upload
    // POST form/updateLogo
    // =========================================================================

    public function update_CompanyLogo(Request $request)
    {
        $companyProfile = Incubation::find($request->application_id);

        if (! $companyProfile) {
            return redirect()->back()->with('error', 'Company profile not found.');
        }

        if ($request->hasFile('company_logo')) {
            $file = $request->file('company_logo');
            if ($file->isValid()) {
                $appRefNoCleaned = $this->cleanRefNo($request->ref_no);
                $filename = $appRefNoCleaned.'_Company_Logo.'.$file->extension();
                $file->storeAs('public/uploads/incubationApplication/incubation_documents', $filename);
                $companyProfile->company_logo = '/storage/uploads/incubationApplication/incubation_documents/'.$filename;
            }
            $companyProfile->save();
        }

        session()->flash('success_message', 'Company logo uploaded successfully.');

        return redirect()->back();
    }

    // =========================================================================
    // Full profile update
    // POST form/editCompanyProfile
    // =========================================================================

    public function update_CompanyProfile(Request $request)
    {
        Log::info('update_CompanyProfile request:', $request->all());

        try {
            $validatedData = $request->validate([
                'company_name' => 'nullable',
                'company_email' => 'nullable|email',
                'company_add' => 'nullable',
                'companystage' => 'nullable',
                'startup_value' => 'nullable',
                'contact_number' => 'nullable',
                'cin' => 'nullable',
                'dpiit' => 'nullable',
                'company_pan' => 'nullable',
                'website_link' => 'nullable',
                'women_promoter' => 'nullable',
                'iitk_alumni' => 'nullable',
                'company_description' => 'nullable',
                'mode_of_incubation' => 'nullable',
                'agreement_date' => 'nullable',
                'expiry_date' => 'nullable',
                'date_of_incorporate' => 'nullable',
                'iitk_alumni_name' => 'nullable',
                'women_led_name' => 'nullable',
                'employment_permanent' => 'nullable',
                'employment_contractual' => 'nullable',
            ]);

            $companyProfile = Incubation::where('id', $request->application_id)->first();

            if (! $companyProfile) {
                Log::error('Company profile not found', ['application_id' => $request->application_id]);

                return response()->json(['error' => 'Company profile not found'], 404);
            }

            $companyProfile->update([
                'startup_name' => $validatedData['company_name'] ?? null,
                'email_id' => $validatedData['company_email'] ?? null,
                'registered_office_address' => $validatedData['company_add'] ?? null,
                'stage_of_startup' => $validatedData['companystage'] ?? null,
                'mobile_number' => $validatedData['contact_number'] ?? null,
                'cin' => $validatedData['cin'] ?? null,
                'dpiit' => $validatedData['dpiit'] ?? null,
                'company_pan' => $validatedData['company_pan'] ?? null,
                'website' => $validatedData['website_link'] ?? null,
                'women_promoter' => $validatedData['women_promoter'] ?? null,
                'iitk_alumni' => $validatedData['iitk_alumni'] ?? null,
                'mode_of_incubation' => $validatedData['mode_of_incubation'] ?? null,
                'description' => $validatedData['company_description'],
                'date_of_incorporate' => $validatedData['date_of_incorporate'] ?? null,
                'women_promoter_name' => $validatedData['women_led_name'] ?? null,
                'iitk_alumni_name' => $validatedData['iitk_alumni_name'] ?? null,
                'employment_permanent' => $validatedData['employment_permanent'] ?? null,
                'employment_contractual' => $validatedData['employment_contractual'] ?? null,
                'already_incubated' => $request->already_incubated ?? 'NA',
            ]);

            DB::table('startup_product_stage')->insert([
                'startup_id' => $request->application_id,
                'stage_name' => $validatedData['companystage'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('startup_stage')->insert([
                'startup_id' => $request->application_id,
                'stage_name' => $validatedData['startup_value'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            IncubationPeriod::updateOrCreate(
                ['startup_id' => $request->application_id],
                [
                    'year_of_incorporation' => $request->year_of_incorporation,
                    'mode_of_incubation' => $request->mode_of_incubation,
                ]
            );

            IncubationProcess::updateOrCreate(
                ['startup_id' => $request->application_id],
                ['equity_revenue_sharing' => $request->equity_value.','.$request->revenue_value]
            );

            $this->seedRevenueRows($request->application_id);

            session()->flash('success_message', 'Company profile updated successfully.');

            return redirect()->back();
        } catch (ValidationException $e) {
            Log::error('Validation errors in update_CompanyProfile', ['errors' => $e->errors()]);

            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Error in update_CompanyProfile', ['message' => $e->getMessage()]);

            return response()->json(['error' => 'An error occurred while updating the company profile'], 500);
        }
    }

    // =========================================================================
    // Private helpers
    // =========================================================================

    /**
     * Seed an empty Revenue row for every financial year from date_of_incorporate
     * up to the current financial year (matches original logic).
     */
    private function seedRevenueRows(int $applicationId): void
    {
        $dateOfIncorporation = Incubation::where('id', $applicationId)
            ->pluck('date_of_incorporate')
            ->first();

        if (! $dateOfIncorporation) {
            return;
        }

        $year = (int) date('Y', strtotime($dateOfIncorporation));
        $month = (int) date('m', strtotime($dateOfIncorporation));

        $fyStart = $month >= 4 ? $year : $year - 1;
        $fyEnd = $fyStart + 1;

        $currentYear = (int) date('Y');

        while ($fyStart <= $currentYear) {
            $label = 'FY '.$fyStart.'-'.$fyEnd;

            Revenue::updateOrCreate([
                'startup_id' => $applicationId,
                'financial_year' => $label,
            ]);

            Log::info('Revenue row seeded', ['startup_id' => $applicationId, 'fy' => $label]);
            $fyStart++;
            $fyEnd++;
        }
    }
}
