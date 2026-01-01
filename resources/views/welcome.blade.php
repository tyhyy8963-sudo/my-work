<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إنشاء حساب - برنامج متابعة حفظ القرآن</title>
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>

<div id="notification"></div>

<div id="confirmBar">
    <span id="confirmMessage"></span>
    <button id="confirmYesBtn">نعم</button>
    <button id="confirmNoBtn">لا</button>
</div>

<div class="soft-wave"></div>

<div class="register-container">
    <h1>إنشاء حساب</h1>
    <pre>هل لديك حساب مسبقًا؟ <a href="{{ route('login') }}" style="color:#4D3D2D; text-decoration:underline;">سجل دخولك</a></pre>

    <form method="POST" action="{{ route('register.sendOtp') }}" id="registerForm">
        @csrf
        <div class="form-row">
            <div class="form-col">
                <input type="text" name="name" placeholder="أدخل الاسم" required>
                <input type="text" name="mosque" placeholder="أدخل اسم الجامع" required>
                <input type="text" name="classroom" placeholder="أدخل اسم الحلقة" required>
            </div>
            <div class="form-col">
                <input type="email" name="email" placeholder="أدخل البريد الإلكتروني" required>
                <input type="password" name="password" placeholder="أدخل كلمة المرور" required>
                <input type="password" name="password_confirmation" placeholder="تأكيد كلمة المرور" required>
            </div>
        </div>

        <button type="button" class="btn register-btn" id="registerBtn">إنشاء حساب</button>
    </form>
</div>

<div id="otpOverlay" class="otp-overlay">
    <div class="otp-card otp-timer-card">
        <button class="otp-close-btn" id="otpCloseBtn">✕</button>
        <h3>أدخل كود التحقق</h3>
        <div class="otp-inputs">
            <input type="text" maxlength="1" class="otp-box">
            <input type="text" maxlength="1" class="otp-box">
            <input type="text" maxlength="1" class="otp-box">
            <input type="text" maxlength="1" class="otp-box">
            <input type="text" maxlength="1" class="otp-box">
            <input type="text" maxlength="1" class="otp-box">
        </div>
        <p id="otpTimer" class="otp-timer">03:00</p>
        <div class="otp-buttons">
            <button id="otpSubmitBtn">تحقق</button>
            <button id="otpResendBtn" disabled>إعادة الإرسال</button>
        </div>
        <p id="otpError" class="otp-error"></p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const registerBtn = document.getElementById('registerBtn');
    const registerForm = document.getElementById('registerForm');
    const confirmBar = document.getElementById('confirmBar');
    const confirmMessage = document.getElementById('confirmMessage');
    const confirmYesBtn = document.getElementById('confirmYesBtn');
    const confirmNoBtn = document.getElementById('confirmNoBtn');

    const otpOverlay = document.getElementById('otpOverlay');
    const otpBoxes = document.querySelectorAll('.otp-box');
    const otpSubmitBtn = document.getElementById('otpSubmitBtn');
    const otpResendBtn = document.getElementById('otpResendBtn');
    const otpError = document.getElementById('otpError');
    const otpTimer = document.getElementById('otpTimer');
    const otpCloseBtn = document.getElementById('otpCloseBtn');

    let timerInterval, OTP_DURATION = 180, timeLeft = OTP_DURATION;

    window.showNotification = (msg, color='#e53935') => {
        const notification = document.getElementById('notification');
        notification.textContent = msg;
        notification.style.backgroundColor = color;
        notification.classList.add('show');
        setTimeout(() => notification.classList.remove('show'), 3000);
    };

    registerBtn.addEventListener('click', () => {
        const password = registerForm.password.value;
        const confirm = registerForm.password_confirmation.value;
        if(password !== confirm) { showNotification('كلمة المرور وتأكيدها غير متطابقين'); return; }
        confirmMessage.textContent = 'هل أنت متأكد من صحة المعلومات المدخلة؟';
        confirmBar.style.display = 'flex';
    });

    confirmNoBtn.onclick = () => confirmBar.style.display = 'none';

    confirmYesBtn.onclick = () => {
        confirmBar.style.display = 'none';
        const formData = new FormData(registerForm);
        fetch("{{ route('register.sendOtp') }}", {
            method: "POST",
            headers: {'X-CSRF-TOKEN': registerForm._token.value},
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) showOtpOverlay();
            else showNotification(data.message==='email_exists'?'البريد الإلكتروني مستخدم مسبقًا':data.message || 'تعذر الانشاء');
        })
        .catch(() => showNotification('تعذر الانشاء'));
    };

    function showOtpOverlay(){
        otpOverlay.style.display = 'flex';
        otpError.style.display = 'none';
        otpBoxes.forEach(box => box.value='');
        otpBoxes[0].focus();
        startOtpTimer();
    }

    function startOtpTimer(){
        timeLeft = OTP_DURATION; otpResendBtn.disabled = true;
        updateOtpTimer();
        clearInterval(timerInterval);
        timerInterval = setInterval(() => {
            timeLeft--; updateOtpTimer();
            if(timeLeft<=0){ clearInterval(timerInterval); otpError.textContent='انتهت صلاحية رمز التحقق'; otpError.style.display='block'; otpResendBtn.disabled=false; }
        },1000);
    }

    function updateOtpTimer(){
        const m=Math.floor(timeLeft/60).toString().padStart(2,'0');
        const s=(timeLeft%60).toString().padStart(2,'0');
        otpTimer.textContent=`${m}:${s}`;
    }

    otpResendBtn.onclick = () => {
        fetch("{{ route('register.sendOtp') }}", {
            method: "POST",
            headers: {'X-CSRF-TOKEN': registerForm._token.value},
            body: new FormData(registerForm)
        })
        .then(res=>res.json())
        .then(data=>{
            if(data.success){ showNotification('تم إرسال الرمز مجددًا','#386641'); startOtpTimer(); }
            else showNotification(data.message || 'تعذر إعادة الإرسال');
        });
    };

    otpSubmitBtn.onclick = () => {
        const code = Array.from(otpBoxes).map(b=>b.value).join('');
        if(code.length<6){ otpError.textContent='الرجاء إدخال جميع خانات الرمز!'; otpError.style.display='block'; return; }
        fetch("{{ route('register.verifyOtp') }}", {
            method:"POST",
            headers:{'Content-Type':'application/json','X-CSRF-TOKEN':registerForm._token.value},
            body: JSON.stringify({otp: code})
        })
        .then(res=>res.json())
        .then(data=>{
            if(data.success) window.location.href="{{ route('dashbord') }}";
            else { otpError.textContent = data.error || 'الكود غير صحيح!'; otpError.style.display='block'; }
        });
    };

    otpBoxes.forEach((box,idx)=>{
        box.addEventListener('input',()=>{ if(box.value.length===1 && idx<otpBoxes.length-1) otpBoxes[idx+1].focus(); });
        box.addEventListener('keydown',e=>{ if(e.key==='Backspace' && box.value==='' && idx>0) otpBoxes[idx-1].focus(); });
    });

    otpCloseBtn.onclick = () => { otpOverlay.style.display='none'; otpError.style.display='none'; otpBoxes.forEach(b=>b.value=''); clearInterval(timerInterval); };
});
</script>

</body>
</html>
