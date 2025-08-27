<?php
namespace App\Http\Controllers;

use App\Mail\PasswordForgotMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function forgotPassword()
    {
        return view('forgotPasswordForm');
    }

    public function sentResetLink(Request $request)
    {

        $rules = [
            'email' => 'required|email',
        ];
        $messages = [
            'email.required' => 'Please enter your email address',
            'email.email' => 'Invalid email address',
        ];
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $tokenCreated = DB::table('password_reset_tokens')->where('email', $request->email)->first();

            if ($tokenCreated) {
                $tokenGeneratedTime = Carbon::parse($tokenCreated->created_at);
                $currentTime = Carbon::now();
                $timeDifferenceInMinutes = $tokenGeneratedTime->diffInMinutes($currentTime);

                if ($timeDifferenceInMinutes <= 5) {
                    return redirect()->back()->with('error', 'Password reset link already sent, please check your email')->withInput();
                }
            }

            // Generate new token and send email
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            $token = Str::random(128);
            DB::table('password_reset_tokens')->insert([
                'email' => $user->email,
                'token' => $token,
                'created_at' => now(),
            ]);
            Mail::to($user->email)->send(new PasswordForgotMail($user->name, $token));

            return redirect()->back()->with('success', 'Password reset link has been sent to your email address');
        } else {
            return redirect()->back()->with('error', 'Email address not found')->withInput();
        }
    }
}
