<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Services\Dashboard\ProductService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function __construct(private ProductService $productService)
    {
        $this->middleware('can:products');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $locale = in_array(app()->getLocale(), ['ar', 'en'], true)
            ? app()->getLocale()
            : 'en';

        $products = Product::query()
            ->with(['category', 'brand'])
            ->when($request->filled('keyword'), function ($query) use ($request) {
                $keyword = $request->string('keyword')->trim()->toString();

                $query->where(function ($query) use ($keyword) {
                    $query->where('name', 'like', "%{$keyword}%")
                        ->orWhere('sku', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->filled('brand_id'), fn ($query) => $query->where('brand_id', $request->integer('brand_id')))
            ->when($request->filled('type'), fn ($query) => $query->where('has_variants', $request->input('type') === 'variant'))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->boolean('status')))
            ->when($request->filled('stock'), function ($query) use ($request) {
                if ($request->input('stock') === 'in_stock') {
                    $query->where('available_in_stock', true);
                }

                if ($request->input('stock') === 'out_of_stock') {
                    $query->where('available_in_stock', false);
                }
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('dashboard.products.index', [
            'products' => $products,
            'categories' => Category::query()->orderBy("name->{$locale}")->get(),
            'brands' => Brand::query()->orderBy("name->{$locale}")->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('dashboard.products.create', compact('categories', 'brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load([
            'category',
            'brand',
            'variants.attributeValues.attribute',
            'images',
        ]);

        return view('dashboard.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $product->load(['variants.attributeValues.attribute', 'images']);

        return view('dashboard.products.edit', [
            'product' => $product,
            'categories' => Category::all(),
            'brands' => Brand::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'desc' => ['nullable', 'string'],
            'small_desc' => ['nullable', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['required', 'exists:brands,id'],
            'has_discount' => ['boolean'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'start_discount' => ['nullable', 'date'],
            'end_discount' => ['nullable', 'date', 'after_or_equal:start_discount'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];

        if ($product->has_variants) {
            $rules += [
                'variants' => ['required', 'array', 'min:1'],
                'variants.*.id' => [
                    'required',
                    Rule::exists('product_variants', 'id')->where('product_id', $product->id),
                ],
                'variants.*.price' => ['required', 'numeric', 'min:0'],
                'variants.*.stock' => ['required', 'integer', 'min:0'],
            ];
        } else {
            $rules += [
                'price' => ['required', 'numeric', 'min:0'],
                'quantity' => ['required', 'integer', 'min:0'],
                'manage_stock' => ['boolean'],
            ];
        }

        $this->productService->updateProduct($product, $request->validate($rules));

        return redirect()->route('dashboard.products.show', $product)
            ->with('success', __('dashboard.success_msg'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $this->productService->deleteProduct($product);

        return redirect()->route('dashboard.products.index')->with('success', __('dashboard.success_msg'));
    }

    public function changeStatus(Product $product)
    {
        $product = $this->productService->toggleProductStatus($product);

        return response()->json([
            'status' => true,
            'message' => __('dashboard.success_msg'),
            'product' => $product,
        ]);
    }
}
