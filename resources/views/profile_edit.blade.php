<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل الملف الشخصي</title>
    <link rel="stylesheet" href="{{ asset('css/profile_edit.css') }}">
</head>
<body>

<div class="soft-wave"></div>

<div class="profile-wrapper">
    <div class="profile-card">

        <h2 class="title">تعديل الملف الشخصي</h2>

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="info-row with-border">
                <span class="label">الأستاذ</span>
                <input type="text" name="name" value="{{ old('name', $user->name) }}">
            </div>

            <div class="info-row with-border">
                <span class="label">الجامع</span>
                <input type="text" name="mosque" value="{{ old('mosque', $user->mosque) }}">
            </div>

            <div class="info-row with-border">
                <span class="label">الحلقة</span>
                <input type="text" name="classroom" value="{{ old('classroom', $user->classroom) }}">
            </div>

            <div class="info-row">
                <a class="change-password-link" href="{{ route('edit.password') }}" id="togglePassword">
                هل ترغب بتغيير كلمة المرور؟
                </a>
            </div>

            <!-- أزرار أسفل الكارد -->
            <div class="action-buttons">
                <button id="saveBtn" class="save-btn" type="button">حفظ</button>
                <a href="{{ route('profile.show') }}" class="cancel-btn">خروج</a>
            </div>
        </form>

    </div>
</div>


<!-- Confirm Bar -->
<div id="confirmBar">
    <span id="confirmMessage"></span>
    <button id="confirmYesBtn">نعم</button>
    <button id="confirmNoBtn">لا</button>
</div>

<!-- Notification -->
<div id="notification" style="display:none;"></div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const saveBtn = document.querySelector('.save-btn'); // زر الحفظ
    const form = document.querySelector('form');

    const confirmBar = document.getElementById('confirmBar');
    const confirmMessage = document.getElementById('confirmMessage');
    const confirmYesBtn = document.getElementById('confirmYesBtn');
    const confirmNoBtn = document.getElementById('confirmNoBtn');

    const notification = document.getElementById('notification');

    let confirmCallback = null;

    function showConfirm(msg, cb) {
        confirmMessage.textContent = msg;
        confirmBar.style.display = 'flex';
        confirmCallback = cb;
    }

    function hideConfirm() {
        confirmBar.style.display = 'none';
        confirmCallback = null;
    }

    function showNotification(msg) {
        notification.textContent = msg;
        notification.style.display = 'flex';
        setTimeout(() => {
            notification.style.display = 'none';
        }, 3000);
    }

    confirmYesBtn.onclick = () => {
        if(confirmCallback) {
            confirmCallback();

            // بعد الإرسال، عرض رسالة Notification
            showNotification('تم تعديل البيانات بنجاح!');
        }
        hideConfirm();
    };

    confirmNoBtn.onclick = () => hideConfirm();

    // عند الضغط على زر الحفظ
    saveBtn.addEventListener('click', () => {
        showConfirm('هل أنت متأكد من الحفظ؟', () => {
            form.submit();
        });
    });
});
</script>


</body>
</html>
