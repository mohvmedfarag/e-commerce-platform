@extends('layouts.dashboard.app')

@section('title', __('dashboard.update_product'))

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-8 col-12 mb-2 breadcrumb-new">
                    <h3 class="content-header-title mb-0 d-inline-block">{{ __('dashboard.update_product') }}</h3>
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('dashboard.products.index') }}">{{ __('dashboard.products') }}</a></li>
                                <li class="breadcrumb-item active">{{ __('dashboard.update_product') }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
                @include('layouts.dashboard.includes.button-header')
            </div>
            <div class="row justify-content-center">
                <div class="col-md-11">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">{{ $product->name }}</h4>
                            <a href="{{ route('dashboard.products.show', $product) }}" class="btn btn-secondary">{{ __('dashboard.back') }}</a>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('dashboard.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>{{ __('dashboard.name') }}</label>
                                        <input name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>{{ __('dashboard.category') }}</label>
                                        <select name="category_id" class="form-control" required>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->translated_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>{{ __('dashboard.brand') }}</label>
                                        <select name="brand_id" class="form-control" required>
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id) == $brand->id)>{{ $brand->translated_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>{{ __('dashboard.description') }}</label>
                                    <textarea name="desc" rows="4" class="form-control">{{ old('desc', $product->desc) }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label>{{ __('dashboard.small_description') }}</label>
                                    <textarea name="small_desc" rows="2" class="form-control">{{ old('small_desc', $product->small_desc) }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label>{{ __('dashboard.discount') }}</label>
                                    <div class="row">
                                        <div class="col-md-4"><input type="number" step="0.01" name="discount" class="form-control" value="{{ old('discount', $product->discount) }}"></div>
                                        <div class="col-md-4"><input type="date" name="start_discount" class="form-control" value="{{ old('start_discount', $product->start_discount) }}"></div>
                                        <div class="col-md-4"><input type="date" name="end_discount" class="form-control" value="{{ old('end_discount', $product->end_discount) }}"></div>
                                    </div>
                                    <label class="mt-2"><input type="checkbox" name="has_discount" value="1" @checked(old('has_discount', $product->has_discount))> {{ __('dashboard.has_discount') }}</label>
                                </div>
                                @if ($product->has_variants)
                                    <h5 class="mt-4">{{ __('dashboard.product_variants') }}</h5>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead><tr><th>{{ __('dashboard.variant') }}</th><th>{{ __('dashboard.price') }}</th><th>{{ __('dashboard.quantity') }}</th></tr></thead>
                                            <tbody>
                                                @foreach ($product->variants as $index => $variant)
                                                    <tr>
                                                        <td>
                                                            @foreach ($variant->attributeValues as $value)
                                                                <span class="badge badge-primary mr-1">{{ $value->attribute?->translated_name }}: {{ $value->translated_value }}</span>
                                                            @endforeach
                                                            <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant->id }}">
                                                        </td>
                                                        <td><input type="number" step="0.01" min="0" name="variants[{{ $index }}][price]" class="form-control" value="{{ old("variants.$index.price", $variant->price) }}" required></td>
                                                        <td><input type="number" min="0" name="variants[{{ $index }}][stock]" class="form-control" value="{{ old("variants.$index.stock", $variant->stock) }}" required></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="row">
                                        <div class="col-md-6 form-group"><label>{{ __('dashboard.price') }}</label><input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ old('price', $product->price) }}" required></div>
                                        <div class="col-md-6 form-group"><label>{{ __('dashboard.quantity') }}</label><input type="number" min="0" name="quantity" class="form-control" value="{{ old('quantity', $product->quantity) }}" required></div>
                                    </div>
                                    <label><input type="checkbox" name="manage_stock" value="1" @checked(old('manage_stock', $product->manage_stock))> Manage Stock</label>
                                @endif
                                <div class="form-group mt-3">
                                    <label>{{ __('dashboard.product_images') }}</label>
                                    <input type="file" name="images[]" class="form-control" multiple accept="image/jpeg,image/png,image/webp">
                                    <small class="form-text text-muted">You can add up to 10 images, 5 MB each.</small>
                                </div>
                                <div class="text-right"><button type="submit" class="btn btn-success"><i class="la la-save"></i> {{ __('dashboard.save') }}</button></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
