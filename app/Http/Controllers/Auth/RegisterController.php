<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class RegisterController extends Controller
{
    // عرض صفحة التسجيل
    public function create()
    {
        return view('welcome');
    }

    // إرسال OTP
    public function sendOtp(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'mosque'    => 'required|string|max:255',
            'classroom' => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|min:6|confirmed',
        ]);

        $otp = rand(100000, 999999);

        // حفظ البيانات مؤقتًا في الجلسة
        Session::put('register_data', $request->only('name','mosque','classroom','email','password'));
        Session::put('register_otp', $otp);
        Session::put('otp_expire', now()->addMinutes(3)); // صلاحية 3 دقائق

        // إرسال البريد باستخدام Blade
        Mail::send('otp', ['otp' => $otp], function($message) use ($request){
            $message->to($request->email)
                    ->subject('رمز التحقق - برنامج متابعة حفظ القرآن');
        });

        return response()->json(['success' => true, 'message' => 'تم إرسال كود التحقق إلى بريدك الإلكتروني.']);
    }

    // التحقق من OTP وإنشاء الحساب
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $sessionOtp = Session::get('register_otp');
        $data = Session::get('register_data');
        $expire = Session::get('otp_expire');

        if(!$sessionOtp || !$data || now()->gt($expire)) {
            return response()->json(['success'=>false, 'error'=>'انتهت صلاحية الرمز. أعد المحاولة.']);
        }

        if($request->otp != $sessionOtp){
            return response()->json(['success'=>false, 'error'=>'الكود المدخل غير صحيح.']);
        }

        // إنشاء المستخدم
        User::create([
            'name'      => $data['name'],
            'mosque'    => $data['mosque'],
            'classroom' => $data['classroom'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
        ]);

        // مسح البيانات من الجلسة
        Session::forget(['register_data','register_otp','otp_expire']);

        return response()->json(['success' => true, 'message' => 'تم إنشاء الحساب بنجاح!']);
    }
}
