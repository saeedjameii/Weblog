@extends('layout.master')

@section('title', 'مقایسه محصولات')

@section('content')
@php
    $products = $compareList->pluck('product')->filter();
    $attributeNames = $products
        ->flatMap(fn ($product) => $product->prices->flatMap(fn ($price) => $price->attributeValues))
        ->map(fn ($value) => $value->attribute?->name)
        ->filter()
        ->unique()
        ->values();

    $specifications = collect([
        ['key' => 'unit', 'label' => 'واحد', 'value' => fn ($product) => $product->unit],
        ['key' => 'weight', 'label' => 'وزن', 'value' => fn ($product) => filled($product->weight) ? number_format((float) $product->weight, 2) : null],
    ]);
@endphp

<main class="compare-page">
    <div class="container">
        <nav aria-label="مسیر صفحه">
            <ol class="breadcrumb">
                <li><a href="{{ route('home') }}">صفحهٔ اصلی</a></li>
                <li><a href="{{ route('products.index') }}">فروشگاه</a></li>
                <li aria-current="page">مقایسهٔ محصولات</li>
            </ol>
        </nav>

        <section class="compare-heading glass">
            <div>
                <span class="sx-kicker sx-kicker--shop"><x-icon name="compare" /> انتخاب هوشمندانه‌تر</span>
                <h1 class="sx-title">مقایسهٔ محصولات</h1>
                <p class="sx-lead">قیمت، ویژگی‌ها و گزینه‌های هر محصول را کنار هم ببینید.</p>
            </div>
            <div class="compare-heading__actions">
                <span class="badge badge--shop">{{ $products->count() }} از ۴ محصول</span>
                <a class="btn-soft" href="{{ route('products.index') }}"><x-icon name="shop" /> افزودن محصول</a>
            </div>
        </section>

        @if ($products->isEmpty())
            <section class="compare-empty glass">
                <span class="compare-empty__icon"><x-icon name="compare" /></span>
                <h2>هنوز محصولی برای مقایسه انتخاب نکرده‌اید</h2>
                <p>از فروشگاه چند محصول انتخاب کنید تا قیمت و مشخصاتشان را کنار هم ببینید.</p>
                <a class="btn-glow" href="{{ route('products.index') }}"><x-icon name="shop" /> رفتن به فروشگاه</a>
            </section>
        @else
            <section class="compare-ai glass-strong">
                <div class="compare-ai__head">
                    <div>
                        <span class="sx-kicker"><x-icon name="sparkles" /> دستیار هوشمند خرید</span>
                        <h2 class="compare-ai__title">تحلیل و قضاوت هوش مصنوعی</h2>
                        <p class="compare-ai__desc">نقاط قوت، معایب و پیشنهاد نهایی بر اساس مشخصات و بررسی‌های بازار</p>
                    </div>
                    <div class="compare-ai__actions">
                        <button type="button" class="btn-soft" id="btnAiQuick" data-search="0">
                            <x-icon name="bolt" />
                            <span>تحلیل سریع</span>
                        </button>
                        <button type="button" class="btn-glow" id="btnAiDeep" data-search="1">
                            <x-icon name="sparkles" />
                            <span>تحلیل عمیق کارشناسی</span>
                        </button>
                    </div>
                </div>

                <!-- Loading State -->
                <div id="aiLoadingBox" class="ai-loading" hidden>
                    <div class="ai-loading__inner">
                        <span class="ai-loading__spinner" aria-hidden="true"></span>
                        <span id="aiLoadingText">در حال پردازش مشخصات توسط هوش مصنوعی...</span>
                    </div>
                </div>

                <!-- Results Box -->
                <div id="aiResultsBox" class="ai-results" hidden>
                    <div class="ai-verdict-box">
                        <strong class="ai-verdict-box__title"><x-icon name="sparkles" /> جمع‌بندی و نتیجه‌گیری نهایی:</strong>
                        <p id="aiVerdict" class="ai-verdict-box__text"></p>
                    </div>

                    <div id="aiProductsGrid" class="ai-products-grid">
                        <!-- کارت‌های مزایا و معایب اینجا با جاوااسکریپت تزریق می‌شوند -->
                    </div>
                </div>
            </section>
            <section class="compare-board glass" aria-label="جدول مقایسه محصولات">
                <div class="compare-board__scroll" tabindex="0" aria-label="برای دیدن همهٔ محصولات به‌صورت افقی پیمایش کنید">
                    <table class="compare-table">
                        <thead>
                            <tr>
                                <th class="compare-table__label compare-table__label--head" scope="col">
                                    <span class="compare-table__eyebrow">{{ $products->count() }} انتخاب شما</span>
                                    <strong>مشخصات</strong>
                                </th>
                                @foreach ($products as $product)
                                    @php
                                        $image = $product->images->first();
                                        $minPrice = $product->prices->sortBy('final_price')->first();
                                        $inStock = $product->prices->sum('inventory') > 0;
                                    @endphp
                                    <th class="compare-product" scope="col">
                                        <button type="button" class="compare-product__remove" data-compare-remove
                                            data-product-id="{{ $product->id }}" data-remove-url="{{ route('compareList.destroy') }}"
                                            aria-label="حذف {{ $product->name }} از مقایسه" title="حذف از مقایسه">
                                            <x-icon name="close" />
                                        </button>
                                        <a class="compare-product__image" href="{{ route('products.show', $product) }}">
                                            @if ($image)
                                                <img src="{{ Storage::url($image->path) }}" alt="{{ $product->name }}" loading="lazy" decoding="async">
                                            @else
                                                <span class="compare-product__placeholder"><x-icon name="image" /></span>
                                            @endif
                                        </a>
                                        @if ($product->categories->isNotEmpty())
                                            <span class="compare-product__category">{{ $product->categories->first()->full_name }}</span>
                                        @endif
                                        <a class="compare-product__name" href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                                        <div class="compare-product__price">
                                            @if ($minPrice)
                                                <strong>{{ number_format((float) $minPrice->final_price) }}</strong>
                                                <span>تومان</span>
                                                @if ($minPrice->discount > 0)
                                                    <small>{{ number_format((float) $minPrice->discount) }}٪ تخفیف</small>
                                                @endif
                                            @else
                                                <strong class="compare-muted">قیمت ثبت نشده</strong>
                                            @endif
                                        </div>
                                        <span class="badge {{ $inStock ? 'badge--ok' : 'badge--err' }}">
                                            {{ $inStock ? 'موجود' : 'ناموجود' }}
                                        </span>
                                        <a class="compare-product__link" href="{{ route('products.show', $product) }}">مشاهدهٔ محصول <x-icon name="arrow" /></a>
                                    </th>
                                @endforeach
                                @if ($products->count() < 4)
                                    <th class="compare-add" scope="col">
                                        <a href="{{ route('products.index') }}">
                                            <span class="compare-add__icon">+</span>
                                            <strong>محصول دیگری اضافه کنید</strong>
                                            <small>برای مقایسهٔ کامل‌تر</small>
                                        </a>
                                    </th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="compare-section-row"><th colspan="{{ 1 + $products->count() + ($products->count() < 4 ? 1 : 0) }}">اطلاعات کلی</th></tr>

                            @foreach ($specifications as $specification)
                                @php
                                    $hasValue = $products->contains(
                                        fn ($product) => filled(($specification['value'])($product))
                                    );
                                @endphp

                                @if ($hasValue)
                                    <tr>
                                        <th class="compare-table__label" scope="row">
                                            {{ $specification['label'] }}
                                        </th>

                                        @foreach ($products as $product)
                                            @php
                                                $value = ($specification['value'])($product);
                                            @endphp

                                            <td>
                                                {{ filled($value) ? $value : '—' }}
                                                {{ $specification['key'] === 'weight' && filled($value) ? ' کیلوگرم' : '' }}
                                            </td>
                                        @endforeach

                                        @if ($products->count() < 4)
                                            <td class="compare-add-cell"></td>
                                        @endif
                                    </tr>
                                @endif
                            @endforeach

                            @foreach ($attributeNames as $attributeName)
                                <tr>
                                    <th class="compare-table__label" scope="row">{{ $attributeName }}</th>

                                    @foreach ($products as $product)
                                        @php
                                            $values = $product->prices
                                                ->flatMap(fn ($price) => $price->attributeValues)
                                                ->filter(fn ($value) => $value->attribute?->name === $attributeName)
                                                ->pluck('value')
                                                ->filter()
                                                ->unique();
                                        @endphp

                                        <td>
                                            @if ($values->isNotEmpty())
                                                <div class="compare-values">
                                                    <span>{{ $values->implode(', ') }}</span>
                                                </div>
                                            @else
                                                <span class="compare-muted">—</span>
                                            @endif
                                        </td>
                                    @endforeach

                                    @if ($products->count() < 4)
                                        <td class="compare-add-cell"></td>
                                    @endif
                                </tr>
                            @endforeach


                            <tr class="compare-section-row"><th colspan="{{ 1 + $products->count() + ($products->count() < 4 ? 1 : 0) }}">گزینه‌ها و قیمت‌ها</th></tr>
                            <tr>
                                <th class="compare-table__label" scope="row">گزینه‌های قابل خرید</th>
                                @foreach ($products as $product)
                                    <td>
                                        @if ($product->prices->isEmpty())
                                            <span class="compare-muted">گزینه‌ای ثبت نشده</span>
                                        @else
                                            <div class="compare-options">
                                                @foreach ($product->prices->sortBy('final_price') as $price)
                                                    <div class="compare-option">
                                                        <div class="compare-option__values">
                                                            @forelse ($price->attributeValues as $value)
                                                                <span><b>{{ $value->attribute?->name ?? 'ویژگی' }}:</b> {{ $value->value }}</span>
                                                            @empty
                                                                <span>گزینهٔ پایه</span>
                                                            @endforelse
                                                        </div>
                                                        <strong>{{ number_format((float) $price->final_price) }} <small>تومان</small></strong>
                                                        @if ($price->discount > 0)<del>{{ number_format((float) $price->price) }}</del>@endif
                                                        <span class="badge {{ $price->inventory > 0 ? 'badge--ok' : 'badge--err' }}">{{ $price->inventory > 0 ? 'موجود' : 'ناموجود' }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                @endforeach
                                @if ($products->count() < 4)<td class="compare-add-cell"></td>@endif
                            </tr>
                            @if ($products->contains(fn ($product) => filled($product->description)))
                                <tr class="compare-section-row"><th colspan="{{ 1 + $products->count() + ($products->count() < 4 ? 1 : 0) }}">دربارهٔ محصول</th></tr>
                                <tr>
                                    <th class="compare-table__label" scope="row">توضیحات</th>
                                    @foreach ($products as $product)
                                        <td class="compare-description">{{ filled($product->description) ? $product->description : 'توضیحی ثبت نشده' }}</td>
                                    @endforeach
                                    @if ($products->count() < 4)<td class="compare-add-cell"></td>@endif
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <p class="compare-board__hint"><x-icon name="arrow" /> جدول را به‌صورت افقی پیمایش کنید تا همهٔ محصولات را ببینید.</p>
            </section>
        @endif
    </div>
</main>
@endsection

@push('scripts')
<script>
    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (ch) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[ch]));

    const notifyUser = (type, message) => {
        if (typeof window.showToast === 'function') {
            window.showToast({ type, message });
        } else {
            window.alert(message);
        }
    };

    const setupCompareRemove = () => {
        document.querySelectorAll('[data-compare-remove]').forEach((button) => {
            button.addEventListener('click', async () => {
                if (button.disabled) return;
                button.disabled = true;
                try {
                    const response = await fetch(button.dataset.removeUrl, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                        },
                        body: JSON.stringify({ product_id: button.dataset.productId }),
                    });
                    if (!response.ok) throw new Error('حذف محصول انجام نشد. دوباره تلاش کنید.');
                    window.location.reload();
                } catch (error) {
                    button.disabled = false;
                    notifyUser('error', error.message);
                }
            });
        });
    };

    const setupAiButtons = () => {
        const loadingBox = document.getElementById('aiLoadingBox');
        const loadingText = document.getElementById('aiLoadingText');
        const resultsBox = document.getElementById('aiResultsBox');
        const verdictEl = document.getElementById('aiVerdict');
        const gridEl = document.getElementById('aiProductsGrid');
        const btnQuick = document.getElementById('btnAiQuick');
        const btnDeep = document.getElementById('btnAiDeep');

        const requestAi = async (withWebSearch) => {
            if (!loadingBox || !resultsBox || !btnQuick || !btnDeep) return;

            btnQuick.disabled = true;
            btnDeep.disabled = true;
            resultsBox.hidden = true;
            loadingBox.hidden = false;
            loadingText.textContent = withWebSearch
                ? 'در حال تحلیل عمیق بر اساس نقد و بررسی‌ها و تست‌های بازار...'
                : 'در حال پردازش مشخصات و مقایسه...';

            try {
                const response = await fetch("{{ route('compareList.ai') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                    },
                    body: JSON.stringify({ web_search: withWebSearch })
                });

                const json = await response.json();
                if (!response.ok) throw new Error(json.message || 'خطا در ارتباط با سرور');

                const data = json.data || {};
                verdictEl.textContent = data.verdict || data.summary || 'تحلیلی در دسترس نیست.';

                gridEl.innerHTML = '';
                (data.products || []).forEach((p) => {
                    const card = document.createElement('div');
                    card.className = 'ai-product-card';

                    const prosList = (p.pros || []).map((item) => `<li>${escapeHtml(item)}</li>`).join('');
                    const consList = (p.cons || []).map((item) => `<li>${escapeHtml(item)}</li>`).join('');

                    card.innerHTML = `
                        ${p.name ? `<h4 class="ai-product-card__title">${escapeHtml(p.name)}</h4>` : ''}
                        <div class="ai-best-for">
                            <span class="ai-best-for__label">مناسب برای:</span>
                            <span class="ai-best-for__val">${escapeHtml(p.best_for || 'عموم کاربران')}</span>
                        </div>
                        <div class="ai-section">
                            <span class="ai-section__label ai-section__label--pros">نقاط قوت:</span>
                            <ul class="ai-list">${prosList || '<li class="ai-list--empty">موردی ثبت نشده</li>'}</ul>
                        </div>
                        <div class="ai-section">
                            <span class="ai-section__label ai-section__label--cons">نقاط ضعف:</span>
                            <ul class="ai-list">${consList || '<li class="ai-list--empty">موردی ثبت نشده</li>'}</ul>
                        </div>
                    `;
                    gridEl.appendChild(card);
                });

                resultsBox.hidden = false;
            } catch (err) {
                notifyUser('error', err.message || 'خطا در تحلیل هوشمند');
            } finally {
                loadingBox.hidden = true;
                btnQuick.disabled = false;
                btnDeep.disabled = false;
            }
        };

        btnQuick?.addEventListener('click', () => requestAi(false));
        btnDeep?.addEventListener('click', () => requestAi(true));
    };

    const initComparePage = () => {
        setupCompareRemove();
        setupAiButtons();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initComparePage);
    } else {
        initComparePage();
    }
</script>
@endpush
