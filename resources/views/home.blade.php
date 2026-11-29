@extends('layout.master')

@section('title', 'چی بهتره؟ — مقایسه هوشمند، بررسی تخصصی و فروشگاه آنلاین کالا')

@section('content')
    <main class="home-main">
        @if (session('success'))
            <div class="container flash-wrap">
                <div class="alert alert-success glass" role="status" data-auto-dismiss="5000">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="container flash-wrap">
                <div class="alert alert-danger glass" role="alert">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        {{-- سکشن هیرو با بکگراند انیمیشنی تعاملی در پس‌زمینه متن --}}
        <section class="hero-stage" data-hero-stage>
            {{-- لایه‌های انیمیشنی پس‌زمینه پشت متن هیرو --}}
            <div class="hero-stage__bg" aria-hidden="true">
                <div class="hero-stage__aurora">
                    <span class="hero-orb hero-orb--one"></span>
                    <span class="hero-orb hero-orb--two"></span>
                    <span class="hero-orb hero-orb--three"></span>
                </div>
                <div class="hero-stage__spotlight"></div>
                <div class="hero-stage__grid"></div>
                <div class="hero-stage__beam"></div>
                <canvas class="hero-stage__canvas" data-hero-canvas></canvas>

                {{-- ویجت‌های شیشه‌ای شناور در حاشیه دسکتاپ --}}
                <div class="hero-ambient hero-ambient--right glass-soft">
                    <span class="hero-ambient__dot"></span>
                    <div>
                        <strong>موتور تحلیل AI</strong>
                        <small>قضاوت سریع و کارشناسی بین کالاها</small>
                    </div>
                </div>
                <div class="hero-ambient hero-ambient--left glass-soft">
                    <span class="hero-ambient__badge"><x-icon name="check" /></span>
                    <div>
                        <strong>انتخاب هوشمندانه</strong>
                        <small>مقایسه همزمان تا ۴ محصول</small>
                    </div>
                </div>
            </div>

            <div class="container hero-stage__inner">
                <div class="hero-pill glass-soft">
                    <span class="hero-pill__pulse" aria-hidden="true"></span>
                    <x-icon name="sparkles" />
                    <span>پلتفرم هوشمند مقایسه، راهنمای خرید و فروشگاه تخصصی</span>
                </div>

                <h1 class="hero-stage__headline">
                    قبل از خرید مطمئن شو <span class="hero-gradient-text">چی بهتره!</span>
                </h1>

                <p class="hero-stage__subtitle">
                    مشخصات فنی، رنگ‌ها و قیمت واقعی کالاها را کنار هم بگذارید، با هوش مصنوعی بهترین گزینه را کشف کنید،
                    بررسی‌های تخصصی را بخوانید و مطمئن سفارش دهید.
                </p>

                {{-- جست‌وجوی سریع دوحالته (محصولات / مجله و بررسی) --}}
                <form class="hero-search glass-strong" method="GET" action="{{ route('products.index') }}" data-hero-search-form>
                    <div class="hero-search__tabs" role="tablist" aria-label="حوزه جست‌وجو">
                        <button type="button" class="hero-search__tab is-active" role="tab" aria-selected="true"
                            data-search-target="{{ route('products.index') }}"
                            data-search-placeholder="جست‌وجوی گوشی، لپ‌تاپ، لوازم جانبی و..."
                            data-search-mode="shop">
                            <x-icon name="shop" />
                            <span>فروشگاه محصولات</span>
                        </button>
                        <button type="button" class="hero-search__tab" role="tab" aria-selected="false"
                            data-search-target="{{ route('posts.index') }}"
                            data-search-placeholder="جست‌وجوی نقد و بررسی، مقایسه و راهنمای خرید..."
                            data-search-mode="blog">
                            <x-icon name="book" />
                            <span>مجله و راهنمای خرید</span>
                        </button>
                    </div>

                    <div class="hero-search__bar">
                        <span class="hero-search__icon" aria-hidden="true"><x-icon name="search" /></span>
                        <input
                            class="hero-search__input"
                            type="search"
                            name="search"
                            placeholder="جست‌وجوی گوشی، لپ‌تاپ، لوازم جانبی و..."
                            aria-label="عبارت جست‌وجو"
                            data-hero-search-input
                        >
                        <button type="submit" class="btn-glow hero-search__btn" data-hero-search-btn>
                            <span>جست‌وجو</span>
                        </button>
                    </div>
                </form>

                {{-- دکمه‌های اقدام اصلی --}}
                <div class="hero-stage__actions">
                    <a class="btn-glow" href="{{ route('products.index') }}">
                        <x-icon name="shop" />
                        <span>مشاهده ویترین محصولات</span>
                    </a>
                    <a class="btn-ai-glass" href="{{ auth('api')->check() ? route('compareList.show') : route('login') }}">
                        <x-icon name="sparkles" />
                        <span>مقایسه هوشمند با AI</span>
                    </a>
                    <a class="btn-soft" href="{{ route('posts.index') }}">
                        <x-icon name="book" />
                        <span>خواندن بررسی‌ها و مقالات</span>
                    </a>
                </div>

                {{-- دسته‌بندی‌های محبوب دارای محصول --}}
                @if (isset($featuredCategories) && $featuredCategories->isNotEmpty())
                    <div class="hero-cats" aria-label="دسترسی سریع دسته‌بندی‌ها">
                        <span class="hero-cats__label">دسته‌بندی‌های محبوب:</span>
                        @foreach ($featuredCategories as $category)
                            <a class="chip hero-cat-chip" href="{{ route('products.index', ['category_id' => $category->id]) }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                        <a class="chip hero-cat-chip hero-cat-chip--all" href="{{ route('categories.products.index') }}">
                            <span>همه دسته‌ها</span>
                            <x-icon name="arrow" />
                        </a>
                    </div>
                @endif

                {{-- نوار مزایای کلیدی --}}
                <div class="hero-metrics">
                    <div class="hero-metric glass-soft">
                        <span class="hero-metric__ico hero-metric__ico--brand"><x-icon name="compare" /></span>
                        <div>
                            <strong>مقایسه همزمان تا ۴ محصول</strong>
                            <small>جدول دقیق ویژگی‌ها، تنوع‌ها و قیمت</small>
                        </div>
                    </div>
                    <div class="hero-metric glass-soft">
                        <span class="hero-metric__ico hero-metric__ico--ai"><x-icon name="sparkles" /></span>
                        <div>
                            <strong>قضاوت هوشمند هوش مصنوعی</strong>
                            <small>تحلیل نقاط قوت، ضعف و انتخاب برتر</small>
                        </div>
                    </div>
                    <div class="hero-metric glass-soft">
                        <span class="hero-metric__ico hero-metric__ico--shop"><x-icon name="shield" /></span>
                        <div>
                            <strong>تضمین اصالت و پیگیری آنلاین</strong>
                            <small>موجودی واقعی، تخفیف شفاف و ارسال مطمئن</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- سکشن محصولات منتخب فروشگاه --}}
        @if (isset($latestProducts) && $latestProducts->isNotEmpty())
            <section id="latest-products" class="section section--products">
                <div class="container">
                    <div class="section-head">
                        <div>
                            <div class="kicker kicker--shop"><x-icon name="shop" /> ویترین فروشگاه</div>
                            <h2 class="section-title">جدیدترین محصولات موجود</h2>
                        </div>
                        <a class="btn-soft" href="{{ route('products.index') }}">
                            <span>مشاهده همه محصولات</span>
                            <x-icon name="arrow" />
                        </a>
                    </div>

                    <div class="pgrid">
                        @foreach ($latestProducts as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- سکشن معرفی موتور مقایسه هوشمند AI --}}
        <section id="ai-compare-spotlight" class="section section--spotlight">
            <div class="container">
                <div class="ai-spotlight glass-strong">
                    <div class="ai-spotlight__content">
                        <span class="sx-kicker"><x-icon name="sparkles" /> ویژگی اختصاصی چی بهتره؟</span>
                        <h2 class="ai-spotlight__title">بین چند مدل شک دارید؟ هوش مصنوعی برایتان قضاوت می‌کند!</h2>
                        <p class="ai-spotlight__desc">
                            به‌جای سردرگمی در جدول‌های شلوغ مشخصات فنی، محصولات موردنظرتان را کنار هم بگذارید تا موتور تحلیل هوشمند ما
                            مزایا، معایب و بهترین گزینه متناسب با بودجه و کاربرد شما را مشخص کند.
                        </p>

                        <ol class="ai-steps">
                            <li>
                                <span class="ai-steps__num">۱</span>
                                <div>
                                    <strong>انتخاب گزینه‌ها</strong>
                                    <small>روی دکمه «افزودن به مقایسه» در کارت هر محصول بزنید.</small>
                                </div>
                            </li>
                            <li>
                                <span class="ai-steps__num">۲</span>
                                <div>
                                    <strong>بررسی جدول تطبیقی</strong>
                                    <small>مشخصات، تنوع رنگ‌ها، قیمت و موجودی را یکجا ببینید.</small>
                                </div>
                            </li>
                            <li>
                                <span class="ai-steps__num">۳</span>
                                <div>
                                    <strong>دریافت تحلیل سریع یا عمیق</strong>
                                    <small>یک کلیک تا حکم نهایی هوشمند بر اساس تست‌های بازار.</small>
                                </div>
                            </li>
                        </ol>

                        <div class="ai-spotlight__actions">
                            <a class="btn-glow" href="{{ auth('api')->check() ? route('compareList.show') : route('login') }}">
                                <x-icon name="compare" />
                                <span>{{ auth('api')->check() ? 'رفتن به میز مقایسه هوشمند' : 'ورود و شروع مقایسه هوشمند' }}</span>
                            </a>
                            <a class="btn-soft" href="{{ route('products.index') }}">انتخاب محصولات برای مقایسه</a>
                        </div>
                    </div>

                    {{-- پیش‌نمایش گرافیکی زنده سیستم مقایسه --}}
                    <div class="ai-demo glass" aria-hidden="true">
                        <div class="ai-demo__header">
                            <span class="badge badge--blog"><x-icon name="sparkles" /> تحلیل هوشمند چی بهتره؟</span>
                            <span class="badge badge--ok">آماده مقایسه</span>
                        </div>

                        <div class="ai-demo__compare">
                            <div class="ai-demo__item">
                                <span class="ai-demo__tag">گزینه A — پرچمدار</span>
                                <strong>عملکرد پردازشی و دوربین</strong>
                                <div class="ai-demo__bar"><span class="ai-demo__fill ai-demo__fill--a"></span></div>
                            </div>
                            <div class="ai-demo__item">
                                <span class="ai-demo__tag">گزینه B — خوش‌قیمت</span>
                                <strong>ارزش خرید در برابر قیمت</strong>
                                <div class="ai-demo__bar"><span class="ai-demo__fill ai-demo__fill--b"></span></div>
                            </div>
                        </div>

                        <div class="ai-demo__verdict">
                            <div class="ai-demo__verdict-head">
                                <x-icon name="bolt" />
                                <strong>جمع‌بندی هوشمند:</strong>
                            </div>
                            <p>اگر کیفیت دوربین و عکاسی اولویت شماست گزینه A بهترین انتخاب است؛ اما برای صرفه‌جویی و کاربری روزمره، گزینه B بیشترین ارزش خرید را دارد.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- سکشن مجله تخصصی و راهنمای خرید --}}
        <section id="latest-magazine" class="section section--news">
            <div class="container">
                <div class="section-head">
                    <div>
                        <div class="kicker kicker--blog"><x-icon name="book" /> مجله و راهنمای خرید</div>
                        <h2 class="section-title">تازه‌ترین بررسی‌ها و مقالات تخصصی</h2>
                    </div>
                    <a class="btn-soft" href="{{ route('posts.index') }}">
                        <span>مشاهده همه مقالات</span>
                        <x-icon name="arrow" />
                    </a>
                </div>

                <div class="pgrid pgrid--posts">
                    @forelse ($latestPosts as $post)
                        <x-post-card :post="$post" />
                    @empty
                        <div class="empty-state">
                            <p>در حال حاضر مقاله‌ای برای نمایش وجود ندارد.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- کارت‌های دوگانه مسیرهای پلتفرم --}}
        <section class="section section--gateways">
            <div class="container">
                <div class="sx-gates">
                    <article class="sx-gate sx-gate--shop glass lift">
                        <span class="sx-kicker sx-kicker--shop"><x-icon name="shop" /> فروشگاه تخصصی</span>
                        <h2>کالاهای متنوع با تنوع رنگ و قیمت شفاف</h2>
                        <p>
                            جدیدترین گوشی‌های موبایل، لپ‌تاپ‌ها و تجهیزات دیجیتال را با نمایش دقیق ویژگی‌ها، درصد تخفیف واقعی و موجودی لحظه‌ای بررسی و سفارش دهید.
                        </p>
                        <div class="sx-gate__actions">
                            <a class="btn-glow" href="{{ route('products.index') }}">ورود به فروشگاه</a>
                            <a class="btn-soft" href="{{ route('categories.products.index') }}">دسته‌بندی محصولات</a>
                        </div>
                    </article>

                    <article class="sx-gate sx-gate--blog glass lift">
                        <span class="sx-kicker sx-kicker--blog"><x-icon name="book" /> مجله تخصصی چی بهتره؟</span>
                        <h2>نقد، بررسی و راهنمای خرید هوشمندانه</h2>
                        <p>
                            مقالات کاربردی، مقایسه‌های عمیق و راهنمای خرید بر اساس بودجه و نیاز واقعی کاربران برای اینکه همیشه بهترین تصمیم را بگیرید.
                        </p>
                        <div class="sx-gate__actions">
                            <a class="btn-glow btn-glow--blog" href="{{ route('posts.index') }}">مطالعه مقالات</a>
                            <a class="btn-soft" href="{{ route('categories.posts.index') }}">دسته‌بندی مقالات</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        {{-- نوار اعتماد و ارزش‌های سیستم --}}
        <section class="section section--trust">
            <div class="container">
                <div class="sx-trust">
                    <div class="sx-trust__item glass">
                        <span class="sx-trust__ico"><x-icon name="sparkles" /></span>
                        <h3>دستیار مقایسه هوش مصنوعی</h3>
                        <p>تحلیل نقاط قوت و ضعف کالاها کنار هم برای تشخیص دقیق‌ترین انتخاب.</p>
                    </div>
                    <div class="sx-trust__item glass">
                        <span class="sx-trust__ico sx-trust__ico--shop"><x-icon name="tag" /></span>
                        <h3>شفافیت قیمت و تخفیف</h3>
                        <p>نمایش قیمت نهایی، تخفیف واقعی و موجودی هر رنگ و مدل بدون ابهام.</p>
                    </div>
                    <div class="sx-trust__item glass">
                        <span class="sx-trust__ico sx-trust__ico--blog"><x-icon name="book" /></span>
                        <h3>بررسی و راهنمای تخصصی</h3>
                        <p>محتوای تحلیلی مرتبط با محصولات بازار برای انتخاب آگاهانه.</p>
                    </div>
                    <div class="sx-trust__item glass">
                        <span class="sx-trust__ico"><x-icon name="box" /></span>
                        <h3>سفارش سریع و رهگیری آنلاین</h3>
                        <p>ثبت آسان سفارش، دریافت کد رهگیری اختصاصی و مشاهده وضعیت ارسال.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
