<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{

    // All Users
    public function allUser()
    {
        $users = User::getUsers();
        return view('userInfo', ['users' => $users]);
    }

    // Add / Register User
    public function immageUpload(Request $request)
    {
        if (($request->file('profile_photo')) == null) {
            $profile_photo = $request->profile_photo_path;
        } else {
            $file = $request->file('profile_photo');
            $fileName = uniqid() . date('Ymd') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $fileName);
            $profile_photo = "images/" . $fileName;
        }
        return $profile_photo;
    }
    public function register()
    {
        return view('register');
    }
    public function registerUser(Request $request)
    {
        $data = $request->all();
        $rules = [
            'name' => 'required|string|regex:/^[a-zA-Z\s]+$/|max:50|min:3',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|regex:/^[0-9+\-\(\)\s]+$/|max:15|min:10',
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date|before:today',
            'country' => 'required|string|max:100|min:2',
            'state' => 'required|string|max:100|min:2',
            'city' => 'required|string|max:100|min:2',
            'password' => 'required|min:8|max:50|confirmed|regex:',
            'password_confirmation' => 'required',
        ];
        $messsages = [
            'name.required' => 'Please enter your name',
            'name.regex' => 'Name must contain only letters and spaces',
            'name.max' => 'Name must not exceed 50 characters',
            'name.min' => 'Name must be at least 3 characters',
            'email.required' => 'Please enter your email address',
            'email.email' => 'Invalid email address',
            'email.unique' => 'This email address already exists',
            'phone.required' => 'Please enter your phone number',
            'phone.regex' => 'Phone number must contain only digits, +, -, (), and spaces',
            'phone.max' => 'Phone number must not exceed 15 characters',
            'phone.min' => 'Phone number must be at least 10 characters',
            'gender.required' => 'Please select your gender',
            'gender.in' => 'Gender must be male, female, or other',
            'dob.required' => 'Please enter your birth date',
            'dob.date' => 'Birth date must be a valid date',
            'dob.before' => 'Birth date must be a date before today',
            'country.required' => 'Please enter your country',
            'country.max' => 'Country must not exceed 100 characters',
            'country.min' => 'Country must be at least 2 characters',
            'state.required' => 'Please enter your state',
            'state.max' => 'State must not exceed 100 characters',
            'state.min' => 'State must be at least 2 characters',
            'city.required' => 'Please enter your city',
            'city.max' => 'City must not exceed 100 characters',
            'city.min' => 'City must be at least 2 characters',
            'address.required' => 'Please enter your address',
            'address.max' => 'Address must not exceed 255 characters',
            'password.required' => 'Please enter a password',
            'password.min' => 'Password must be at least 8 characters',
            'password.max' => 'Password must not exceed 50 characters',
            'password.confirmed' => 'Password and confirm password do not match',
            'password_confirmation.required' => 'Please enter the confirm password',
        ];
        $validator = Validator::make($data, $rules, $messsages);
        if ($validator->passes()) {
            User::create($data);
            return redirect()->route('/')->with('success', 'User registered successfully');
        } else {
            return redirect()->back()->withErrors(($validator))->withInput();
        }
    }

    // delete user
    public function deleteUser($id)
    {
        $user = User::getUserById($id);

        if ($user) {
            User::deleteUser($id);
            return redirect()->back()->with('success', 'User deleted successfully');
        } else {
            return redirect()->back()->with('error', 'User not deletd');
        }
    }

    // Login Logout Functionality
    public function login()
    {
        return view('login');
    }
    public function loginUser(Request $request)
    {

        $loginCred = $request->only('email', 'password');
        $rules = [
            'email' => 'required|email',
            'password' => 'required',
        ];
        $messages = [
            'email.required' => 'Plase enter email address',
            'email.email' => 'Invalid email address',
            'password.required' => 'Please enter password',
        ];

        $validator = Validator::make($loginCred, $rules, $messages);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if (Auth::attempt($loginCred)) {
            return redirect()->route('dashbord');
        } else {
            return redirect()->back()->with('error', 'Invalid email or password')->withInput();
        }

    }
    public function logout()
    {
        Auth::logout();
        return view('login')->with('success', 'Logged out Successfully');
    }

    // Authenticated User Functionality
    public function dashbord()
    {
        return view('dashbord');
    }
    public function userInfo()
    {
        $users = User::getUsers();
        return view('userInfo', ['users' => $users]);
    }
    public function profile()
    {
        return view('profile');
    }
}