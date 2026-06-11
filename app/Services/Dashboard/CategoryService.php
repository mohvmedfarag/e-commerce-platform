<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\CategoryRepository;

class CategoryService
{
    private $categoryRepository;
    /**
     * Create a new class instance.
     */
    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function categories($keyword = null)
    {
        return $this->categoryRepository->categories($keyword);
    }

    public function parentCategories($keyword = null)
    {
        return $this->categoryRepository->parentCategories($keyword);
    }

    public function getCategory($id)
    {
        return $this->categoryRepository->getCategory($id);
    }

    public function create(array $data)
    {
        return $this->categoryRepository->create($data);
    }

    public function update($id, array $data)
    {
        return $this->categoryRepository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->categoryRepository->delete($id);
    }

    public function changeStatus($id)
    {
        return $this->categoryRepository->changeStatus($id);
    }

    public function parentCategoriesList()
    {
        return $this->categoryRepository->parentCategoriesList();
    }
}
