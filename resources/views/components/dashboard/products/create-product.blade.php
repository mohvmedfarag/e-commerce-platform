<?php

use Livewire\Component;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Attribute;
use App\Models\AttributeValue;

new class extends Component {
    public int $currentStep = 1;

    /*
    |--------------------------------------------------------------------------
    | Step 1 - Basic Information
    |--------------------------------------------------------------------------
    */

    public string $name = '';

    public string $description = '';

    public $category_id = '';

    public $brand_id = '';

    public bool $has_discount = false;

    public bool $has_variants = false;

    public array $variants = [];

    /*
    |--------------------------------------------------------------------------
    | Step 2 - Pricing & Inventory
    |--------------------------------------------------------------------------
    */

    public $price = '';

    public $quantity = '';

    public bool $manage_stock = true;

    public $discount = '';

    public $start_discount = '';

    public $end_discount = '';

    /*
    |--------------------------------------------------------------------------
    | Variant Attributes
    |--------------------------------------------------------------------------
    */

    public array $selectedAttributes = [];

    /*
    |--------------------------------------------------------------------------
    | Step 1
    |--------------------------------------------------------------------------
    */

    public function nextStep()
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'name' => ['required', 'string', 'max:255'],

                'description' => ['required', 'string'],

                'category_id' => ['required', 'exists:categories,id'],

                'brand_id' => ['required', 'exists:brands,id'],

                'has_discount' => ['boolean'],

                'has_variants' => ['boolean'],
            ]);

            $this->currentStep = 2;

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Step 2
        |--------------------------------------------------------------------------
        */

        if ($this->currentStep === 2) {
            $rules = [];

            /*
            |--------------------------------------------------------------------------
            | Discount
            |--------------------------------------------------------------------------
            */

            if ($this->has_discount) {
                $rules = array_merge($rules, [
                    'discount' => ['required', 'numeric', 'min:0'],

                    'start_discount' => ['required', 'date'],

                    'end_discount' => ['required', 'date', 'after_or_equal:start_discount'],
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Product without variants
            |--------------------------------------------------------------------------
            */

            if (!$this->has_variants) {
                $rules = array_merge($rules, [
                    'price' => ['required', 'numeric', 'min:0'],

                    'quantity' => ['required', 'integer', 'min:0'],

                    'manage_stock' => ['boolean'],
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Product with variants
            |--------------------------------------------------------------------------
            */

            if ($this->has_variants) {
                $this->generateVariants();

                $rules['selectedAttributes'] = ['required', 'array', 'min:1'];

                $rules['variants'] = ['required', 'array', 'min:1'];

                $rules['variants.*.price'] = ['required', 'numeric', 'min:0'];

                $rules['variants.*.stock'] = ['required', 'integer', 'min:0'];
            }

            $this->validate($rules);

            $this->currentStep = 3;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Previous Step
    |--------------------------------------------------------------------------
    */

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Create Product
    |--------------------------------------------------------------------------
    */

    public function createProduct()
    {
        // هنكمل عملية الـ create بعد ما نحدد
        // شكل الـ variants النهائي.

        dd([
            'name' => $this->name,
            'description' => $this->description,
            'category_id' => $this->category_id,
            'brand_id' => $this->brand_id,

            'has_discount' => $this->has_discount,
            'discount' => $this->discount,
            'start_discount' => $this->start_discount,
            'end_discount' => $this->end_discount,

            'has_variants' => $this->has_variants,

            'price' => $this->price,
            'quantity' => $this->quantity,
            'manage_stock' => $this->manage_stock,

            'selectedAttributes' => $this->selectedAttributes,
        ]);
    }

    public function generateVariants()
    {
        $selectedValues = AttributeValue::with('attribute')->whereIn('id', $this->selectedAttributes)->get()->groupBy('attribute_id');

        if ($selectedValues->isEmpty()) {
            $this->variants = [];

            return;
        }

        $groups = $selectedValues
            ->values()
            ->map(
                fn($values) => $values
                    ->map(
                        fn($value) => [
                            'attribute_id' => $value->attribute_id,
                            'attribute_value_id' => $value->id,
                            'attribute_name' => $value->attribute->translated_name,
                            'value' => $value->translated_value,
                        ],
                    )
                    ->values()
                    ->toArray(),
            )
            ->toArray();

        $combinations = [[]];

        foreach ($groups as $group) {
            $newCombinations = [];

            foreach ($combinations as $combination) {
                foreach ($group as $item) {
                    $newCombinations[] = [...$combination, $item];
                }
            }

            $combinations = $newCombinations;
        }

        $this->variants = collect($combinations)
            ->map(function ($combination) {
                return [
                    'attributes' => $combination,
                    'price' => '',
                    'stock' => '',
                ];
            })
            ->toArray();
    }

    /*
    |--------------------------------------------------------------------------
    | Render
    |--------------------------------------------------------------------------
    */

    public function render()
    {
        return view('components.dashboard.products.create-product', [
            'categories' => Category::all(),
            'brands' => Brand::all(),
            'productAttributes' => Attribute::with('values')->get(),
        ]);
    }
};
?>


<div>

    {{-- ===================================================== --}}
    {{-- STEPS --}}
    {{-- ===================================================== --}}

    <div class="mb-4">

        <div class="row">

            {{-- Step 1 --}}
            <div class="col-md-4 text-center">

                <div class="rounded-circle d-inline-flex align-items-center justify-content-center
                    {{ $currentStep >= 1 ? 'bg-primary text-white' : 'bg-light' }}"
                    style="width:45px;height:45px;">

                    1

                </div>

                <div class="mt-1">
                    <strong>Basic Information</strong>
                </div>

            </div>


            {{-- Step 2 --}}
            <div class="col-md-4 text-center">

                <div class="rounded-circle d-inline-flex align-items-center justify-content-center
                    {{ $currentStep >= 2 ? 'bg-primary text-white' : 'bg-light' }}"
                    style="width:45px;height:45px;">

                    2

                </div>

                <div class="mt-1">
                    <strong>Pricing & Inventory</strong>
                </div>

            </div>


            {{-- Step 3 --}}
            <div class="col-md-4 text-center">

                <div class="rounded-circle d-inline-flex align-items-center justify-content-center
                    {{ $currentStep >= 3 ? 'bg-success text-white' : 'bg-light' }}"
                    style="width:45px;height:45px;">

                    3

                </div>

                <div class="mt-1">
                    <strong>Review</strong>
                </div>

            </div>

        </div>

    </div>


    {{-- Progress --}}
    <div class="progress mb-4">

        <div class="progress-bar" style="width: {{ (($currentStep - 1) / 2) * 100 }}%;">
        </div>

    </div>


    {{-- ===================================================== --}}
    {{-- STEP 1 --}}
    {{-- ===================================================== --}}

    @if ($currentStep === 1)

        <div class="card border-info">

            <div class="card-header">
                <h4 class="card-title">Product Information</h4>
            </div>

            <div class="card-body">

                {{-- Name --}}
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name"
                        placeholder="Enter product name">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="form-group">
                    <label>Description</label>
                    <textarea rows="5" class="form-control @error('description') is-invalid @enderror" wire:model="description"
                        placeholder="Enter product description"></textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Category & Brand --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Category</label>
                            <select class="form-control @error('category_id') is-invalid @enderror"
                                wire:model="category_id">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->translated_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Brand</label>
                            <select class="form-control @error('brand_id') is-invalid @enderror" wire:model="brand_id">
                                <option value="">Select Brand</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}">
                                        {{ $brand->translated_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('brand_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr>

                {{-- Has Discount --}}
                <div class="form-group">
                    <label>Does this product have discount?</label>
                    <div>
                        <label class="mr-3">
                            <input type="radio" value="1" wire:model.live="has_discount"> Yes
                        </label>
                        <label>
                            <input type="radio" value="0" wire:model.live="has_discount"> No
                        </label>
                    </div>
                </div>

                {{-- Has Variants --}}
                <div class="form-group">
                    <label class="font-weight-bold">
                        Does this product have variants?
                    </label>

                    <div>
                        <label class="mr-3">
                            <input type="radio" value="1" wire:model.boolean.live="has_variants">
                            Yes
                        </label>

                        <label>
                            <input type="radio" wire:model.boolean.live="has_variants" value="0">
                            No
                        </label>
                    </div>
                </div>

                <div class="text-right">
                    <button type="button" class="btn btn-primary" wire:click="nextStep">
                        Next Step <i class="la la-arrow-right"></i>
                    </button>
                </div>

            </div>

        </div>

    @endif


    {{-- ===================================================== --}}
    {{-- STEP 2 --}}
    {{-- ===================================================== --}}

    @if ($currentStep === 2)

        <div class="card border-info">

            <div class="card-header">
                <h4 class="card-title">Pricing & Inventory</h4>
            </div>

            <div class="card-body">

                {{-- ========================================= --}}
                {{-- DISCOUNT --}}
                {{-- ========================================= --}}

                @if ($has_discount)
                    <div class="card border-warning">
                        <div class="card-header">
                            <h5 class="mb-0">Discount Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Discount</label>
                                        <input type="number" step="0.01"
                                            class="form-control @error('discount') is-invalid @enderror"
                                            wire:model="discount">
                                        @error('discount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Start Discount</label>
                                        <input type="datetime-local"
                                            class="form-control @error('start_discount') is-invalid @enderror"
                                            wire:model="start_discount">
                                        @error('start_discount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>End Discount</label>
                                        <input type="datetime-local"
                                            class="form-control @error('end_discount') is-invalid @enderror"
                                            wire:model="end_discount">
                                        @error('end_discount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- ========================================= --}}
                {{-- WITHOUT VARIANTS --}}
                {{-- ========================================= --}}

                @if (!$has_variants)
                    <div class="card border-primary">
                        <div class="card-header">
                            <h5 class="mb-0">Product Price & Stock</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Price</label>
                                        <input type="number" step="0.01"
                                            class="form-control @error('price') is-invalid @enderror"
                                            wire:model="price">
                                        @error('price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Quantity</label>
                                        <input type="number"
                                            class="form-control @error('quantity') is-invalid @enderror"
                                            wire:model="quantity">
                                        @error('quantity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Manage Stock</label>
                                <div>
                                    <label class="mr-3">
                                        <input type="radio" value="1" wire:model="manage_stock"> Yes
                                    </label>
                                    <label>
                                        <input type="radio" value="0" wire:model="manage_stock"> No
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- ========================================= --}}
                {{-- WITH VARIANTS --}}
                {{-- ========================================= --}}

                @if ($has_variants)

                    <div class="card border-info mt-3">

                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                Product Variants
                            </h4>
                        </div>


                        <div class="card-body">

                            <p class="text-muted">
                                Select the attribute values that will be used to create product variants.
                            </p>

                            {{-- ========================================= --}}
                            {{-- ATTRIBUTE VALUES --}}
                            {{-- ========================================= --}}

                            @foreach ($productAttributes as $attribute)
                                <div class="form-group">

                                    <label class="font-weight-bold">
                                        {{ $attribute->translated_name }}
                                    </label>

                                    <div class="row">

                                        @foreach ($attribute->values as $value)
                                            <div class="col-md-3 mb-2">

                                                <label class="border rounded p-2 d-block">

                                                    <input type="checkbox" value="{{ $value->id }}"
                                                        wire:model="selectedAttributes">

                                                    {{ $value->translated_value }}

                                                </label>

                                            </div>
                                        @endforeach

                                    </div>

                                </div>
                            @endforeach


                            {{-- Selected attributes validation --}}

                            @error('selectedAttributes')
                                <div class="alert alert-danger">
                                    {{ $message }}
                                </div>
                            @enderror


                            {{-- ========================================= --}}
                            {{-- GENERATE VARIANTS --}}
                            {{-- ========================================= --}}

                            @if (count($selectedAttributes) > 0)
                                <div class="mt-3">

                                    <button type="button" class="btn btn-info" wire:click="generateVariants">

                                        <i class="la la-refresh"></i>

                                        Generate Variants

                                    </button>

                                </div>
                            @endif


                            {{-- ========================================= --}}
                            {{-- VARIANTS TABLE --}}
                            {{-- ========================================= --}}

                            @if (count($variants) > 0)

                                <hr class="my-4">

                                <h5 class="mb-3">
                                    Product Variants
                                </h5>

                                <div class="table-responsive">

                                    <table class="table table-bordered table-hover">

                                        <thead>

                                            <tr>

                                                <th style="width: 50%">
                                                    Variant
                                                </th>

                                                <th style="width: 25%">
                                                    Price
                                                </th>

                                                <th style="width: 25%">
                                                    Stock
                                                </th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach ($variants as $index => $variant)
                                                <tr>

                                                    {{-- Variant attributes --}}

                                                    <td>

                                                        @foreach ($variant['attributes'] as $attribute)
                                                            <span class="badge badge-primary mr-1">

                                                                {{ $attribute['attribute_name'] }}:

                                                                {{ $attribute['value'] }}

                                                            </span>
                                                        @endforeach

                                                    </td>


                                                    {{-- Price --}}

                                                    <td>

                                                        <input type="number" step="0.01" min="0"
                                                            class="form-control @error('variants.' . $index . '.price') is-invalid @enderror"
                                                            wire:model="variants.{{ $index }}.price"
                                                            placeholder="Enter price">

                                                        @error('variants.' . $index . '.price')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror

                                                    </td>


                                                    {{-- Stock --}}

                                                    <td>

                                                        <input type="number" min="0"
                                                            class="form-control @error('variants.' . $index . '.stock') is-invalid @enderror"
                                                            wire:model="variants.{{ $index }}.stock"
                                                            placeholder="Enter stock">

                                                        @error('variants.' . $index . '.stock')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror

                                                    </td>

                                                </tr>
                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>

                            @endif


                            {{-- ========================================= --}}
                            {{-- NO VARIANTS GENERATED --}}
                            {{-- ========================================= --}}

                            @if (count($selectedAttributes) > 0 && count($variants) === 0)
                                <div class="alert alert-warning mt-3">

                                    Please click
                                    <strong>Generate Variants</strong>
                                    to create the product variants.

                                </div>
                            @endif

                        </div>

                    </div>

                @endif


                {{-- ========================================= --}}
                {{-- NAVIGATION --}}
                {{-- ========================================= --}}

                <div class="d-flex justify-content-between mt-3">

                    <button type="button" class="btn btn-warning" wire:click="previousStep">

                        <i class="la la-arrow-left"></i>

                        Back

                    </button>


                    <button type="button" class="btn btn-primary" wire:click="nextStep">

                        Next Step

                        <i class="la la-arrow-right"></i>

                    </button>

                </div>


            </div>

        </div>

    @endif


    {{-- ===================================================== --}}
    {{-- STEP 3 --}}
    {{-- ===================================================== --}}

    @if ($currentStep === 3)

        <div class="card border-success">

            <div class="card-header">
                <h4 class="card-title">Review Product</h4>
            </div>

            <div class="card-body">

                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th width="30%">Product Name</th>
                            <td>{{ $name }}</td>
                        </tr>

                        <tr>
                            <th>Description</th>
                            <td>{{ $description }}</td>
                        </tr>

                        <tr>
                            <th>Category</th>
                            <td>
                                @foreach ($categories as $category)
                                    @if ($category->id == $category_id)
                                        {{ $category->translated_name }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>

                        <tr>
                            <th>Brand</th>
                            <td>
                                @foreach ($brands as $brand)
                                    @if ($brand->id == $brand_id)
                                        {{ $brand->translated_name }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>

                        <tr>
                            <th>Has Discount</th>
                            <td>
                                @if ($has_discount)
                                    <span class="badge badge-success">Yes</span>
                                @else
                                    <span class="badge badge-secondary">No</span>
                                @endif
                            </td>
                        </tr>

                        @if ($has_discount)
                            <tr>
                                <th>Discount</th>
                                <td>{{ $discount }}</td>
                            </tr>
                            <tr>
                                <th>Discount Period</th>
                                <td>{{ $start_discount }} - {{ $end_discount }}</td>
                            </tr>
                        @endif

                        <tr>
                            <th>Has Variants</th>
                            <td>
                                @if ($has_variants)
                                    <span class="badge badge-success">Yes</span>
                                @else
                                    <span class="badge badge-secondary">No</span>
                                @endif
                            </td>
                        </tr>

                        @if (!$has_variants)
                            <tr>
                                <th>Price</th>
                                <td>{{ $price }}</td>
                            </tr>
                            <tr>
                                <th>Quantity</th>
                                <td>{{ $quantity }}</td>
                            </tr>
                            <tr>
                                <th>Manage Stock</th>
                                <td>{{ $manage_stock ? 'Yes' : 'No' }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                @if ($has_variants)
                    <div class="card border-info mt-3">
                        <div class="card-header">
                            <h5 class="mb-0">Selected Variant Attributes</h5>
                        </div>
                        <div class="card-body">
                            @forelse ($selectedAttributes as $valueId)
                                @foreach ($productAttributes as $attribute)
                                    @foreach ($attribute->values as $value)
                                        @if ($value->id == $valueId)
                                            <span class="badge badge-primary mr-1 mb-1">
                                                {{ $attribute->translated_name }}:
                                                {{ $value->translated_value }}
                                            </span>
                                        @endif
                                    @endforeach
                                @endforeach
                            @empty
                                <span class="text-muted">No attributes selected.</span>
                            @endforelse
                        </div>
                    </div>
                @endif

                <div class="d-flex justify-content-between mt-3">
                    <button type="button" class="btn btn-warning" wire:click="previousStep">
                        <i class="la la-arrow-left"></i> Back
                    </button>
                    <button type="button" class="btn btn-success" wire:click="createProduct">
                        <i class="la la-check"></i> Confirm & Create Product
                    </button>
                </div>

            </div>

        </div>

    @endif

</div>
