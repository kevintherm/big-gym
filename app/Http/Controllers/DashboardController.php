<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->role === User::ROLE_ADMIN) {
            return view('admin.dashboard');
        }

        return view('public.dashboard');
    }
}