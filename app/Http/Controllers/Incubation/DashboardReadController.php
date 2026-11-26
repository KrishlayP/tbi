<?php

namespace App\Http\Controllers\Incubation;

use App\Http\Controllers\Concerns\HandlesIncubationFiles;
use App\Http\Controllers\Controller;
use App\Models\Equity;
use App\Models\Incubation;
use App\Models\IncubationApplicationFeedback;
use App\Models\IncubationCofounderDetail;
use App\Models\IncubationFinancialDetails;
use App\Models\IncubationPeriod;
use App\Models\IncubationProcess;
use App\Models\Patent;
use App\Models\Revenue;
use App\Models\StartupDocument;
use App\Models\StartupProductStage;
use App\Models\StartupStage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Handles all READ / lookup endpoints for the incubation dashboard.
 * No writes are performed here — zero side-effects.
 */
class DashboardReadController extends Controller
{
    use HandlesIncubationFiles;

    public function __construct()
    {
        $this->middleware('fetch.gate.values');
    }

    // -------------------------------------------------------------------------
    // viewForEditCompanyProfile
    // POST viewForEditCompanyProfile
    // Dispatches on modalName to return the right JSON payload for a modal form.
    // -------------------------------------------------------------------------
    public function viewForEditCompanyProfile(Request $request)
    {
        $id = $request->input('id');
        $fy = $request->input('fy');
        $applicationId = $request->input('applicationId');
        $modalName = $request->input('modalName');

        if (in_array($modalName, ['#editCompanyProfile', '#editCompanyProfileByPM'])) {
            $companyDetails = Incubation::find($applicationId);
            $incubationProcessDetails = IncubationProcess::where('startup_id', $applicationId)->first();

            if (! $companyDetails) {
                return response()->json(['error' => 'Company Details not found'], 404);
            }

            $response = array_merge(
                $companyDetails->toArray(),
                $incubationProcessDetails ? $incubationProcessDetails->toArray() : []
            );

            return response()->json($response);
        }

        if (in_array($modalName, ['#editFounderModal', '#viewProfileModal'])) {
            $founderDetails = IncubationCofounderDetail::where('id', $id)->first();
            if (! $founderDetails) {
                return response()->json(['error' => 'Founder Details not found'], 404);
            }

            return response()->json($founderDetails);
        }

        if ($modalName === '#addRevenueModal') {
            $equityRevenueSharing = Revenue::where('financial_year', $fy)
                ->where('startup_id', $request->startup_id)
                ->first();

            if (! $equityRevenueSharing) {
                return response()->json(['error' => 'Equity Revenue Sharing details not found'], 404);
            }

            return response()->json($equityRevenueSharing);
        }

        if ($modalName === '#updateEquityModal') {
            $equitySharingDetails = Equity::where('id', $id)->first();
            if (! $equitySharingDetails) {
                return response()->json(['error' => 'Equity Sharing details not found'], 404);
            }

            return response()->json($equitySharingDetails);
        }

        if ($modalName === '#edit_agreement_modal') {
            $incubationPeriodDetails = IncubationPeriod::where('id', $id)->first();
            if (! $incubationPeriodDetails) {
                return response()->json(['error' => 'Agreement related details not found'], 404);
            }

            return response()->json($incubationPeriodDetails);
        }

        if ($modalName === '#editFunding') {
            $fundingDetails = IncubationFinancialDetails::where('id', $id)->first();
            if (! $fundingDetails) {
                return response()->json(['error' => 'Funding details not found'], 404);
            }
            $filtered = collect($fundingDetails->toArray())
                ->filter(fn ($value) => ! is_null($value) && $value !== '');

            return response()->json($filtered);
        }

        return response()->json(['error' => 'Unknown modal'], 400);
    }

