@php
    $isEdit = isset($discount);
    $selectedProductIds = collect(old('product_ids', $isEdit ? $discount->products->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
    $selectedCategoryIds = collect(old('category_ids', $isEdit ? $discount->categories->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();

    $startsCarbon = old('starts_at')
        ? \Carbon\Carbon::parse(old('starts_at'))
        : ($isEdit && $discount->starts_at ? $discount->starts_at : now());
    $expiresCarbon = old('expires_at')
        ? \Carbon\Carbon::parse(old('expires_at'))
        : ($isEdit && $discount->expires_at ? $discount->expires_at : now()->addDays(7));

    $startsAtValue = $startsCarbon->format('Y-m-d H:i:00');
    $expiresAtValue = $expiresCarbon->format('Y-m-d H:i:00');
    $startsJalaliDate = \Morilog\Jalali\Jalalian::fromCarbon($startsCarbon)->format('Y/m/d');
    $startsTimeValue = $startsCarbon->format('H:i');
    $expiresJalaliDate = \Morilog\Jalali\Jalalian::fromCarbon($expiresCarbon)->format('Y/m/d');
    $expiresTimeValue = $expiresCarbon->format('H:i');
    $selectedType = old('type', $isEdit ? $discount->type : 'percentage');
@endphp

<div class="field-grid" data-discount-form>
    <div class="field">
        <label for="name">عنوان کد تخفیف <span class="req">*</span></label>
        <input class="form-control @error('name') is-invalid @enderror" type="text" id="name" name="name"
               value="{{ old('name', $isEdit ? $discount->name : '') }}"
               placeholder="مثلاً تخفیف ویژه تابستانه" required>
        @error('name')
            <span class="validation-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="code">کد تخفیف (حروف لاتین و عدد) <span class="req">*</span></label>
        <input class="form-control discount-code-input @error('code') is-invalid @enderror" type="text" id="code" name="code"
               value="{{ old('code', $isEdit ? $discount->code : '') }}"
               placeholder="مثلاً SUMMER20" dir="ltr" required>
        @error('code')
            <span class="validation-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="discount-type">نوع تخفیف <span class="req">*</span></label>
        <select class="form-control @error('type') is-invalid @enderror" id="discount-type" name="type" data-discount-type required>
            <option value="percentage" @selected($selectedType === 'percentage')>درصدی (٪)</option>
            <option value="fixed" @selected($selectedType === 'fixed')>مبلغ ثابت (تومان)</option>
        </select>
        @error('type')
            <span class="validation-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="discount-value">
            مقدار تخفیف <span class="req">*</span>
            <small class="discount-type-hint" data-discount-value-hint>
                {{ $selectedType === 'percentage' ? '(بین ۰ تا ۱۰۰ درصد)' : '(به تومان)' }}
            </small>
        </label>
        <input class="form-control @error('value') is-invalid @enderror" type="number" id="discount-value" name="value"
               min="0" step="0.01" @if ($selectedType === 'percentage') max="100" @endif
               value="{{ old('value', $isEdit ? $discount->value : '') }}"
               data-discount-value dir="ltr" required>
        @error('value')
            <span class="validation-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="min_cart_amount">حداقل مبلغ مشمول خرید (تومان، اختیاری)</label>
        <input class="form-control @error('min_cart_amount') is-invalid @enderror" type="number" id="min_cart_amount" name="min_cart_amount"
               min="0" step="1000" value="{{ old('min_cart_amount', $isEdit ? $discount->min_cart_amount : '') }}"
               placeholder="مثلاً 500000" dir="ltr">
        @error('min_cart_amount')
            <span class="validation-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="max_discount_amount">سقف مبلغ تخفیف (تومان، اختیاری)</label>
        <input class="form-control @error('max_discount_amount') is-invalid @enderror" type="number" id="max_discount_amount" name="max_discount_amount"
               min="0" step="1000" value="{{ old('max_discount_amount', $isEdit ? $discount->max_discount_amount : '') }}"
               placeholder="مفید برای تخفیف درصدی" dir="ltr">
        @error('max_discount_amount')
            <span class="validation-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="discount-starts-date-display">زمان شروع اعتبار (شمسی) <span class="req">*</span></label>
        <div class="discount-datetime-row">
            <div class="jalali-date-wrap">
                <input class="form-control jalali-date-input @error('starts_at') is-invalid @enderror"
                       id="discount-starts-date-display" type="text"
                       value="{{ $startsJalaliDate }}"
                       placeholder="انتخاب تاریخ شمسی" readonly aria-haspopup="dialog" aria-expanded="false" required>
                <button class="jalali-calendar-button" type="button" aria-label="انتخاب تاریخ شروع" data-discount-starts-picker>📅</button>
            </div>
            <input class="form-control discount-time-input" type="time" id="discount-starts-time" value="{{ $startsTimeValue }}" dir="ltr" aria-label="ساعت شروع">
        </div>
        <input id="discount-starts-date" type="hidden" value="{{ $startsJalaliDate }}">
        <input id="starts_at" name="starts_at" type="hidden" value="{{ $startsAtValue }}">
        <div id="discount-starts-jalali-calendar" class="jalali-calendar" role="dialog" aria-label="تقویم شمسی تاریخ شروع" hidden></div>
        @error('starts_at')
            <span class="validation-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="discount-expires-date-display">زمان انقضا (شمسی) <span class="req">*</span></label>
        <div class="discount-datetime-row">
            <div class="jalali-date-wrap">
                <input class="form-control jalali-date-input @error('expires_at') is-invalid @enderror"
                       id="discount-expires-date-display" type="text"
                       value="{{ $expiresJalaliDate }}"
                       placeholder="انتخاب تاریخ شمسی" readonly aria-haspopup="dialog" aria-expanded="false" required>
                <button class="jalali-calendar-button" type="button" aria-label="انتخاب تاریخ انقضا" data-discount-expires-picker>📅</button>
            </div>
            <input class="form-control discount-time-input" type="time" id="discount-expires-time" value="{{ $expiresTimeValue }}" dir="ltr" aria-label="ساعت انقضا">
        </div>
        <input id="discount-expires-date" type="hidden" value="{{ $expiresJalaliDate }}">
        <input id="expires_at" name="expires_at" type="hidden" value="{{ $expiresAtValue }}">
        <div id="discount-expires-jalali-calendar" class="jalali-calendar" role="dialog" aria-label="تقویم شمسی تاریخ انقضا" hidden></div>
        @error('expires_at')
            <span class="validation-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="max_uses">حداکثر تعداد کل استفاده (اختیاری)</label>
        <input class="form-control @error('max_uses') is-invalid @enderror" type="number" id="max_uses" name="max_uses"
               min="1" step="1" value="{{ old('max_uses', $isEdit ? $discount->max_uses : '') }}"
               placeholder="خالی = نامحدود" dir="ltr">
        @error('max_uses')
            <span class="validation-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="max_uses_per_user">حداکثر استفاده برای هر کاربر (اختیاری)</label>
        <input class="form-control @error('max_uses_per_user') is-invalid @enderror" type="number" id="max_uses_per_user" name="max_uses_per_user"
               min="1" step="1" value="{{ old('max_uses_per_user', $isEdit ? $discount->max_uses_per_user : '') }}"
               placeholder="خالی = نامحدود" dir="ltr">
        @error('max_uses_per_user')
            <span class="validation-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="field full-field">
        <label for="description">توضیحات (اختیاری)</label>
        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                  rows="2" placeholder="توضیح کوتاه درباره شرایط یا مناسبت این کد تخفیف...">{{ old('description', $isEdit ? $discount->description : '') }}</textarea>
        @error('description')
            <span class="validation-message">{{ $message }}</span>
        @enderror
    </div>

    {{-- بخش محدودیت بر اساس دسته‌بندی‌ها و محصولات --}}
    <div class="field full-field discount-scope-section">
        <div class="discount-scope-header">
            <div>
                <h2 class="discount-scope-title">محدوده اعمال کد تخفیف (اختیاری)</h2>
                <p class="discount-scope-help">
                    اگر هیچ دسته‌بندی و محصولی انتخاب نکنید، کد تخفیف <strong>عمومی</strong> بوده و روی تمام کالاهای سبد خرید اعمال می‌شود.
                    در غیر این صورت، تخفیف فقط روی کالاهای انتخاب‌شده یا کالاهای متعلق به دسته‌بندی‌های انتخاب‌شده محاسبه خواهد شد.
                </p>
            </div>
        </div>

        <div class="discount-pickers-grid">
            {{-- انتخاب دسته‌بندی‌ها --}}
            <div class="discount-picker" data-discount-picker="categories">
                <div class="discount-picker__head">
                    <h3>محدود به دسته‌بندی‌ها</h3>
                    <span class="tag tag--info" data-picker-count>{{ count($selectedCategoryIds) }} انتخاب‌شده</span>
                </div>

                <div class="discount-picker__controls">
                    <input type="search" class="form-control" placeholder="جست‌وجوی دسته‌بندی..." data-picker-search>
                    <button type="button" class="button button-secondary button-small" data-picker-clear>پاک کردن</button>
                </div>

                <div class="discount-picker__list">
                    @forelse ($categories as $category)
                        <label class="discount-picker__item" data-picker-item data-item-name="{{ mb_strtolower($category->name) }}">
                            <input type="checkbox" name="category_ids[]" value="{{ $category->id }}"
                                   @checked(in_array($category->id, $selectedCategoryIds, true))>
                            <span>{{ $category->name }}</span>
                        </label>
                    @empty
                        <p class="discount-picker__empty">دسته‌بندی محصولی ثبت نشده است.</p>
                    @endforelse
                </div>
                @error('category_ids')
                    <span class="validation-message">{{ $message }}</span>
                @enderror
            </div>

            {{-- انتخاب محصولات --}}
            <div class="discount-picker" data-discount-picker="products">
                <div class="discount-picker__head">
                    <h3>محدود به محصولات خاص</h3>
                    <span class="tag tag--shop" data-picker-count>{{ count($selectedProductIds) }} انتخاب‌شده</span>
                </div>

                <div class="discount-picker__controls">
                    <input type="search" class="form-control" placeholder="جست‌وجوی نام محصول..." data-picker-search>
                    <select class="form-control discount-picker__cat-select" data-picker-category>
                        <option value="">همه دسته‌ها</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <button type="button" class="button button-secondary button-small" data-picker-clear>پاک کردن</button>
                </div>

                <div class="discount-picker__list">
                    @forelse ($products as $product)
                        @php
                            $productCatIds = $product->categories->pluck('id')->implode(',');
                            $productCatNames = $product->categories->pluck('name')->implode('، ');
                        @endphp
                        <label class="discount-picker__item"
                               data-picker-item
                               data-item-name="{{ mb_strtolower($product->name) }}"
                               data-item-cats="{{ $productCatIds }}">
                            <input type="checkbox" name="product_ids[]" value="{{ $product->id }}"
                                   @checked(in_array($product->id, $selectedProductIds, true))>
                            <span class="discount-picker__item-text">
                                <strong>{{ $product->name }}</strong>
                                @if ($productCatNames)
                                    <small>{{ $productCatNames }}</small>
                                @endif
                            </span>
                        </label>
                    @empty
                        <p class="discount-picker__empty">محصول موجودی یافت نشد.</p>
                    @endforelse
                </div>
                @error('product_ids')
                    <span class="validation-message">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
</div>
