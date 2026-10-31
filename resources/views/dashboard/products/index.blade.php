@extends('layouts.dashboard.app')
@section('title', __('dashboard.products'))

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-8 col-12 mb-2 breadcrumb-new">
                    <h3 class="content-header-title mb-0 d-inline-block">{{ __('dashboard.products') }}</h3>
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a>
                                </li>
                                <li class="breadcrumb-item active">{{ __('dashboard.products') }}</li>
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
                                <h4 class="card-title mb-0">{{ __('dashboard.products') }}</h4>
                                <a href="{{ route('dashboard.products.create') }}" class="btn btn-outline-success">
                                    {{ __('dashboard.create_product') }}
                                </a>
                            </div>

                            <div class="card-content">
                                <div class="card-body">
                                    @include('layouts.dashboard.includes.tostar-success')
                                    @include('layouts.dashboard.includes.tostar-error')

                                    <form action="{{ route('dashboard.products.index') }}" method="GET"
                                        class="border rounded p-3 mb-4">
                                        <div class="row">
                                            <div class="col-md-4 form-group">
                                                <label>{{ __('dashboard.search') }}</label>
                                                <input type="text" name="keyword" class="form-control"
                                                    value="{{ request('keyword') }}"
                                                    placeholder="{{ __('dashboard.product_search_placeholder') }}">
                                            </div>

                                            <div class="col-md-2 form-group">
                                                <label>{{ __('dashboard.category') }}</label>
                                                <select name="category_id" class="form-control">
                                                    <option value="">{{ __('dashboard.all_categories') }}</option>
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}"
                                                            @selected((string) request('category_id') === (string) $category->id)>
                                                            {{ $category->translated_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-2 form-group">
                                                <label>{{ __('dashboard.brand') }}</label>
                                                <select name="brand_id" class="form-control">
                                                    <option value="">{{ __('dashboard.all_brands') }}</option>
                                                    @foreach ($brands as $brand)
                                                        <option value="{{ $brand->id }}"
                                                            @selected((string) request('brand_id') === (string) $brand->id)>
                                                            {{ $brand->translated_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-2 form-group">
                                                <label>{{ __('dashboard.product_type') }}</label>
                                                <select name="type" class="form-control">
                                                    <option value="">{{ __('dashboard.all_types') }}</option>
                                                    <option value="simple" @selected(request('type') === 'simple')>
                                                        {{ __('dashboard.simple_product') }}
                                                    </option>
                                                    <option value="variant" @selected(request('type') === 'variant')>
                                                        {{ __('dashboard.variant_product') }}
                                                    </option>
                                                </select>
                                            </div>

                                            <div class="col-md-2 form-group">
                                                <label>{{ __('dashboard.status') }}</label>
                                                <select name="status" class="form-control">
                                                    <option value="">{{ __('dashboard.all_statuses') }}</option>
                                                    <option value="1" @selected(request('status') === '1')>
                                                        {{ __('dashboard.active') }}
                                                    </option>
                                                    <option value="0" @selected(request('status') === '0')>
                                                        {{ __('dashboard.inactive') }}
                                                    </option>
                                                </select>
                                            </div>

                                            <div class="col-md-2 form-group">
                                                <label>{{ __('dashboard.stock') }}</label>
                                                <select name="stock" class="form-control">
                                                    <option value="">{{ __('dashboard.all_stock') }}</option>
                                                    <option value="in_stock" @selected(request('stock') === 'in_stock')>
                                                        {{ __('dashboard.in_stock') }}
                                                    </option>
                                                    <option value="out_of_stock"
                                                        @selected(request('stock') === 'out_of_stock')>
                                                        {{ __('dashboard.out_of_stock') }}
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end">
                                            <a href="{{ route('dashboard.products.index') }}"
                                                class="btn btn-secondary mr-2">
                                                {{ __('dashboard.reset') }}
                                            </a>
                                            <button type="submit" class="btn btn-primary">
                                                {{ __('dashboard.search') }}
                                            </button>
                                        </div>
                                    </form>

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted">
                                            {{ __('dashboard.products_count') }}: {{ $products->total() }}
                                        </span>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered text-center">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{ __('dashboard.name') }}</th>
                                                    <th>SKU</th>
                                                    <th>{{ __('dashboard.category') }}</th>
                                                    <th>{{ __('dashboard.brand') }}</th>
                                                    <th>{{ __('dashboard.product_type') }}</th>
                                                    <th>{{ __('dashboard.price') }}</th>
                                                    <th>{{ __('dashboard.quantity') }}</th>
                                                    <th>{{ __('dashboard.status') }}</th>
                                                    <th>{{ __('dashboard.created_at') }}</th>
                                                    <th>{{ __('dashboard.actions') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($products as $product)
                                                    <tr>
                                                        <td>{{ $products->firstItem() + $loop->index }}</td>
                                                        <td class="text-left">
                                                            <a href="{{ route('dashboard.products.show', $product) }}">
                                                                {{ $product->name }}
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('dashboard.products.show', $product) }}">
                                                                {{ $product->sku }}
                                                            </a>
                                                        </td>
                                                        <td>
                                                            @if ($product->category?->icon)
                                                                <img src="{{ asset('storage/' . $product->category->icon) }}"
                                                                    alt="{{ $product->category->translated_name }}"
                                                                    width="30" height="30"
                                                                    class="rounded mr-1"
                                                                    style="object-fit: cover;">
                                                            @else
                                                                <i class="la la-folder text-muted mr-1"></i>
                                                            @endif
                                                            {{ $product->category?->translated_name ?? '-' }}
                                                        </td>
                                                        <td>
                                                            @if ($product->brand?->logo)
                                                                <img src="{{ asset('storage/' . $product->brand->logo) }}"
                                                                    alt="{{ $product->brand->translated_name }}"
                                                                    width="30" height="30"
                                                                    class="rounded mr-1"
                                                                    style="object-fit: contain;">
                                                            @else
                                                                <i class="la la-tag text-muted mr-1"></i>
                                                            @endif
                                                            {{ $product->brand?->translated_name ?? '-' }}
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-{{ $product->has_variants ? 'info' : 'secondary' }}">
                                                                {{ $product->has_variants ? __('dashboard.variant_product') : __('dashboard.simple_product') }}
                                                            </span>
                                                        </td>
                                                        <td>{{ number_format((float) $product->price, 2) }}</td>
                                                        <td>
                                                            <span class="badge badge-{{ $product->available_in_stock ? 'success' : 'danger' }}">
                                                                {{ $product->quantity }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span id="status_{{ $product->id }}"
                                                                class="badge badge-{{ $product->status ? 'success' : 'danger' }}">
                                                                {{ $product->status ? __('dashboard.active') : __('dashboard.inactive') }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $product->created_at?->format('Y-m-d') }}</td>
                                                        <td>
                                                            <input type="checkbox" class="switch change_product_status"
                                                                product-id="{{ $product->id }}"
                                                                @checked($product->status)>
                                                            <a href="{{ route('dashboard.products.edit', $product) }}"
                                                                class="btn btn-primary btn-sm" title="{{ __('dashboard.edit') }}">
                                                                <i class="la la-edit"></i>
                                                            </a>
                                                            <form action="{{ route('dashboard.products.destroy', $product) }}"
                                                                method="POST" class="d-inline"
                                                                onsubmit="return confirm('{{ __('dashboard.are_you_sure') }}');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger btn-sm"
                                                                    title="{{ __('dashboard.delete') }}">
                                                                    <i class="la la-trash"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="11" class="text-center">
                                                            {{ __('dashboard.no_data') }}
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="d-flex justify-content-center mt-3">
                                        {{ $products->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).on('change', '.change_product_status', function() {
            const checkbox = $(this);
            const id = checkbox.attr('product-id');
            let url = "{{ route('dashboard.products.status', ':id') }}".replace(':id', id);

            $.ajax({
                url: url,
                type: 'POST',
                data: { _token: "{{ csrf_token() }}" },
                success: function(response) {
                    if (!response.status) {
                        checkbox.prop('checked', !checkbox.prop('checked'));
                        return;
                    }

                    const badge = $('#status_' + response.product.id);
                    badge.removeClass('badge-success badge-danger')
                        .addClass(response.product.status ? 'badge-success' : 'badge-danger')
                        .text(response.product.status ? @json(__('dashboard.active')) : @json(__('dashboard.inactive')));
                },
                error: function() {
                    checkbox.prop('checked', !checkbox.prop('checked'));
                }
            });
        });
    </script>
@endsection
