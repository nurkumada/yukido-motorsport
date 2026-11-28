<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $statusFilter = $request->query('status', 'all');

        $orders = collect();
        if ($user) {
            $query = Order::query()
                ->where('user_id', $user->id)
                ->orderByDesc('created_at');

            if ($statusFilter && $statusFilter !== 'all') {
                if ($statusFilter === 'pending') {
                    $query->where('order_status', 'pending_payment');
                } elseif ($statusFilter === 'paid') {
                    $query->whereIn('order_status', ['paid', 'processing']);
                } else {
                    $query->where('order_status', $statusFilter);
                }
            }

            $orders = $query->get();
        }

        return view('login', [
            'user' => $user,
            'orders' => $orders,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Email atau nomor WhatsApp wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $user = User::query()
            ->where('email', $credentials['login'])
            ->orWhere('phone', $credentials['login'])
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password_hash)) {
            return redirect('/login')
                ->withInput($request->only('login', 'remember'))
                ->with('auth_mode', 'login')
                ->withErrors([
                    'login' => 'Email/WhatsApp atau kata sandi tidak sesuai.',
                ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect('/login')
            ->with('auth_success', 'Berhasil masuk ke akun YUKIDO.');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email aktif wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $user = User::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password_hash' => Hash::make($validated['password']),
            'role' => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/login')
            ->with('auth_success', 'Akun berhasil dibuat dan Anda sudah masuk.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}