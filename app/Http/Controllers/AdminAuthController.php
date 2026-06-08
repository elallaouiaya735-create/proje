<?php

// app/Http/Controllers/AdminAuthController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

  public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::guard('admin')->attempt($credentials)) {
        return redirect()->route('books.index');
    }

    return back()->with('error', 'Email ou mot de passe incorrect');
}

   public function logout()
{
    Auth::guard('admin')->logout();
    return redirect()->route('login');
}
}
