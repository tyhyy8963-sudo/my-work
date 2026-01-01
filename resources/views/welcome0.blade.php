<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>برنامج - كشف المتابعة</title>
    <link rel="stylesheet" href="{{ asset('css/welcome0.css') }}">
</head>
<body>

    <div class="soft-wave-wrapper">
    <div class="soft-wave"></div>
</div>


    <div class="welcome-container">
        <h1>مرحبا بك 👋</h1>
        <p>كشف المتابعة حيث كل خطوة في حفظ الطلاب تُسجّل وتتابع بسهولة</p>

        <div class="buttons">
            <a href="{{ route('register') }}">
                <button class="btn signup">إنشاء حساب</button>
            </a>
            <a href="{{ route('login') }}">
                <button class="btn login">تسجيل الدخول</button>
            </a>
        </div>
    </div>

    <script>
        const buttons = document.querySelectorAll('.btn');
        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                document.body.style.transform = "scale(0.975)";
                setTimeout(() => {
                    document.body.style.transform = "scale(1)";
                }, 180);
            });
        });
    </script>
</body>
</html>
