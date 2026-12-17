@extends('layout.panel')

@section('title', 'ویرایش کد تخفیف — چی بهتره؟')

@section('header-actions')
    <a class="browse-link" href="{{ route('panel.discounts.index') }}">← بازگشت به لیست کدهای تخفیف</a>
@endsection

@section('content')
<main class="page-area">
    <div class="main-content">
        <section class="intro">
            <p class="kicker">مدیریت فروشگاه</p>
            <h1 class="display-font">ویرایش کد تخفیف: {{ $discount->code }}</h1>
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
            <form action="{{ route('panel.discounts.update', $discount) }}" method="POST" class="form-card">
                @csrf
                @method('PUT')

                @include('panel.discounts._form', ['discount' => $discount])

                <div class="actions">
                    <a class="button button-secondary" href="{{ route('panel.discounts.index') }}">انصراف</a>
                    <button type="submit" class="button button-primary">بروزرسانی کد تخفیف</button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
