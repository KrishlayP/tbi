<?php

namespace App\Http\Controllers\Incubation;

use App\Http\Controllers\Concerns\HandlesIncubationFiles;
use App\Http\Controllers\Controller;
use App\Http\Requests\Incubation\UploadBalanceSheetRequest;
use App\Models\Revenue;
use App\Models\StartupDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Handles all file serving and document upload for a startup's document pack.
 */
class StartupDocumentController extends Controller
{
    use HandlesIncubationFiles;

    public function __construct()
    {
        $this->middleware('fetch.gate.values');
    }

    // =========================================================================
    // Document upload (14 file fields)
    // =========================================================================

    public function upload_startupDocuments(Request $request)
    {
        $filenames = [];
        $appRefNoCleaned = $this->cleanRefNo($request->ref_no);

        /**
         * Map: request field → [storage subDir, DB column, suffix]
         * subDir is relative to public/uploads/incubationApplication/
         */
        $fileMap = [
            'onePagerFile' => ['startup_documents',    'one_pager',                        '_onePagerFile'],
            'presentation_file' => ['incubation_documents', 'pitch_deck',                     '_PRESENTATION'],
            'info_file' => ['incubation_documents', 'additional_info_file',              '_INFORMATION'],
            'annexure_1' => ['startup_documents',    'declaration_of_non_disqualification', '_annexure_1'],
            'annexure_2' => ['startup_documents',    'annexure2_draft_board_resolution', '_annexure_2'],
            'eec_info' => ['startup_documents',    'project_details',                  '_eec_info'],
            'draft_agreement' => ['startup_documents',    'draft_incubation_agreement',       '_draft_agreement'],
            'aoa_upload' => ['startup_documents',    'article_of_association',            '_AOA'],
            'upload_moa' => ['startup_documents',    'memorandum_of_association',         '_MOA'],
            'upload_coi' => ['startup_documents',    'certificate_of_incorporation',      '_COI'],
            'mgt_fields' => ['startup_documents',    'mgt_field_form_under_roc',          '_mgt_fields'],
            'aoc_fields' => ['startup_documents',    'aoc',                               '_AOC_4'],
            'upload_kyc' => ['startup_documents',    'kyc_of_directors',                  '_KYC'],
            'upload_inc' => ['startup_documents',    'inc_form',                          '_INC_20'],
            'declr_paidup' => ['startup_documents',    'declaration_paid_up',               '_declr_paidup'],
        ];

        try {
            DB::beginTransaction();

            foreach ($fileMap as $field => [$subDir, $column, $suffix]) {
                if ($request->hasFile($field) && $request->file($field)->isValid()) {
                    $file = $request->file($field);
                    $ext = $file->getClientOriginalExtension();
                    $filename = $appRefNoCleaned.$suffix.'.'.$ext;

                    $file->storeAs('public/uploads/incubationApplication/'.$subDir, $filename);
                    $filenames[$column] = $filename;
                }
            }

            StartupDocument::updateOrCreate(
                ['startup_id' => $request->startup_id],
                $filenames
            );

            DB::commit();
            session()->flash('success_message', 'Document uploaded successfully!');

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('upload_startupDocuments failed: '.$e->getMessage());

            return redirect()->back()->with('error', 'Failed to upload documents.');
        }
    }

    public function uploadBalanceSheet(UploadBalanceSheetRequest $request)
    {
        $file = $request->file('upload_balancesheet');
        $reference = $this->cleanRefNo($request->string('ref_no')->toString());
        $financialYear = str_replace([' ', '-'], '_', $request->string('fy')->toString());
        $filename = $reference.'_'.$financialYear.'_balancesheet.pdf';

        return DB::transaction(function () use ($request, $file, $filename) {
            $file->storeAs('public/uploads/incubationApplication/financial_documents', $filename);

            Revenue::query()->updateOrCreate(
                [
                    'startup_id' => $request->integer('startup_id'),
                    'financial_year' => $request->string('fy')->toString(),
                ],
                ['balancesheet' => '/storage/uploads/incubationApplication/financial_documents/'.$filename]
            );

            return redirect()->back()->with('success_message', 'Balance sheet uploaded successfully.');
        });
    }

    // =========================================================================
    // File serving
    // =========================================================================

    /**
     * Serve a PDF. Picks financial_documents dir for filenames containing 'FY_',
     * otherwise startup_documents.
     */
    public function fetchPdf(string $filename)
    {
        $filename = $this->safeFilename($filename);
        $subDir = str_contains($filename, 'FY_') ? 'financial_documents' : 'startup_documents';
        $directory = storage_path('app/public/uploads/incubationApplication/'.$subDir.'/');

        if (! is_dir($directory)) {
            abort(404, 'File not found');
        }

        // Case-insensitive scan
        $matched = collect(scandir($directory))
            ->first(fn ($f) => strtolower($f) === strtolower($filename));

        if (! $matched) {
            Log::error('fetchPdf: file not found — '.$filename);
            abort(404, 'File not found');
        }

        return response()->file($directory.$matched);
    }

    public function fetchPdf_grantdocs(string $filename)
    {
        // Delegate to viewgrant_Document in AgreementController
        return app(AgreementController::class)->viewgrant_Document($this->safeFilename($filename));
    }

    public function showImage(string $filename)
    {
        $filename = $this->safeFilename($filename);
        $path = storage_path('app/public/uploads/incubationApplication/incubation_documents/'.$filename);

        if (! file_exists($path)) {
            abort(404, 'File not found.');
        }

        return response()->file($path, ['Content-Type' => mime_content_type($path)]);
    }

    public function viewLegalDocument(string $filename)
    {
        $filename = $this->safeFilename($filename);
        $path = 'public/uploads/incubationApplication/legal_documents/'.$filename;

        if (! Storage::exists($path)) {
            abort(404, 'File not found');
        }

        return response(Storage::get($path))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="'.$filename.'"');
    }

    public function uploadedviewDocument(string $filename)
    {
        $filename = $this->safeFilename($filename);
        $path = 'public/uploads/incubationApplication/incubation_documents/'.$filename;

        if (! Storage::exists($path)) {
            abort(404, 'File not found');
        }

        return response(Storage::get($path))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="'.$filename.'"');
    }

    public function downloadUserManual()
    {
        $filePath = 'uploads/incubationApplication/User_Manual.pdf';

        if (Storage::disk('public')->exists($filePath)) {
            return response()->download(
                storage_path('app/public/'.$filePath),
                'User_Manual.pdf',
                ['Content-Type' => 'application/pdf']
            );
        }

        return response()->json(['error' => 'File not found.'], 404);
    }

    private function safeFilename(string $filename): string
    {
        $decoded = rawurldecode($filename);

        if ($decoded !== basename($decoded) || ! preg_match('/\A[A-Za-z0-9._ -]+\z/', $decoded)) {
            abort(400, 'Invalid filename');
        }

        return $decoded;
    }
}
