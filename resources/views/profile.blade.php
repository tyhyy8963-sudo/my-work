<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الملف الشخصي</title>
    <link rel="stylesheet" href="{{ asset('/css/profile.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

    <!-- الخلفية الموجية -->
    <div class="soft-wave"></div>

    <!-- الكارد الشخصي -->
    <div class="profile-wrapper">
        <div class="profile-card">

            <!-- زر الرجوع -->
            <a href="{{ route('dashbord') }}" class="close-btn">✕</a>

            <!-- عنوان الملف الشخصي -->
            <h2 class="title">الملف الشخصي</h2>

            <!-- معلومات المستخدم -->
            <div class="info-row">
                <span class="label">الأستاذ</span>
                <span class="value">{{ $user->name }}</span>
            </div>
            <div class="info-row">
                <span class="label">الجامع</span>
                <span class="value">{{ $user->mosque }}</span>
            </div>
            <div class="info-row">
                <span class="label">الحلقة</span>
                <span class="value">{{ $user->classroom }}</span>
            </div>
            <div class="info-row">
                <span class="label">البريد الإلكتروني</span>
                <span class="value">{{ $user->email }}</span>
            </div>

            <!-- أزرار التعديل وتسجيل الخروج -->
            <div class="buttons">
                <a href="{{ route('profile.edit') }}" class="edit-btn">تعديل البيانات</a>

                <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                    @csrf
                    <button class="logout-btn" type="button">تسجيل الخروج</button>
                </form>
            </div>
        </div>
    </div>

    <!-- شريط التأكيد -->
    <div id="confirmBar">
        <span id="confirmMessage"></span>
        <button id="confirmYesBtn">نعم</button>
        <button id="confirmNoBtn">لا</button>
    </div>

    <!-- جافاسكريبت التأكيد -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            const logoutBtn = document.querySelector('.logout-btn');
            const logoutForm = document.getElementById('logoutForm');

            const confirmBar = document.getElementById('confirmBar');
            const confirmMessage = document.getElementById('confirmMessage');
            const confirmYesBtn = document.getElementById('confirmYesBtn');
            const confirmNoBtn = document.getElementById('confirmNoBtn');

            let confirmCallback = null;

            function showConfirm(msg, cb){
                confirmMessage.textContent = msg;
                confirmBar.style.display = 'flex';
                confirmCallback = cb;
            }

            function hideConfirm(){
                confirmBar.style.display = 'none';
                confirmCallback = null;
            }

            confirmYesBtn.onclick = () => {
                if(confirmCallback) confirmCallback();
                hideConfirm();
            };

            confirmNoBtn.onclick = () => {
                hideConfirm();
            };

            // زر تسجيل الخروج مع رسالة التأكيد
            logoutBtn.addEventListener('click', () => {
                showConfirm('هل أنت متأكد من تسجيل الخروج؟', () => {
                    logoutForm.submit();
                });
            });

        });
    </script>

</body>
</html>
