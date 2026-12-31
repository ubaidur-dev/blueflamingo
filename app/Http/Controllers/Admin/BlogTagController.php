<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogTagStoreRequest;
use App\Http\Requests\Admin\BlogTagUpdateRequest;
use App\Repositories\BlogTagRepository;

class BlogTagController extends Controller
{
    protected $blogTagRepository;

    public function __construct(BlogTagRepository $blogTagRepository)
    {
        $this->blogTagRepository = $blogTagRepository;
    }

    public function index()
    {
        $blogTags = $this->blogTagRepository->orderBy('name', 'asc')->all();

        return view('admin.blog-tags.index', compact('blogTags'));
    }

    public function create()
    {
        return view('admin.blog-tags.create');
    }

    public function store(BlogTagStoreRequest $request)
    {
        $this->blogTagRepository->createTag($request->validated());

        return redirect()->route('admin.blog-tags.index')
            ->with('success', 'Blog tag created successfully.');
    }

    public function edit($id)
    {
        $blogTag = $this->blogTagRepository->find($id);

        return view('admin.blog-tags.edit', compact('blogTag'));
    }

    public function update(BlogTagUpdateRequest $request, $id)
    {
        $this->blogTagRepository->updateTag($request->validated(), $id);

        return redirect()->route('admin.blog-tags.index')
            ->with('success', 'Blog tag updated successfully.');
    }

    public function destroy($id)
    {
        $this->blogTagRepository->delete($id);

        return redirect()->route('admin.blog-tags.index')
            ->with('success', 'Blog tag deleted successfully.');
    }
}
