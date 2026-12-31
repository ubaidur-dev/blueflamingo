<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogCategoryStoreRequest;
use App\Http\Requests\Admin\BlogCategoryUpdateRequest;
use App\Repositories\BlogCategoryRepository;

class BlogCategoryController extends Controller
{
    protected $blogCategoryRepository;

    public function __construct(BlogCategoryRepository $blogCategoryRepository)
    {
        $this->blogCategoryRepository = $blogCategoryRepository;
    }

    public function index()
    {
        $blogCategories = $this->blogCategoryRepository->orderBy('name', 'asc')->all();

        return view('admin.blog-categories.index', compact('blogCategories'));
    }

    public function create()
    {
        return view('admin.blog-categories.create');
    }

    public function store(BlogCategoryStoreRequest $request)
    {
        $this->blogCategoryRepository->createCategory($request->validated());

        return redirect()->route('admin.blog-categories.index')
            ->with('success', 'Blog category created successfully.');
    }

    public function edit($id)
    {
        $blogCategory = $this->blogCategoryRepository->find($id);

        return view('admin.blog-categories.edit', compact('blogCategory'));
    }

    public function update(BlogCategoryUpdateRequest $request, $id)
    {
        $this->blogCategoryRepository->updateCategory($request->validated(), $id);

        return redirect()->route('admin.blog-categories.index')
            ->with('success', 'Blog category updated successfully.');
    }

    public function destroy($id)
    {
        $this->blogCategoryRepository->delete($id);

        return redirect()->route('admin.blog-categories.index')
            ->with('success', 'Blog category deleted successfully.');
    }
}
