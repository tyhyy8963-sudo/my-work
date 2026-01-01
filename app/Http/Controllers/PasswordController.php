<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    // عرض صفحة إدخال كلمة المرور الحالية (editpass1.blade.php)
    public function showCurrentPasswordForm()
    {
        return view('editpass1');
    }

    // التحقق من كلمة المرور الحالية (AJAX)
    public function verifyCurrentPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json(['success' => false], 401);
        }

        if (Hash::check($request->password, $user->password)) {
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false]);
    }

    // عرض صفحة تغيير كلمة المرور الجديدة (editpass2.blade.php)
    public function showEditPasswordForm()
    {
        return view('editpass2');
    }

    // حفظ كلمة المرور الجديدة
    public function updatePassword(Request $request)
    {
        $request->validate([
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->password = Hash::make($request->new_password);
        $user->save();

        // تعديل اسم الراوت الصحيح (dashbord)
        return redirect()->route('dashbord')->with('success', 'تم تحديث كلمة المرور بنجاح!');
    }
}
