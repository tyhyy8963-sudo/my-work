<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<style>
body { font-family: Tahoma, sans-serif; background:#f4f1de; }
.container {
    background:#fff;
    padding:20px;
    border-radius:15px;
    max-width:500px;
    margin:auto;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}
h2 { color:#4D3D2D; }
.otp-code {
    font-size:28px;
    color:#386641;
    letter-spacing:6px;
    font-weight:bold;
    margin:20px 0;
}
p { color:#4D3D2D; font-size:14px; }
.footer { font-size:12px; color:#888; margin-top:15px; }
</style>
</head>
<body>
<div class="container">
<h2>برنامج كشف المتابعة</h2>
<p>رمز التحقق الخاص بك هو:</p>
<div class="otp-code">{{ $otp }}</div>
<p>مدة صلاحية الرمز: 3 دقائق فقط</p>
<p class="footer">إذا لم تطلب هذا الرمز، يمكنك تجاهل الرسالة</p>
</div>
</body>
</html>
