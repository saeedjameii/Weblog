@extends('layout.panel')

@section('title', 'مدیریت کدهای تخفیف — چی بهتره؟')

@section('content')
<main class="page-area">
    <div class="main-content">
        <section class="intro intro--header">
            <div>
                <p class="kicker">مدیریت فروشگاه</p>
                <h1 class="display-font panel-title">کدهای تخفیف</h1>
            </div>
            <a class="button button-primary" href="{{ route('panel.discounts.create') }}">
                + ایجاد کد تخفیف جدید
            </a>
        </section>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="discount-admin-list">
            @forelse ($discounts as $discount)
                <article class="discount-admin-card">
                    <div class="discount-admin-head">
                        <div class="discount-admin-identity">
                            <span class="discount-code-pill" dir="ltr">{{ $discount->code }}</span>
                            <h2 class="discount-admin-title">{{ $discount->name }}</h2>
                            @if ($discount->is_active)
                                <span class="tag tag--ok">فعال</span>
                            @else
                                <span class="tag tag--muted">غیرفعال</span>
                            @endif
                        </div>

                        <div class="discount-admin-actions">
                            <form action="{{ route('panel.discounts.changeStatus', $discount) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="button button-secondary button-small">
                                    {{ $discount->is_active ? 'غیرفعال کردن' : 'فعال کردن' }}
                                </button>
                            </form>

                            <a href="{{ route('panel.discounts.edit', $discount) }}" class="button button-primary button-small">
                                ویرایش
                            </a>

                            <form action="{{ route('panel.discounts.destroy', $discount) }}" method="POST"
                                  onsubmit="return confirm('آیا از حذف این کد تخفیف مطمئن هستید؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button button-danger button-small">
                                    حذف
                                </button>
                            </form>
                        </div>
                    </div>

                    @if ($discount->description)
                        <p class="discount-admin-desc">{{ $discount->description }}</p>
                    @endif

                    <div class="discount-admin-meta">
                        <div class="discount-meta-item">
                            <span>مقدار تخفیف:</span>
                            <strong>
                                @if ($discount->type === 'percentage')
                                    {{ rtrim(rtrim(number_format((float) $discount->value, 2), '0'), '.') }}٪
                                    @if ($discount->max_discount_amount)
                                        (سقف {{ number_format((float) $discount->max_discount_amount) }} تومان)
                                    @endif
                                @else
                                    {{ number_format((float) $discount->value) }} تومان
                                @endif
                            </strong>
                        </div>

                        <div class="discount-meta-item">
                            <span>حداقل خرید:</span>
                            <strong>
                                {{ $discount->min_cart_amount ? number_format((float) $discount->min_cart_amount) . ' تومان' : 'بدون محدودیت' }}
                            </strong>
                        </div>

                        <div class="discount-meta-item">
                            <span>تعداد استفاده:</span>
                            <strong>
                                {{ $discount->used_count }}
                                /
                                {{ $discount->max_uses ?? 'نامحدود' }}
                                @if ($discount->max_uses_per_user)
                                    (سقف هر کاربر: {{ $discount->max_uses_per_user }})
                                @endif
                            </strong>
                        </div>

                        <div class="discount-meta-item">
                            <span>بازه اعتبار:</span>
                            <strong>
                                {{ $discount->starts_at ? \Morilog\Jalali\Jalalian::fromCarbon($discount->starts_at)->format('Y/m/d H:i') : '—' }}
                                تا
                                {{ $discount->expires_at ? \Morilog\Jalali\Jalalian::fromCarbon($discount->expires_at)->format('Y/m/d H:i') : '—' }}
                            </strong>
                        </div>
                    </div>

                    <div class="discount-scope-pills">
                        @if ($discount->products->isEmpty() && $discount->categories->isEmpty())
                            <span class="tag tag--info">عمومی (قابل استفاده برای همه محصولات)</span>
                        @else
                            @if ($discount->categories->isNotEmpty())
                                <span class="tag tag--warn">
                                    محدود به {{ $discount->categories->count() }} دسته‌بندی:
                                    {{ $discount->categories->pluck('name')->implode('، ') }}
                                </span>
                            @endif
                            @if ($discount->products->isNotEmpty())
                                <span class="tag tag--shop">
                                    محدود به {{ $discount->products->count() }} محصول:
                                    {{ $discount->products->pluck('name')->take(3)->implode('، ') }}
                                    @if ($discount->products->count() > 3)
                                        و {{ $discount->products->count() - 3 }} مورد دیگر
                                    @endif
                                </span>
                            @endif
                        @endif
                    </div>
                </article>
            @empty
                <div class="form-card discount-empty-state">
                    <h3>هنوز هیچ کد تخفیفی ثبت نشده است</h3>
                    <p>می‌توانید اولین کد تخفیف عمومی یا محدود به محصولات و دسته‌بندی‌های خاص را ایجاد کنید.</p>
                    <a href="{{ route('panel.discounts.create') }}" class="button button-primary">
                        + ساخت اولین کد تخفیف
                    </a>
                </div>
            @endforelse
        </div>

        <div class="pagination-wrap">
            {{ $discounts->links() }}
        </div>
    </div>
</main>
@endsection
