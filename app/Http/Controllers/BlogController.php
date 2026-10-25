<?php

namespace App\Http\Controllers;

use App\Support\Blog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Blog archive: featured block, category chips, cards and list.
     *
     * Query string: ?category=<slug> filters by category, ?q=<text> searches (the no-JS
     * fallback of the live search box), ?page=<n> shows n "pages" of the list.
     */
    public function index(Request $request): View
    {
        $categories = Blog::categories();
        $category = (string) $request->query('category', '');
        $category = array_key_exists($category, $categories) ? $category : '';
        $query = trim(mb_substr((string) $request->query('q', ''), 0, 80));
        $page = max(1, min(20, (int) $request->query('page', 1)));

        $articles = Blog::articles();
        $featured = Blog::featured();
        $filtered = $category !== '' || $query !== '';

        if ($filtered) {
            // Filtered results use the compact list layout only.
            $grid = [];
            $pool = Blog::filter($category ?: null, $query);
        } else {
            $archive = Blog::archive();
            $grid = array_map(fn (string $slug) => $articles[$slug], $archive['grid']);
            $pool = array_map(fn (string $slug) => $articles[$slug], $archive['list']);
        }

        $shown = $page * Blog::PER_PAGE;
        $list = array_slice($pool, 0, $shown);
        $hasMore = count($pool) > $shown;

        $params = array_filter(['category' => $category, 'q' => $query]);
        $chipUrl = fn (string $slug) => route('blog.index', array_filter(['category' => $slug])).'#articles';

        return view('pages.blog', [
            'featuredMain' => $articles[$featured['main']],
            'featuredList' => array_map(fn (string $slug) => $articles[$slug], $featured['list']),
            'categories' => $categories,
            'category' => $category,
            'chipUrl' => $chipUrl,
            'query' => $query,
            'filtered' => $filtered,
            'total' => count($pool),
            'grid' => $grid,
            'list' => $list,
            'moreUrl' => $hasMore ? route('blog.index', $params + ['page' => $page + 1]).'#articles' : null,
            // Index for the live search box (public/js/blog.js), in search order.
            'searchIndex' => array_map(fn (string $slug) => [
                'title' => $articles[$slug]['title'],
                'excerpt' => $articles[$slug]['excerpt'],
                'category' => $categories[$articles[$slug]['category']],
                'image' => asset($articles[$slug]['image']),
                'href' => $articles[$slug]['href'],
            ], Blog::searchOrder()),
        ]);
    }

    public function show(string $slug): View
    {
        $post = Blog::post($slug);
        abort_if($post === null, 404);

        return view('pages.blog-post', ['post' => $post]);
    }
}
