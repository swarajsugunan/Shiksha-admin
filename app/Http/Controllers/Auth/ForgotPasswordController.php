<?php

namespace App\Http\Controllers\Auth; 

  

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Log;  // Correct import for Log facade
use DB; 
use Carbon\Carbon; 
use App\Models\User; 
use Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;



class ForgotPasswordController extends Controller
{

      public function showForgetPasswordForm()
      {
         return view('auth.forgetPassword');
      }


      public function submitForgetPasswordForm(Request $request)
      {
          $request->validate([
              'username' => 'required|email|exists:users',
          ]);

            if (is_null($request->username)) {
                return back()->withErrors(['username' => 'Username is required and must be a valid email.']);
            }

  
          $token = Str::random(64);
            if (empty($token)) {
                return back()->withErrors(['error' => 'Failed to generate reset token.']);
            }


          DB::table('password_resets')->insert([
              'username' => $request->username, 
              'token' => $token, 
              'created_at' => Carbon::now()
            ]);

            try {
                Mail::send('email.forgetPassword', ['token' => $token], function($message) use($request) {
                    $message->to($request->username);
                    $message->subject('Reset Password');
                });
        
                return back()->with('message', 'We have e-mailed your password reset link!');
            } catch (\Exception $e) {
                return back()->withErrors(['email' => 'Failed to send email. Please try again later.']);
            }
      }

      public function showResetPasswordForm($token) { 
         return view('auth.forgetPasswordLink', ['token' => $token]);
      }

      public function submitResetPasswordForm(Request $request)
      {
          // Log the start of the process
          Log::info('Reset Password form submitted', ['username' => $request->username, 'token' => $request->token]);
      
          $request->validate([
              'username' => 'required|email|exists:users,username',
              'password' => 'required|string|min:6|confirmed',
              'password_confirmation' => 'required'
          ]);
      
          // Log validation success
          Log::info('Validation passed for: ' . $request->username);
      
          $updatePassword = DB::table('password_resets')
              ->where(['username' => $request->username, 'token' => $request->token])
              ->first();
      
          // Log if no matching reset entry was found
          if(!$updatePassword) {
              Log::error('Invalid token or username not found in password_resets', ['username' => $request->username, 'token' => $request->token]);
              return back()->withInput()->with('error', 'Invalid token!');
          }
      
          // Log password update process
          Log::info('Password reset for user: ' . $request->username);
      
          $user = User::where('username', $request->username)
                      ->update(['password' => Hash::make($request->password)]);
      
          // Check if the update was successful
          if ($user) {
              Log::info('Password updated for user: ' . $request->username);
          } else {
              Log::error('Failed to update password for user: ' . $request->username);
              return back()->withInput()->with('error', 'Failed to update password');
          }
      
          DB::table('password_resets')->where('username', $request->username)->delete();
      
          Log::info('Password reset token deleted for user: ' . $request->username);
      
          // Return success message
          return redirect()->route('login')->with('message', 'Your password has been changed!');
      }
      


}