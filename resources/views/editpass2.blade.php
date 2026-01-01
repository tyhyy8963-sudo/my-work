<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تغيير كلمة المرور</title>
    <!-- ربط الـ CSS الخارجي -->
    <link rel="stylesheet" href="{{ asset('css/editpass2.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<div class="profile-wrapper">
    <div class="profile-card">
        <!-- زر الرجوع -->
            <a href="{{ route('dashbord') }}" class="close-btn">✕</a>

        <h2 class="title">تغيير كلمة المرور</h2>

        <!-- عرض أخطاء السيرفر -->
        @if ($errors->any())
            <div id="confirmBar" style="display:flex;">
                <span id="confirmMessage">{{ $errors->first() }}</span>
            </div>
        @else
            <div id="confirmBar" style="display:none;">
                <span id="confirmMessage"></span>
            </div>
        @endif

        <!-- ✅ الفورم الصحيح -->
        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input
                type="password"
                name="new_password"
                placeholder="كلمة المرور الجديدة"
                required
                minlength="6"
                style="margin-bottom: 12px;"
            >

            <input
                type="password"
                name="new_password_confirmation"
                placeholder="تأكيد كلمة المرور"
                required
                minlength="6"
                style="margin-bottom: 12px;"
            >

            <div class="buttons">
                <button type="submit" class="submit-btn">حفظ</button>
            </div>
        </form>
        <!-- ✅ نهاية الفورم -->

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form');
    const newPassword = document.querySelector('input[name="new_password"]');
    const confirmPassword = document.querySelector('input[name="new_password_confirmation"]');

    const confirmBar = document.getElementById('confirmBar');
    const confirmMessage = document.getElementById('confirmMessage');

    function showConfirm(msg) {
        confirmMessage.textContent = msg;
        confirmBar.style.display = 'flex';

        setTimeout(() => {
            confirmBar.style.display = 'none';
            confirmMessage.textContent = '';
        }, 3000);
    }

    form.addEventListener('submit', (e) => {
        const newPass = newPassword.value.trim();
        const confirmPass = confirmPassword.value.trim();

        if (!newPass || !confirmPass) {
            e.preventDefault();
            showConfirm('يرجى تعبئة جميع الحقول.');
            return;
        }

        if (newPass.length < 6) {
            e.preventDefault();
            showConfirm('كلمة المرور يجب أن تكون 6 رموز أو أكثر.');
            return;
        }

        if (newPass !== confirmPass) {
            e.preventDefault();
            showConfirm('كلمة المرور غير متطابقة.');
            return;
        }
    });
});
</script>

</body>
</html>

