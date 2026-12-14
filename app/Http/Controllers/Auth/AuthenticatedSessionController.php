<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Generate simple math captcha and store result in session.
     */
    protected function generateCaptcha(): string
    {
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        session(['login_captcha' => $num1 + $num2]);

        return "{$num1} + {$num2}";
    }

    /**
     * Refresh captcha via AJAX request.
     */
    public function refreshCaptcha(): JsonResponse
    {
        $question = $this->generateCaptcha();

        return response()->json([
            'question' => $question,
        ]);
    }

    /**
     * Display the login view.
     */
    public function create(): View
    {
        $captchaQuestion = $this->generateCaptcha();

        return view('auth.login', compact('captchaQuestion'));
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->forget('login_captcha');

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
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
