<?php

namespace App\Models;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasSlug;
    
    protected $guarded = ['id'];

    public function parent(){
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public static function forSelection(?string $type = null): Collection
    {
        $query = static::query()->select(['id', 'name', 'type', 'parent_id', 'order'])->orderBy('order')->orderBy('name');

        if($type !== null) {
            $query->where('type', $type);
        }

        $categories = $query->get();

        $categoriesById = $categories->keyBy('id');

        $categories->each(fn (self $category) => $category->setRelation(
            'parent',
            $categoriesById->get($category->parent_id),
        ));

        return $categories;
    }

    public static function treeRootsForType(string $type): Collection
    {
        return static::query()
            ->where('type', $type)
            ->where(function ($query) use ($type) {
                $query->whereNull('parent_id')
                    ->orWhereHas('parent', fn ($parentQuery) => $parentQuery->where('type', '!=', $type));
            })
            ->with(['children' => fn($q) => $q->orderBy('order')->orderBy('name')])
            ->orderBy('order')
            ->orderBy('name')
            ->get();
    }

    public static function forSelectionExceptSubtree(self $category): Collection
    {
        $categories = static::forSelection($category->type);
        $excludedIds = [$category->getKey()];
        $parentIds = $excludedIds;

        while ($parentIds !== []) {
            $parentIds = $categories->whereIn('parent_id', $parentIds)->pluck('id')->reject(fn ($id) => in_array($id, $excludedIds, true))->all();
            $excludedIds = [...$excludedIds, ...$parentIds];
        }

        return $categories->reject(
            fn (self $candidate) => in_array($candidate->getKey(), $excludedIds, true),
        );
    }

    public function getFullNameAttribute(): string
    {
        $names = [$this->name];
        $parent = $this->parent;

        while ($parent) {
            array_unshift($names, $parent->name);
            $parent = $parent->parent;
        }

        return implode(' › ', $names);
    }

    public function children(){
        return $this->hasMany(Category::class, 'parent_id')->orderBy('order')->orderBy('name');
    }

    public function posts(){
        return $this->belongsToMany(Post::class);
    }

    public function products(){
        return $this->belongsToMany(Product::class);
    }

    public function descendants(){
        $descendants = collect();

        foreach($this->children as $child){
            $descendants->push($child);

            $descendants = $descendants->merge($child->descendants());
        }
        return $descendants;
    }

    public function isValidParent(Category $parent): bool{
        return !$this->descendants()->pluck('id')->push($this->id)->contains($parent->id);
    }
}
