    <footer class="footer site-footer-glass">
        <div class="container">
            <div class="footer-cols">
                <div class="footer-brand">
                    <a class="logo footer-logo" href="{{ route('home') }}">
                        <span class="logo-icon"><img src="{{ asset('images/logo.svg') }}" alt="چی بهتره؟" height="36"></span>
                        <span class="logo-text">چی بهتره؟</span>
                    </a>
                    <p class="footer-brand__desc">پلتفرم مقایسه هوشمند کالا با هوش مصنوعی، بررسی تخصصی و خرید مطمئن با بهترین قیمت و تضمین اصالت.</p>
                </div>
                <nav aria-label="فروشگاه و خدمات">
                    <h2>فروشگاه و خدمات</h2>
                    <ul>
                        <li><a href="{{ route('products.index') }}">همهٔ محصولات</a></li>
                        <li><a href="{{ route('categories.products.index') }}">دسته‌بندی محصولات</a></li>
                        <li><a href="{{ auth('api')->check() ? route('compareList.show') : route('login') }}">مقایسه هوشمند</a></li>
                        <li><a href="{{ route('cart.index') }}">سبد خرید</a></li>
                        <li><a href="{{ route('orders.track') }}">پیگیری سفارش</a></li>
                    </ul>
                </nav>
                <nav aria-label="مجله و راهنمای خرید">
                    <h2>مجله و راهنمای خرید</h2>
                    <ul>
                        <li><a href="{{ route('posts.index') }}">مقالات و نقد و بررسی‌ها</a></li>
                        <li><a href="{{ route('categories.posts.index') }}">دسته‌بندی مقالات</a></li>
                    </ul>
                </nav>
            </div>
            <div class="footer-note">
                <span>چی بهتره؟ — انتخاب آگاهانه، مقایسه هوشمند و خرید مطمئن</span>
            </div>
        </div>
    </footer>
    @unless(request()->routeIs('panel', 'panel.*'))
        <div class="toast-region" aria-live="polite" data-toast-region></div>
        <button type="button" class="back-to-top glass-strong" data-back-to-top aria-label="بازگشت به بالای صفحه" hidden>
            <x-icon name="arrow-up" />
        </button>
    @endunless
    @stack('scripts')
    </body>

    </html>
