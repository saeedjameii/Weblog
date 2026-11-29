@extends('layout.master')

@section('title', 'دسته‌بندی مقالات — چی بهتره؟')

@section('content')

    <main>
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success flash-wrap" role="status" data-auto-dismiss="6000">{{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger flash-wrap" role="alert">{{ session('error') }}</div>
            @endif

            <ol class="breadcrumb" aria-label="مسیر صفحه">
                <li><a href="{{ route('home') }}">صفحه اصلی</a></li>
                <li><a href="{{ route('posts.index') }}">مجله و بررسی</a></li>
                <li aria-current="page">دسته‌بندی مقالات</li>
            </ol>

            {{-- Page Header --}}
            <section class="sx-pagehead sx-pagehead--blog sx-pagehead--split glass">
                <div>
                    <span class="sx-kicker sx-kicker--blog"><x-icon name="book" /> مجله و راهنمای خرید</span>
                    <h1 class="sx-title">دسته‌بندی مقالات و بررسی‌ها</h1>
                </div>
                @can('permission', 'create-category')
                    <a href="{{ route('panel.categories.posts.create') }}" class="btn-glow btn-glow--blog">
                        + ساخت دسته‌بندی جدید
                    </a>
                @endcan
            </section>

            {{-- Categories Card --}}
            <div class="sx-cat-card glass-strong sx-space-top">

                <div class="sx-head">
                    <div>
                        <h2 class="sx-title sx-subtitle">فهرست موضوعات و دسته‌بندی‌ها</h2>
                        <p class="sx-lead">{{ $categories->count() }} دسته‌بندی</p>
                    </div>
                </div>

                @if ($categories->count())

                    <div class="categories-list">

                        @foreach ($categories as $category)
                            <div class="sx-cat-row">
                                @include('categories.partials.category-tree', [
                                    'category' => $category,
                                ])
                            </div>
                        @endforeach

                    </div>
                @else
                    {{-- Empty State --}}
                    <div class="sx-empty">
                        <x-icon name="folder" />
                        <h3>هیچ دسته‌بندی‌ای وجود ندارد</h3>
                        <p>هنوز هیچ دسته‌بندی‌ای ایجاد نشده است.</p>
                    </div>

                @endif

            </div>

        </div>
    </main>

@endsection
