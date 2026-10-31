<?php

use Livewire\Component;
use App\Services\Dashboard\ProductService;
use Livewire\WithFileUploads;

new class extends Component {
    use WithFileUploads;

    public int $currentStep = 1;
    public string $name = '';
    public string $desc = '';
    public string $small_desc = '';

    public $category_id = '';
    public $brand_id = '';

    public $price = '';
    public $quantity = '';
    public bool $manage_stock = true;

    public bool $has_discount = false;
    public $discount = '';
    public $start_discount = '';
    public $end_discount = '';
    public array $images = [];

    public function createProduct(ProductService $productService)
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'desc' => ['nullable', 'string'],
            'small_desc' => ['nullable', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['required', 'exists:brands,id'],

            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],

            'has_discount' => ['boolean'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'start_discount' => ['nullable', 'date'],
            'end_discount' => ['nullable', 'date', 'after_or_equal:start_discount'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $product = $productService->createSimpleProduct([
            'name' => $this->name,
            'desc' => $this->desc,
            'small_desc' => $this->small_desc,
            'category_id' => $this->category_id,
            'brand_id' => $this->brand_id,

            'price' => $this->price,
            'quantity' => $this->quantity,
            'manage_stock' => $this->manage_stock,

            'has_discount' => $this->has_discount,
            'discount' => $this->discount,
            'start_discount' => $this->start_discount,
            'end_discount' => $this->end_discount,
            'images' => $this->images,
        ]);

        return redirect()->route('dashboard.products.index')->with('success', __('dashboard.success_msg'));
    }

    public function nextStep()
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'name' => ['required', 'string', 'max:255'],
                'desc' => ['nullable', 'string'],
                'small_desc' => ['nullable', 'string'],
                'category_id' => ['required', 'exists:categories,id'],
                'brand_id' => ['required', 'exists:brands,id'],
            ]);

            $this->currentStep = 2;

            return;
        }

        if ($this->currentStep === 2) {
            $rules = [
                'price' => ['required', 'numeric', 'min:0'],
                'quantity' => ['required', 'integer', 'min:0'],
                'manage_stock' => ['boolean'],
            ];

            if ($this->has_discount) {
                $rules = array_merge($rules, [
                    'discount' => ['required', 'numeric', 'min:0'],
                    'start_discount' => ['required', 'date'],
                    'end_discount' => ['required', 'date', 'after_or_equal:start_discount'],
                ]);
            }

            $this->validate($rules);

            $this->currentStep = 3;

            return;
        }
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function render()
    {
        return view('components.dashboard.products.create-simple-product', [
            'categories' => \App\Models\Category::all(),
            'brands' => \App\Models\Brand::all(),
        ]);
    }
};
?>

