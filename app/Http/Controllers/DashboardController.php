<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $mahasiswa = $user->mahasiswa;

        return view('dashboard', compact('mahasiswa'));
    }
}