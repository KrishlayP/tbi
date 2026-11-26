<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\RegisterFormAbhivyakti;
use Illuminate\Validation\ValidationException;
use Exception;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Mime\Part\TextPart;
use RealRashid\SweetAlert\Facades\Alert;
use DateTime;
use  Illuminate\Support\Facades\Mail;


class EventsRegistrationController extends Controller
{
    /** view page */
    public function index()
    {
      return view('events.abhivyakti_registration');
    }

    public function viewAhbivyaktiRecords(){
        // Fetch records from the register_form_abhivyakti table
        $records = RegisterFormAbhivyakti::all();

        // Pass the records to the view using compact
        return view('events.abhivyakti_registrations_view', compact('records'));
    }

    public function abhivyakti_registration(Request $request)
    {
        try {
            DB::beginTransaction();
            $rules = [
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'contact' => 'required|regex:/[6789][0-9]{9}/|max:10',
                'organization' => 'required|string|max:255',
                'designation' => 'nullable|string|max:255',
                'type' => 'required|string',
                'attending_date' => 'required|string',
            ];
        
            $messages = [
                'name.required' => 'Name is required.',
                'email.required' => 'Email is required.',
                'contact.required' => 'Contact number is required.',
                'contact.regex' => 'Invalid contact number format.',
                'contact.max' => 'Contact number must be 10 digits.',
                'organization.required' => 'Organization name is required.',
                'type.required' => 'Please choose an option.',
            ];

            $validatedData = $request->validate($rules, $messages);
        
            $user = new RegisterFormAbhivyakti();
            $user->name = $validatedData['name'];
            $user->email = $validatedData['email'];
            $user->mobile = $validatedData['contact'];
            $user->organization = $validatedData['organization'];
            $user->designation = $request->input('designation', null); // Optional field

            $user->type = $validatedData['type'];
            $user->type_name =  $request->startupName;
            $user->attending_date = $request->attending_date;
            $user->save();

            DB::commit();
       
            return redirect()->back()->with('success_message', 'Registration Successful! See you at the event..');
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
            Log::error("Database Query Exception: " . $e->getMessage());

        } catch (Exception $e) {
            Log::error("Database Query Exception: " . $e->getMessage());
            return redirect()->back()->with('error_message', 'An error occurred while processing your request. Please try again later.');
        }
    }
}
