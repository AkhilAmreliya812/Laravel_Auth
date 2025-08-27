<?php
namespace App\Http\Controllers; // Example namespace

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ResetPasswordController extends Controller
{
    public function resetPasswordForm($token) {
        return view('resetPasswordForm', ['token' => $token]);
    }

    public function resetPassword(Request $request) {

        $data = $request->all();
        $rules = [
            'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ];
        $messages = [
            'password.required' => 'Please enter your new password',
            'password.min' => 'Password must be at least 8 characters',
            'password.confirmed' => 'Password and Confirm Password do not match',
            'password_confirmation.required' => 'Please enter your confirm password',
        ];

        $validate = Validator::make($data, $rules, $messages);

        if ($validate->passes()) {
            $passwordResetData = DB::table('password_reset_tokens')->where('token', $data['token'])->first();

            if ($passwordResetData) {
                $tokenGeneratedTime = Carbon::parse($passwordResetData->created_at);
                $currentTime = Carbon::now();
                $timeDifferenceInMinutes = $tokenGeneratedTime->diffInMinutes($currentTime);

                if ($timeDifferenceInMinutes > 5) {
                    // Token has expired, delete it from the password_reset_tokens table
                    DB::table('password_reset_tokens')->where('token', $data['token'])->delete();
                    return redirect()->route('/')->with('error', 'Token expired')->withErrors($validate)->withInput();
                } else {
                    $email = $passwordResetData->email;
                    $user = User::where('email', $email)->first();
                    if ($user) {
                        User::updatePassword($email, $data['password']);
                        DB::table('password_reset_tokens')->where('email', $email)->delete();
                        return redirect()->route('/')->with('success', 'Password reset successfully');
                    } else {
                        return redirect()->route('/')->with('error', 'User not found');
                    }
                }                
            } else {
                return redirect()->route('/')->with('error', 'Invalid token')->withErrors($validate)->withInput();
            }
        } else {
            return redirect()->back()->withErrors($validate)->withInput();
        }

    }

}
