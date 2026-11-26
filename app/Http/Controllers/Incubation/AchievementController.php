<?php

namespace App\Http\Controllers\Incubation;

use App\Http\Controllers\Concerns\HandlesIncubationFiles;
use App\Http\Controllers\Controller;
use App\Models\Award;
use App\Models\Copyright;
use App\Models\Patent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Handles Awards, Patents and Copyrights (IP / Achievements module).
 */
class AchievementController extends Controller
{
    use HandlesIncubationFiles;

    public function __construct()
    {
        $this->middleware('fetch.gate.values');
    }

    // =========================================================================
    // Awards
    // =========================================================================

    public function add_award(Request $request)
    {
        $appRefNoCleaned = $this->cleanRefNo($request->ref_no);

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'award_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $award = new Award;
        $filename = null;

        if ($request->hasFile('award_image')) {
            $file = $request->file('award_image');
            if ($file->isValid()) {
                $filename = $this->storeIncubationFile(
                    $file,
                    'startup_documents',
                    $appRefNoCleaned.'_awardImage.'.$file->extension()
                );
            }
        }

        $award->startup_id = $request->startup_id;
        $award->title = $validated['title'];
        $award->description = $validated['description'];
        $award->award_image = $filename;
        $award->name = '';
        $award->save();

        session()->flash('success_message', 'Award added successfully!');

        return redirect()->back();
    }

    public function getAwardDetails(Request $request)
    {
        $award = Award::where('startup_id', $request->input('startup_id'))->get();

        return response()->json(['award' => $award]);
    }

    public function update_award(Request $request)
    {
        $validated = $request->validate([
            'award_id' => 'nullable|integer',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $award = Award::findOrFail($validated['award_id']);
        $award->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
        ]);

        return response()->json(['success' => true, 'message' => 'Award updated successfully.']);
    }

    // =========================================================================
    // Patents
    // =========================================================================

    public function add_patent(Request $request)
    {
        $validated = $request->validate([
            'patent_title' => 'nullable|string|max:255',
            'patent_status' => 'nullable|string|max:20',
            'patent_number' => 'nullable|string|max:255',
            'publication_country' => 'nullable|string|max:255',
            'filing_date' => 'nullable|date',
        ]);

        Log::debug('Patent Validated Data: ', $validated);

        $patent = new Patent;
        $patent->startup_id = $request->startup_id;
        $patent->patent_title = $validated['patent_title'];
        $patent->status_of_patent = $validated['patent_status'];
        $patent->patent_number = $validated['patent_number'];
        $patent->publication_country = $validated['publication_country'];
        $patent->filing_date = $validated['filing_date'];
        $patent->save();

        session()->flash('success_message', 'Patent added successfully!');

        return redirect()->back();
    }

    public function getPatentDetails(Request $request)
    {
        $patents = Patent::where('startup_id', $request->input('startup_id'))->get();

        return response()->json(['patents' => $patents]);
    }

    public function update_patent_details(Request $request)
    {
        $validatedData = $request->validate([
            'patent_id' => 'nullable|exists:patents,id',
            'patent_title' => 'nullable|string|max:255',
            'patent_number' => 'nullable|string|max:50',
            'status_of_patent' => 'nullable|string|max:50',
            'publication_country' => 'nullable|string|max:100',
            'filing_date' => 'nullable|date',
        ]);

        try {
            $patent = Patent::findOrFail($validatedData['patent_id']);
            $patent->patent_title = $validatedData['patent_title'];
            $patent->patent_number = $validatedData['patent_number'];
            $patent->status_of_patent = $validatedData['status_of_patent'];
            $patent->publication_country = $validatedData['publication_country'];
            $patent->filing_date = $validatedData['filing_date'];
            $patent->save();

            return response()->json(['success' => true, 'message' => 'Patent details updated successfully.'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error updating patent details: '.$e->getMessage()], 500);
        }
    }

    // =========================================================================
    // Copyrights
    // =========================================================================

    public function add_copyright(Request $request)
    {
        $request->validate([
            'copyright_title' => 'nullable|string|max:255',
            'owner_name' => 'nullable|string|max:255',
            'registration_number' => 'nullable|string|max:50',
            'issue_date' => 'nullable|date',
            'duration' => 'nullable|integer',
            'description' => 'nullable|string',
        ]);

        Copyright::create([
            'startup_id' => $request->startup_id,
            'copyright_title' => $request->input('copyright_title'),
            'owner_name' => $request->input('owner_name'),
            'registration_number' => $request->input('registration_number'),
            'issue_date' => $request->input('issue_date'),
            'duration' => $request->input('duration'),
            'description' => $request->input('description'),
            'type' => $request->input('type'),
        ]);

        session()->flash('success_message', 'Copyright added successfully!');

        return redirect()->back();
    }

    public function getCopyrightDetails(Request $request)
    {
        $copyright = Copyright::where('startup_id', $request->input('startup_id'))->get();

        return response()->json(['copyright' => $copyright]);
    }

    public function update_copyright(Request $request)
    {
        $validated = $request->validate([
            'copyright_id' => 'nullable|exists:copyrights,id',
            'copyright_title' => 'nullable|string',
            'owner_name' => 'nullable|string',
            'registration_number' => 'nullable|string',
            'issue_date' => 'nullable|date',
            'duration' => 'nullable|string',
        ]);

        $copyright = Copyright::findOrFail($validated['copyright_id']);
        $copyright->update($validated);

        return response()->json(['success' => true]);
    }
}
