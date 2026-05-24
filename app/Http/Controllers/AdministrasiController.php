<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdministrasiController extends Controller
{
    /**
     * Display the administration page.
     */
    public function index(): View
    {
        $users = User::where('role', 'peserta')->count();
        $inovasis = Inovasi::count();
        $pending = Inovasi::where('status', 'draft')->orWhere('status', 'submit')->count();
        $usersData = User::where('role', 'peserta')->latest()->get();

        return view('administrasi', compact('users', 'inovasis', 'pending', 'usersData'));
    }
}
