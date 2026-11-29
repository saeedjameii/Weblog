@extends('layout.master')

@section('title', 'مجله و راهنمای خرید — چی بهتره؟')

@section('content')
    <main>
      <div class="container">
        <ol class="breadcrumb" aria-label="مسیر صفحه">
          <li><a href="{{ route('home') }}">صفحه اصلی</a></li>
          <li aria-current="page">مجله و بررسی</li>
        </ol>

        <section class="sx-pagehead sx-pagehead--blog glass">
          <span class="sx-kicker sx-kicker--blog"><x-icon name="book" /> مجله و راهنمای خرید</span>
          <h1 class="sx-title">نقد، بررسی و مقالات تخصصی</h1>
          <p class="sx-lead">
            در این بخش می‌توانید نقد و بررسی‌های تخصصی، مقایسه‌ها و راهنمای خرید محصولات را جست‌وجو و مطالعه کنید.
          </p>
          <form class="search-form" method="GET" action="{{ route('posts.index') }}">
            <input
              class="search input"
              type="search"
              name="search"
              value="{{ request('search') }}"
              aria-label="جست‌وجو در مقالات"
              placeholder="جست‌وجو در عنوان یا متن مقالات..."/>
            <select class="select input" name="category_id" aria-label="دسته‌بندی" data-auto-submit>
              <option value="">همه دسته‌بندی‌ها</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->full_name }}</option>
                @endforeach
            </select>
            <button class="btn-glow btn-glow--blog search-submit" type="submit"><x-icon name="search" /> جست‌وجو</button>
          </form>
        </section>

        <div class="pgrid pgrid--posts sx-space-top">
        @forelse ($posts as $post)
          <x-post-card :post="$post" />
        @empty
            <div class="sx-empty glass users-empty full-width">
                <x-icon name="empty" />
                <h2>مقاله‌ای پیدا نشد</h2>
                <p>هیچ مقاله‌ای متناسب با جست‌وجوی شما وجود ندارد.</p>
            </div>
        @endforelse
        </div>

        {{ $posts->links('pagination.custom') }}
      </div>
    </main>
@endsection
