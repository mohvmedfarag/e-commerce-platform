<?php

namespace App\Repositories\Dashboard;

use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryRepository
{
    public function categories(?string $keyword = null)
    {
        $query = Category::withCount('products');

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name->en', 'like', "%{$keyword}%")
                ->orWhere('name->ar', 'like', "%{$keyword}%");
            });
        }

        return $query->paginate(10);
    }

    public function parentCategories($keyword = null)
    {
        $query = Category::whereNull('parent_id')->with('children')->withCount('products');

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name->en', 'like', "%{$keyword}%")
                ->orWhere('name->ar', 'like', "%{$keyword}%");
            });
        }

        return $query->paginate(10);
    }

    public function getCategory(Category $category)
    {
        return $category;
    }

    public function create(array $data)
    {
        if(isset($data['icon'])){
            $data['icon'] = Storage::disk('public')->put('categories', $data['icon']);
        }
        $data['slug'] = Str::slug($data['name']['en']);
        return Category::create($data);
    }

    public function update(Category $category, array $data)
    {
        if(isset($data['icon'])){
            Storage::disk('public')->delete($category->icon);
            $data['icon'] = Storage::disk('public')->put('categories', $data['icon']);
        }
        $data['slug'] = Str::slug($data['name']['en']);
        $category->update($data);
        return $category;
    }

    public function delete($id)
    {
        $category = $this->getCategory($id);
        return $category->delete();
    }

    public function changeStatus($id)
    {
        $category = $this->getCategory($id);
        $category->status = !$category->status;
        $category->save();
        return $category;
    }

    public function parentCategoriesList()
    {
        return Category::whereNull('parent_id')->get(['name', 'id']);
    }
}
