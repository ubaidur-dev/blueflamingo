<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogStoreRequest;
use App\Http\Requests\Admin\BlogUpdateRequest;
use App\Repositories\BlogCategoryRepository;
use App\Repositories\BlogRepository;
use App\Repositories\BlogTagRepository;

class BlogController extends Controller
{
    protected $blogRepository;
    protected $blogCategoryRepository;
    protected $blogTagRepository;

    public function __construct(
        BlogRepository $blogRepository,
        BlogCategoryRepository $blogCategoryRepository,
        BlogTagRepository $blogTagRepository
    ) {
        $this->blogRepository = $blogRepository;
        $this->blogCategoryRepository = $blogCategoryRepository;
        $this->blogTagRepository = $blogTagRepository;
    }

    public function index()
    {
        $blogs = $this->blogRepository->getBlogsWithRelations();

        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        $categories = $this->blogCategoryRepository->orderBy('name', 'asc')->all();
        $tags = $this->blogTagRepository->orderBy('name', 'asc')->all();

        return view('admin.blogs.create', compact('categories', 'tags'));
    }

    public function store(BlogStoreRequest $request)
    {
        $this->blogRepository->createBlog($request->validated());

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog created successfully.');
    }

    public function edit($id)
    {
        $blog = $this->blogRepository->with(['categories', 'tags'])->find($id);
        $categories = $this->blogCategoryRepository->orderBy('name', 'asc')->all();
        $tags = $this->blogTagRepository->orderBy('name', 'asc')->all();

        return view('admin.blogs.edit', compact('blog', 'categories', 'tags'));
    }

    public function update(BlogUpdateRequest $request, $id)
    {
        $this->blogRepository->updateBlog($request->validated(), $id);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog updated successfully.');
    }

    public function destroy($id)
    {
        $this->blogRepository->deleteBlog($id);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog deleted successfully.');
    }
}
