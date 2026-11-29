@extends('layout.master')

@section('title', 'ثبت‌نام — چی بهتره؟')

@section('header-actions')
    <a class="btn btn-secondary" href="{{ route('home') }}">خانه</a>
    <a class="btn btn-primary" href="{{ route('login') }}">ورود</a>
@endsection

@section('content')
    <main class="auth-page">
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <div class="auth-card">
            <a class="logo auth-logo" href="{{ route('home') }}"><span class="logo-icon"><img src="{{ asset('images/logo.svg') }}" alt="چی بهتره؟" height="40"></span>چی بهتره؟</a>
            <h1>حساب کاربری خود را ایجاد کنید</h1>
            <p class="auth-subtitle">
                عضو «چی بهتره؟» شوید تا از مقایسه هوشمند با AI، راهنمای خرید تخصصی و خرید آنلاین بهره‌مند شوید.
            </p>
            <form action="{{ route('signUp.post') }}" method="post">
                @csrf
                <div class="form-group">
                    <label for="first_name">نام</label><input class="input" id="first_name" name="first_name"
                        type="text" value="{{ old('first_name') }}" placeholder="سعید" required />
                    <div>
                        @error('first_name')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="last_name">نام خانوادگی</label><input class="input" id="last_name" name="last_name"
                        type="text" value="{{ old('last_name') }}" placeholder="جامعی" required />
                    <div>
                        @error('last_name')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">ایمیل</label><input class="input" id="email" name="email" type="email"
                        value="{{ old('email') }}" placeholder="you@example.com" required />
                    <div>
                        @error('email')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="password">رمز</label><input class="input" id="password" name="password" type="password"
                        placeholder="رمز عبور" required />
                    <div>
                        @error('password')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">تأیید رمز</label><input class="input" id="password_confirmation"
                        name="password_confirmation" type="password" placeholder="تکرار رمز عبور" required />
                    <div>
                        @error('password_confirmation')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <button class="btn btn-primary full" type="submit">
                    ایجاد حساب کاربری
                </button>
            </form>
            <p class="auth-switch">
                قبلاً حساب کاربری ایجاد کرده‌اید؟ <a href="{{ route('login') }}">ورود کنید</a>
            </p>
        </div>
    </main>
@endsection
