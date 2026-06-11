<?php

namespace App\Http\Controllers\Dashboard;

use App\Exports\CategoriesExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Services\Dashboard\CategoryService;
use Maatwebsite\Excel\Facades\Excel;

class CategoryController extends Controller
{
    private $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->middleware('can:categories');
        $this->categoryService = $categoryService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $keyword = request()->query('keyword');
        $parentCategories = $this->categoryService->parentCategories($keyword);
        return view('dashboard.categories.index', compact('parentCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = $this->categoryService->categories();
        return view('dashboard.categories.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        try {

            $this->categoryService->create($request->validated());

            return redirect()->route('dashboard.categories.index')->with('success', __('dashboard.success_msg'));

        } catch (\Exception $e) {

            return redirect()->back()->withInput()->with('error', __('dashboard.error_msg'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $categories = $this->categoryService->parentCategoriesList();
        return view('dashboard.categories.edit', compact('category', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, Category $category)
    {
        try {

            $data = $request->validated();

            $this->categoryService->update($category, $data);

            return redirect()->back()->with('success', __('dashboard.success_msg'));

        } catch (\Exception $e) {

            return redirect()->back()->withInput()->with('error', __('dashboard.error_msg'));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        try {
            $this->categoryService->delete($category);

            return response()->json([
                'status' => true,
                'message' => __('dashboard.success_msg'),
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => __('dashboard.error_msg'),
            ]);
        }
    }

    public function changeStatus(Category $category)
    {
        try {
            $this->categoryService->changeStatus($category);

            return response()->json([
                'status' => true,
                'message' => __('dashboard.success_msg'),
                'category' => $category,
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => __('dashboard.error_msg'),
            ]);
        }
    }

    public function export()
    {
        return Excel::download(
            new CategoriesExport,
            'categories.xlsx'
        );
    }
}