    // -------------------------------------------------------------------------
    // viewForCompanyDetails
    // POST viewForCompanyDetails
    // Aggregates the full company snapshot for the launch-application modal.
    // -------------------------------------------------------------------------
    public function viewForCompanyDetails(Request $request)
    {
        try {
            $applicationId = $request->input('applicationId');

            if ($request->input('modalName') !== '#launch-application-modal') {
                return response()->json(['error' => 'Invalid modal request'], 400);
            }

            $companyDetails = Incubation::find($applicationId);
            if (! $companyDetails) {
                return response()->json(['error' => 'Company Details not found'], 404);
            }

            $incubationProcessDetails = IncubationProcess::where('startup_id', $applicationId)->first();
            $founderDetails = IncubationCofounderDetail::where('startup_id', $applicationId)->get();
            $productStage = StartupProductStage::where('startup_id', $applicationId)->value('stage_name');
            $startupStage = StartupStage::where('startup_id', $applicationId)->value('stage_name');
            $revenueDetails = Revenue::where('startup_id', $applicationId)->get();
            $fundingDetails = IncubationFinancialDetails::where('startup_id', $applicationId)->get();
            $patentDetails = Patent::where('startup_id', $applicationId)->first();
            $startupDocument = StartupDocument::where('startup_id', $applicationId)->first();

            [$iecMomFile, $pitchdeck] = $this->resolveFiles($request, $startupDocument);

            [$totalAmount, $sources, $types, $latestDate] = $this->summariseFunding($fundingDetails);

            $feedbacks = IncubationApplicationFeedback::where('startup_id', $applicationId)
                ->where(fn ($q) => $q->whereIn('user_role', [2, 3])->orWhereNull('user_role'))
                ->get()
                ->groupBy('user_role');

            $ratings = $this->buildRatings($feedbacks);

            $response = array_merge(
                $companyDetails->toArray(),
                $incubationProcessDetails ? $incubationProcessDetails->toArray() : [],
                [
                    'ratings' => $ratings,
                    'cofounders' => $founderDetails,
                    'product_stage_name' => $productStage ?? 'N/A',
                    'startup_stage_name' => $startupStage ?? 'N/A',
                    'revenue' => $revenueDetails,
                    'fundings' => $fundingDetails,
                    'fund_summary' => [
                        'total_fund' => $totalAmount,
                        'sources' => ! empty($sources) ? implode(', ', array_unique($sources)) : 'N/A',
                        'types' => ! empty($types) ? implode(', ', array_unique($types)) : 'N/A',
                        'date_of_receipt' => $latestDate
                            ? date('d-M-Y', strtotime($latestDate.'-01-01'))
                            : 'N/A',
                    ],
                    'patent' => $patentDetails,
                    'iec_mom' => $iecMomFile,
                    'pitch_deck' => $pitchdeck,
                ]
            );

            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Something went wrong', 'message' => $e->getMessage()], 500);
        }
    }

    // -------------------------------------------------------------------------
    // getCofoundersByStartupId
    // POST get-cofounders
    // -------------------------------------------------------------------------
    public function getCofoundersByStartupId(Request $request)
    {
        $cofounders = IncubationCofounderDetail::where('startup_id', $request->startup_id)
            ->where('email', '!=', Auth::user()->email)
            ->select('id', 'name')
            ->get();

        return response()->json($cofounders);
    }

    // =========================================================================
    // Private helpers
    // =========================================================================

    private function resolveFiles(Request $request, ?StartupDocument $startupDocument): array
    {
        $iecMomFile = null;
        $pitchdeck = null;

        try {
            $presentationFileName = $request->input('presentation_file_name');
            $pitchdeckInput = $request->input('pitchdeck');

            if ($presentationFileName && $pitchdeckInput) {
                $pitchdeck = route('viewDocuments', ['filename' => $pitchdeckInput], true);
                if ($request->isSecure() && str_starts_with($pitchdeck, 'http:')) {
                    $pitchdeck = preg_replace('/^http:/i', 'https:', $pitchdeck);
                }
            }

            if ($startupDocument && $request->filled('refNo')) {
                $iecMomFile = route('viewlegal.file', [
                    'filename' => $this->cleanRefNo($request->refNo).'_IEC_MOM.pdf',
                ]);
                if ($request->isSecure() && str_starts_with($iecMomFile, 'http:')) {
                    $iecMomFile = preg_replace('/^http:/i', 'https:', $iecMomFile);
                }
            }
        } catch (\Exception $e) {
            Log::error('Error while preparing company files: '.$e->getMessage());
        }

        return [$iecMomFile, $pitchdeck];
    }

    private function summariseFunding($fundingDetails): array
    {
        $totalAmount = 0;
        $sources = [];
        $types = [];
        $latestDate = null;

        foreach ($fundingDetails as $item) {
            if (! empty($item->source)) {
                $sources[] = $item->source;
            }
            foreach (['equity' => 'Equity', 'debt' => 'Debt', 'fund_grant' => 'Grant', 'csr' => 'CSR'] as $field => $label) {
                if (! empty($item->$field)) {
                    $types[] = $label;
                    $totalAmount += (float) $item->$field;
                }
            }
            if (! empty($item->year)) {
                $latestDate = $item->year;
            }
        }

        return [$totalAmount, $sources, $types, $latestDate];
    }

    private function buildRatings($feedbacks): array
    {
        $ratings = [];
        foreach ([2, 3] as $role) {
            $feedback = $feedbacks[$role][0] ?? ($feedbacks[null][0] ?? null);
            if ($feedback) {
                $ratings[$role] = [
                    'name' => getNameByUserID($feedback->user_id) ?? 'N/A',
                    'feedbacks' => array_map(
                        fn ($n) => $feedback->{"feedback{$n}"} ?? null,
                        range(1, 10)
                    ),
                    'comment' => $feedback->comment ?? null,
                ];
            }
        }

        return $ratings;
    }
}
