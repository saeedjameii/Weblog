<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>صفحه پیدا نشد</title>
    @vite(['resources/css/style.css', 'resources/css/theme.css'])
</head>
<body class="site-theme">
    <main class="error-page">
        <section class="glass error-card">
            <p class="error-code">404</p>
            <h1 class="error-title">صفحه پیدا نشد</h1>
            <p class="error-desc">آدرسی که وارد کرده‌اید وجود ندارد یا جابه‌جا شده است.</p>
            <a class="btn-glow" href="{{ url('/') }}">بازگشت به صفحه اصلی</a>
        </section>
    </main>
</body>
</html>
