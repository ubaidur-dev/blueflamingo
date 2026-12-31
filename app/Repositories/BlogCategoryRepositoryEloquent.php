<?php

namespace App\Repositories;

use App\Models\BlogCategory;
use Prettus\Repository\Eloquent\BaseRepository;
use Illuminate\Support\Str;

class BlogCategoryRepositoryEloquent extends BaseRepository implements BlogCategoryRepository
{
    public function model()
    {
        return BlogCategory::class;
    }

    public function createCategory(array $data)
    {
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['name']);
        }

        return parent::create($data);
    }

    public function updateCategory(array $data, $id)
    {
        $category = $this->find($id);

        if (empty($data['slug']) && $data['name'] !== $category->name) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $category->id);
        }

        return parent::update($data, $id);
    }

    private function generateUniqueSlug(string $name, $excludeId = null): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 1;

        while ($this->slugExists($slug, $excludeId)) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }

    private function slugExists(string $slug, $excludeId = null): bool
    {
        $query = BlogCategory::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}
