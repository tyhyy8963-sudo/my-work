<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    // عرض صفحة تسجيل الدخول
    public function create()
    {
        return view('login');
    }

    // معالجة بيانات تسجيل الدخول
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
    return redirect()->route('dashbord');
}

    return back()->with('error', 'البريد الإلكتروني أو كلمة المرور غير صحيحة');

    }

    // معالجة بيانات تسجيل الخروج
    public function logout(Request $request)
    {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
    }
}
