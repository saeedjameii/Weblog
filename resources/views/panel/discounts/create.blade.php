@extends('layout.panel')

@section('title', 'ایجاد کد تخفیف جدید — چی بهتره؟')

@section('header-actions')
    <a class="browse-link" href="{{ route('panel.discounts.index') }}">← بازگشت به لیست کدهای تخفیف</a>
@endsection

@section('content')
<main class="page-area">
    <div class="main-content">
        <section class="intro">
            <p class="kicker">مدیریت فروشگاه</p>
            <h1 class="display-font">ایجاد کد تخفیف جدید</h1>
        </section>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="workspace">
            <form action="{{ route('panel.discounts.store') }}" method="POST" class="form-card">
                @csrf

                @include('panel.discounts._form')

                <div class="actions">
                    <a class="button button-secondary" href="{{ route('panel.discounts.index') }}">انصراف</a>
                    <button type="submit" class="button button-primary">ثبت کد تخفیف</button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
