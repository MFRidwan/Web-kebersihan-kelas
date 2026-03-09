<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function redirectBasedOnRole()
    {
        $role = Auth::user()->role;

        switch ($role) {
            case 'admin':
                return redirect()->route('dashboard.admin');

            case 'penilai':
                return redirect()->route('penilai.penilaian.index');

            case 'guru':
                return redirect()->route('dashboard.guru');

            default:
                Auth::logout();
                return redirect('/login');
        }
    }

}