<div>

    {{-- Steps --}}
    <div class="mb-4">
        <div class="row">

            {{-- Step 1 --}}
            <div class="col-md-4 text-center">
                <div class="rounded-circle d-inline-flex
            align-items-center justify-content-center
            {{ $currentStep >= 1 ? 'bg-primary text-white' : 'bg-light' }}"
                    style="width:45px;height:45px;">1
                </div>
                <div class="mt-1"> <strong>Basic Information</strong> </div>
            </div>

            {{-- Step 2 --}}
            <div class="col-md-4 text-center">
                <div class="rounded-circle d-inline-flex
            align-items-center justify-content-center
            {{ $currentStep >= 2 ? 'bg-primary text-white' : 'bg-light' }}"
                    style="width:45px;height:45px;">2
                </div>
                <div class="mt-1"> <strong>Price & Inventory</strong> </div>
            </div>

            {{-- Step 3 --}}
            <div class="col-md-4 text-center">
                <div class="rounded-circle d-inline-flex
            align-items-center justify-content-center
            {{ $currentStep >= 3 ? 'bg-success text-white' : 'bg-light' }}"
                    style="width:45px;height:45px;">3
                </div>
                <div class="mt-1"> <strong>Review</strong> </div>
            </div>
        </div>
    </div>

    {{-- Progress --}}
    <div class="progress mb-4">
        <div class="progress-bar" style="width: {{ (($currentStep - 1) / 2) * 100 }}%;"></div>
    </div>


    {{-- ===================================================== --}}
    {{-- STEP 1 - Basic Information --}}
    {{-- ===================================================== --}}
    @if ($currentStep === 1)

        <div class="card border-info">
            <div class="card-header">
                <h4 class="card-title"> Basic Information</h4>
            </div>

            <div class="card-body">

                {{-- Name --}}
                <div class="form-group">

                    <label> Product Name </label>

                    <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name"
                        placeholder="Enter product name">

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                {{-- desc --}}
                <div class="form-group">

                    <label> desc </label>

                    <textarea rows="5" class="form-control @error('desc') is-invalid @enderror" wire:model="desc"
                        placeholder="Enter product desc"></textarea>

                    @error('desc')
                        <div class="invalid-feedback"> {{ $message }} </div>
                    @enderror
                </div>

                {{-- small desc --}}
                <div class="form-group">

                    <label> small desc </label>

                    <textarea rows="3" class="form-control @error('small_desc') is-invalid @enderror" wire:model="small_desc"
                        placeholder="Enter product small desc"></textarea>

                    @error('small_desc')
                        <div class="invalid-feedback"> {{ $message }} </div>
                    @enderror
                </div>

                {{-- Category --}}
                <div class="form-group">

                    <label> Category </label>

                    <select class="form-control @error('category_id') is-invalid @enderror" wire:model="category_id">

                        <option value=""> Select Category </option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"> {{ $category->translated_name }} </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                {{-- Brand --}}
                <div class="form-group">

                    <label> Brand </label>

                    <select class="form-control @error('brand_id') is-invalid @enderror" wire:model="brand_id">

                        <option value=""> Select Brand </option>

                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}"> {{ $brand->translated_name }}</option>
                        @endforeach
                    </select>
                    @error('brand_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Product Images</label>
                    <input type="file" class="form-control @error('images.*') is-invalid @enderror"
                        wire:model="images" multiple accept="image/jpeg,image/png,image/webp">
                    <small class="form-text text-muted">You can upload up to 10 images, 5 MB each.</small>
                    @error('images')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                    @error('images.*')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    @if (count($images) > 0)
                        <div class="d-flex flex-wrap mt-2">
                            @foreach ($images as $image)
                                <img src="{{ $image->temporaryUrl() }}" alt="Product image" width="80"
                                    height="80" class="rounded mr-2 mb-2" style="object-fit: cover;">
                            @endforeach
                        </div>
                    @endif
                </div>


                {{-- Next --}}
                <div class="text-right">
                    <button type="button" class="btn btn-primary" wire:click="nextStep">
                        Next Step
                        <i class="la la-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ===================================================== --}}
    {{-- STEP 2 - PRICE & INVENTORY --}}
    {{-- ===================================================== --}}

    @if ($currentStep === 2)

        <div class="card border-info">

            <div class="card-header">
                <h4 class="card-title">
                    Price & Inventory
                </h4>
            </div>

            <div class="card-body">

                {{-- ========================================= --}}
                {{-- PRICE & QUANTITY --}}
                {{-- ========================================= --}}

                <div class="card border-primary">

                    <div class="card-header">
                        <h5 class="mb-0">
                            Product Price & Stock
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="row">

                            {{-- Price --}}
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>
                                        Price
                                    </label>

                                    <input type="number" step="0.01"
                                        class="form-control @error('price') is-invalid @enderror" wire:model="price"
                                        placeholder="Enter product price">

                                    @error('price')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- Quantity --}}
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>
                                        Quantity
                                    </label>

                                    <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                                        wire:model="quantity" placeholder="Enter product quantity">

                                    @error('quantity')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>


                        {{-- Manage Stock --}}
                        <div class="form-group">

                            <label class="font-weight-bold">
                                Manage Stock
                            </label>

                            <div>

                                <label class="mr-3">

                                    <input type="radio" value="1" wire:model.boolean="manage_stock">

                                    Yes

                                </label>


                                <label>

                                    <input type="radio" value="0" wire:model.boolean="manage_stock">

                                    No

                                </label>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- ========================================= --}}
                {{-- DISCOUNT --}}
                {{-- ========================================= --}}

                <div class="card border-warning mt-3">

                    <div class="card-header">

                        <h5 class="mb-0">
                            Discount
                        </h5>

                    </div>

                    <div class="card-body">

                        {{-- Has Discount --}}
                        <div class="form-group">

                            <label class="font-weight-bold">
                                Does this product have a discount?
                            </label>

                            <div>

                                <label class="mr-3">

                                    <input type="radio" value="1" wire:model.boolean.live="has_discount">

                                    Yes

                                </label>


                                <label>

                                    <input type="radio" value="0" wire:model.boolean.live="has_discount">

                                    No

                                </label>

                            </div>

                        </div>


                        {{-- Discount Fields --}}
                        @if ($has_discount)
                            <hr>

                            <div class="row">

                                {{-- Discount --}}
                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label>
                                            Discount
                                        </label>

                                        <input type="number" step="0.01"
                                            class="form-control @error('discount') is-invalid @enderror"
                                            wire:model="discount" placeholder="Enter discount">

                                        @error('discount')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                </div>


                                {{-- Start Discount --}}
                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label>
                                            Start Discount
                                        </label>

                                        <input type="datetime-local"
                                            class="form-control @error('start_discount') is-invalid @enderror"
                                            wire:model="start_discount">

                                        @error('start_discount')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                </div>


                                {{-- End Discount --}}
                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label>
                                            End Discount
                                        </label>

                                        <input type="datetime-local"
                                            class="form-control @error('end_discount') is-invalid @enderror"
                                            wire:model="end_discount">

                                        @error('end_discount')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                </div>

                            </div>
                        @endif

                    </div>

                </div>


                {{-- ========================================= --}}
                {{-- NAVIGATION --}}
                {{-- ========================================= --}}

                <div class="d-flex justify-content-between mt-4">

                    {{-- Back --}}
                    <button type="button" class="btn btn-warning" wire:click="previousStep">

                        <i class="la la-arrow-left"></i>

                        Back

                    </button>


                    {{-- Next --}}
                    <button type="button" class="btn btn-primary" wire:click="nextStep">

                        Next Step

                        <i class="la la-arrow-right"></i>

                    </button>

                </div>

            </div>

        </div>

    @endif

    {{-- ===================================================== --}}
    {{-- STEP 3 - REVIEW --}}
    {{-- ===================================================== --}}

    @if ($currentStep === 3)

        <div class="card border-success">

            <div class="card-header">
                <h4 class="card-title">
                    Review Product
                </h4>
            </div>

            <div class="card-body">

                <p class="text-muted mb-4">
                    Please review the product information before creating it.
                </p>


                {{-- ========================================= --}}
                {{-- BASIC INFORMATION --}}
                {{-- ========================================= --}}

                <div class="card border-info mb-4">

                    <div class="card-header">
                        <h5 class="mb-0">
                            Basic Information
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-bordered mb-0">

                                <tbody>

                                    <tr>
                                        <th style="width: 30%;">
                                            Product Name
                                        </th>

                                        <td>
                                            {{ $name }}
                                        </td>
                                    </tr>


                                    <tr>
                                        <th>
                                            desc
                                        </th>

                                        <td>
                                            {{ $desc }}
                                        </td>
                                    </tr>


                                    <tr>
                                        <th>
                                            Category
                                        </th>

                                        <td>
                                            {{ $categories->firstWhere('id', $category_id)?->translated_name ?? '-' }}
                                        </td>
                                    </tr>


                                    <tr>
                                        <th>
                                            Brand
                                        </th>

                                        <td>
                                            {{ $brands->firstWhere('id', $brand_id)?->translated_name ?? '-' }}
                                        </td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>


                {{-- ========================================= --}}
                {{-- PRICE & INVENTORY --}}
                {{-- ========================================= --}}

                <div class="card border-primary">

                    <div class="card-header">
                        <h5 class="mb-0">
                            Price & Inventory
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-bordered mb-0">

                                <tbody>

                                    <tr>
                                        <th style="width: 30%;">
                                            Price
                                        </th>

                                        <td>
                                            {{ $price }}
                                        </td>
                                    </tr>


                                    <tr>
                                        <th>
                                            Quantity
                                        </th>

                                        <td>
                                            {{ $quantity }}
                                        </td>
                                    </tr>


                                    <tr>
                                        <th>
                                            Manage Stock
                                        </th>

                                        <td>

                                            @if ($manage_stock)
                                                <span class="badge badge-success">
                                                    Yes
                                                </span>
                                            @else
                                                <span class="badge badge-secondary">
                                                    No
                                                </span>
                                            @endif

                                        </td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>


                {{-- ========================================= --}}
                {{-- NAVIGATION --}}
                {{-- ========================================= --}}

                <div class="d-flex justify-content-between mt-4">

                    <button type="button" class="btn btn-warning" wire:click="previousStep">

                        <i class="la la-arrow-left"></i>

                        Back

                    </button>


                    <button type="button" class="btn btn-success" wire:click="createProduct"
                        wire:loading.attr="disabled">

                        <span wire:loading.remove wire:target="createProduct">

                            <i class="la la-check"></i>

                            Confirm & Create Product

                        </span>


                        <span wire:loading wire:target="createProduct">

                            Creating...

                        </span>

                    </button>

                </div>

            </div>

        </div>
    @endif
</div>
