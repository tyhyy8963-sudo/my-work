<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول - برنامج متابعة حفظ القرآن</title>
<link rel="stylesheet" href="{{ asset('css/register1.css') }}">
</head>


<body>
<div class="soft-wave"></div>

<div class="login-container">
    <h1>تسجيل الدخول</h1>
    <pre>هل أنت جديد؟ <a href="{{ route('register') }}" style="color:#4D3D2D; text-decoration:underline;">انشئ حسابك الآن</a></pre>

    <!-- رسائل الخطأ -->
    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <input type="email" name="email" placeholder="أدخل البريد الإلكتروني" required>
        <input type="password" name="password" placeholder="أدخل كلمة المرور" required>
        <button type="submit" class="btn login-btn">تسجيل الدخول</button>
    </form>

</div>

<script>
const buttons = document.querySelectorAll('.btn');
buttons.forEach(btn => {
    btn.addEventListener('click', () => {
        document.body.style.transform = "scale(0.975)";
        setTimeout(() => { document.body.style.transform = "scale(1)"; }, 180);
    });
});
</script>

</body>
</html>
