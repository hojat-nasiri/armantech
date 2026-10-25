@php($selectedProduct = old('product', $preselected))
<section class="req-card" aria-label="فرم ثبت درخواست">
    @if (session('consultation_sent'))
        <div class="req-alert" role="status">
            <x-icon name="check" size="20" />
            <p>درخواست شما با موفقیت ثبت شد. کارشناسان آرمان تک به‌زودی با شما تماس می‌گیرند.</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="req-alert req-alert--error" role="alert">
            <x-icon name="info" size="20" />
            <p>لطفاً موارد مشخص‌شده را بررسی کنید.</p>
        </div>
    @endif

    <form class="req-form" method="post" action="{{ route('consultation.store') }}" novalidate data-request-form>
        @csrf

        <div class="req-fields">
            @include('partials.consultation.field', ['name' => 'name', 'label' => 'نام و نام‌خانوادگی ...', 'attrs' => 'autocomplete="name" required maxlength="120"'])
            @include('partials.consultation.field', ['name' => 'phone', 'label' => 'شماره تماس ...', 'type' => 'tel', 'attrs' => 'autocomplete="tel" inputmode="tel" dir="ltr" required maxlength="20"'])
            @include('partials.consultation.field', ['name' => 'email', 'label' => 'ایمیل ...', 'type' => 'email', 'attrs' => 'autocomplete="email" dir="ltr" maxlength="160"'])
            @include('partials.consultation.field', ['name' => 'company', 'label' => 'نام کسب‌وکار ...', 'attrs' => 'autocomplete="organization" maxlength="160"'])

            {{-- Product type --}}
            <div class="req-field req-field--wide">
                <div @class(['req-type', 'is-invalid' => $errors->has('product_type')]) role="radiogroup" aria-labelledby="req-type-label" @error('product_type') aria-describedby="req-type-error" @enderror>
                    <span class="req-type__label" id="req-type-label">نوع محصول:</span>
                    <div class="req-type__options">
                        @foreach ($page['productTypes'] as $value => $label)
                            <label class="choice">
                                <input class="choice__input" type="radio" name="product_type" value="{{ $value }}" @checked(old('product_type') === $value) required>
                                <span class="choice__mark" aria-hidden="true"></span>
                                <span class="choice__label">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                @error('product_type')
                    <p class="field__error" id="req-type-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Product (custom listbox built from the native select by consultation.js) --}}
            <div class="req-field req-field--wide">
                <div @class(['field', 'field--select', 'is-filled' => $selectedProduct, 'is-invalid' => $errors->has('product')]) data-select>
                    <label class="field__label" for="req-product" id="req-product-label">محصول مورد نظر...</label>
                    <select class="field__input field__native" id="req-product" name="product" @error('product') aria-invalid="true" aria-describedby="req-product-error" @enderror>
                        <option value="">انتخاب کنید</option>
                        @foreach ($page['products'] as $group => $items)
                            <optgroup label="{{ $group }}">
                                @foreach ($items as $value => $label)
                                    <option value="{{ $value }}" @selected($selectedProduct === $value)>{{ $label }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    <x-icon name="chevron-down" size="20" class="field__chevron" />
                    <template data-option-icon><x-icon name="check" size="16" /></template>
                </div>
                @error('product')
                    <p class="field__error" id="req-product-error">{{ $message }}</p>
                @enderror
            </div>

            @include('partials.consultation.field', ['name' => 'message', 'label' => 'متن درخواست ...', 'type' => 'textarea', 'wide' => true, 'attrs' => 'maxlength="2000"'])
        </div>

        <button type="submit" class="btn btn--dark req-submit">
            <span>ثبت درخواست</span>
            <x-icon name="arrow-left" size="20" />
        </button>
    </form>
</section>
