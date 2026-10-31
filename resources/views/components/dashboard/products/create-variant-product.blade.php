<?php

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Brand;
use App\Models\Category;
use App\Services\Dashboard\ProductService;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component {
    use WithFileUploads;

    public int $currentStep = 1;

    public string $name = '';
    public string $desc = '';
    public string $small_desc = '';
    public $category_id = '';
    public $brand_id = '';

    public bool $has_discount = false;
    public $discount = '';
    public $start_discount = '';
    public $end_discount = '';
    public array $images = [];

    public array $selectedAttributes = [];
    public array $variants = [];

    public function nextStep(): void
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'name' => ['required', 'string', 'max:255'],
                'desc' => ['required', 'string'],
                'small_desc' => ['nullable', 'string'],
                'category_id' => ['required', 'exists:categories,id'],
                'brand_id' => ['required', 'exists:brands,id'],
            ]);

            $this->currentStep = 2;
            return;
        }

        if ($this->currentStep === 2) {
            if ($this->variants === []) {
                $this->addError('variants', 'Generate at least one product variant.');
                return;
            }

            $rules = [
                'selectedAttributes' => ['required', 'array', 'min:1'],
                'variants' => ['required', 'array', 'min:1'],
                'variants.*.price' => ['required', 'numeric', 'min:0'],
                'variants.*.stock' => ['required', 'integer', 'min:0'],
            ];

            if ($this->has_discount) {
                $rules += [
                    'discount' => ['required', 'numeric', 'min:0'],
                    'start_discount' => ['required', 'date'],
                    'end_discount' => ['required', 'date', 'after_or_equal:start_discount'],
                ];
            }

            $this->validate($rules);
            $this->currentStep = 3;
        }
    }

    public function previousStep(): void
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function generateVariants(): void
    {
        $selectedValues = AttributeValue::with('attribute')
            ->whereIn('id', $this->selectedAttributes)
            ->get()
            ->groupBy('attribute_id');

        if ($selectedValues->isEmpty()) {
            $this->variants = [];
            return;
        }

        $groups = $selectedValues->values()->map(fn ($values) => $values->map(fn (AttributeValue $value) => [
            'attribute_id' => $value->attribute_id,
            'attribute_value_id' => $value->id,
            'attribute_name' => $value->attribute->translated_name,
            'value' => $value->translated_value,
        ])->values()->all())->all();

        $combinations = [[]];
        foreach ($groups as $group) {
            $combinations = collect($combinations)->flatMap(
                fn (array $combination) => collect($group)->map(fn (array $item) => [...$combination, $item])
            )->all();
        }

        $oldVariants = collect($this->variants)->keyBy(
            fn (array $variant) => collect($variant['attributes'])->pluck('attribute_value_id')->sort()->join('-')
        );

        $this->variants = collect($combinations)->map(function (array $combination) use ($oldVariants): array {
            $key = collect($combination)->pluck('attribute_value_id')->sort()->join('-');
            $oldVariant = $oldVariants->get($key);

            return [
                'attributes' => $combination,
                'price' => $oldVariant['price'] ?? '',
                'stock' => $oldVariant['stock'] ?? '',
            ];
        })->all();
    }

    public function createProduct(ProductService $productService)
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'desc' => ['required', 'string'],
            'small_desc' => ['nullable', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['required', 'exists:brands,id'],
            'selectedAttributes' => ['required', 'array', 'min:1'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.price' => ['required', 'numeric', 'min:0'],
            'variants.*.stock' => ['required', 'integer', 'min:0'],
            'has_discount' => ['boolean'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'start_discount' => ['nullable', 'date'],
            'end_discount' => ['nullable', 'date', 'after_or_equal:start_discount'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $productService->createVariantProduct([
            'name' => $this->name,
            'desc' => $this->desc,
            'small_desc' => $this->small_desc,
            'category_id' => $this->category_id,
            'brand_id' => $this->brand_id,
            'has_discount' => $this->has_discount,
            'discount' => $this->discount,
            'start_discount' => $this->start_discount,
            'end_discount' => $this->end_discount,
            'variants' => $this->variants,
            'images' => $this->images,
        ]);

        return redirect()->route('dashboard.products.index')->with('success', __('dashboard.success_msg'));
    }

    public function render()
    {
        return view('components.dashboard.products.create-variant-product', [
            'categories' => Category::all(),
            'brands' => Brand::all(),
            'productAttributes' => Attribute::with('values')->get(),
        ]);
    }
};
?>

<div>
    <div class="mb-4">
        <div class="row">
            @foreach (['Basic Information', 'Variants & Pricing', 'Review'] as $step => $label)
                <div class="col-md-4 text-center">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center {{ $currentStep >= $step + 1 ? ($step === 2 ? 'bg-success text-white' : 'bg-primary text-white') : 'bg-light' }}" style="width:45px;height:45px;">
                        {{ $step + 1 }}
                    </div>
                    <div class="mt-1"><strong>{{ $label }}</strong></div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="progress mb-4">
        <div class="progress-bar" style="width: {{ (($currentStep - 1) / 2) * 100 }}%;"></div>
    </div>

    @if ($currentStep === 1)
        <div class="card border-info">
            <div class="card-header"><h4 class="card-title">Basic Information</h4></div>
            <div class="card-body">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea rows="5" class="form-control @error('desc') is-invalid @enderror" wire:model="desc"></textarea>
                    @error('desc') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Short Description</label>
                    <textarea rows="3" class="form-control @error('small_desc') is-invalid @enderror" wire:model="small_desc"></textarea>
                    @error('small_desc') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Category</label>
                        <select class="form-control @error('category_id') is-invalid @enderror" wire:model="category_id">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->translated_name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Brand</label>
                        <select class="form-control @error('brand_id') is-invalid @enderror" wire:model="brand_id">
                            <option value="">Select Brand</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->translated_name }}</option>
                            @endforeach
                        </select>
                        @error('brand_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Does this product have a discount?</label>
                    <label class="mr-3"><input type="radio" value="1" wire:model.boolean.live="has_discount"> Yes</label>
                    <label><input type="radio" value="0" wire:model.boolean.live="has_discount"> No</label>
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
                <div class="text-right">
                    <button type="button" class="btn btn-primary" wire:click="nextStep">Next Step <i class="la la-arrow-right"></i></button>
                </div>
            </div>
        </div>
    @elseif ($currentStep === 2)
        <div class="card border-info">
            <div class="card-header"><h4 class="card-title">Variants & Pricing</h4></div>
            <div class="card-body">
                @if ($has_discount)
                    <div class="card border-warning mb-3"><div class="card-body">
                        <div class="row">
                            <div class="col-md-4 form-group"><label>Discount</label><input type="number" step="0.01" class="form-control @error('discount') is-invalid @enderror" wire:model="discount">@error('discount') <div class="invalid-feedback">{{ $message }}</div> @enderror</div>
                            <div class="col-md-4 form-group"><label>Start Discount</label><input type="datetime-local" class="form-control @error('start_discount') is-invalid @enderror" wire:model="start_discount">@error('start_discount') <div class="invalid-feedback">{{ $message }}</div> @enderror</div>
                            <div class="col-md-4 form-group"><label>End Discount</label><input type="datetime-local" class="form-control @error('end_discount') is-invalid @enderror" wire:model="end_discount">@error('end_discount') <div class="invalid-feedback">{{ $message }}</div> @enderror</div>
                        </div>
                    </div></div>
                @endif

                @foreach ($productAttributes as $attribute)
                    <div class="form-group">
                        <label class="font-weight-bold">{{ $attribute->translated_name }}</label>
                        <div class="row">
                            @foreach ($attribute->values as $value)
                                <div class="col-md-3 mb-2"><label class="border rounded p-2 d-block">
                                    <input type="checkbox" value="{{ $value->id }}" wire:model="selectedAttributes">
                                    {{ $value->translated_value }}
                                </label></div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                @error('selectedAttributes') <div class="alert alert-danger">{{ $message }}</div> @enderror
                @error('variants') <div class="alert alert-danger">{{ $message }}</div> @enderror

                <button type="button" class="btn btn-info mb-3" wire:click="generateVariants"><i class="la la-refresh"></i> Generate Variants</button>

                @if (count($variants) > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead><tr><th>Variant</th><th>Price</th><th>Stock</th></tr></thead>
                            <tbody>
                                @foreach ($variants as $index => $variant)
                                    <tr>
                                        <td>@foreach ($variant['attributes'] as $item)<span class="badge badge-primary mr-1">{{ $item['attribute_name'] }}: {{ $item['value'] }}</span>@endforeach</td>
                                        <td><input type="number" step="0.01" min="0" class="form-control @error('variants.' . $index . '.price') is-invalid @enderror" wire:model="variants.{{ $index }}.price">@error('variants.' . $index . '.price') <div class="invalid-feedback">{{ $message }}</div> @enderror</td>
                                        <td><input type="number" min="0" class="form-control @error('variants.' . $index . '.stock') is-invalid @enderror" wire:model="variants.{{ $index }}.stock">@error('variants.' . $index . '.stock') <div class="invalid-feedback">{{ $message }}</div> @enderror</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="d-flex justify-content-between mt-3">
                    <button type="button" class="btn btn-warning" wire:click="previousStep"><i class="la la-arrow-left"></i> Back</button>
                    <button type="button" class="btn btn-primary" wire:click="nextStep">Next Step <i class="la la-arrow-right"></i></button>
                </div>
            </div>
        </div>
    @else
        <div class="card border-success">
            <div class="card-header"><h4 class="card-title">Review Product</h4></div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr><th width="30%">Product Name</th><td>{{ $name }}</td></tr>
                    <tr><th>Description</th><td>{{ $desc }}</td></tr>
                    <tr><th>Category</th><td>{{ $categories->firstWhere('id', $category_id)?->translated_name }}</td></tr>
                    <tr><th>Brand</th><td>{{ $brands->firstWhere('id', $brand_id)?->translated_name }}</td></tr>
                    <tr><th>Discount</th><td>{{ $has_discount ? 'Yes' : 'No' }}</td></tr>
                </table>
                <h5>Product Variants</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead><tr><th>Variant</th><th>Price</th><th>Stock</th></tr></thead>
                        <tbody>
                            @foreach ($variants as $variant)
                                <tr><td>@foreach ($variant['attributes'] as $item)<span class="badge badge-primary mr-1">{{ $item['attribute_name'] }}: {{ $item['value'] }}</span>@endforeach</td><td>{{ $variant['price'] }}</td><td>{{ $variant['stock'] }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between mt-3">
                    <button type="button" class="btn btn-warning" wire:click="previousStep"><i class="la la-arrow-left"></i> Back</button>
                    <button type="button" class="btn btn-success" wire:click="createProduct"><i class="la la-check"></i> Confirm & Create Product</button>
                </div>
            </div>
        </div>
    @endif
</div>
