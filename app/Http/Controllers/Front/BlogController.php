<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    protected array $newsBlogTabSlugs = ['our-news', 'insights'];

    public function index(Request $request)
    {
        $featuredBlog = Blog::with(['categories', 'tags'])->published()->first();

        $activeCategorySlug = $request->query('category');
        $activeCategory = in_array($activeCategorySlug, $this->newsBlogTabSlugs, true)
            ? BlogCategory::where('slug', $activeCategorySlug)->first()
            : null;

        $blogs = Blog::with(['categories', 'tags'])
            ->active()
            ->when($featuredBlog, fn ($query) => $query->where('id', '!=', $featuredBlog->id))
            ->when($activeCategory, fn ($query) => $query->whereHas(
                'categories',
                fn ($q) => $q->where('blog_categories.id', $activeCategory->id)
            ))
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        if ($request->ajax()) {
            return view('front.partials.blog-card-list', compact('blogs'));
        }

        $tabCategories = BlogCategory::whereIn('slug', $this->newsBlogTabSlugs)->orderBy('name')->get();

        return view('front.news-blog', compact('featuredBlog', 'tabCategories', 'blogs', 'activeCategorySlug'));
    }

    public function show(string $slug)
    {
        $blog = Blog::with(['categories', 'tags'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('front.blog-detail', compact('blog'));
    }
}
