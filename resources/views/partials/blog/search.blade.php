{{--
    Article search. Without JS it is a plain GET form (results render on /blog?q=…).
    With JS (public/js/blog.js) it searches as you type and shows the results in a dropdown
    over a dimmed page — full screen on mobile.
--}}
<div class="blog-search" data-blog-search>
    <form class="blog-search__field" action="{{ route('blog.index') }}#articles" method="get" role="search" data-blog-search-form>
        <x-icon name="search" size="24" class="blog-search__icon" />
        <label class="sr-only" for="blog-search-input">جستجوی مطالب</label>
        <input class="blog-search__input" id="blog-search-input" type="search" name="q" value="{{ $query }}"
               placeholder="جستجوی مطالب ..." autocomplete="off" enterkeyhint="search" maxlength="80"
               aria-controls="blog-search-panel" data-blog-search-input>
        <button class="blog-search__close" type="button" aria-label="بستن جستجو" hidden data-blog-search-close>
            <x-icon name="close" size="24" />
        </button>
    </form>

    <div class="blog-search__panel" id="blog-search-panel" hidden data-blog-search-panel>
        <ul class="blog-search__results" aria-label="نتایج جستجو" data-blog-search-results></ul>
        <div class="blog-search__empty" hidden data-blog-search-empty>
            <img src="{{ asset('images/blog/empty-box.png') }}" width="144" height="122" alt="">
            <p>برای عبارت موردنظر شما مطلبی پیدا نشد.</p>
        </div>
    </div>
    <p class="sr-only" aria-live="polite" data-blog-search-status></p>

    <script type="application/json" data-blog-search-index>@json($searchIndex, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)</script>
</div>
<div class="blog-search-backdrop" hidden data-blog-search-backdrop></div>
{{-- Arrow used by the results that blog.js renders --}}
<svg hidden aria-hidden="true"><use href="#{{ \App\Support\Icons::use('arrow-left') }}"/></svg>
