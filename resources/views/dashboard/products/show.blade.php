@extends('layouts.dashboard.app')

@section('title', $product->name)

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-8 col-12 mb-2 breadcrumb-new">
                    <h3 class="content-header-title mb-0 d-inline-block">{{ $product->name }}</h3>
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard.products.index') }}">{{ __('dashboard.products') }}</a>
                                </li>
                                <li class="breadcrumb-item active">{{ __('dashboard.show') }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
                @include('layouts.dashboard.includes.button-header')
            </div>

            <div class="row" style="display: flex; justify-content: center;">
                <div class="col-md-11">
                    <div class="content-body">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title mb-0">{{ __('dashboard.product_details') }}</h4>
                                <a href="{{ route('dashboard.products.index') }}" class="btn btn-secondary">
                                    <i class="la la-arrow-left"></i> {{ __('dashboard.back') }}
                                </a>
                            </div>

                            <div class="card-content">
                                <div class="card-body">
                                    @if ($product->images->isNotEmpty())
                                        <div class="mb-4">
                                            <h5>{{ __('dashboard.product_images') }}</h5>
                                            <div class="d-flex flex-wrap">
                                                @foreach ($product->images as $image)
                                                    <a href="{{ asset('storage/' . $image->file_name) }}"
                                                        target="_blank" class="mr-2 mb-2">
                                                        <img src="{{ asset('storage/' . $image->file_name) }}"
                                                            alt="{{ $product->name }}" width="140" height="140"
                                                            class="rounded border" style="object-fit: cover;">
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <div class="row">
                                        <div class="col-md-8">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <th>{{ __('dashboard.name') }}</th>
                                                        <td>{{ $product->name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>SKU</th>
                                                        <td>{{ $product->sku }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>{{ __('dashboard.category') }}</th>
                                                        <td>
                                                            @if ($product->category?->icon)
                                                                <img src="{{ asset('storage/' . $product->category->icon) }}"
                                                                    alt="{{ $product->category->translated_name }}"
                                                                    width="35" height="35" class="rounded mr-1"
                                                                    style="object-fit: cover;">
                                                            @endif
                                                            {{ $product->category?->translated_name ?? '-' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>{{ __('dashboard.brand') }}</th>
                                                        <td>
                                                            @if ($product->brand?->logo)
                                                                <img src="{{ asset('storage/' . $product->brand->logo) }}"
                                                                    alt="{{ $product->brand->translated_name }}"
                                                                    width="35" height="35" class="rounded mr-1"
                                                                    style="object-fit: contain;">
                                                            @endif
                                                            {{ $product->brand?->translated_name ?? '-' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>{{ __('dashboard.product_type') }}</th>
                                                        <td>
                                                            <span class="badge badge-{{ $product->has_variants ? 'info' : 'secondary' }}">
                                                                {{ $product->has_variants ? __('dashboard.variant_product') : __('dashboard.simple_product') }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>{{ __('dashboard.price') }}</th>
                                                        <td>{{ number_format((float) $product->price, 2) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>{{ __('dashboard.quantity') }}</th>
                                                        <td>{{ $product->quantity }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>{{ __('dashboard.status') }}</th>
                                                        <td>
                                                            <span class="badge badge-{{ $product->status ? 'success' : 'danger' }}">
                                                                {{ $product->status ? __('dashboard.active') : __('dashboard.inactive') }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>{{ __('dashboard.created_at') }}</th>
                                                        <td>{{ $product->created_at?->format('Y-m-d H:i') }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="card border-info">
                                                <div class="card-header">
                                                    <h5 class="mb-0">{{ __('dashboard.description') }}</h5>
                                                </div>
                                                <div class="card-body">
                                                    <p>{{ $product->small_desc ?: '-' }}</p>
                                                    <hr>
                                                    <p class="mb-0">{{ $product->desc ?: '-' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($product->has_discount)
                                        <div class="alert alert-warning">
                                            <strong>{{ __('dashboard.discount') }}:</strong>
                                            {{ $product->discount }}
                                            @if ($product->start_discount || $product->end_discount)
                                                <span class="ml-2">
                                                    ({{ $product->start_discount }} - {{ $product->end_discount }})
                                                </span>
                                            @endif
                                        </div>
                                    @endif

                                    @if ($product->has_variants)
                                        <h5 class="mt-4">{{ __('dashboard.product_variants') }}</h5>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered text-center">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>{{ __('dashboard.variant') }}</th>
                                                        <th>{{ __('dashboard.price') }}</th>
                                                        <th>{{ __('dashboard.quantity') }}</th>
                                                        <th>{{ __('dashboard.stock') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($product->variants as $variant)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td>
                                                                @forelse ($variant->attributeValues as $value)
                                                                    <span class="badge badge-primary mr-1">
                                                                        {{ $value->attribute?->translated_name }}:
                                                                        {{ $value->translated_value }}
                                                                    </span>
                                                                @empty
                                                                    -
                                                                @endforelse
                                                            </td>
                                                            <td>{{ number_format((float) $variant->price, 2) }}</td>
                                                            <td>{{ $variant->stock }}</td>
                                                            <td>
                                                                <span class="badge badge-{{ $variant->stock > 0 ? 'success' : 'danger' }}">
                                                                    {{ $variant->stock > 0 ? __('dashboard.in_stock') : __('dashboard.out_of_stock') }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="5">{{ __('dashboard.no_data') }}</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
