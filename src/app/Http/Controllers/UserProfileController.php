<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserProfileController extends Controller
{
    public function show()
    {
        $user = User::first(); // Simulamos que el primer usuario está logueado
        return view('profile.show', compact('user'));
    }
}
