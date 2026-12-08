<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeAccessController extends Controller
{
    public function show(): View
    {
        return view('pages.employee.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:employee,owner'],
        ]);

        $request->session()->put('employee_role', $validated['role']);

        return redirect()->route('dashboard');
    }
}
