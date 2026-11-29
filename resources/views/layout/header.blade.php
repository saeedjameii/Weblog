<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'چی بهتره؟ — مقایسه هوشمند، بررسی تخصصی و فروشگاه آنلاین')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script>
        document.documentElement.classList.add('js');
    </script>

    @vite(['resources/css/style.css', 'resources/css/theme.css', 'resources/js/app.js', 'resources/js/site-ui.js'])
</head>

<body class="site-theme" data-compare-page-url="{{ auth('api')->check() ? route('compareList.show') : route('login') }}">
    <header class="navbar site-header-glass">
        <nav class="container nav-inner" aria-label="ناوبری اصلی">
            <a class="logo" href="{{ route('home') }}">
                <span class="logo-icon"><img src="{{ asset('images/logo.svg') }}" alt="چی بهتره؟" height="40"></span>
                <span class="logo-text">چی بهتره؟</span>
            </a>

            <div class="sx-nav-links">
                <a class="sx-nav-link {{ request()->routeIs('products.*') ? 'is-active' : '' }}"
                    href="{{ route('products.index') }}">فروشگاه</a>
                <a class="sx-nav-link {{ request()->routeIs('compareList.*') ? 'is-active' : '' }}"
                    href="{{ auth('api')->check() ? route('compareList.show') : route('login') }}">
                    <span>مقایسه هوشمند</span>
                    <span class="nav-count-badge {{ ($navCompareCount ?? 0) > 0 ? '' : 'is-empty' }}" data-compare-count>{{ $navCompareCount ?? 0 }}</span>
                </a>
                <a class="sx-nav-link {{ request()->routeIs('posts.*') ? 'is-active' : '' }}"
                    href="{{ route('posts.index') }}">مجله و بررسی</a>
                <a class="sx-nav-link {{ request()->routeIs('cart.*') ? 'is-active' : '' }}"
                    href="{{ route('cart.index') }}">
                    <span>سبد خرید</span>
                    <span class="nav-count-badge nav-count-badge--shop {{ ($navCartCount ?? 0) > 0 ? '' : 'is-empty' }}" data-cart-count>{{ $navCartCount ?? 0 }}</span>
                </a>
                <a class="sx-nav-link {{ request()->routeIs('orders.*') ? 'is-active' : '' }}"
                    href="{{ route('orders.track') }}">پیگیری سفارش</a>
            </div>

            {{-- Clean Minimal Nav Actions with Universal Hamburger Menu --}}
            <div class="nav-actions">
                @hasSection('header-actions')
                    @yield('header-actions')
                @else
                    @if (auth('api')->check())
                        <span class="nav-user-greeting"><x-icon name="user" />
                            {{ auth('api')->user()->first_name }}</span>
                        <a class="btn btn-secondary btn-sm nav-desktop-only" href="{{ route('orders.myOrders') }}">سفارش‌های من</a>
                        @can('access-panel')
                            <a class="btn btn-secondary btn-sm nav-desktop-only" href="{{ route('panel') }}">پنل کاربری</a>
                        @endcan
                    @else
                        <a class="btn btn-secondary btn-sm nav-desktop-only" href="{{ route('login') }}">ورود</a>
                        <a class="btn btn-primary btn-sm nav-desktop-only" href="{{ route('signUp') }}">عضویت</a>
                    @endif
                @endif

                {{-- Universal Hamburger Menu Toggle (Desktop & Mobile) --}}
                <button type="button" class="menu-toggle-btn" aria-label="باز کردن منو" aria-expanded="false"
                    data-mobile-menu-toggle>
                    <span class="hamburger-box">
                        <span class="hamburger-bar"></span>
                        <span class="hamburger-bar"></span>
                        <span class="hamburger-bar"></span>
                    </span>
                    <span class="menu-toggle-label">منو</span>
                </button>
            </div>
        </nav>
    </header>

    {{-- Navigation Drawer & Backdrop (Universal Desktop & Mobile) - باید بیرون از <header> بماند --}}
    <div class="mobile-nav-backdrop" data-mobile-menu-backdrop></div>
    <aside class="mobile-nav-drawer" data-mobile-menu-drawer aria-hidden="true">
        <div class="mobile-nav-header">
            <a class="logo" href="{{ route('home') }}">
                <span class="logo-icon"><img src="{{ asset('images/logo.svg') }}" alt="چی بهتره؟" height="34"></span>
                <span class="logo-text">چی بهتره؟</span>
            </a>
            <button type="button" class="mobile-nav-close" aria-label="بستن منو" data-mobile-menu-close><x-icon
                    name="close" /></button>
        </div>

        <div class="mobile-nav-body">
            {{-- وضعیت کاربر --}}
            <div class="mobile-user-card">
                @if (auth('api')->check())
                    <div class="mobile-user-info">
                        <span class="mobile-user-avatar"><x-icon name="user" /></span>
                        <div>
                            <strong class="mobile-user-name">{{ auth('api')->user()->first_name }}
                                {{ auth('api')->user()->last_name }}</strong>
                            <span
                                class="mobile-user-sub">{{ auth('api')->user()->phone_number ?? auth('api')->user()->email }}</span>
                        </div>
                    </div>
                    <div class="mobile-user-actions">
                        <a class="btn btn-secondary btn-block" href="{{ route('orders.myOrders') }}">سفارش‌های من</a>
                        @can('access-panel')
                            <a class="btn btn-primary btn-block" href="{{ route('panel') }}">ورود به پنل مدیریت</a>
                        @endcan
                        <form action="{{ route('logout') }}" method="POST" class="w-full">
                            @csrf
                            <button class="btn btn-secondary btn-block" type="submit">خروج از حساب</button>
                        </form>
                    </div>
                @else
                    <p class="mobile-guest-text">به «چی بهتره؟» خوش آمدید! قبل از خرید هوشمندانه مقایسه کنید.</p>
                    <div class="mobile-guest-actions">
                        <a class="btn btn-primary btn-block" href="{{ route('login') }}">ورود به حساب کاربری</a>
                        <a class="btn btn-secondary btn-block" href="{{ route('signUp') }}">ثبت‌نام حساب جدید</a>
                    </div>
                @endif
            </div>

            {{-- بخش ۱: فروشگاه و مقایسه هوشمند --}}
            <div class="mobile-nav-section">
                <div class="mobile-nav-section-title">
                    <span>فروشگاه و مقایسه هوشمند</span>
                </div>
                <div class="mobile-nav-links-list">
                    <a href="{{ route('home') }}"
                        class="mobile-nav-item {{ request()->routeIs('home') ? 'is-active' : '' }}">
                        <span class="item-icon"><x-icon name="home" /></span>
                        <span>صفحه اصلی</span>
                    </a>
                    <a href="{{ route('products.index') }}"
                        class="mobile-nav-item {{ request()->routeIs('products.*') ? 'is-active' : '' }}">
                        <span class="item-icon"><x-icon name="shop" /></span>
                        <span>ویترین محصولات فروشگاه</span>
                    </a>
                    <a href="{{ auth('api')->check() ? route('compareList.show') : route('login') }}"
                        class="mobile-nav-item {{ request()->routeIs('compareList.*') ? 'is-active' : '' }}">
                        <span class="item-icon"><x-icon name="compare" /></span>
                        <span>مقایسه هوشمند محصولات</span>
                        <span class="nav-count-badge {{ ($navCompareCount ?? 0) > 0 ? '' : 'is-empty' }}" data-compare-count>{{ $navCompareCount ?? 0 }}</span>
                    </a>
                    <a href="{{ route('cart.index') }}"
                        class="mobile-nav-item {{ request()->routeIs('cart.*') ? 'is-active' : '' }}">
                        <span class="item-icon"><x-icon name="cart" /></span>
                        <span>سبد خرید</span>
                        <span class="nav-count-badge nav-count-badge--shop {{ ($navCartCount ?? 0) > 0 ? '' : 'is-empty' }}" data-cart-count>{{ $navCartCount ?? 0 }}</span>
                    </a>
                    <a href="{{ route('orders.track') }}"
                        class="mobile-nav-item {{ request()->routeIs('orders.*') ? 'is-active' : '' }}">
                        <span class="item-icon"><x-icon name="box" /></span>
                        <span>پیگیری آنلاین سفارش</span>
                    </a>
                    <a href="{{ route('categories.products.index') }}"
                        class="mobile-nav-item {{ request()->routeIs('categories.products.*') ? 'is-active' : '' }}">
                        <span class="item-icon"><x-icon name="folder" /></span>
                        <span>دسته‌بندی‌های محصولات</span>
                    </a>
                </div>
            </div>

            {{-- بخش ۲: مجله تخصصی و راهنمای خرید --}}
            <div class="mobile-nav-section">
                <div class="mobile-nav-section-title">
                    <span>مجله و راهنمای خرید</span>
                </div>
                <div class="mobile-nav-links-list">
                    <a href="{{ route('posts.index') }}"
                        class="mobile-nav-item {{ request()->routeIs('posts.*') ? 'is-active' : '' }}">
                        <span class="item-icon"><x-icon name="book" /></span>
                        <span>نقد، بررسی و راهنمای خرید</span>
                    </a>
                    <a href="{{ route('categories.posts.index') }}"
                        class="mobile-nav-item {{ request()->routeIs('categories.posts.*') ? 'is-active' : '' }}">
                        <span class="item-icon"><x-icon name="folder" /></span>
                        <span>دسته‌بندی مقالات</span>
                    </a>
                </div>
            </div>

            {{-- بخش ۳: میانبرهای پنل برای کاربران مجاز --}}
            @can('access-panel')
                <div class="mobile-nav-section">
                    <div class="mobile-nav-section-title">
                        <span>میانبرهای پنل مدیریت</span>
                    </div>
                    <div class="mobile-nav-links-list">
                        <a href="{{ route('panel') }}" class="mobile-nav-item">
                            <span class="item-icon"><x-icon name="chart" /></span>
                            <span>داشبورد پنل مدیریت</span>
                        </a>
                        <a href="{{ route('panel.posts.mine') }}" class="mobile-nav-item">
                            <span class="item-icon"><x-icon name="pen" /></span>
                            <span>اخبار و نوشته‌های من</span>
                        </a>
                        <a href="{{ route('panel.products.index') }}" class="mobile-nav-item">
                            <span class="item-icon"><x-icon name="box" /></span>
                            <span>مدیریت کالاهای فروشگاه</span>
                        </a>
                    </div>
                </div>
            @endcan
        </div>

        <div class="mobile-nav-footer">
            <span class="mobile-nav-hint">برای بستن منو کلید <kbd>Esc</kbd> را بزنید</span>
        </div>
    </aside>
