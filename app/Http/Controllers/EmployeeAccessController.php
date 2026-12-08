<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeAccessController extends Controller
{
    private const ACCOUNTS = [
        'owner@gmail.com' => [
            'password' => 'owner123',
            'role' => 'owner',
        ],
        'pegawai@gmail.com' => [
            'password' => 'pegawai123',
            'role' => 'employee',
        ],
    ];

    public function show(): View
    {
        return view('pages.employee.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($validated['email']));
        $account = self::ACCOUNTS[$email] ?? null;

        if (! $account || ! hash_equals($account['password'], $validated['password'])) {
            return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put('employee_role', $account['role']);

        return redirect()->route('dashboard');
    }
}
