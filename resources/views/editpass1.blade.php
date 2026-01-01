<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تغيير كلمة المرور</title>
    <!-- ربط الـ CSS الخارجي -->
    <link rel="stylesheet" href="{{ asset('css/editpass.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<div class="profile-wrapper">

    <div class="profile-card">
        <!-- زر الرجوع -->
            <a href="{{ route('dashbord') }}" class="close-btn">✕</a>
        <h2 class="title">تغيير كلمة المرور</h2>

        <!-- حقل كلمة المرور الحالية -->
        <input type="password" id="currentPassword" placeholder="كلمة المرور الحالية">

        <!-- رابط نسيت كلمة المرور -->
        <a class="forgot-password" href="{{ route('password.request') }}">هل نسيت كلمة المرور؟</a>

        <!-- الزر -->
        <div class="buttons">
            <button id="nextBtn" class="submit-btn">التالي</button>
        </div>
    </div>
</div>


<!-- Confirm Bar للإشعارات -->
<div id="confirmBar">
    <span id="confirmMessage"></span>
</div>

<!-- جافاسكريبت التحقق من كلمة المرور -->

<script>
document.addEventListener('DOMContentLoaded', () => {

    const nextBtn = document.getElementById('nextBtn');
    const passwordInput = document.getElementById('currentPassword');

    const confirmBar = document.getElementById('confirmBar');
    const confirmMessage = document.getElementById('confirmMessage');

    // إشعار فقط (بدون نعم ولا)
    function showConfirm(msg) {
        confirmMessage.textContent = msg;
        confirmBar.style.display = 'flex';

        // إخفاء تلقائي
        setTimeout(() => {
            confirmBar.style.display = 'none';
        }, 3000);
    }

    // الضغط على زر التالي
    nextBtn.addEventListener('click', () => {
        const password = passwordInput.value.trim();

        if (!password) {
            showConfirm('الرجاء إدخال كلمة المرور الحالية.');
            return;
        }

        // تحقق من كلمة المرور عن طريق AJAX
        fetch("{{ route('verify.current.password') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
            },
            body: JSON.stringify({ password })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = "{{ route('edit.password.new') }}";
            } else {
                showConfirm('كلمة المرور غير صحيحة.');
            }
        })
        .catch(err => {
            console.error(err);
            showConfirm('حدث خطأ. حاول مرة أخرى.');
        });
    });

});
</script>


</body>
</html>
