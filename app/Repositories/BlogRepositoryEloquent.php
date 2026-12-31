<?php

namespace App\Repositories;

use App\Models\Blog;
use Prettus\Repository\Eloquent\BaseRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogRepositoryEloquent extends BaseRepository implements BlogRepository
{
    public function model()
    {
        return Blog::class;
    }

    public function createBlog(array $data)
    {
        return DB::transaction(function () use ($data) {
            if (empty($data['slug'])) {
                $data['slug'] = $this->generateUniqueSlug($data['title']);
            }

            $blog = parent::create($data);

            if (isset($data['categories'])) {
                $blog->categories()->sync($data['categories']);
            }

            if (isset($data['tags'])) {
                $blog->tags()->sync($data['tags']);
            }

            if (request()->hasFile('featured_image')) {
                $blog->clearMediaCollection('blogs');
                $blog->addMediaFromRequest('featured_image')->toMediaCollection('blogs');
            }

            return $blog;
        });
    }

    public function updateBlog(array $data, $id)
    {
        return DB::transaction(function () use ($data, $id) {
            $blog = $this->find($id);

            if (empty($data['slug']) && $data['title'] !== $blog->title) {
                $data['slug'] = $this->generateUniqueSlug($data['title'], $blog->id);
            }

            $blog = parent::update($data, $id);

            if (isset($data['categories'])) {
                $blog->categories()->sync($data['categories']);
            }

            if (isset($data['tags'])) {
                $blog->tags()->sync($data['tags']);
            }

            if (request()->hasFile('featured_image')) {
                $blog->clearMediaCollection('blogs');
                $blog->addMediaFromRequest('featured_image')->toMediaCollection('blogs');
            }

            return $blog;
        });
    }

    public function deleteBlog($id)
    {
        return DB::transaction(function () use ($id) {
            $blog = $this->find($id);
            $blog->clearMediaCollection('blogs');
            $blog->categories()->detach();
            $blog->tags()->detach();

            return parent::delete($id);
        });
    }

    public function getBlogsWithRelations()
    {
        return $this->model->with(['categories', 'tags', 'media'])->latest('published_at')->get();
    }

    private function generateUniqueSlug(string $title, $excludeId = null): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $count = 1;

        while ($this->slugExists($slug, $excludeId)) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }

    private function slugExists(string $slug, $excludeId = null): bool
    {
        $query = Blog::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}
