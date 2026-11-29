@php
    $rawMessage = isset($exception) ? trim((string) $exception->getMessage()) : '';
    $hasPersianMessage = $rawMessage !== '' && preg_match('/[\x{0600}-\x{06FF}]/u', $rawMessage);
    $detail = $hasPersianMessage ? $rawMessage : 'شما اجازه‌ی دسترسی به این صفحه را ندارید.';
@endphp
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>دسترسی غیرمجاز</title>
    @vite(['resources/css/style.css', 'resources/css/theme.css'])
</head>
<body class="site-theme">
    <main class="error-page">
        <section class="glass error-card">
            <p class="error-code">403</p>
            <h1 class="error-title">دسترسی غیرمجاز</h1>
            <p class="error-desc">{{ $detail }}</p>
            <div class="error-actions">
                <a class="btn-glow" href="{{ url('/') }}">بازگشت به صفحه اصلی</a>
                <a class="btn-soft" href="{{ url()->previous() }}">صفحه قبلی</a>
                @guest('api')
                    <a class="btn-soft" href="{{ route('login') }}">ورود به حساب</a>
                @endguest
            </div>
        </section>
    </main>
</body>
</html>