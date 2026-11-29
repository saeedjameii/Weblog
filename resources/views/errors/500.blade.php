<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>خطای سرور</title>
    @vite(['resources/css/style.css', 'resources/css/theme.css'])
</head>
<body class="site-theme">
    <main class="error-page">
        <section class="glass error-card">
            <p class="error-code">500</p>
            <h1 class="error-title">خطای سرور</h1>
            <p class="error-desc">مشکلی در سمت سرور پیش آمد. لطفاً چند لحظه بعد دوباره تلاش کنید.</p>
            <a class="btn-glow" href="{{ url('/') }}">بازگشت به صفحه اصلی</a>
        </section>
    </main>
</body>
</html>
