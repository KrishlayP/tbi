<?php

namespace App\Http\Controllers\Incubation;

use App\Http\Controllers\Concerns\HandlesIncubationFiles;
use App\Http\Controllers\Controller;
use App\Models\Equity;
use App\Models\IncubationFinancialDetails;
use App\Models\Revenue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Handles all financial data: funding rounds, revenue, and equity tracking.
 */
class FinancialController extends Controller
{
    use HandlesIncubationFiles;

    public function __construct()
    {
        $this->middleware('fetch.gate.values');
    }

    // =========================================================================
    // Funding
    // =========================================================================

    public function add_fund(Request $request)
    {
        $appRefNoCleaned = $this->cleanRefNo($request->ref_no);

        $request->validate([
            'funding_type' => 'nullable|string',
            'fund_amount' => 'nullable|numeric|min:0',
            'funding_agency' => 'nullable|string',
            'category' => 'nullable|string',
            'type' => 'nullable|string',
            'stage' => 'nullable|string',
            'year' => 'nullable|string',
            'funding_doc' => 'nullable|file|mimes:pdf',
        ]);

        DB::beginTransaction();

        $funding = new IncubationFinancialDetails;
        $funding->startup_id = $request->startup_id;
        $funding->funding_agency = $request->input('funding_agency');
        $funding->source = $request->input('funding_name');
        $funding->category = $request->input('category');
        $funding->type = $request->input('type');
        $funding->stage = $request->input('stage');
        $funding->year = $request->input('year');

        if ($request->hasFile('funding_doc')) {
            $file = $request->file('funding_doc');
            if ($file->isValid()) {
                $existingCount = IncubationFinancialDetails::where('startup_id', $request->startup_id)
                    ->where('fund_documentation', 'LIKE', "{$appRefNoCleaned}_fund_doc%")
                    ->count();

                $filename = $appRefNoCleaned.'_fund_doc_'.($existingCount + 1).'.'.$file->extension();
                $file->storeAs('public/uploads/incubationApplication/startup_documents', $filename);
                $funding->fund_documentation = $filename;
            }
        }

        $this->assignFundAmount($funding, $request->funding_type, $request->input('fund_amount'));

        $funding->save();
        DB::commit();

        session()->flash('success_message', 'Funding added successfully!');

        return redirect()->back();
    }

