<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->user()->role?->name;

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'pengguna' => redirect()->route('pengguna.dashboard'),
            'keeper' => redirect()->route('keeper.dashboard'),
            default => abort(403),
        };
    }

    public function admin()
    {
        return view('dashboard.admin');
    }

    public function pengguna()
    {
        return view('dashboard.pengguna');
    }

    public function keeper()
    {
        return view('dashboard.keeper');
    }
}
