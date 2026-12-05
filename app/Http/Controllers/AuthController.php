<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        $portal = strtolower((string) $request->query(
            'role',
            $request->query('portal', 'employee')
        )); // owner | employee | cashier | checker

        if (! in_array($portal, ['owner', 'employee', 'cashier', 'checker'], true)) {
            $portal = 'employee';
        }

        return view('auth.login', compact('portal'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Invalid email address or password.',
            ])->onlyInput('email');
        }

        $user = Auth::user();

        if (isset($user->status) && strtolower((string) $user->status) !== 'active') {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Your account is currently inactive. Contact the Owner.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        ActivityLogger::log('Logged in to system', 'Authentication', $user->user_id, $user->branch_id);

        if ($user->must_change_password) {
            return redirect()->route('password.change');
        }

        return $this->redirectByRole($user->role);
    }

    public function showForcePasswordChange()
    {
        if (! Auth::user()->must_change_password) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.force-password');
    }

    public function updateForcePasswordChange(Request $request)
    {
        $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9]/',
            ],
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->must_change_password = false;
        $user->save();

        ActivityLogger::log('Changed temporary password on first login', 'Authentication', $user->user_id, $user->branch_id);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $loginRole = $this->loginPortalForRole($user->role);

        return redirect()
            ->route('login', ['role' => $loginRole])
            ->with('status', 'Password updated successfully. Please log in with your new password.');
    }

    public function logout(Request $request)
    {
        $loginRole = $this->loginPortalForRole(Auth::user()?->role);

        $this->endSession($request);

        return redirect()->route('login', ['role' => $loginRole]);
    }

    public function customerLogout(Request $request)
    {
        $this->endSession($request);

        return redirect('/')->setStatusCode(303);
    }

    private function endSession(Request $request): void
    {
        $user = Auth::user();
        if ($user) {
            try {
                ActivityLogger::log('Logged out of system', 'Authentication', $user->user_id, $user->branch_id);
            } catch (\Throwable $e) {
                // Never block logout if activity logging fails.
                report($e);
            }
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    protected function redirectByRole(?string $role)
    {
        return match (strtolower((string) $role)) {
            'owner' => redirect()->route('owner.dashboard'),
            'cashier' => redirect()->route('cashier.pos'),
            'checker' => redirect()->route('checker.inventory'),
            default => redirect()->route('login', ['role' => 'employee']),
        };
    }

    protected function loginPortalForRole(?string $role): string
    {
        return match (strtolower((string) $role)) {
            'owner' => 'owner',
            'cashier', 'checker' => 'employee',
            default => 'employee',
        };
    }
}
