<?php

namespace App\Http\Controllers\Concerns;

use App\Models\IncubationProcess;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;

/**
 * Shared helpers for all Incubation sub-controllers.
 *
 * Usage: add `use HandlesIncubationFiles;` to any Incubation controller.
 */
trait HandlesIncubationFiles
{
    /**
     * Clean a reference-number string so it can be used safely in filenames.
     * Example: "SIIC/STRAPP/2024/00167" → "SIIC_STRAPP_2024_00167"
     */
    protected function cleanRefNo(string $refNo): string
    {
        return str_replace('/', '_', $refNo);
    }

    /**
     * Store an uploaded file under storage/app/public/uploads/incubationApplication/{subDir}/
     * and return the RELATIVE path that can be persisted in the DB.
     *
     * @param  UploadedFile  $file  The uploaded file from the request.
     * @param  string  $subDir  Sub-directory, e.g. 'incubation_documents'
     * @param  string  $filename  Desired filename (with extension).
     * @return string Path stored in DB (relative to public disk root).
     */
    protected function storeIncubationFile(UploadedFile $file, string $subDir, string $filename): string
    {
        $storagePath = 'public/uploads/incubationApplication/'.$subDir;
        $file->storeAs($storagePath, $filename);

        // Return the public-URL-relative path for DB storage
        return '/storage/uploads/incubationApplication/'.$subDir.'/'.$filename;
    }

    /**
     * Fetch the Portfolio Manager details for a given startup.
     * Returns a JsonResponse so callers can either return it directly
     * or call ->getData() to get the stdClass.
     */
    protected function getPortfolioManagerDetails(int $startupId): JsonResponse
    {
        $incubationProcess = IncubationProcess::where('startup_id', $startupId)->first();

        if (! $incubationProcess) {
            return response()->json(['error' => 'Incubation process not found'], 404);
        }

        $portfolioManager = User::where('user_id', $incubationProcess->portfolioManager_id)->first();

        if (! $portfolioManager) {
            return response()->json(['error' => 'Portfolio Manager not found'], 404);
        }

        return response()->json([
            'id' => $portfolioManager->user_id,
            'name' => $portfolioManager->name,
            'email' => $portfolioManager->email,
        ]);
    }
}
