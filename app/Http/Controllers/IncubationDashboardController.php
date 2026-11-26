<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Incubation;
use App\Models\IncubationCofounderDetail;
use App\Models\IncubationFinancialDetails;
use App\Models\IncubationProcess;
use App\Models\GrantAgreement;
use App\Models\IncubationPeriod;
use App\Models\StartupDocument;
use App\Models\Revenue;
use App\Models\Patent;
use App\Models\Equity;
use App\Models\Award;
use App\Models\Copyright;
use Illuminate\Support\Facades\Validator;
use App\Models\StartupProductStage;
use App\Models\StartupStage;
use Illuminate\Validation\ValidationException;
use App\Models\IncubationApplicationFeedback;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Mime\Part\TextPart;
use RealRashid\SweetAlert\Facades\Alert;
use DateTime;
use  Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Department;
use Carbon\Carbon;
use Hash;
use File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate; // Import Gate facade
/**
 * Class IncubationController
 *
 * @package App\Http\Controllers
 *
 * This class handles various actions related to the Incubation application and its various stages.
 *
 * @author Manshi Shukla
 * @copyright (c) 2024
 */
class IncubationDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('fetch.gate.values');
    }

    public function update_CompanyLogo(Request $request)
    {
        // Find the company profile record by ID
        $companyProfile = Incubation::find($request->application_id);

        if (!$companyProfile) {
            return redirect()->back()->with('error', 'Company profile not found.');
        }

        // Clean the reference number to use as part of the file name
        $appRefNoCleaned = str_replace('/', '_', $request->ref_no);

        // Check if the file is present
        if ($request->hasFile('company_logo')) {
            // Debugging statement to verify file presence
            //  Log::info('File is present in the request.');

            if ($request->hasFile('company_logo')) {
                $file = $request->file('company_logo');
                if ($file->isValid()) {
                    $extension = $file->extension();
                    $pdfPath = asset('public/storage/uploads/incubationApplication/');
                    $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                    $filename = $pathWithoutDomain . '/' . $appRefNoCleaned . '_Company_Logo' . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/incubation_documents', $appRefNoCleaned . '_Company_Logo' . '.' . $extension);
                    $companyProfile->company_logo = $filename;
                }
            }

            $companyProfile->save();
            $user = Auth::user();
            $portfolioManagerDetails = $this->getPortfolioManagerDetails($request->application_id);
            $portfolioManagerArray = $portfolioManagerDetails->getData();
            /*    if (isset($portfolioManagerArray->email) && $portfolioManagerArray->email != null) {
                $portfolioManager_email = $portfolioManagerArray->email;
            $portfolioManager_name = $portfolioManagerArray->name;
            $portfolioManager_id = $portfolioManagerArray->id;
               
            $mailData = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $portfolioManager_id,
                'for_id' => $user->id,
                'name_to' => $portfolioManager_name,
                'email_to' => $portfolioManager_email,
                'email_subject' => 'Notification: Update to Incubation Application Logo - ' . $request->ref_no,
                'email_body' => "Dear {$portfolioManager_name},<br><br>
                We would like to inform you that the company logo has been successfully updated in the Incubation Application.<br><br>
                Should you require any further information, please do not hesitate to reach out.<br><br>
                Best regards,<br>
                Team SIIC",
                'email_send_status' => "0",
            ];
            
            DB::table('mail_data')->insert($mailData);

            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request) {
                $toAddress = (string) $mailData['email_to'];
                $message->to($toAddress);
                $message->bcc('rahul.tiwari@iitkfirst.com');
                $message->subject($mailData['email_subject']);
                $textPart = new TextPart("
Dear {$mailData['name_to']},

We would like to inform you that the company logo has been successfully updated in the Incubation Application.

Should you require any further information, please do not hesitate to reach out.

Best regards,
Team SIIC
                ");
                $message->setBody($textPart);
            });

        }    */
        }
        session()->flash('success_message', 'Company logo uploaded successfully:');
        return redirect()->back();
    }



    public function update_CompanyProfile(Request $request)
    {
        Log::info("Request Data:-------------------------------- ", $request->all());
        try {
            // Validate the request data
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
                'mode_of_incubation' => 'nullable',  // Make sure mode_of_incubation is validated if it's expected in the request
                'agreement_date' => 'nullable',
                'expiry_date' => 'nullable',
                'date_of_incorporate' => 'nullable',
                'iitk_alumni_name' => 'nullable',
                'women_led_name' => 'nullable',
                'employment_permanent' => 'nullable',
                'employment_contractual' => 'nullable',

            ]);

            // Check if year_of_incorporation is available in the request and process it
            if (!empty($validatedData['year_of_incubation'])) {
                $yearOfIncorporation = date('Y', strtotime($validatedData['year_of_incorporation'])) ?: null;
            }

            // Fetch the company profile
            $companyProfile = Incubation::where('id', $request->application_id)->first();
            //   Log::info("Company Profile Data: ", $companyProfile ? $companyProfile->toArray() : 'No profile found'); 
            $equity_revenue_sharing = $request->equity_value . ',' . $request->revenue_value;
            // Log::info('Validated Data:',['hjfhjfhfhf'=> $equity_revenue_sharing]);

            if ($companyProfile) {
                // Update company profile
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
                    'mode_of_incubation' => $validatedData['mode_of_incubation'] ?? null,  // Check for existence and default to null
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
                    'created_at' => now(), // Optional: Add timestamp if your table has a created_at column
                    'updated_at' => now()  // Optional: Add timestamp if your table has an updated_at column
                ]);


                DB::table('startup_stage')->insert([
                    'startup_id' => $request->application_id,
                    'stage_name' => $validatedData['startup_value'] ?? null,
                    'created_at' => now(), // Optional: Add timestamp if your table has a created_at column
                    'updated_at' => now()  // Optional: Add timestamp if your table has an updated_at column
                ]);
                // dd('done');
                // Insert or update revenue data for each financial year
                /*     $StartupStage = StartupStage::updateOrCreate(
                [
                    'startup_id' => $request->application_id, 
                    'stage_name' => "$request->companystage"
                ],
            ); */

                // Debugging: log the creation or update of StartupStage
                /*     Log::info('StartupStage created or updated', [
                'startup_id' => $request->application_id,
                'stage_name' => "$request->companystage"
            ]); */

                $IncubationPeriod = IncubationPeriod::updateOrCreate(
                    ['startup_id' => $request->application_id],
                    [
                        'year_of_incorporation' => $request->year_of_incorporation,
                        'mode_of_incubation' => $request->mode_of_incubation
                    ],
                );

                $IncubationProcess = IncubationProcess::updateOrCreate(
                    ['startup_id' => $request->application_id],
                    [
                        'equity_revenue_sharing' => $equity_revenue_sharing,
                    ],
                );


                // Debugging: log the creation or update of IncubationPeriod

                $dateOfIncorporation = Incubation::where('id', $request->application_id)->pluck('date_of_incorporate')->first();
                if ($dateOfIncorporation) {
                    $currentYear = date('Y');
                    $currentMonth = date('m');

                    // Calculate the financial year start based on the date_of_incorporation
                    $timestamp = strtotime($dateOfIncorporation);
                    $year = date('Y', $timestamp);
                    $month = date('m', $timestamp);

                    // Determine the starting financial year
                    if ($month >= 4) {
                        $financialYearStart = $year;
                        $financialYearEnd = $year + 1;
                    } else {
                        $financialYearStart = $year - 1;
                        $financialYearEnd = $year;
                    }

                    // Loop through financial years from the starting year to the current financial year
                    while ($financialYearStart <= $currentYear) {
                        $financial_year = $financialYearStart . '-' . $financialYearEnd;

                        // Insert or update revenue data for each financial year
                        $revenue = Revenue::updateOrCreate(
                            [
                                'startup_id' => $request->application_id,
                                'financial_year' => 'FY ' . $financial_year
                            ],
                        );

                        // Debugging: log the creation or update of revenue data
                        Log::info('Revenue data created or updated', [
                            'startup_id' => $request->application_id,
                            'financial_year' => 'FY ' . $financial_year
                        ]);

                        // Move to the next financial year
                        $financialYearStart++;
                        $financialYearEnd++;
                    }
                }

                Log::info('Company profile update completed', ['application_id' => $request->application_id]);

                session()->flash('success_message', 'Company profile updated successfully:');
                return redirect()->back();
            } else {
                Log::error('Company profile not found', ['application_id' => $request->application_id]);
                return response()->json(['error' => 'Company profile not found'], 404);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors
            Log::error('Validation errors occurred while updating the company profile', [
                'application_id' => $request->application_id,
                'errors' => $e->errors()
            ]);

            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            // Handle general exceptions
            Log::error('An error occurred while updating the company profile', [
                'application_id' => $request->application_id,
                'message' => $e->getMessage(),
                'stack_trace' => $e->getTraceAsString()
            ]);

            return response()->json(['error' => 'An error occurred while updating the company profile'], 500);
        }
    }

    public function update_founderProfile(Request $request)
    {
        $appRefNoCleaned = str_replace('/', '_', $request->ref_no);
        //Log::info("Request Data: ", $request->all()); 
        try {
            $user = Auth::user();
            $portfolioManagerDetails = $this->getPortfolioManagerDetails($request->startup_id);


            if ($request->type == 'edit') {
                $founderProfile = IncubationCofounderDetail::where('id', $request->id)->first();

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

                if ($founderProfile) {

                    $founderProfileexist = IncubationCofounderDetail::where('id', $request->id)
                        ->where('email', Auth::user()->email)
                        ->where('name', Auth::user()->name)
                        ->first();
                    Log::info('Found Founder Profile:', ['cv' => $founderProfile->cv]);
                    $existingFileName = $founderProfile->cv; // Example: "SIIC_STRAPP_2024_00167_CV_1.pdf"
                    ///////////////////////////////////////Geting counter //////////////////////////////////////
                    $fileNameWithoutExtension = pathinfo($existingFileName, PATHINFO_FILENAME);

                    $lastUnderscorePosition = strrpos($fileNameWithoutExtension, '_');

                    $counter = $lastUnderscorePosition !== false ? substr($fileNameWithoutExtension, $lastUnderscorePosition + 1) : 0;

                    //   Log::info('Extracted counter from file name:', ['counter' => $counter]);

                    // Check if the profile exists and matches the authenticated user's details
                    if ($founderProfileexist) {
                        // If the profile exists and matches, update only the fields that are not name and email
                        $founderProfile->update([

                            'fathers_name' => $validatedData['father_name'],
                            'contact_number' => $validatedData['contact_number'],
                            'alternate_contact' => $validatedData['alternate_contact_number'],
                            'pan_no' => $validatedData['pan_number'],
                            'highest_qualification' => $validatedData['highest_qualification'],
                            'work_experience' => $validatedData['work_experience'],
                            /*         'role_in_venture' => $validatedData['role_in_venture'],
 */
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

                        ]);
                    } else {
                        // If the profile doesn't exist or doesn't match, update all fields including name and email
                        IncubationCofounderDetail::where('id', $request->id)->update([
                            'name' => $validatedData['name'],
                            'email' => $validatedData['email'],
                            'fathers_name' => $validatedData['father_name'],
                            'contact_number' => $validatedData['contact_number'],
                            'alternate_contact' => $validatedData['alternate_contact_number'],
                            'pan_no' => $validatedData['pan_number'],
                            'highest_qualification' => $validatedData['highest_qualification'],
                            'work_experience' => $validatedData['work_experience'],
                            /*         'role_in_venture' => $validatedData['role_in_venture'],
 */
                            'domain_expertise' => $validatedData['domain_expertise'],
                            'full_time_in_venture' => $validatedData['full_time_in_venture'],
                            'linkedin_profile_url' => $validatedData['linkedin_profile_url'],
                            'dob' => $validatedData['dob'],
                            'address' => $validatedData['address'],
                            'position' => $validatedData['position'],
                            'din' => $validatedData['din'],
                            'onboarding_date' => $validatedData['onboarding_date'],

                            'founder_adhar' => $validatedData['founder_adhar'] ?? null,

                            /*   'founder_profile' => $validatedData['founder_profile'],*/
                        ]);
                    }


                    if ($request->hasFile('profile_image')) {
                        $file = $request->file('profile_image');
                        if ($file->isValid()) {

                            $extension = $file->extension();
                            $pdfPath = asset('public/storage/uploads/incubationApplication/');
                            $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                            $filename = $appRefNoCleaned . '_profileImage_' . $counter . '.' . $extension;
                            $file->storeAs('public/uploads/incubationApplication/incubation_documents', $filename);
                            $founderProfile->founder_image = $filename;
                        }
                    }
                    if ($request->hasFile('cv')) {

                        $file = $request->file('cv');
                        if ($file->isValid()) {

                            // Use the existing cv name if available
                            $existingFileName = $founderProfile->cv;
                            $extension = $file->extension();

                            // Create a unique filename if needed, or use the existing one
                            $filename = pathinfo($existingFileName, PATHINFO_FILENAME) . '.' . $extension;

                            // Define the path where the file will be stored
                            $storagePath = 'public/uploads/incubationApplication/incubation_documents';

                            // Store the file using storeAs() to avoid name conflicts
                            $path = $file->storeAs($storagePath, $filename);

                            // Update the $founderProfile->cv with the new filename
                            $founderProfile->cv = basename($path);  // Store only the file name, not the full path

                            // Optionally: Save the changes in the database if necessary
                            $founderProfile->save();
                        }
                    }


                    if ($request->hasFile('kyc')) {
                        $file = $request->file('kyc');
                        if ($file->isValid()) {
                            $existingFileName = $founderProfile->kyc; // Directly use the value of 'cv'
                            $extension = $file->extension();

                            $pdfPath = asset('public/storage/uploads/incubationApplication/');
                            $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                            $filename = pathinfo($existingFileName, PATHINFO_FILENAME) . '.' . $extension;

                            $file->storeAs('public/uploads/incubationApplication/incubation_documents', $existingFileName);
                            $founderProfile->kyc = $filename;
                        }
                    }

                    $founderProfile->save();
                    /*    if (isset($portfolioManagerArray->email) && $portfolioManagerArray->email != null) {

                         $portfolioManager_email = $portfolioManagerArray->email;
            $portfolioManager_name = $portfolioManagerArray->name;
            $portfolioManager_id = $portfolioManagerArray->id;

                    $mailData = [
                    'sender_id' => Auth::user()->user_id,
                    'to_id' => $portfolioManager_id,
                    'for_id' => $user->id,
                    'name_to' => $portfolioManager_name,
                    'email_to' => $portfolioManager_email,
                    'email_subject' => 'Notification: founder Profile Update - ' . $request->ref_no,
                    'email_body' => "Dear {$portfolioManager_name},<br><br>
                    We are writing to inform you that the founder Profile has been successfully updated in the Incubation Application.<br><br>
                    If you have any questions or need further assistance, please feel free to contact us.<br><br>
                    Best regards,<br>
                    Team SIIC",
                    'email_send_status' => "0",
                ];
                
                // Insert mail data
                DB::table('mail_data')->insert($mailData);
                
                // Send email
                $token = Str::random(60);
                Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request) {
                    $toAddress = (string) $mailData['email_to'];
                    $message->to($toAddress);
                    $message->bcc('rahul.tiwari@iitkfirst.com');
                    $message->subject($mailData['email_subject']);
                
                    // Create a plain text part for the email body
                    $textPart = new TextPart("
Dear {$mailData['name_to']},

We are writing to inform you that the founder Profile has been successfully updated in the Incubation Application.

If you have any questions or need further assistance, please feel free to contact us.

Best regards,
Team SIIC
    ");
                
                    $message->setBody($textPart);
                }); 
            } */
                    session()->flash('success_message', 'Founder profile updated successfully:');

                    return redirect()->back();
                } else {
                    Log::error('Founder profile not found');
                }
            } elseif ($request->type == 'add') {
                $founderProfile = IncubationCofounderDetail::where('startup_id', $request->startup_id)->orderBy('id', 'desc')->first();
                // $portfolioManagerArray = $portfolioManagerDetails->getData();
                $existingFileName = $founderProfile->cv; // Example: "SIIC_STRAPP_2024_00167_CV_1.pdf"
                $fileNameWithoutExtension = pathinfo($existingFileName, PATHINFO_FILENAME);

                $lastUnderscorePosition = strrpos($fileNameWithoutExtension, '_');

                $counter = $lastUnderscorePosition !== false ? substr($fileNameWithoutExtension, $lastUnderscorePosition + 1) : 0;
                //Log::info("@@@@@@@@@@@@@@@@@@", ['counter' => $counter]);

                $appRefNoCleaned = str_replace('/', '_', $request->ref_no);

                $founderProfile = IncubationCofounderDetail::where('startup_id', $request->startup_id)
                    ->first();
                // Validate input data including startup_id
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

                // Create a new instance of IncubationCofounderDetail
                $coFounder = new IncubationCofounderDetail();

                // Assign validated data
                $coFounder->startup_id = $request->startup_id;
                $coFounder->name = $validated['name'];
                $coFounder->contact_number = $validated['contact_number'];
                $coFounder->alternate_contact = $validated['alternate_contact'];
                $coFounder->email = $validated['email'];
                $coFounder->fathers_name = $validated['fathers_name'];
                $coFounder->pan_no = $validated['pan_no'];
                $coFounder->highest_qualification = $validated['highest_qualification'];
                $coFounder->work_experience = $validated['work_experience'];
                /*                 $coFounder->role_in_venture = $validated['role_in_venture'];
 */
                $coFounder->domain_expertise = $validated['domain_expertise'];
                $coFounder->full_time_in_venture = $validated['full_time_in_venture'];
                $coFounder->position = $validated['position'];
                $coFounder->onboarding_date = $validated['onboarding_date'];

                if ($request->hasFile('profile_image')) {
                    $file = $request->file('profile_image');
                    if ($file->isValid()) {

                        $extension = $file->extension();
                        $pdfPath = asset('public/storage/uploads/incubationApplication/');
                        $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                        $filename = $appRefNoCleaned . '_profileImage_' . $counter + 1 . '.' . $extension;
                        $file->storeAs('public/uploads/incubationApplication/incubation_documents', $filename);
                        $coFounder->founder_image = $filename;
                    }
                }
                if ($request->hasFile('shareholder_agreement')) {
                    $file = $request->file('shareholder_agreement');
                    if ($file->isValid()) {

                        $extension = $file->extension();
                        $filename = $appRefNoCleaned . '_shareholder_agreement_' . $counter + 1 . '.' . $extension;
                        $file->storeAs('public/uploads/incubationApplication/incubation_documents', $filename);
                        $coFounder->shareholder_agreement = $filename;
                    }
                }
                if ($request->hasFile('cv')) {

                    $file = $request->file('cv');
                    if ($file->isValid()) {

                        // Use the existing cv name if available
                        $existingFileName = $founderProfile->cv;
                        $extension = $file->extension();

                        // Create a unique filename if needed, or use the existing one
                        $filename = $appRefNoCleaned . '_CV_' . ($counter + 1) . '.' . $extension;

                        // Define the path where the file will be stored
                        $storagePath = 'public/uploads/incubationApplication/incubation_documents';

                        // Store the file using storeAs() to avoid name conflicts
                        $path = $file->storeAs($storagePath, $filename);

                        // Update the $founderProfile->cv with the new filename
                        $coFounder->cv = $filename;  // Store only the file name, not the full path

                        // Optionally: Save the changes in the database if necessary
                        $coFounder->save();
                    }
                }


                if ($request->hasFile('kyc')) {
                    $file = $request->file('kyc');
                    if ($file->isValid()) {
                        $existingFileName = $founderProfile->kyc; // Directly use the value of 'cv'
                        $extension = $file->extension();

                        $pdfPath = asset('public/storage/uploads/incubationApplication/');
                        $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                        $filename = $appRefNoCleaned . '_KYC_' . ($counter + 1) . '.' . $extension;

                        $file->storeAs('public/uploads/incubationApplication/incubation_documents', $filename);
                        $coFounder->kyc = $filename;
                    }
                }


                // Save the new co-founder record
                $coFounder->save();
                /*     if (isset($portfolioManagerArray->email) && $portfolioManagerArray->email != null) {

                $mailData = [
                    'sender_id' => Auth::user()->user_id,
                    'to_id' => $portfolioManager_id,
                    'for_id' => $user->id,
                    'name_to' => $portfolioManager_name,
                    'email_to' => $portfolioManager_email,
                    'email_subject' => 'Notification: New founder Added - ' . $request->ref_no,
                    'email_body' => "Dear {$portfolioManager_name},<br><br>
                    We are writing to inform you that the New founder has been successfully added in the Incubation Application.<br><br>
                    If you have any questions or need further assistance, please feel free to contact us.<br><br>
                    Best regards,<br>
                    Team SIIC",
                    'email_send_status' => "0",
                ];
                
                // Insert mail data
                DB::table('mail_data')->insert($mailData);
                
                // Send email
                $token = Str::random(60);
                Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request) {
                    $toAddress = (string) $mailData['email_to'];
                    $message->to($toAddress);
                    $message->bcc('rahul.tiwari@iitkfirst.com');
                    $message->subject($mailData['email_subject']);
                
                    // Create a plain text part for the email body
                    $textPart = new TextPart("
Dear {$mailData['name_to']},

We are writing to inform you that the New founder has been successfully added in the Incubation Application.

If you have any questions or need further assistance, please feel free to contact us.

Best regards,
Team SIIC
    ");
                
                    $message->setBody($textPart);
                });
            } */
                session()->flash('success_message', 'Co-Founder added Successfully .');

                return redirect()->back()->with('success', 'Co-Founder added successfully');
            } elseif ($request->type == 'delete') {
                $cofounder = IncubationCofounderDetail::find($request->dropdown);

                $cofounder->delete();
                session()->flash('success_message', 'co-founder deleted successfuly.');
                return redirect()->back();
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('An error occurred while updating the founder profile: ' . $e->getMessage());
            return response()->json(['errors' => $e->errors()], 422);
        }
    }


    public function viewForEditCompanyProfile(Request $request)
    {

        $startup_id = $request->input('startup_id');
        $fy = $request->input('fy');

        $id = $request->input('id');
        $refNo = $request->input('refNo');
        $applicationId = $request->input('applicationId');


        if ($request->input('modalName') == '#editCompanyProfile' || $request->input('modalName') == '#editCompanyProfileByPM') {

            $companyDetails = Incubation::find($applicationId);
            // $companyPeriod = IncubationPeriod::where('startup_id', $applicationId)->first();
            $IncubationProcessdetails = IncubationProcess::where('startup_id', $applicationId)->first();

            if (!$companyDetails) {
                return response()->json([
                    'error' => 'Company Details not found'
                ], 404);
            }

            // Merge both details into a single array
            $response = array_merge(
                $companyDetails->toArray(),
                $IncubationProcessdetails ? $IncubationProcessdetails->toArray() : []
            );

            return response()->json($response);
        }


        if ($request->input('modalName') == '#editFounderModal' || $request->input('modalName') == '#viewProfileModal') {

            $founderDetails = IncubationCofounderDetail::where('id', $id)->first();
            if (!$founderDetails) {
                return response()->json([
                    'error' => 'Founder Details not found'
                ], 404);
            } else {
                return response()->json($founderDetails);
            }
        }
        if ($request->input('modalName') == '#addRevenueModal') {
            $equityRevenueSharing = revenue::where('financial_year', $fy)
                ->where('startup_id', $request->startup_id)
                ->first();

            if ($equityRevenueSharing === null) {
                return response()->json([
                    'error' => 'Equity Revenue Sharing details not found'
                ], 404);
            } else {
                return response()->json($equityRevenueSharing);
            }
        }
        if ($request->input('modalName') == '#updateEquityModal') {
            $equitySharingDetails = Equity::where('id', $id)->first();;

            if ($equitySharingDetails === null) {
                return response()->json([
                    'error' => 'Equity Sharing details not found'
                ], 404);
            } else {
                return response()->json($equitySharingDetails);
            }
        }
        if ($request->input('modalName') == '#edit_agreement_modal') {
            $incubationPeriodDetails = IncubationPeriod::where('id', $id)->first();;
            Log::info("Request Data:---------------------- " . json_encode($id));
            if ($incubationPeriodDetails === null) {
                return response()->json([
                    'error' => 'Agreement related details not found'
                ], 404);
            } else {
                return response()->json($incubationPeriodDetails);
            }
        }
        if ($request->input('modalName') == '#editFunding') {
            $IncubationFinancialDetails = IncubationFinancialDetails::where('id', $id)->first();;

            if ($IncubationFinancialDetails === null) {
                return response()->json([
                    'error' => 'Funding details not found'
                ], 404);
            } else {
                // Filter out null or empty fields
                $filteredDetails = collect($IncubationFinancialDetails->toArray())
                    ->filter(function ($value, $key) {
                        // Only include fields that are not null or empty
                        return !is_null($value) && $value !== '';
                    });

                return response()->json($filteredDetails);
            }
        }
    }
    public function viewForCompanyDetails(Request $request)
    {
        //    Log::info("Request Data:111111111111111111111 ", $request->all());
        try {
            $applicationId = $request->input('applicationId');

            if ($request->input('modalName') == '#launch-application-modal') {

                $companyDetails = Incubation::find($applicationId);
                if (!$companyDetails) {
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

                $iecMomFile = null;
                $pitchdeck  = null;

                try {
                    // ✅ Handle encrypted pitch deck file
                    $presentationFileName = $request->input('presentation_file_name');
                    $pitchdeckInput       = $request->input('pitchdeck');

                    if ($presentationFileName && $pitchdeckInput) {
                        Log::info('Received pitchdeck and filename:', [
                            'pitchdeck' => $pitchdeckInput,
                            'filename'  => $presentationFileName
                        ]);

                        // Build decryption key + decrypt
                        $key = hash('sha256', basename($pitchdeckInput));
                        $iv  = '1234567890abcdef'; // must match encryption IV

                        $pitchdeck  = route('viewDocuments', ['filename' => $pitchdeckInput], true);
                        // ✅ Ensure HTTPS
                        if ($request->isSecure() && strpos($pitchdeck, 'http:') === 0) {
                            $pitchdeck = preg_replace('/^http:/i', 'https:', $pitchdeck);
                        }
                    }

                    // ✅ Handle IEC MoM
                    if ($startupDocument && $request->filled('refNo')) {
                        $iec_mom_file = str_replace('/', '_', $request->refNo) . '_IEC_MOM.pdf';
                        $iecMomFile   = route('viewlegal.file', ['filename' => $iec_mom_file]);

                        if ($request->isSecure() && strpos($iecMomFile, 'http:') === 0) {
                            $iecMomFile = preg_replace('/^http:/i', 'https:', $iecMomFile);
                        }
                    }
                } catch (\Exception $e) {
                    Log::error("Error while preparing company files: " . $e->getMessage());
                    $iecMomFile = null;
                    $pitchdeck  = null;
                }

                // ✅ Process fund summary safely
                $totalAmount = 0;
                $sources = [];
                $types = [];
                $latestDate = null;

                foreach ($fundingDetails as $item) {
                    if (!empty($item->source)) {
                        $sources[] = $item->source;
                    }
                    if (!empty($item->equity)) {
                        $types[] = 'Equity';
                        $totalAmount += (float) $item->equity;
                    }
                    if (!empty($item->debt)) {
                        $types[] = 'Debt';
                        $totalAmount += (float) $item->debt;
                    }
                    if (!empty($item->fund_grant)) {
                        $types[] = 'Grant';
                        $totalAmount += (float) $item->fund_grant;
                    }
                    if (!empty($item->csr)) {
                        $types[] = 'CSR';
                        $totalAmount += (float) $item->csr;
                    }

                    if (!empty($item->year)) {
                        $latestDate = $item->year;
                    }
                }

                // ✅ Feedback handling
                $feedbacks = IncubationApplicationFeedback::where('startup_id', $applicationId)
                    ->where(function ($query) {
                        $query->whereIn('user_role', [2, 3])
                            ->orWhereNull('user_role');
                    })
                    ->get()
                    ->groupBy('user_role');

                $ratings = [];

                foreach ([2, 3] as $role) {
                    $feedback = $feedbacks[$role][0]
                        ?? ($feedbacks[null][0] ?? null);

                    if ($feedback) {
                        $user_name = getNameByUserID($feedback->user_id);

                        $ratings[$role] = [
                            'name' => $user_name ?? 'N/A',
                            'feedbacks' => [
                                $feedback->feedback1 ?? null,
                                $feedback->feedback2 ?? null,
                                $feedback->feedback3 ?? null,
                                $feedback->feedback4 ?? null,
                                $feedback->feedback5 ?? null,
                                $feedback->feedback6 ?? null,
                                $feedback->feedback7 ?? null,
                                $feedback->feedback8 ?? null,
                                $feedback->feedback9 ?? null,
                                $feedback->feedback10 ?? null,
                            ],
                            'comment' => $feedback->comment ?? null,
                        ];
                    }
                }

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
                            'sources' => !empty($sources) ? implode(', ', array_unique($sources)) : 'N/A',
                            'types' => !empty($types) ? implode(', ', array_unique($types)) : 'N/A',
                            'date_of_receipt' => $latestDate
                                ? date('d-M-Y', strtotime($latestDate . '-01-01'))
                                : 'N/A',
                        ],
                        'patent' => $patentDetails,
                        'iec_mom' => $iecMomFile,
                        'pitch_deck' => $pitchdeck,
                    ]
                );

                return response()->json($response);
            }

            return response()->json(['error' => 'Invalid modal request'], 400);
        } catch (\Exception $e) {
            // Global catch-all safety
            return response()->json([
                'error' => 'Something went wrong',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getCofoundersByStartupId(Request $request)
    {
        $startup_id = $request->startup_id;
        $logedin_users_email = Auth::user()->email;

        // Retrieve co-founders where the email is not equal to the logged-in user's email
        $cofounders = IncubationCofounderDetail::where('startup_id', $startup_id)
            ->where('email', '!=', $logedin_users_email)
            ->select('id', 'name')
            ->get();

        return response()->json($cofounders);
    }


    public function add_award(Request $request)
    {

        // Log::info("Request Data: ", $request->all()); // Log all request data
        $appRefNoCleaned = str_replace('/', '_', $request->ref_no);

        // Validate input data
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'award_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $award = new Award();
        $filename = null;
        // One Pager file upload
        if ($request->hasFile('award_image')) {
            $file = $request->file('award_image');
            if ($file->isValid()) {
                $extension = $file->extension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename = $pathWithoutDomain . '/' . $appRefNoCleaned . '_awardImage' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_awardImage' . '.' . $extension);
            }
        }
        // Assign validated data
        $award->startup_id = $request->startup_id; // Use validated data
        $award->title = $validated['title'];
        $award->description = $validated['description'];
        $award->award_image = $filename;
        $award->name = "";
        $award->save();
        $user = Auth::user();
        $portfolioManagerDetails = $this->getPortfolioManagerDetails($request->sratup_id);
        $portfolioManagerArray = $portfolioManagerDetails->getData();
        /*   if (isset($portfolioManagerArray->email) && $portfolioManagerArray->email != null) {

        $portfolioManager_email = $portfolioManagerArray->email;
        $portfolioManager_name = $portfolioManagerArray->name;
        $portfolioManager_id = $portfolioManagerArray->id;
           
        $mailData = [
            'sender_id' => Auth::user()->user_id,
            'to_id' => $portfolioManager_id,
            'for_id' => $user->id,
            'name_to' => $portfolioManager_name,
            'email_to' => $portfolioManager_email,
            'email_subject' => 'Notification: An Award Added to Incubation Application - ' . $request->ref_no,
            'email_body' => "Dear {$portfolioManager_name},<br><br>
            We are pleased to inform you that an award has been successfully added to the company's profile in the Incubation Application.<br><br>
            If you need any further information or assistance, please feel free to reach out.<br><br>
            Best regards,<br>
            Team SIIC",
            'email_send_status' => "0",
        ];
        
        DB::table('mail_data')->insert($mailData);
        
        $token = Str::random(60);
        Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request) {
            $toAddress = (string) $mailData['email_to'];
            $message->to($toAddress);
            $message->bcc('rahul.tiwari@iitkfirst.com');
            $message->subject($mailData['email_subject']);
        
            $textPart = new TextPart("
        Dear {$mailData['name_to']},
        
        We are pleased to inform you that an award has been successfully added to the company's profile in the Incubation Application.
        
        If you need any further information or assistance, please feel free to reach out.
        
        Best regards,
        Team SIIC
            ");
        
            $message->setBody($textPart);
        });
    } */
        session()->flash('success_message', 'Award added successfully!');

        return redirect()->back();
    }



    public function add_patent(Request $request)
    {

        // Validate input data
        $validated = $request->validate([
            'patent_title' => 'nullable|string|max:255',
            'patent_status' => 'nullable|string|max:20',
            // 'patent_abstract' => 'required|string',
            // 'complete_specification' => 'nullable|string',
            // 'application_number' => 'required|string|max:255',
            'patent_number' => 'nullable|string|max:255',
            // 'issue_date' => 'required|date',
            // 'publication_number' => 'required|string|max:255',
            // 'applicant_name' => 'required|string|max:255',
            'publication_country' => 'nullable|string|max:255',
            // 'applicant_address' => 'nullable|string|max:255',
            // 'inventor_name' => 'required|string|max:255',
            // 'inventor_country' => 'required|string|max:255',
            // 'inventor_address' => 'nullable|string|max:255',
            'filing_date' => 'nullable|date',
            // 'ipc_classification' => 'nullable|string|max:255',
            // 'pct_application_number' => 'nullable|string|max:255',
            // 'pct_publication_number' => 'nullable|string|max:255',
        ]);
        Log::debug('Validated Data: ', $validated);

        // Create a new instance of Patent
        $patent = new Patent();
        $user = Auth::user();
        $portfolioManagerDetails = $this->getPortfolioManagerDetails($request->startup_id);
        $portfolioManagerArray = $portfolioManagerDetails->getData();

        // Assign validated data
        $patent->startup_id = $request->startup_id;
        $patent->patent_title = $validated['patent_title'];
        // $patent->patent_abstract = $validated['patent_abstract'];
        // $patent->complete_specification = $validated['complete_specification'];
        // $patent->application_number = $validated['application_number'];
        $patent->status_of_patent = $validated['patent_status'];
        $patent->patent_number = $validated['patent_number'];
        // $patent->issue_date = $validated['issue_date'];
        // $patent->publication_number = $validated['publication_number'];
        $patent->publication_country = $validated['publication_country'];
        // $patent->applicant_name = $validated['applicant_name'];
        // $patent->applicant_country = $validated['applicant_country'];
        // $patent->applicant_address = $validated['applicant_address'];
        // $patent->inventor_name = $validated['inventor_name'];
        // $patent->inventor_country = $validated['inventor_country'];
        // $patent->inventor_address = $validated['inventor_address'];
        $patent->filing_date = $validated['filing_date'];
        // $patent->ipc_classification = $validated['ipc_classification'];
        // $patent->pct_application_number = $validated['pct_application_number'];
        // $patent->pct_publication_number = $validated['pct_publication_number'];

        // Save the patent
        // Debugging: Log the patent object before saving
        Log::debug('Patent Object Before Save: ', $patent->toArray());

        // Save the patent
        $patent->save();
        /*         if (isset($portfolioManagerArray->email) && $portfolioManagerArray->email != null) {

            $portfolioManager_email = $portfolioManagerArray->email;
            $portfolioManager_name = $portfolioManagerArray->name;
            $portfolioManager_id = $portfolioManagerArray->id;
        $mailData = [
            'sender_id' => Auth::user()->user_id,
            'to_id' => $portfolioManager_id,
            'for_id' => $user->id,
            'name_to' => $portfolioManager_name,
            'email_to' => $portfolioManager_email,
            'email_subject' => 'Notification: A Patent Added to Incubation Application - ' . $request->ref_no,
            'email_body' => "Dear {$portfolioManager_name},<br><br>
            We are pleased to inform you that a patent has been successfully added to the company's profile in the Incubation Application.<br><br>
            If you need any further information or assistance, please feel free to reach out.<br><br>
            Best regards,<br>
            Team SIIC",
            'email_send_status' => "0",
        ];
        DB::table('mail_data')->insert($mailData);
        
        $token = Str::random(60);
        Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request) {
            $toAddress = (string) $mailData['email_to'];
            $message->to($toAddress);
            $message->bcc('rahul.tiwari@iitkfirst.com');
            $message->subject($mailData['email_subject']);
            $textPart = new TextPart("
        Dear {$mailData['name_to']},
        
        We are pleased to inform you that a patent has been successfully added to the company's profile in the Incubation Application.
        
        If you need any further information or assistance, please feel free to reach out.
        
        Best regards,
        Team SIIC
            ");
        
            $message->setBody($textPart);
        });
        }  */

        session()->flash('success_message', 'Patent added successfully!');

        return redirect()->back();
    }



    public function add_copyright(Request $request)
    {
        // Validate the request data
        $request->validate([
            'copyright_title' => 'nullable|string|max:255',
            'owner_name' => 'nullable|string|max:255',
            'registration_number' => 'nullable|string|max:50',
            'issue_date' => 'nullable|date',
            'duration' => 'nullable|integer',
            'description' => 'nullable|string',
        ]);

        // Insert data into the database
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
        $user = Auth::user();
        $portfolioManagerDetails = $this->getPortfolioManagerDetails($request->startup_id);
        $portfolioManagerArray = $portfolioManagerDetails->getData();
        /*      if (isset($portfolioManagerArray->email) && $portfolioManagerArray->email != null) {

        $portfolioManager_email = $portfolioManagerArray->email;
        $portfolioManager_name = $portfolioManagerArray->name;
        $portfolioManager_id = $portfolioManagerArray->id;
        $mailData = [
            'sender_id' => Auth::user()->user_id,
            'to_id' => $portfolioManager_id,
            'for_id' => $user->id,
            'name_to' => $portfolioManager_name,
            'email_to' => $portfolioManager_email,
            'email_subject' => 'Notification: A Copyright Added to Incubation Application - ' . $request->ref_no,
            'email_body' => "Dear {$portfolioManager_name},<br><br>
            We are pleased to inform you that a copyright has been successfully added to the company's profile in the Incubation Application.<br><br>
            If you need any further information or assistance, please feel free to reach out.<br><br>
            Best regards,<br>
            Team SIIC",
            'email_send_status' => "0",
        ];
        
        // Insert mail data
        DB::table('mail_data')->insert($mailData);
        
        // Send email
        $token = Str::random(60);
        Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request) {
            $toAddress = (string) $mailData['email_to'];
            $message->to($toAddress);
            $message->bcc('rahul.tiwari@iitkfirst.com');
            $message->subject($mailData['email_subject']);
            $textPart = new TextPart("
        Dear {$mailData['name_to']},
        
        We are pleased to inform you that a copyright has been successfully added to the company's profile in the Incubation Application.
        
        If you need any further information or assistance, please feel free to reach out.
        
        Best regards,
        Team SIIC
            ");
        
            $message->setBody($textPart);   
        });
    }    */

        session()->flash('success_message', 'Copyright added successfully!');
        return redirect()->back();
    }
    public function add_fund(Request $request)
    {
        // Log::info("Request Data: ", $request->all()); 
        $appRefNoCleaned = str_replace('/', '_', $request->ref_no);
        Log::debug('Validated Data: ' . print_r($request->all(), true));

        // Validate the request
        $request->validate([

            'funding_type' => 'nullable|string',
            'fund_amount' => 'nullable|numeric|min:0',
            'funding_agency' => 'nullable|string',
            'category' => 'nullable|string',
            'type' => 'nullable|string',
            'stage' => 'nullable|string',
            'year' => 'nullable|string',
            'funding_doc' => 'nullable|file|mimes:pdf'

        ]);
        DB::beginTransaction();


        $funding = new IncubationFinancialDetails();
        $funding->startup_id = $request->startup_id;
        $funding->funding_agency = $request->input('funding_agency');
        $funding->source = $request->input('funding_name');
        $funding->category = $request->input('category');
        $funding->type = $request->input('type');
        $funding->stage = $request->input('stage');
        $funding->year = $request->input('year');


        // Check if a file was uploaded
        if ($request->hasFile('funding_doc')) {
            $file = $request->file('funding_doc');
            Log::debug('File detected for funding_doc.');

            if ($file->isValid()) {
                $extension = $file->extension();

                // Check for existing documents with similar name
                $existingFiles = IncubationFinancialDetails::where('startup_id', $request->startup_id)
                    ->where('fund_documentation', 'LIKE', "{$appRefNoCleaned}_fund_doc%")
                    ->count();

                // Increment filename based on existing count
                $counter = $existingFiles + 1;
                $filename = $appRefNoCleaned . '_fund_doc_' . $counter . '.' . $extension;

                // Store the file
                $file->storeAs(
                    'public/uploads/incubationApplication/startup_documents',
                    $filename
                );

                $funding->fund_documentation = $filename;
            }
        } else {
            Log::debug('No file uploaded for funding_doc.');
        }


        $user = Auth::user();
        $portfolioManagerDetails = $this->getPortfolioManagerDetails($request->startup_id);
        $portfolioManagerArray = $portfolioManagerDetails->getData();

        if ($request->funding_type == 'Grant') {

            $funding->fund_grant = $request->input('fund_amount');
            /*     if (isset($portfolioManagerArray->email) && $portfolioManagerArray->email != null) {

                $portfolioManager_email = $portfolioManagerArray->email;
                $portfolioManager_name = $portfolioManagerArray->name;
                $portfolioManager_id = $portfolioManagerArray->id;
            $mailData = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $portfolioManager_id,
                'for_id' => $user->id,
                'name_to' => $portfolioManager_name,
                'email_to' => $portfolioManager_email,
                'email_subject' => 'Notification: Grant Received by Company - ' . $request->ref_no,
                'email_body' => "Dear {$portfolioManager_name},<br><br>
                We are pleased to inform you that the company has successfully received a grant, and this information has been updated in the Incubation Application.<br><br>
                Should you require any further information, please do not hesitate to reach out.<br><br>
                Best regards,<br>
                Team SIIC",
                'email_send_status' => "0",
            ];
            
            DB::table('mail_data')->insert($mailData);
            
            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request) {
                $toAddress = (string) $mailData['email_to'];
                $message->to($toAddress);
                $message->bcc('rahul.tiwari@iitkfirst.com');
                $message->subject($mailData['email_subject']);
                $textPart = new TextPart("
            Dear {$mailData['name_to']},
            
            We are pleased to inform you that the company has successfully received a grant, and this information has been updated in the Incubation Application.
            
            Should you require any further information, please do not hesitate to reach out.
            
            Best regards,
            Team SIIC
                ");
                
                $message->setBody($textPart);
            });
        } */
        } elseif ($request->funding_type == 'Equity') {
            $funding->equity = $request->input('fund_amount');
            /*       if (isset($portfolioManagerArray->email) && $portfolioManagerArray->email != null) {

                $portfolioManager_email = $portfolioManagerArray->email;
                $portfolioManager_name = $portfolioManagerArray->name;
                $portfolioManager_id = $portfolioManagerArray->id;
            $mailData = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $portfolioManager_id,
                'for_id' => $user->id,
                'name_to' => $portfolioManager_name,
                'email_to' => $portfolioManager_email,
                'email_subject' => 'Notification: Equity Received by Company - ' . $request->ref_no,
                'email_body' => "Dear {$portfolioManager_name},<br><br>
                We are pleased to inform you that the company has successfully received equity, and this information has been updated in the Incubation Application.<br><br>
                Should you require any further information, please do not hesitate to reach out.<br><br>
                Best regards,<br>
                Team SIIC",
                'email_send_status' => "0",
            ];
            
            DB::table('mail_data')->insert($mailData);
            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request) {
                $toAddress = (string) $mailData['email_to'];
                $message->to($toAddress);
                $message->bcc('rahul.tiwari@iitkfirst.com');
                $message->subject($mailData['email_subject']);
                $textPart = new TextPart("
            Dear {$mailData['name_to']},
            
            We are pleased to inform you that the company has successfully received equity, and this information has been updated in the Incubation Application.
            
            Should you require any further information, please do not hesitate to reach out.
            
            Best regards,
            Team SIIC
                ");
                
                $message->setBody($textPart);
            });
        } */
        } elseif ($request->funding_type == 'Debt') {
            $funding->debt = $request->input('fund_amount');
            /*       if (isset($portfolioManagerArray->email) && $portfolioManagerArray->email != null) {

                $portfolioManager_email = $portfolioManagerArray->email;
                $portfolioManager_name = $portfolioManagerArray->name;
                $portfolioManager_id = $portfolioManagerArray->id;
            $mailData = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $portfolioManager_id,
                'for_id' => $user->id,
                'name_to' => $portfolioManager_name,
                'email_to' => $portfolioManager_email,
                'email_subject' => 'Notification: Debt Received by Company - ' . $request->ref_no,
                'email_body' => "Dear {$portfolioManager_name},<br><br>
                We would like to inform you that the company has successfully received debt, and this information has been updated in the Incubation Application.<br><br>
                Should you require any further information, please do not hesitate to reach out.<br><br>
                Best regards,<br>
                Team SIIC",
                'email_send_status' => "0",
            ];
            
            DB::table('mail_data')->insert($mailData);
            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request) {
                $toAddress = (string) $mailData['email_to'];
                $message->to($toAddress);
                $message->bcc('rahul.tiwari@iitkfirst.com');
                $message->subject($mailData['email_subject']);
            
                $textPart = new TextPart("
            Dear {$mailData['name_to']},
            
            We would like to inform you that the company has successfully received debt, and this information has been updated in the Incubation Application.
            
            Should you require any further information, please do not hesitate to reach out.
            
            Best regards,
            Team SIIC
                ");
                
                $message->setBody($textPart);
            });
            
        } */
        } elseif ($request->funding_type == 'CSR') {
            $funding->csr = $request->input('fund_amount');
            /*   if (isset($portfolioManagerArray->email) && $portfolioManagerArray->email != null) {

                $portfolioManager_email = $portfolioManagerArray->email;
                $portfolioManager_name = $portfolioManagerArray->name;
                $portfolioManager_id = $portfolioManagerArray->id;
            $mailData = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $portfolioManager_id,
                'for_id' => $user->id,
                'name_to' => $portfolioManager_name,
                'email_to' => $portfolioManager_email,
                'email_subject' => 'Notification: CSR Grant Received by Company - ' . $request->ref_no,
                'email_body' => "Dear {$portfolioManager_name},<br><br>
                We would like to inform you that the company has successfully received a CSR grant, and this information has been updated in the Incubation Application.<br><br>
                Should you require any further information, please do not hesitate to reach out.<br><br>
                Best regards,<br>
                Team SIIC",
                'email_send_status' => "0",
            ];
            
            DB::table('mail_data')->insert($mailData);
            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request) {
                $toAddress = (string) $mailData['email_to'];
                $message->to($toAddress);
                $message->bcc('rahul.tiwari@iitkfirst.com');
                $message->subject($mailData['email_subject']);          
                $textPart = new TextPart("
            Dear {$mailData['name_to']},
            
            We would like to inform you that the company has successfully received a CSR grant, and this information has been updated in the Incubation Application.
            
            Should you require any further information, please do not hesitate to reach out.
            
            Best regards,
            Team SIIC
                ");
                
                $message->setBody($textPart);
            });
        } */
        }

        $funding->save();
        DB::commit();

        session()->flash('success_message', 'Funding added successfully!');
        return redirect()->back();
    }
    public function edit_fund(Request $request)
    {
        /*  Log::info("Request Data:-------------------------------------------------------- ", [
            'request_data' => $request->all(),
            'funding_type' => $request->funding_type,
        ]); */
        $appRefNoCleaned = str_replace('/', '_', $request->ref_no);

        // Validation
        $request->validate([
            'funding_type' => 'nullable|string',
            'fund_amount' => 'nullable|numeric|min:0',
            'funding_agency' => 'nullable|string',
            'type' => 'nullable|string',
            'stage' => 'nullable|string',
            'year' => 'nullable|string',
            'funding_doc' => 'nullable|file|mimes:pdf'

        ]);

        DB::beginTransaction();
        try {
            // Fetch the funding record
            $funding = IncubationFinancialDetails::where('id', $request->id)->first();

            if (!$funding) {
                Log::error("Funding record not found for ID: {$request->id}");
                session()->flash('error_message', 'Funding record not found!');
                return redirect()->back();
            }

            // Preserve existing document name if available
            $existingFile = $funding->fund_documentation;

            // Assign updated values
            $funding->funding_agency = $request->input('funding_agency');
            $funding->source = $request->input('funding_name');
            $funding->category = $request->input('category');
            $funding->type = $request->input('type');
            $funding->stage = $request->input('stage');
            $funding->year = $request->input('year');
            // Check if a file was uploaded
            if ($request->hasFile('funding_doc')) {
                $file = $request->file('funding_doc');
                Log::debug('File detected for funding_doc.');

                if ($file->isValid()) {
                    $extension = $file->extension();
                    Log::debug('!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!' . $extension);

                    // Use the existing filename if available, else generate a new one
                    if ($existingFile) {
                        $filename = $existingFile; // Keep the same name

                    } else {
                        // Get the last file name with similar pattern and increment
                        $lastFile = IncubationFinancialDetails::where('startup_id', $request->startup_id)
                            ->where('fund_documentation', 'LIKE', "{$appRefNoCleaned}_fund_doc%")
                            ->orderBy('fund_documentation', 'desc')
                            ->value('fund_documentation');
                        Log::debug('@@@@@@@@@@@@@@@@@@@@@@@@@@' . $lastFile . $request->startup_id . $appRefNoCleaned);

                        if ($lastFile) {
                            // Extract the counter and increment it
                            preg_match('/_fund_doc_(\d+)\./', $lastFile, $matches);
                            $counter = isset($matches[1]) ? intval($matches[1]) + 1 : 1;
                        } else {
                            // No previous files found, start with 1
                            $counter = 1;
                        }

                        $filename = "{$appRefNoCleaned}_fund_doc_{$counter}.{$extension}";
                    }


                    // Store the new file
                    $file->storeAs(
                        'public/uploads/incubationApplication/startup_documents',
                        $filename
                    );

                    // Update the database with the file name
                    $funding->fund_documentation = $filename;
                }
            } else {
                Log::debug('No file uploaded for funding_doc. Keeping the existing file.');
            }



            //  Log::info("Updated basic details: ", $request->funding_type);

            // Handle funding type
            if ($request->funding_type == 'Grant') {
                $funding->fund_grant = $request->input('fund_amount');
                Log::info("Grant updated with amount: {$request->input('fund_amount')}");
            } elseif ($request->funding_type == 'Equity') {
                $funding->equity = $request->input('fund_amount');
                Log::info("Equity updated with amount: {$request->input('fund_amount')}");
            } elseif ($request->funding_type == 'CSR') {
                $funding->csr = $request->input('fund_amount');
                Log::info("CSR updated with amount: {$request->input('fund_amount')}");
            } elseif ($request->funding_type == 'Debt') {
                $funding->debt = $request->input('fund_amount');
                Log::info("Debt updated with amount: {$request->input('fund_amount')}");
            } else {
                Log::warning("Invalid funding type provided: {$request->funding_type}");
            }

            // Save changes
            $funding->save();
            Log::info("Funding record saved successfully: ", $funding->toArray());

            DB::commit();
            session()->flash('success_message', 'Funding updated successfully!');
        } catch (\Exception $e) {
            // Rollback transaction and log the error
            DB::rollBack();
            Log::error("Error occurred while updating funding: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            session()->flash('error_message', 'An error occurred while updating funding.');
        }

        return redirect()->back();
    }

    public function add_revenue(Request $request)
    {

        // Log::info("Request Data: ", $request->all()); // Log all request data
        $appRefNoCleaned = str_replace('/', '_', $request->ref_no);
        $formattedFinancialYear = str_replace([' ', '-'], '_', 'FY ' . $request->financial_year);

        $filename = null; // Initialize $filename with null

        // Check if a file is uploaded
        if (isset($request->upload_balancesheet)) {
            $file = $request->file('upload_balancesheet');

            // Ensure the uploaded file is valid
            if ($file->isValid()) {
                $extension = $file->extension();
                $pdfPath = asset('public/storage/uploads/incubationApplication/financial_documents/');
                $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename = $pathWithoutDomain . '/' . $appRefNoCleaned . '_' . $formattedFinancialYear . '_balancesheet' . '.' . $extension;

                // Store the file in the appropriate directory
                $file->storeAs(
                    'public/uploads/incubationApplication/financial_documents',
                    $appRefNoCleaned . '_' . $formattedFinancialYear . '_balancesheet' . '.' . $extension
                );
            }
        } else {
            // If no new file is uploaded, keep the old filename (do not change it in the database)
            // Fetch the current filename from the database
            $existingRevenue = Revenue::where('startup_id', $request->startup_id)
                ->where('financial_year', $request->financial_year)
                ->first();

            // If the current record has a balancesheet, use it
            if ($existingRevenue && $existingRevenue->balancesheet) {
                $filename = $existingRevenue->balancesheet;
            }
        }

        // Update database, only update 'balancesheet' if a new file is uploaded
        $revenue = Revenue::where('startup_id', $request->startup_id)
            ->where('financial_year', $request->financial_year)
            ->update([
                'balancesheet' => $filename,  // If no new file is uploaded, use the existing filename
                'total_revenue' => $request->totalRevenue,
                'percentage_of_revenue_share' => $request->revenueSharePercentage,
                'revenue_share' => $request->revenueShare,
                'status_of_revenue_share' => $request->revenueShareStatus,
                'turnover' => $request->turnover,
                'netprofit' => $request->netprofit,
                'current_valuation' => $request->currentvaluation,
            ]);

        $user = Auth::user();
        /*    $portfolioManagerDetails = $this->getPortfolioManagerDetails($request->startup_id);
        $portfolioManagerArray = $portfolioManagerDetails->getData();
        $portfolioManager_email = $portfolioManagerArray->email;
        $portfolioManager_name = $portfolioManagerArray->name;
        $portfolioManager_id = $portfolioManagerArray->id; */
        /*    $mailData = [
            'sender_id' => Auth::user()->user_id,
            'to_id' => $portfolioManager_id,
            'for_id' => $user->id,
            'name_to' => $portfolioManager_name,
            'email_to' => $portfolioManager_email,
            'email_subject' => 'Notification: Revenue Data Added by Company - ' . $request->ref_no,
            'email_body' => "Dear {$portfolioManager_name},<br><br>
            We would like to inform you that the company has successfully added its revenue data, and this information has been updated in the Incubation Application.<br><br>
            Should you require any further information, please do not hesitate to reach out.<br><br>
            Best regards,<br>
            Team SIIC",
            'email_send_status' => "0",
        ];
        
        DB::table('mail_data')->insert($mailData);
        
        $token = Str::random(60);
        Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request) {
            $toAddress = (string) $mailData['email_to'];
            $message->to($toAddress);
            $message->bcc('rahul.tiwari@iitkfirst.com');
            $message->subject($mailData['email_subject']);
           
            $textPart = new TextPart("
        Dear {$mailData['name_to']},
        
        We would like to inform you that the company has successfully added its revenue data, and this information has been updated in the Incubation Application.
        
        Should you require any further information, please do not hesitate to reach out.
        
        Best regards,
        Team SIIC
            ");
            
            $message->setBody($textPart);
        }); */

        DB::commit();
        session()->flash('success_message', 'Balancesheet uploaded successfully!');

        return redirect()->back();
    }
    public function add_equity(Request $request)
    {
        Log::info("Request Data: ", $request->all());

        // Validate the request
        $request->validate([
            'totalShares' => 'nullable|integer',
            'paidUpCapital' => 'nullable|numeric',
            'equityPercentage' => 'nullable|numeric',
            'totalShareToBeTransferred' => 'nullable|integer',
            'shareTransferStatus' => 'nullable',
        ]);

        // Check if all the fields are empty
        $inputs = [
            $request->input('totalShares'),
            $request->input('paidUpCapital'),
            $request->input('equityPercentage'),
            $request->input('totalShareToBeTransferred'),
            $request->input('shareTransferStatus')
        ];

        // If all inputs are null or empty, return with an error
        if (empty(array_filter($inputs))) {
            session()->flash('error_message', 'At least one field must be filled to submit!');
            return redirect()->back();
        }


        // Create a new Equity instance and assign validated data
        $Equity = new Equity();
        $Equity->startup_id = $request->startup_id;
        $Equity->total_shares = $request->input('totalShares');
        $Equity->paid_up_capital = $request->input('paidUpCapital');
        $Equity->equity_percentage = $request->input('equityPercentage');
        $Equity->share_to_be_transferred = $request->input('totalShareToBeTransferred');
        $Equity->share_transfer_status = $request->input('shareTransferStatus');
        $Equity->save();

        session()->flash('success_message', 'Equity uploaded successfully!');
        return redirect()->back();
    }


    public function update_equity(Request $request)
    {

        //  Log::info("Request Data: ", $request->all()); 

        $request->validate([
            'totalShares' => 'nullable|integer',
            'paidUpCapital' => 'nullable|numeric',
            'equityPercentage' => 'nullable|numeric',
            'totalShareToBeTransferred' => 'nullable|integer',
            'shareTransferStatus' => 'nullable',
        ]);

        // Find the existing Equity record by startup_id
        $equity = Equity::where('id', $request->id)->first();

        if ($equity) {
            // Update the existing record with validated data
            $equity->total_shares = $request->input('totalShares');
            $equity->paid_up_capital = $request->input('paidUpCapital');
            $equity->equity_percentage = $request->input('equityPercentage');
            $equity->share_to_be_transferred = $request->input('totalShareToBeTransferred');
            $equity->share_transfer_status = $request->input('shareTransferStatus');
            $equity->save();

            session()->flash('success_message', 'Equity updated successfully!');
        } else {
            // Handle the case where no record is found
            session()->flash('error_message', 'Equity record not found for the given startup!');
        }

        return redirect()->back();
    }


    public function upload_startupDocuments(Request $request)
    {
        $filenames = [];
        $appRefNoCleaned = str_replace('/', '_', $request->ref_no);
        Log::info("Request Data: ", $request->all());
        try {
            DB::beginTransaction();

            // One Pager file upload
            if ($request->hasFile('onePagerFile')) {
                $file = $request->file('onePagerFile');
                if ($file->isValid()) {
                    $extension = $file->getClientOriginalExtension();
                    $pdfPath = asset('public/storage/uploads/incubationApplication/');
                    $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                    $filename = $pathWithoutDomain . '/' . $appRefNoCleaned . '_onePagerFile' . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_onePagerFile' . '.' . $extension);
                    $filenames['one_pager'] = $filename;
                    //  Log::error('1111111111111111111111111111111111111111111111111111111111 ');

                }
            }


            // Presentation file upload
            if ($request->hasFile('presentation_file')) {
                $file = $request->file('presentation_file');
                if ($file->isValid()) {
                    $extension = $file->getClientOriginalExtension();
                    $pdfPath = asset('public/storage/uploads/incubationApplication/incubation_documents');
                    $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                    // $presentation_filename =  $appRefNoCleaned . '_PRESENTATION'  . '.' . $extension;
                    $filename = $pathWithoutDomain . '/' . $appRefNoCleaned . '_PRESENTATION'  . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/incubation_documents', $appRefNoCleaned . '_PRESENTATION'  . '.' . $extension);
                    $filenames['pitch_deck'] = $filename;
                }
            }

            // Info file upload
            if ($request->hasFile('info_file')) {
                $file = $request->file('info_file');
                if ($file->isValid()) {
                    $extension = $file->getClientOriginalExtension();
                    $pdfPath = asset('public/storage/uploads/incubationApplication/');
                    $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                    $filename = $pathWithoutDomain . '/' . $appRefNoCleaned . '_INFORMATION' . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/incubation_documents', $appRefNoCleaned . '_INFORMATION' . '.' . $extension);
                    $filenames['additional_info_file'] = $filename;
                }
            }

            // Annexure 1 file upload
            if ($request->hasFile('annexure_1')) {

                $file = $request->file('annexure_1');
                if ($file->isValid()) {
                    $extension = $file->getClientOriginalExtension();
                    $filename = $appRefNoCleaned . '_annexure_1' . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_annexure_1' . '.' . $extension);
                    $filenames['declaration_of_non_disqualification'] = $filename;
                } else {
                    Log::error('Annexure 1 file upload failed.');
                }
            }

            // Annexure 2 file upload
            if ($request->hasFile('annexure_2')) {
                $file = $request->file('annexure_2');
                if ($file->isValid()) {
                    $extension = $file->getClientOriginalExtension();
                    $filename =  $appRefNoCleaned . '_annexure_2' . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/startup_documents',  $appRefNoCleaned . '_annexure_2' . '.' . $extension);
                    $filenames['annexure2_draft_board_resolution'] = $filename;
                } else {
                    Log::error('Annexure 2 file upload failed.');
                }
            }

            // EEC Info file upload
            if ($request->hasFile('eec_info')) {
                $file = $request->file('eec_info');
                if ($file->isValid()) {
                    $extension = $file->getClientOriginalExtension();
                    $filename =  $appRefNoCleaned .  '_eec_info' . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/startup_documents',  $appRefNoCleaned .  '_eec_info' . '.' . $extension);
                    $filenames['project_details'] = $filename;
                } else {
                    Log::error('EEC Info file upload failed.');
                }
            }

            // Draft Agreement file upload
            if ($request->hasFile('draft_agreement')) {
                $file = $request->file('draft_agreement');
                if ($file->isValid()) {
                    $extension = $file->getClientOriginalExtension();
                    $filename = $appRefNoCleaned . '_draft_agreement' . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_draft_agreement' . '.' . $extension);
                    $filenames['draft_incubation_agreement'] = $filename;
                } else {
                    Log::error('Draft Agreement file upload failed.');
                }
            }

            // Article Of Association file upload
            if ($request->hasFile('aoa_upload')) {
                $file = $request->file('aoa_upload');
                if ($file->isValid()) {
                    $extension = $file->getClientOriginalExtension();
                    $filename = $appRefNoCleaned . '_AOA' . '.'  . $extension;
                    $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_AOA' . '.'  . $extension);
                    $filenames['article_of_association'] = $filename;
                } else {
                    Log::error('Article Of Association file upload failed.');
                }
            }

            // Memorandum of Association file upload
            if ($request->hasFile('upload_moa')) {
                $file = $request->file('upload_moa');
                if ($file->isValid()) {
                    $extension = $file->getClientOriginalExtension();
                    $filename = $appRefNoCleaned . '_MOA' . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_MOA' . '.' . $extension);
                    $filenames['memorandum_of_association'] = $filename;
                    Log::info("Inside Memorandum_Of_Association file upload");
                } else {
                    Log::error('File Memorandum_Of_Association Upload Failed.');
                }
            }

            // Certificate of Incorporation file upload
            if ($request->hasFile('upload_coi')) {
                $file = $request->file('upload_coi');
                if ($file->isValid()) {
                    $extension = $file->getClientOriginalExtension();
                    $filename = $appRefNoCleaned . '_COI' . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_COI' . '.' . $extension);
                    $filenames['certificate_of_incorporation'] = $filename;
                    Log::info("Inside Certificate_of_Incorporation function");
                } else {
                    Log::error('File Certificate_of_Incorporation Upload Failed.');
                }
            }

            // MGT-7 field form under ROC file upload
            if ($request->hasFile('mgt_fields')) {
                $file = $request->file('mgt_fields');
                if ($file->isValid()) {
                    $extension = $file->getClientOriginalExtension();
                    $filename = $appRefNoCleaned . '_mgt_fields' . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_mgt_fields' . '.' . $extension);
                    $filenames['mgt_field_form_under_roc'] = $filename;
                    Log::info("Inside MGT-7 field form under ROC file upload");
                } else {
                    Log::error('MGT-7 field form under ROC file upload Failed.');
                }
            }
             //Certificate of Incorporation file upload
      
             if ($request->hasFile('aoc_fields')) {
                $file = $request->file('aoc_fields');
                if ($file->isValid()) {
                    $extension = $file->getClientOriginalExtension();
                    $filename = $appRefNoCleaned . '_AOC_4' . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_AOC_4' . '.' . $extension);
                    $filenames['aoc'] = $filename;
                    Log::info("Inside AOC-4 file upload");
                } else {
                    Log::error('AOC-4 file upload Failed.');
                }
            }


            // KYC of Directors file upload
            if ($request->hasFile('upload_kyc')) {
                $file = $request->file('upload_kyc');
                if ($file->isValid()) {
                    $extension = $file->getClientOriginalExtension();
                    $filename = $appRefNoCleaned . '_KYC' . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_KYC' . '.' . $extension);
                    $filenames['kyc_of_directors'] = $filename;
                } else {
                    Log::error('KYC file upload Failed.');
                }
            }

            // INC-20A filed form along with challan file upload
            if ($request->hasFile('upload_inc')) {
                $file = $request->file('upload_inc');
                if ($file->isValid()) {
                    $extension = $file->getClientOriginalExtension();
                    $filename = $appRefNoCleaned . '_INC_20' . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_INC_20' . '.' . $extension);
                    $filenames['inc_form'] = $filename;
                } else {
                    Log::error('INC-20A file upload Failed.');
                }
            }

            //Declaration-Paid up file upload
            $file = $request->file('declr_paidup');
            if ($request->hasFile('declr_paidup') && $request->file('declr_paidup')->isValid()) {
                $extension = $file->getClientOriginalExtension();
                //$pdfPath = asset('public/storage/uploads/incubationApplication/startup_documents/');
                //$pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                $filename =  $appRefNoCleaned . '_declr_paidup' . '.' . $extension;
                $file->storeAs('public/uploads/incubationApplication/startup_documents', $appRefNoCleaned . '_declr_paidup' . '.' . $extension);
                $filenames['declaration_paid_up'] = $filename;
            } else {
                Log::error('Declaration Paid-up file upload Failed. Error code: ');
            }
            $startupDocument = StartupDocument::updateOrCreate(
                ['startup_id' => $request->startup_id], // Assuming startup_id is the foreign key related to the application_id
                $filenames
            );
            /*  if (Gate::allows('legal-team')) {
            
                $legal_team_head_id = Session::get('legal_team_head_id');
                $legal_team_head_email = Session::get('legal_team_head_email');
                $legal_team_head_user_id = Session::get('legal_team_head_user_id');
                $legal_team_head_name = Session::get('legal_team_head_name');
            }
            $verticalName = DB::table('incubation_process')
            ->where('startup_id', $request->startup_id)
            ->first();

        $department = $verticalName->department;

        if (strpos($department, ',') !== false) {
            $departmentValues = explode(',', $department);
            $lastDepartment = end($departmentValues); 
        } else {
            $lastDepartment = $department; 
        }
            if (Gate::forUser($request->user())->allows('vertical-head-by-department', $lastDepartment)) {
                $verticalHeadEmail = session('vertical_head_email');
                $verticalHeadName = session('vertical_head_name');
                $verticalHeadUserId = session('vertical_head_user_id');
            }
            $incubationManager = User::whereHas('roles', function ($query) {
                $query->where('name', 'Incubation Manager');
            })->first();
            if ($incubationManager) {

                $incubationManager_email = $incubationManager->email;
            }
             $mail_data = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $legal_team_head_user_id,
                'for_id' => $request->startup_id,
                'name_to' => $legal_team_head_name,
                'email_to' => $legal_team_head_email,
                'email_cc1' => $verticalHeadEmail,
                'email_cc2' => $incubationManager_email,
                'email_subject' => 'Do Not Reply - Documents Uploaded By Applicants for -' . $request->ref_no,
                'email_body' => "Dear $legal_team_head_name,<br><br>I have uploaded the documents for $request->ref_no .Please do the needful action by clicking the following link: " . url("/incubation/applicationform") . ".<br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];

            $sent_mail = DB::table('mail_data')->insert($mail_data);
            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mail_data, $request) {

                $toAddress = (string) $mail_data['email_to'];

                $message->to($toAddress);
                $message->bcc('rahul.tiwari@iitkfirst.com');
                $message->subject($mail_data['email_subject']);

                $textPart = new TextPart("
            Dear {$mail_data['name_to']},

            Greetings!

            The applicant has successfully uploaded the necessary documents for $request->ref_no. 

            Kindly take the required action by clicking on the following link: " . url("/incubation/applicationform") . ".

            If you require any further information or assistance, please feel free to contact us. Your cooperation is highly appreciated.

            Warm Regards,
            Team SIIC
            ");

                $message->setBody($textPart);
                $message->cc($mail_data['email_cc1'], $mail_data['email_cc2']);
            }); */
            DB::commit();
            session()->flash('success_message', 'Document uploaded successfully!');

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to upload documents.');
        }
    }
    /*     public function upload_balancesheet(Request $request)
    {
        $filenames = [];
        $appRefNoCleaned = str_replace('/', '_', $request->ref_no);
        $formattedFinancialYear = str_replace([' ', '-'], '_', $request->fy);

        try {
            DB::beginTransaction();

            if ($request->hasFile('upload_balancesheet')) {
                $file = $request->file('upload_balancesheet');
                if ($file->isValid()) {
                    $extension = $file->extension();
                    $pdfPath = asset('public/storage/uploads/incubationApplication/');
                    $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);
                    $filename = $pathWithoutDomain . '/' . $appRefNoCleaned . '_' . $formattedFinancialYear . '_balancesheet' . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/financial_documents', $appRefNoCleaned . '_' . $formattedFinancialYear . '_balancesheet' . '.' . $extension);
                    $filenames['balancesheet'] = $filename;
                }
            }

            // Update or create the Revenue record based on both startup_id and financial_year
            $revenue = Revenue::updateOrCreate(
                [
                    'startup_id' => $request->startup_id,
                    'financial_year' => $request->fy // Add the financial_year condition
                ],
                [
                    'balancesheet' => $filename
                ]
            );

            DB::commit();
            session()->flash('success_message', 'Balancesheet uploaded successfully!');

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to upload documents.');
        }
    } */



    public function fetchPdf($filename)
    {
        Log::info("Fetching PDF File: " . $filename);

        if (strpos($filename, 'FY_') !== false) {
            $basePath = 'uploads/incubationApplication/financial_documents/';
        } else {
            $basePath = 'uploads/incubationApplication/startup_documents/';
        }

        $directory = storage_path('app/public/' . $basePath);
        $filenameLower = strtolower($filename);

        // Scan the directory for a case-insensitive match
        $matchedFile = null;
        foreach (scandir($directory) as $file) {
            if (strtolower($file) === $filenameLower) {
                $matchedFile = $file;
                break;
            }
        }

        if (!$matchedFile) {
            Log::error("File not found (case-insensitive check): " . $filename);
            abort(404, 'File not found');
        }

        $fullPath = $directory . '/' . $matchedFile;

        Log::info("Returning PDF: " . $fullPath);
        return response()->file($fullPath);
    }


    public function getPatentDetails(Request $request)
    {
        $startupId = $request->input('startup_id');

        // Fetch patents based on the startup ID
        $patents = Patent::where('startup_id', $startupId)->get();

        return response()->json([
            'patents' => $patents
        ]);
    }
    public function getCopyrightDetails(Request $request)
    {
        $startupId = $request->input('startup_id');
        // Fetch patents based on the startup ID
        $copyright = Copyright::where('startup_id', $startupId)->get();

        return response()->json([
            'copyright' => $copyright
        ]);
    }
    public function getAwardDetails(Request $request)
    {
        $startupId = $request->input('startup_id');

        // Fetch patents based on the startup ID
        $award = Award::where('startup_id', $startupId)->get();

        return response()->json([
            'award' => $award
        ]);
    }
    public function showImage($filename)
    {
        // Construct the full path to the image using the storage path
        $path = storage_path('app/public/uploads/incubationApplication/incubation_documents/' . $filename);

        // Check if the file exists
        if (!file_exists($path)) {
            return abort(404, 'File not found.');
        }

        // Get the file's MIME type
        $mimeType = mime_content_type($path);

        // Serve the file with the correct MIME type
        return response()->file($path, [
            'Content-Type' => $mimeType
        ]);
    }
    public function viewLegalDocument($filename)
    {
        // Adjust the path to your file based on your application's storage
        $path = 'public/uploads/incubationApplication/legal_documents/' . $filename;

        // Check if the file exists
        if (Storage::exists($path)) {
            // Read the file content
            $file = Storage::get($path);

            // Return the file as response with inline disposition and PDF content type
            return response($file)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="' . $filename . '"')
                ->header('Content-Height', 600); // Specify the height of the embedded viewer
        }
        if (!Storage::exists($path)) {
            abort(404);
        } else {
            // Handle the case where the file is not found
            abort(404, 'File not found');
        }
    }

    public function getPortfolioManagerDetails($startupId)
    {
        // Step 1: Fetch the IncubationProcess record using startup_id
        $incubationProcess = IncubationProcess::where('startup_id', $startupId)->first();

        if (!$incubationProcess) {
            return response()->json(['error' => 'Incubation process not found'], 404);
        }

        // Get the portfolioManager_id
        $portfolioManagerId = $incubationProcess->portfolioManager_id;

        // Step 2: Fetch the user details from the User model
        $portfolioManager = User::where('user_id', $portfolioManagerId)->first();

        if (!$portfolioManager) {
            return response()->json(['error' => 'Portfolio Manager not found'], 404);
        }

        // Return the user's name and id
        return response()->json([
            'id' => $portfolioManager->user_id,
            'name' => $portfolioManager->name,
            'email' => $portfolioManager->email,
        ]);
    }
    public function uploadedviewDocument($filename)
    {

        Log::info("Request Data:-fjhoitfhjoiiiilkjrkljgyrejyorejyorejyrepojypore-------------------------------- ");
        $path = 'public/uploads/incubationApplication/incubation_documents/' . $filename;

        if (Storage::exists($path)) {
            $file = Storage::get($path);
            return response($file)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="' . $filename . '"')
                ->header('Content-Height', 600);
        } else {
            abort(404, 'File not found');
        }
    }

    public function edit_startupAgreement(Request $request)
    {
        Log::error('Validation Request Data:', [
            'request_data' => $request->all(),
        ]);

        try {
            $validated = $request->validate([
                'agreement_start' => 'nullable|date',
                'agreement_end' => 'nullable|date|after:agreement_start',
                'upload_agreement1' => 'nullable|file|mimes:pdf|max:2048',
                'equity_value' => 'nullable|numeric',
                'revenue_value' => 'nullable|numeric',
                'remark' => 'nullable|string|max:255',
            ]);
        } catch (\Illuminate\Validation\ValidationException $validationException) {
            Log::error('Validation error:', [
                'errors' => $validationException->errors(),
                'request_data' => $request->all(),
            ]);
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $validationException->errors(),
            ], 422);
        }

        DB::beginTransaction();

        try {
            $agreementDetails = IncubationPeriod::find($request->id);

            if (!$agreementDetails) {
                return response()->json(['message' => 'Agreement record not found.'], 404);
            }


            // Handle file upload only if a new file is posted
            if ($request->hasFile('upload_agreement1')) {
                $file = $request->file('upload_agreement1');
                $originalName = $file->getClientOriginalName();
                $existingFileName = $agreementDetails->agreement_file;

                // Use the existing cv name if available
                //   $existingFileName = $founderProfile->cv; 
                $extension = $file->extension();

                // Create a unique filename if needed, or use the existing one
                $filename = pathinfo($existingFileName, PATHINFO_FILENAME) . '.' . $extension;

                // Define the path where the file will be stored
                $storagePath = 'public/uploads/incubationApplication/legal_documents';

                // Store the file using storeAs() to avoid name conflicts
                $path = $file->storeAs($storagePath, $filename);



                // Log::info('New file saved using existing filename:', ['agreementFilePath' => $agreementFilePath]);
            } else {
                //Log::info('Fetche=======================-', ['existingFileName' => $existingFileName,'originalName' => $originalName]);

                $filename = $agreementDetails->agreement_file; // retain old file path
            }

            // Update the record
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
                $hasActiveAgreement = !empty($request->agreement_end)
                    && Carbon::parse($request->agreement_end)->endOfDay()->gte(now());

                if ($isGraduated && $hasActiveAgreement) {
                    $incubation->status = 'Incubated';
                }

                $incubation->save();
            }

            DB::commit();
            Log::info('Agreement updated successfully.');
            session()->flash('success_message', 'Agreement updated successfully.');

            return response()->json(['message' => 'Agreement updated successfully!', 'success' => true], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating agreement:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'message' => 'An error occurred while updating the agreement.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store_startupAgreement(Request $request)
    {
        Log::info("Request Data: ", $request->all());

        // Validate the incoming request data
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
        } catch (\Illuminate\Validation\ValidationException $validationException) {
            Log::error('Validation error:', [
                'errors' => $validationException->errors(),
                'request_data' => $request->all(),
            ]);
            return response()->json([
                'message' => 'Validation failed for one or more fields.',
                'errors' => $validationException->errors(),
            ], 422);
        }

        DB::beginTransaction();

        try {
            $incubation = Incubation::find($request->startup_id);

            if (!$incubation) {
                throw new \Exception('Startup not found.');
            }

            $wasGraduated = strcasecmp((string) $incubation->status, 'Graduated') === 0;
            $hasActiveAgreement = collect($request->agreement_end)
                ->filter()
                ->contains(fn ($endDate) => Carbon::parse($endDate)->endOfDay()->gte(now()));

            // Clean the reference number
            $appRefNoCleaned = str_replace('/', '_', $request->ref_no);

            // Ensure array lengths match
            $startCount = count($request->agreement_start);
            $endCount = count($request->agreement_end);
            $fileCount = count($request->file('upload_agreement'));

            if ($startCount !== $endCount || $startCount !== $fileCount) {
                Log::error('Array length mismatch:', [
                    'agreement_start' => $request->agreement_start,
                    'agreement_end' => $request->agreement_end,
                    'upload_agreement' => $request->file('upload_agreement'),
                ]);
                return response()->json([
                    'message' => 'Mismatch in the number of agreements, end dates, and files. Please ensure they match.',
                ], 400);
            }

            // Fetch the last agreement for the startup


            /*  $lastAgreement = IncubationPeriod::where('startup_id', $request->startup_id)
                ->where('agreement_file', 'like', $appRefNoCleaned . '_MOU_%')
                ->orderBy('id', 'desc')
                ->first();
            
            Log::info('Last Agreement Retrieved:', ['lastAgreement' => $lastAgreement]);
            
            $counter = $lastAgreement ? ((int)preg_replace('/[^0-9]/', '', $lastAgreement->agreement_file) + 1) : 1; */
            $lastAgreement = IncubationPeriod::where('startup_id', $request->startup_id)
                ->where('agreement_file', 'like', $appRefNoCleaned . '_MOU_%')
                ->orderBy('id', 'desc')
                ->first();

            if ($lastAgreement) {
                // Extract the number after '_MOU_' using regex
                preg_match('/_MOU_(\d+)\.pdf$/', $lastAgreement->agreement_file, $matches);
                $lastNumber = isset($matches[1]) ? (int)$matches[1] : 0;
                $counter = $lastNumber + 1;
            } else {
                $counter = 1;
            }

            Log::info('Computed Counter:', ['counter' => $counter]);


            foreach ($request->agreement_start as $index => $startDate) {
                $endDate = $request->agreement_end[$index];
                $file = $request->file('upload_agreement')[$index];
                $equityValue = $request->equity_value[$index];
                $revenueValue = $request->revenue_value[$index];
                $shares = $request->shares[$index] ?? null;
                $remark = $request->remark[$index] ?? null;

                if ($file->isValid()) {
                    $extension = $file->extension();
                    $filename = $appRefNoCleaned . '_MOU_' . $counter . '.' . $extension;
                    $file->storeAs('public/uploads/incubationApplication/legal_documents', $filename);

                    $data = [
                        'startup_id' => $request->startup_id,
                        'agreement_date' => $startDate,
                        'expiry_date' => $endDate,
                        'agreement_file' => $filename,
                        'equity' => $equityValue,
                        'revenue' => $revenueValue,
                        'share' => $shares,
                        'remark' => $remark,
                    ];
                    // Check if there are more than one row where startup_id > $request->startup_id
                    $rowCount = IncubationPeriod::where('startup_id', '>', $request->startup_id)->count();

                    if ($rowCount > 1) {
                        $data['re_incubation_status'] = 1;
                    }
                    IncubationPeriod::create($data);

                    // $updateResult = Incubation::where('id', $request->startup_id)->update(['status' => 'Re-Incubated']);
                    $counter++;
                } else {
                    Log::error('Invalid file at index ' . $index, [
                        'file' => $file,
                        'index' => $index,
                    ]);
                    throw new \Exception('One or more uploaded files are invalid.');
                }
            }

            $incubation->status = $wasGraduated && !$hasActiveAgreement
                ? 'Graduated'
                : 'Incubated';
            $incubation->save();

            DB::commit();
            Log::info('Transaction committed successfully.');
            session()->flash('success_message', 'Agreement uploaded successfully.');
            return response()->json(['message' => 'Agreements submitted successfully!', 'success' => true], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error submitting agreements:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'message' => 'Error occurred while submitting agreements. Please try again later.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function update_patent_details(Request $request)
    {
        // Validate the request
        $validatedData = $request->validate([
            'patent_id' => 'nullable|exists:patents,id',
            'patent_title' => 'nullable|string|max:255',
            'patent_number' => 'nullable|string|max:50',
            'status_of_patent' => 'nullable|string|max:50',
            'publication_country' => 'nullable|string|max:100',
            'filing_date' => 'nullable|date',
        ]);

        try {
            // Find the patent record by ID
            $patent = Patent::findOrFail($validatedData['patent_id']);

            // Update the patent details
            $patent->patent_title = $validatedData['patent_title'];
            $patent->patent_number = $validatedData['patent_number'];
            $patent->status_of_patent = $validatedData['status_of_patent'];
            $patent->publication_country = $validatedData['publication_country'];
            $patent->filing_date = $validatedData['filing_date'];
            $patent->save();

            // Return success response
            return response()->json([
                'success' => true,
                'message' => 'Patent details updated successfully.',
            ], 200);
        } catch (\Exception $e) {
            // Handle any errors
            return response()->json([
                'success' => false,
                'message' => 'Error updating patent details: ' . $e->getMessage(),
            ], 500);
        }

        session()->flash('success_message', 'Patent added successfully!');

        return redirect()->back();
    }

    public function update_copyright(Request $request)
    {
        // Log::info("Request Data: ", $request->all());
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
    public function downloadUserManual()
    {
        $filePath = 'uploads/incubationApplication/User_Manual.pdf';

        if (Storage::disk('public')->exists($filePath)) {
            return response()->download(storage_path('app/public/' . $filePath), 'User_Manual.pdf', [
                'Content-Type' => 'application/pdf',
            ]);
        }

        return response()->json(['error' => 'File not found.'], 404);
    }
    public function upload_grantAgreement(Request $request)
    {
        Log::info("Request Data: ", $request->all());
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

        $appRefNoCleaned = str_replace('/', '_', $request->ref_no);

        $grantAgreement = GrantAgreement::updateOrCreate(
            ['startup_id' => $request->startup_id],
            ['ref_no' => $request->ref_no]
        );

        $fileFields = [
            'board_resolution',
            'Cancelled_Cheque',
            'grant_agree_draft',
            'fellowship_agmnt',
            'founders_consent',
        ];

        // Human-readable names
        $documentDisplayNames = [
            'board_resolution' => 'Board Resolution',
            'Cancelled_Cheque' => 'Cancelled Cheque / Bank Proof',
            'grant_agree_draft' => 'Grant Agreement Draft',
            'fellowship_agmnt' => 'Fellowship Agreement',
            'founders_consent' => 'Founders Consent',
        ];

        $reuploadReasons = [];
        $sendMail = false;
        $mailData = [];

        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $extension = $file->getClientOriginalExtension();
                $filename = $appRefNoCleaned . '_' . $field . '.' . $extension;

                try {
                    $path = $file->storeAs('public/uploads/incubationApplication/grant_agreement', $filename);
                    if ($path) {
                        Log::info("File successfully uploaded: " . $filename, ['path' => $path]);
                        $grantAgreement->$field = $filename;
                    } else {
                        Log::error("File upload failed: " . $filename);
                    }
                } catch (\Exception $e) {
                    Log::error("Error while uploading file: " . $filename, ['error' => $e->getMessage()]);
                }
            } else {
                Log::warning("File not found in request for field: " . $field);
            }

            if (!empty($request->reupload_reason[$field])) {
                $reuploadReasons[$field] = $request->reupload_reason[$field];
                $grantAgreement->document_satisfied_action = 1;
                $sendMail = true;
            }
        }

        Log::info("Request Data: ", ['reuploadReasons' => $reuploadReasons]);

        if ($request->role_name == 'Legal Team') {
            if ($sendMail) {
                $applicantDetails = getApplicantDetailsByID($request->startup_id)->first();

                $mailData = [
                    'sender_id' => Auth::user()->user_id,
                    'to_id' => $request->startup_id,
                    'for_id' => $user->id,
                    'name_to' => $applicantDetails->name,
                    'email_to' => $applicantDetails->email,
                    'email_subject' => 'Do Not Reply - Unsatisfied with the uploaded Documents For Incubation Application - ' . $request->ref_no,
                    'email_body' => "Dear {$applicantDetails->name},<br><br>We are not satisfied with the documents.<br>Please re-upload the documents for processing.<br>Click on the following link: " . url("/incubation/applicationform") . "<br><br>Kind Regards,<br>Team SIIC",
                    'email_send_status' => "0",
                ];

                DB::table('mail_data')->insert($mailData);

                $token = Str::random(60);
                Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request, $reuploadReasons, $documentDisplayNames) {
                    $toAddress = (string) $mailData['email_to'];
                    $message->to($toAddress);
                    $message->bcc('rahul.tiwari@iitkfirst.com');
                    $message->subject($mailData['email_subject']);

                    $formattedReasons = "";
                    foreach ($reuploadReasons as $documentName => $reason) {
                        $readableName = $documentDisplayNames[$documentName] ?? $documentName;
                        $formattedReasons .= "Document Name: {$readableName}\nRe-Upload Reason: {$reason}\n\n";
                    }

                    $textPart = new TextPart("
Dear {$mailData['name_to']},

We hope this message finds you well.

We're not satisfied with the uploaded documents for Application Reference No. {$request->ref_no}.

Please re-upload the required documents:

$formattedReasons

Click on the following link: https://incubate.siicincubator.com/ 

Should you require any assistance or have any inquiries regarding this process, please feel free to reach out to us. 

Warm Regards,  
Team SIIC
                ");
                    $message->setBody($textPart);
                });
            }
        } else if ($request->role_name == 'Incubatees') {
            if (Gate::allows('legal-team')) {
                $legal_team_head_name = Session::get('legal_team_head_name');
                $legal_team_head_email = Session::get('legal_team_head_email');
            }

            $mailData = [
                'sender_id' => Auth::user()->user_id,
                'to_id' => $request->startup_id,
                'for_id' => $user->id,
                'name_to' => $legal_team_head_name,
                'email_to' => $legal_team_head_email,
                'email_subject' => 'Do Not Reply - Document Uploaded By the Startup For Incubation Application - ' . $request->ref_no,
                'email_body' => "Dear {$legal_team_head_name},<br><br>I have uploaded the documents for Incubation Application - ' . $request->ref_no .Please do the needful action by clicking the following link: https://incubate.siicincubator.com/ <br><br>Kind Regards,<br>Team SIIC",
                'email_send_status' => "0",
            ];

            DB::table('mail_data')->insert($mailData);
            $token = Str::random(60);
            Mail::send('auth.mail', ['token' => $token], function ($message) use ($mailData, $request) {
                $toAddress = (string) $mailData['email_to'];
                $message->to($toAddress);
                $message->bcc('rahul.tiwari@iitkfirst.com');
                $message->subject($mailData['email_subject']);

                $textPart = new TextPart("
Dear {$mailData['name_to']},

Greetings!

The applicant has successfully uploaded the necessary documents for {$request->ref_no}. 

Kindly take the required action by clicking on the following link: https://incubate.siicincubator.com/

If you require any further information or assistance, please feel free to contact us. Your cooperation is highly appreciated.

Warm Regards,  
Team SIIC
            ");
                $message->setBody($textPart);
            });
        }

        $grantAgreement->reupload_reason = json_encode($reuploadReasons);
        $grantAgreement->save();

        return response()->json(['message' => 'Request Submitted Successfully!']);
    }

    public function viewgrant_Document($filename)
    {
        // Log the request
        Log::info("Requested File: " . $filename);

        // Define the storage path
        $path = 'public/uploads/incubationApplication/grant_agreement/' . $filename;

        // Check if the file exists
        if (Storage::exists($path)) {
            // Get the file extension (case-insensitive)
            $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            // Determine the content type based on the file extension
            switch ($extension) {
                case 'pdf':
                    $contentType = 'application/pdf';
                    break;
                case 'doc':
                    $contentType = 'application/msword';
                    break;
                case 'docx':
                    $contentType = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
                    break;
                case 'png':
                    $contentType = 'image/png';
                    break;
                case 'jpg':
                case 'jpeg':
                    $contentType = 'image/jpeg';
                    break;
                default:
                    abort(415, 'Unsupported file type');
            }

            // Read the file content
            $file = Storage::get($path);

            // Return the file as a response
            return response($file)
                ->header('Content-Type', $contentType)
                ->header('Content-Disposition', 'inline; filename="' . $filename . '"');
        } else {
            // Handle the case where the file is not found
            abort(404, 'File not found');
        }
    }



    public function satisfiedAction(Request $request)
    {
        $documentName = $request->input('document_name');
        $reuploadReason = $request->input('reupload_reason');

        Log::info("Request Data: ", $request->all());

        // Convert to JSON format
        $jsonData = json_encode([$documentName => $reuploadReason]);

        // Fetch the grant agreement record
        // $grantAgreement = GrantAgreement::whereRaw('JSON_CONTAINS(reupload_reason, ?)', [$jsonData])->first();
        $update_domain = [
            'reupload_reason' => null,
            'document_satisfied_action' => 2,
        ];

        GrantAgreement::query()->update($update_domain);
        /*    if ($grantAgreement) {
            // Decode the JSON field into an array
            $reuploadReasons = json_decode($grantAgreement->reupload_reason, true);
    
            // Remove the key if it exists
         /*    if (isset($reuploadReasons[$documentName])) {
                unset($reuploadReasons[$documentName]); 
    
                // Check if the array is empty after removal
                if (empty($reuploadReasons)) {
                    // Update document_satisfied_action to 0 if no reasons remain
                    $grantAgreement->document_satisfied_action = 0;
                }
    
                // Update the JSON field in the database
                $grantAgreement->reupload_reason = json_encode($reuploadReasons);
                $grantAgreement->save();
    
                Log::info("Removed $documentName from reupload_reasons. Updated document_satisfied_action if empty.");
          //  }
        } */

        return response()->json(['message' => 'Updated successfully']);
    }
}
