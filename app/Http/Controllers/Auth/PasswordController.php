<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    /**
     * Show the Change Password form (for the logged-in user).
     */
    public function showChangeForm()
    {
        return view('auth.change-password');
    }

    /**
     * Handle changing the logged-in user's own password.
     */
    public function change(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ], [
            'password.confirmed' => 'The new password and confirmation do not match.',
            'password.min'       => 'New password must be at least 8 characters.',
        ]);

        $user = Auth::user();

        // Verify the current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Password changed successfully']);
        }

        return back()->with('success', 'Password changed successfully.');
    }

    /**
     * Admin/HR resets an employee's password (no current password required).
     */
    public function adminReset(Request $request, string $uuid)
    {
        abort_unless(auth()->user()->can('manage-employees'), 403, 'Unauthorized');

        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.confirmed' => 'Passwords do not match.',
            'password.min'       => 'Password must be at least 8 characters.',
        ]);

        $employee = Employee::where('uuid', $uuid)->with('user')->firstOrFail();

        if (!$employee->user) {
            return response()->json(['success' => false, 'message' => 'No user account linked to this employee.'], 422);
        }

        $employee->user->update([
            'password' => Hash::make($request->password),
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Password for {$employee->full_name} has been reset successfully.",
            ]);
        }

        return back()->with('success', "Password for {$employee->full_name} has been reset successfully.");
    }

    /**
     * Show the forgot password form (guest).
     */
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send password reset link to user.
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'We could not find a user with that email address.'
        ]);

        $status = \Illuminate\Support\Facades\Password::sendResetLink($request->only('email'));

        if ($status === \Illuminate\Support\Facades\Password::RESET_LINK_SENT) {
            return back()->with('status', __($status))->with('email', $request->email);
        }

        return back()->withErrors(['email' => __($status)]);
    }

    /**
     * Show the reset password form (guest).
     */
    public function showResetForm(string $token, Request $request)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email
        ]);
    }

    /**
     * Handle resetting the user's password.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.confirmed' => 'Passwords do not match.',
            'password.min' => 'Password must be at least 8 characters.',
        ]);

        $status = \Illuminate\Support\Facades\Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(\Illuminate\Support\Str::random(60));

                $user->save();
            }
        );

        if ($status === \Illuminate\Support\Facades\Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', __($status));
        }

        return back()->withErrors(['email' => __($status)]);
    }
}

