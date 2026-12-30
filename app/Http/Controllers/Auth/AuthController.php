<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request, CartService $cartService): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $guestSnapshot = $cartService->pullSessionSnapshot();
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            if ($guestSnapshot !== []) {
                session([CartService::SESSION_KEY => $guestSnapshot]);
            }

            return back()
                ->withErrors(['email' => __('auth.failed')])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = $request->user();
        if ($user) {
            $cartService->mergeSnapshotIntoUser($user, $guestSnapshot);
        }

        if ($user && $user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'خوش آمدید، '.$user->name.'!');
        }

        return redirect()->intended(route('home'))
            ->with('success', 'با موفقیت وارد حساب کاربری خود شدید.');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request, CartService $cartService): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $guestSnapshot = $cartService->pullSessionSnapshot();

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'role' => User::ROLE_CUSTOMER,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $cartService->mergeSnapshotIntoUser($user, $guestSnapshot);

        return redirect()->route('home')
            ->with('success', 'ثبت‌نام شما با موفقیت انجام شد.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'با موفقیت از حساب کاربری خارج شدید.');
    }
}