    public function edit_fund(Request $request)
    {
        $appRefNoCleaned = $this->cleanRefNo($request->ref_no);

        $request->validate([
            'funding_type' => 'nullable|string',
            'fund_amount' => 'nullable|numeric|min:0',
            'funding_agency' => 'nullable|string',
            'type' => 'nullable|string',
            'stage' => 'nullable|string',
            'year' => 'nullable|string',
            'funding_doc' => 'nullable|file|mimes:pdf',
        ]);

        DB::beginTransaction();

        try {
            $funding = IncubationFinancialDetails::where('id', $request->id)->first();

            if (! $funding) {
                session()->flash('error_message', 'Funding record not found!');

                return redirect()->back();
            }

            $funding->funding_agency = $request->input('funding_agency');
            $funding->source = $request->input('funding_name');
            $funding->category = $request->input('category');
            $funding->type = $request->input('type');
            $funding->stage = $request->input('stage');
            $funding->year = $request->input('year');

            if ($request->hasFile('funding_doc')) {
                $file = $request->file('funding_doc');
                if ($file->isValid()) {
                    $existingFile = $funding->fund_documentation;
                    if ($existingFile) {
                        $filename = $existingFile;
                    } else {
                        $lastFile = IncubationFinancialDetails::where('startup_id', $request->startup_id)
                            ->where('fund_documentation', 'LIKE', "{$appRefNoCleaned}_fund_doc%")
                            ->orderBy('fund_documentation', 'desc')
                            ->value('fund_documentation');

                        if ($lastFile) {
                            preg_match('/_fund_doc_(\d+)\./', $lastFile, $matches);
                            $counter = isset($matches[1]) ? intval($matches[1]) + 1 : 1;
                        } else {
                            $counter = 1;
                        }
                        $filename = "{$appRefNoCleaned}_fund_doc_{$counter}.{$file->extension()}";
                    }

                    $file->storeAs('public/uploads/incubationApplication/startup_documents', $filename);
                    $funding->fund_documentation = $filename;
                }
            }

            $this->assignFundAmount($funding, $request->funding_type, $request->input('fund_amount'));

            $funding->save();
            DB::commit();

            session()->flash('success_message', 'Funding updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating funding: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            session()->flash('error_message', 'An error occurred while updating funding.');
        }

        return redirect()->back();
    }

    // =========================================================================
    // Revenue
    // =========================================================================

    public function add_revenue(Request $request)
    {
        $appRefNoCleaned = $this->cleanRefNo($request->ref_no);
        $formattedFinancialYear = str_replace([' ', '-'], '_', 'FY '.$request->financial_year);
        $filename = null;

        if (isset($request->upload_balancesheet)) {
            $file = $request->file('upload_balancesheet');
            if ($file->isValid()) {
                $bsFilename = $appRefNoCleaned.'_'.$formattedFinancialYear.'_balancesheet.'.$file->extension();
                $file->storeAs('public/uploads/incubationApplication/financial_documents', $bsFilename);
                $filename = '/storage/uploads/incubationApplication/financial_documents/'.$bsFilename;
            }
        } else {
            $existing = Revenue::where('startup_id', $request->startup_id)
                ->where('financial_year', $request->financial_year)
                ->first();
            if ($existing && $existing->balancesheet) {
                $filename = $existing->balancesheet;
            }
        }

        Revenue::where('startup_id', $request->startup_id)
            ->where('financial_year', $request->financial_year)
            ->update([
                'balancesheet' => $filename,
                'total_revenue' => $request->totalRevenue,
                'percentage_of_revenue_share' => $request->revenueSharePercentage,
                'revenue_share' => $request->revenueShare,
                'status_of_revenue_share' => $request->revenueShareStatus,
                'turnover' => $request->turnover,
                'netprofit' => $request->netprofit,
                'current_valuation' => $request->currentvaluation,
            ]);

        session()->flash('success_message', 'Revenue updated successfully!');

        return redirect()->back();
    }

    // =========================================================================
    // Equity
    // =========================================================================

    public function add_equity(Request $request)
    {
        $request->validate([
            'totalShares' => 'nullable|integer',
            'paidUpCapital' => 'nullable|numeric',
            'equityPercentage' => 'nullable|numeric',
            'totalShareToBeTransferred' => 'nullable|integer',
            'shareTransferStatus' => 'nullable',
        ]);

        $inputs = [
            $request->input('totalShares'),
            $request->input('paidUpCapital'),
            $request->input('equityPercentage'),
            $request->input('totalShareToBeTransferred'),
            $request->input('shareTransferStatus'),
        ];

        if (empty(array_filter($inputs))) {
            session()->flash('error_message', 'At least one field must be filled to submit!');

            return redirect()->back();
        }

        $equity = new Equity;
        $equity->startup_id = $request->startup_id;
        $equity->total_shares = $request->input('totalShares');
        $equity->paid_up_capital = $request->input('paidUpCapital');
        $equity->equity_percentage = $request->input('equityPercentage');
        $equity->share_to_be_transferred = $request->input('totalShareToBeTransferred');
        $equity->share_transfer_status = $request->input('shareTransferStatus');
        $equity->save();

        session()->flash('success_message', 'Equity added successfully!');

        return redirect()->back();
    }

    public function update_equity(Request $request)
    {
        $request->validate([
            'totalShares' => 'nullable|integer',
            'paidUpCapital' => 'nullable|numeric',
            'equityPercentage' => 'nullable|numeric',
            'totalShareToBeTransferred' => 'nullable|integer',
            'shareTransferStatus' => 'nullable',
        ]);

        $equity = Equity::where('id', $request->id)->first();

        if ($equity) {
            $equity->total_shares = $request->input('totalShares');
            $equity->paid_up_capital = $request->input('paidUpCapital');
            $equity->equity_percentage = $request->input('equityPercentage');
            $equity->share_to_be_transferred = $request->input('totalShareToBeTransferred');
            $equity->share_transfer_status = $request->input('shareTransferStatus');
            $equity->save();

            session()->flash('success_message', 'Equity updated successfully!');
        } else {
            session()->flash('error_message', 'Equity record not found!');
        }

        return redirect()->back();
    }

    // =========================================================================
    // Private helpers
    // =========================================================================

    private function assignFundAmount(IncubationFinancialDetails $funding, ?string $type, $amount): void
    {
        $map = ['Grant' => 'fund_grant', 'Equity' => 'equity', 'CSR' => 'csr', 'Debt' => 'debt'];
        if (isset($map[$type])) {
            $funding->{$map[$type]} = $amount;
        }
    }
}
