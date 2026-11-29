<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>در حال به‌روزرسانی</title>
    @vite(['resources/css/style.css', 'resources/css/theme.css'])
</head>
<body class="site-theme">
    <main class="error-page">
        <section class="glass error-card">
            <p class="error-code">503</p>
            <h1 class="error-title">در حال به‌روزرسانی</h1>
            <p class="error-desc">سایت در حال به‌روزرسانی است و به زودی برمی‌گردد. از صبوری شما سپاسگزاریم.</p>
            <a class="btn-soft" href="{{ url()->current() }}">بارگذاری دوباره</a>
        </section>
    </main>
</body>
</html>
