<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
   public function store(LoginRequest $request): RedirectResponse
{
    // 1. Determine if input is email or username
    $login = $request->input('login'); // We will change the field name in the Blade view later to 'login'
    $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    // 2. Merge correct field into request so Breeze can handle it
    $request->merge([$fieldType => $login]);

    // 3. Attempt login
    // Note: Must modify authenticate() in LoginRequest or perform check here
    if (! Auth::attempt($request->only($fieldType, 'password'), $request->boolean('remember'))) {
        return back()->withErrors([
            'login' => __('auth.failed'),
        ]);
    }

    // User Confirmation
    if (! Auth::user()->is_confirmed) {
        Auth::logout();
        return redirect()->route('login')->with('error', 'Ihr Konto wurde noch nicht aktiviert.');
    }

    $request->session()->regenerate();

    // 5. Redirect user according to role (Admin -> Dashboard, Customer -> My Project)
    if (Auth::user()->role === 'admin') {
        return redirect()->intended(route('admin.dashboard'));
    }

    return redirect()->intended(route('customer.dashboard'));
}
    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
