<?php

namespace App\Repositories;

use App\Models\BlogTag;
use Prettus\Repository\Eloquent\BaseRepository;
use Illuminate\Support\Str;

class BlogTagRepositoryEloquent extends BaseRepository implements BlogTagRepository
{
    public function model()
    {
        return BlogTag::class;
    }

    public function createTag(array $data)
    {
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['name']);
        }

        return parent::create($data);
    }

    public function updateTag(array $data, $id)
    {
        $tag = $this->find($id);

        if (empty($data['slug']) && $data['name'] !== $tag->name) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $tag->id);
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
        $query = BlogTag::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}
