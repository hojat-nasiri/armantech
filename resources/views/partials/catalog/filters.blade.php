{{-- Desktop: sidebar card. Tablet & mobile: full-screen panel opened by the "فیلتر محصولات" button. --}}
<aside class="filters" id="catalog-filters" data-filters aria-labelledby="filters-heading">
    <form class="filters__form" method="get" action="{{ url()->current() }}" data-filters-form>
        <input type="hidden" name="filtered" value="1">

        <div class="filters__panel-head">
            <button type="button" class="filters__back" data-filters-close>
                <x-icon name="arrow-right" size="16" />
                <span>بازگشت</span>
            </button>
            <p class="filters__panel-title" aria-hidden="true">فیلتر محصولات</p>
        </div>

        <h2 class="filters__title" id="filters-heading">
            <x-icon name="filters" size="20" />
            <span>فیلترها</span>
        </h2>

        <div class="filters__groups">
            @foreach ($filterGroups as $group)
                <fieldset class="filters__group" @isset($group['all']) data-filter-group="{{ $group['key'] }}" @endisset>
                    <legend class="filters__group-title">{{ $group['title'] }}</legend>

                    <div class="filters__options">
                        @isset($group['all'])
                            <label class="check">
                                <input class="check__input" type="checkbox" name="{{ $group['key'] }}[]" value="all" data-filter-all @checked($group['allSelected'])>
                                <span class="check__box"><x-icon name="check" size="12" /></span>
                                <span class="check__label">{{ $group['all'] }}</span>
                            </label>
                        @endisset

                        @foreach ($group['options'] as $option)
                            <label class="check">
                                <input class="check__input" type="checkbox" name="{{ $group['key'] }}[]" value="{{ $option['value'] }}"
                                    @checked($option['checked']) @disabled($group['allSelected'] ?? false)>
                                <span class="check__box"><x-icon name="check" size="12" /></span>
                                <span class="check__label">{{ $option['label'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
        </div>

        <button type="submit" class="btn btn--dark btn--lg filters__apply">مشاهده محصولات</button>
    </form>
</aside>
