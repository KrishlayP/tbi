<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DB;
use Carbon\Carbon;
use Mail;
use Illuminate\Support\Facades\Log;
use Brian2694\Toastr\Facades\Toastr;

class ForgotPasswordController extends Controller
{
    /** get email*/
    public function getEmail()
    {
        return view('auth.passwords.email');
    }

    /** post email */
    public function postEmail(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'No account was found with this email address.',
        ]);

        $email = strtolower(trim($validated['email']));

        try {
            $token = Str::random(60);

            DB::table('password_resets')->updateOrInsert(
                ['email' => $email],
                [
                'token' => $token,
                'created_at' => Carbon::now(),
                ]
            );

            $r_admin = DB::table('users')->where('email', $email)->first();
            $to_name = $r_admin->name;
            $to_email = $r_admin->email;


            $mail_data = [
                'sender_id' => $r_admin->user_id,
                'to_id' => $r_admin->user_id,
                'for_id' => $r_admin->user_id,
                'name_to' => $to_name,
                'email_to' => $to_email,
                'email_subject' => 'Do Not Reply - Reset Password Notification',
                'email_body' => "
                    <p><span style='font-size: 14pt;'>Dear <b>$to_name,</b></span></p>
                    <p><span style='font-size: 14pt;'>A password reset request has been initiated. Please click the button below to reset your password:</span></p>
                    <p style='text-align: center;'><span style='font-size: 14pt;'>&nbsp;<a href='" . route('password.reset', ['token' => $token]) . "' target='_blank' style='color: rgb(255, 255, 255); display: inline-block; line-height: 1.5; vertical-align: middle; background-color: rgb(25, 135, 84); border: 1px solid rgb(25, 135, 84); border-radius: 0.25rem; padding: 10px 20px !important;'>Reset Password</a></span></p>
                    <p><span style='font-size: 14pt;'>If you did not request a password reset, you can safely ignore this email.</span></p>
                    <p><span style='font-size: 14pt;'><strong>Kind Regards,</strong></span><br><span style='font-size: 14pt;'><strong>Team SIIC</strong></span></p>
                ",
                'email_send_status' => "0",
            ];

            // Insert data into the mail_data table
            DB::table('mail_data')->insert([
                'sender_id' => $mail_data['sender_id'],
                'to_id' => $mail_data['to_id'],
                'for_id' => $mail_data['for_id'],
                'name_to' => $mail_data['name_to'],
                'email_to' => $mail_data['email_to'],
                'email_subject' => $mail_data['email_subject'],
                'email_body' => $mail_data['email_body'],
                'email_send_status' => 0,
                'created_date' => now(),
                'updated_date' => now(),
            ]);

            Mail::send('auth.verify', ['mail_data' => $mail_data], function ($message) use ($mail_data) {
                $message->to($mail_data['email_to'], $mail_data['name_to'])
                        ->subject($mail_data['email_subject']);
            });
            
            Toastr::success('We have e-mailed your password reset link! :)', 'Success');
            return back();
        } catch (\Throwable $e) {
            Log::error('Password reset email could not be sent.', [
                'email' => $email,
                'exception' => $e,
            ]);

            Toastr::error('We could not send the reset email right now. Please try again shortly.', 'Email not sent');
            return back()->withInput($request->only('email'));
        }
    }
}
