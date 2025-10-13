<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Customer;
use App\Models\CarOwner;
use App\Models\AdminUser;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $email = $request->email;
        $password = $request->password;

        // Check if email exists in admin_users table
        $admin = AdminUser::where('email', $email)->first();

        Log::info('Login attempt for email: ' . $email);
        Log::info('Admin found: ' . ($admin ? 'YES' : 'NO'));
        if ($admin) {
            Log::info('Admin is active: ' . ($admin->is_active ? 'YES' : 'NO'));
            Log::info('Password check result: ' . (Hash::check($password, $admin->password) ? 'SUCCESS' : 'FAILED'));
        }

        if ($admin && Hash::check($password, $admin->password) && $admin->is_active) {
            // Admin login successful
            Auth::guard('admin')->login($admin);
            $request->session()->regenerate();

            Log::info('Admin login successful for: ' . $email);
            Log::info('Admin guard check after login: ' . (Auth::guard('admin')->check() ? 'SUCCESS' : 'FAILED'));
            return redirect('/admin-dashboard');
        }

        // If not admin, try regular user login
        if (Auth::attempt(['email' => $email, 'password' => $password], $request->has('remember-me'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Check if user is banned
            if ($user->banned_at) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Your account has been permanently banned.',
                ]);
            }

            if (!$user->customer && !$user->carOwner) {
                return redirect('/personal-info');
            }

            if ($user->user_type === 'car_owner') {
                return redirect('/car-owner-dashboard');
            } elseif ($user->user_type === 'customer') {
                return redirect('/car-filter-dashboard');
            }

            return redirect('/dashboard');
        }

        // If neither admin nor regular user login succeeded
        Log::info('Login failed for email: ' . $email . ' - No matching credentials found');
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'agree-terms' => 'required',
        ], [
            'email.unique' => 'Email is already in use.',
        ]);

        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'user_type' => '',
        ]);

        Auth::login($user);

        return redirect('/login');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $email = $request->input('email');

        // Generate password reset token
        $status = \Illuminate\Support\Facades\Password::sendResetLink(
            ['email' => $email]
        );

        if ($status !== \Illuminate\Support\Facades\Password::RESET_LINK_SENT) {
            return back()->withErrors(['email' => __($status)]);
        }

        // Prepare Mailjet client
        $mj = new \Mailjet\Client(env('MAILJET_APIKEY'), env('MAILJET_APISECRET'), true, ['version' => 'v3.1']);

        // Compose reset link
        $token = app('auth.password.broker')->createToken(\App\Models\User::where('email', $email)->first());
        $resetLink = url(route('password.reset', ['token' => $token, 'email' => $email], false));

        // Compose email body
        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => env('MAILJET_FROM_ADDRESS', 'keinjisuan498@gmail.com'),
                        'Name' => env('MAILJET_FROM_NAME', 'RideHub')
                    ],
                    'To' => [
                        [
                            'Email' => $email,
                        ]
                    ],
                    'Subject' => 'Password Reset Request',
                    'TextPart' => "You requested a password reset. Click the link below to reset your password:\n\n" . $resetLink,
                    'HTMLPart' => "<h3>Password Reset Request</h3><p>You requested a password reset. Click the link below to reset your password:</p><p><a href='" . $resetLink . "'>Reset Password</a></p>",
                ]
            ]
        ];

        // Send email via Mailjet
        $response = $mj->post(\Mailjet\Resources::$Email, ['body' => $body]);

        // Log Mailjet response for debugging
        \Log::info('Mailjet response status: ' . $response->getStatus());
        \Log::info('Mailjet response body: ' . json_encode($response->getBody()));

        if (!$response->success()) {
            Log::error('Mailjet email send failed. Status: ' . $response->getStatus() . ', Body: ' . json_encode($response->getBody()));
            return back()->withErrors(['email' => 'Failed to send reset email. Please try again later.']);
        }

        return back()->with('success', 'If an account with that email exists, we have sent a password reset link.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = \Illuminate\Support\Facades\Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => \Illuminate\Support\Facades\Hash::make($password)
                ])->setRememberToken(\Illuminate\Support\Str::random(60));

                $user->save();

                \Illuminate\Support\Facades\Auth::login($user);
            }
        );

        if ($status === \Illuminate\Support\Facades\Password::PASSWORD_RESET) {
            \Log::info('Password reset successful for email: ' . $request->email);

            // User is already logged in via the callback above
            $user = \Illuminate\Support\Facades\Auth::user();

            // Check if user is banned
            if ($user->banned_at) {
                \Illuminate\Support\Facades\Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect('/login')->withErrors([
                    'email' => 'Your account has been permanently banned.',
                ]);
            }

            // Redirect based on user type
            if (!$user->customer && !$user->carOwner) {
                return redirect('/personal-info')->with('success', 'Your password has been reset successfully. You are now logged in.');
            }

            if ($user->user_type === 'car_owner') {
                return redirect('/login')->with('success', 'Your password has been reset successfully. You are now logged in.');
            } elseif ($user->user_type === 'customer') {
                return redirect('/car-filter-dashboard')->with('success', 'Your password has been reset successfully. You are now logged in.');
            }

            return redirect('/dashboard')->with('success', 'Your password has been reset successfully. You are now logged in.');
        }

        \Log::error('Password reset failed for email: ' . $request->email . ', Status: ' . $status);
        return back()->withErrors(['email' => [__($status)]]);
    }

}
