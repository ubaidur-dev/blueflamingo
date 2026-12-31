<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\BlogTag;
use Illuminate\Http\Request;

class BlogTagController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $tag = BlogTag::where('slug', $slug)->firstOrFail();

        $blogs = $tag->blogs()
            ->with(['categories', 'tags'])
            ->where('is_active', true)
            ->orderByDesc('published_at')
            ->paginate(9);

        if ($request->ajax()) {
            return view('front.partials.blog-card-list', compact('blogs'));
        }

        return view('front.blog-tag', compact('tag', 'blogs'));
    }
}
