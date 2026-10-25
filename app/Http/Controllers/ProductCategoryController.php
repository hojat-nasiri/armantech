<?php

namespace App\Http\Controllers;

use App\Support\ProductCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    /**
     * Products per request. A multiple of 4 and 3 so every grid row is complete; on the first
     * page the view only shows the first rows the design draws (16 / 15 / 16 / 13 products on
     * large desktop / small desktop / tablet / mobile) and "نمایش بیشتر" reveals the rest.
     */
    private const PER_PAGE = 24;

    public function __invoke(Request $request, string $category): View
    {
        $details = ProductCatalog::category($category);
        abort_if($details === null, 404);

        $filters = $this->resolveFilters($request);
        $products = $this->applyFilters(ProductCatalog::products($category), $filters);

        // "Load more" pagination: page N shows the first N × PER_PAGE products.
        $page = max(1, (int) $request->query('page', 1));
        $visible = array_slice($products, 0, $page * self::PER_PAGE);
        $hasMore = count($products) > count($visible);
        $collapsed = $page === 1 && count($visible) > 13; // smallest initial count (mobile)

        return view('pages.product-category', [
            'category' => $details,
            'filterGroups' => $filters,
            'products' => $visible,
            'collapsed' => $collapsed,
            'nextPageUrl' => $hasMore ? $request->fullUrlWithQuery(['page' => $page + 1]) : null,
            // Without JS the button simply opens the next page, which lists everything so far.
            'moreUrl' => ($hasMore || $collapsed) ? $request->fullUrlWithQuery(['page' => $page + 1]) : null,
        ]);
    }

    /**
     * Merge the filter definitions with the request's selection. Without a filter query
     * (first visit) the design's default selection is used.
     *
     * @return array<int, array<string, mixed>>
     */
    private function resolveFilters(Request $request): array
    {
        $submitted = $request->boolean('filtered');

        return array_map(function (array $group) use ($request, $submitted) {
            $selected = $submitted
                ? array_map('strval', (array) $request->query($group['key'], []))
                : array_values(array_map(fn ($o) => $o['value'], array_filter($group['options'], fn ($o) => $o['default'] ?? false)));

            if (isset($group['all'])) {
                $group['allSelected'] = ! $submitted || in_array('all', $selected, true) || array_diff($selected, ['all']) === [];
                $selected = $group['allSelected'] ? [] : array_values(array_diff($selected, ['all']));
            }

            $group['options'] = array_map(fn (array $o) => $o + ['checked' => in_array($o['value'], $selected, true)], $group['options']);
            $group['selected'] = $selected;

            return $group;
        }, ProductCatalog::filters());
    }

    /**
     * Only the brand filter maps onto the sample data; the other groups are kept in the
     * query string and ready to be applied once products carry those attributes.
     *
     * @param  array<int, array<string, mixed>>  $products
     * @param  array<int, array<string, mixed>>  $filters
     * @return array<int, array<string, mixed>>
     */
    private function applyFilters(array $products, array $filters): array
    {
        foreach ($filters as $group) {
            if ($group['key'] === 'brand' && ! $group['allSelected'] && $group['selected'] !== []) {
                $products = array_values(array_filter($products, fn ($p) => in_array($p['brand'], $group['selected'], true)));
            }
        }

        return $products;
    }
}
