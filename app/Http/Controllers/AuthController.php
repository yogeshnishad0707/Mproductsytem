<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class AuthController extends Controller
{
    public function loginView()
    {
        return view('auth.login');
    }

    public function registerView()
    {
        return view('auth.register');
    }

    

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'confirmed_password' => 'required|string|min:8|confirmed',
            'type' => 'required|in:buyer,vendor',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'type' => $request->type,
            'verification_token' => Str::random(40),
        ]);

        // Assign role based on type
        // if ($request->type === 'buyer') {
        //     $user->assignRole('buyer');
        // } elseif ($request->type === 'vendor') {
        //     $user->assignRole('vendor');
        // }
        $user->assignRole('super_admin');
        // TODO: Send verification email

        // Auto login after registration
        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Registration successful! Welcome to our platform.');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (!Auth::attempt($credentials, $remember)) {
            return redirect()->back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Invalid credentials. Please try again.',
                ]);
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            return redirect()->back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Your account has been deactivated. Please contact support.',
                ]);
        }

        if (!$user->email_verified_at) {
            // You might want to redirect to verification notice page
            // return redirect()->route('verification.notice');
        }
    return redirect()->route('dashboard')->with('success','Login Successfully');
        // Redirect based on user type or default dashboard
        // return $this->authenticated($request, $user);
    }
    
    // protected function authenticated(Request $request, $user)
    // {
    //     // Redirect based on user type
    //     if ($user->hasRole('admin')) {
    //         return redirect()->route('admin.dashboard')->with('success', 'Login successful! Welcome to our platform.');
    //     } elseif ($user->hasRole('vendor')) {
    //         return redirect()->route('vendor.dashboard')->with('success', 'Login successful! Welcome to our platform.');
    //     }

    //     return redirect()->route('dashboard')->with('success', 'Login successful! Welcome to our platform.');
    // }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully.');
    }

    // public function profile()
    // {
    //     $user = Auth::user()->load(['buyer', 'vendor']);

    //     return view('auth.profile', compact('user'));
    // }

    // public function updateProfile(Request $request)
    // {
    //     $user = Auth::user();

    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|unique:users,email,' . $user->id,
    //         'phone' => 'required|string|unique:users,phone,' . $user->id,
    //     ]);

    //     if ($validator->fails()) {
    //         return redirect()->back()
    //             ->withErrors($validator)
    //             ->withInput();
    //     }

    //     $user->update($request->only(['name', 'email', 'phone']));

    //     return redirect()->route('profile')
    //         ->with('success', 'Profile updated successfully!');
    // }

    // public function changePassword(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'current_password' => 'required|string',
    //         'password' => 'required|string|min:8|confirmed',
    //     ]);

    //     if ($validator->fails()) {
    //         return redirect()->back()
    //             ->withErrors($validator)
    //             ->withInput();
    //     }

    //     $user = Auth::user();

    //     if (!Hash::check($request->current_password, $user->password)) {
    //         return redirect()->back()
    //             ->withErrors(['current_password' => 'Current password is incorrect'])
    //             ->withInput();
    //     }

    //     $user->password = Hash::make($request->password);
    //     $user->save();

    //     return redirect()->route('profile')
    //         ->with('success', 'Password changed successfully!');
    // }

    // Additional view-based methods you might need

    // public function dashboard()
    // {
    //     $user = Auth::user();

    //     if ($user->hasRole('admin')) {
    //         return view('admin.dashboard', compact('user'));
    //     } elseif ($user->hasRole('vendor')) {
    //         return view('vendor.dashboard', compact('user'));
    //     }

    //     return view('dashboard', compact('user'));
    // }

    // public function showForgotPasswordForm()
    // {
    //     return view('auth.forgot-password');
    // }

    // public function sendResetLink(Request $request)
    // {
    //     $request->validate(['email' => 'required|email']);

    //     $status = Password::sendResetLink(
    //         $request->only('email')
    //     );

    //     return $status === Password::RESET_LINK_SENT
    //         ? back()->with(['status' => __($status)])
    //         : back()->withErrors(['email' => __($status)]);
    // }

    // public function showResetPasswordForm($token)
    // {
    //     return view('auth.reset-password', ['token' => $token]);
    // }

    // public function resetPassword(Request $request)
    // {
    //     $request->validate([
    //         'token' => 'required',
    //         'email' => 'required|email',
    //         'password' => 'required|min:8|confirmed',
    //     ]);

    //     $status = Password::reset(
    //         $request->only('email', 'password', 'password_confirmation', 'token'),
    //         function ($user, $password) {
    //             $user->forceFill([
    //                 'password' => Hash::make($password)
    //             ])->save();
    //         }
    //     );

    //     return $status == Password::PASSWORD_RESET
    //         ? redirect()->route('login')->with('status', __($status))
    //         : back()->withErrors(['email' => [__($status)]]);
    // }
  
  
//   public function logout(Request $request)
// {
//     Auth::logout();

//     $request->session()->invalidate();
//     $request->session()->regenerateToken();

//     return redirect('/login');
// }
}
