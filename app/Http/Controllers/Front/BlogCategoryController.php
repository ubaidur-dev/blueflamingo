<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogCategoryController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $category = BlogCategory::where('slug', $slug)->firstOrFail();

        $blogs = $category->blogs()
            ->with(['categories', 'tags'])
            ->where('is_active', true)
            ->orderByDesc('published_at')
            ->paginate(9);

        if ($request->ajax()) {
            return view('front.partials.blog-card-list', compact('blogs'));
        }

        return view('front.blog-category', compact('category', 'blogs'));
    }
}
