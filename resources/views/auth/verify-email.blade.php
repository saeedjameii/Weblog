@extends('layout.master')

@section('title', 'تایید ایمیل — چی بهتره؟')

@section('content')
<main class="auth-page">
    <div class="auth-card">
        <a class="logo auth-logo" href="{{ route('home') }}">
            <span class="logo-icon"><img src="{{ asset('images/logo.svg') }}" alt="چی بهتره؟" height="40"></span>چی بهتره؟
        </a>
        <h1>تایید نشانی ایمیل</h1>
        <p class="auth-subtitle">
            از ثبت‌نام شما در «چی بهتره؟» سپاسگزاریم! لطفاً ایمیل خود را بررسی کرده و روی پیوند تایید ارسال‌شده کلیک کنید تا قابلیت‌هایی مانند مقایسه هوشمند برای شما فعال شود.
        </p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('verification.send') }}" method="POST">
            @csrf
            <button class="btn btn-primary full" type="submit">ارسال مجدد ایمیل تایید</button>
        </form>

        <form action="{{ route('logout') }}" method="POST" class="auth-logout-form">
            @csrf
            <button class="btn btn-secondary full" type="submit">خروج از حساب</button>
        </form>
    </div>
</main>
@endsection