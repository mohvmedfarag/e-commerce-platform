@extends('layouts.dashboard.app')
@section('title')
    {{ __('dashboard.brands') }}
@endsection

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
                    <h3 class="content-header-title mb-0 d-inline-block">{{ __('dashboard.brands') }}</h3>
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a
                                        href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('dashboard.brands.index') }}">
                                        {{ __('dashboard.brands') }}</a>
                                </li>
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
                            <div class="card-header">
                                <h4 class="card-title" id="basic-layout-colored-form-control">
                                    {{ __('dashboard.brands') }}
                                </h4>
                                <a class="heading-elements-toggle"><i class="la la-ellipsis-v font-medium-3"></i></a>
                                <div class="heading-elements">
                                    <ul class="list-inline mb-0">
                                        <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                                        <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                        <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                                        <li><a data-action="close"><i class="ft-x"></i></a></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="card-content">
                                <div class="card-body">

                                    @include('layouts.dashboard.includes.tostar-success')
                                    @include('layouts.dashboard.includes.tostar-error')

                                    <div class="row mb-3">

                                        <div class="col-md-6">
                                            <button type="button" class="btn btn-outline-success" data-toggle="modal"
                                                data-target="#createBrandModal">
                                                {{ __('dashboard.brand_create') }}
                                            </button>
                                        </div>

                                        <div class="col-md-6">
                                            <form action="{{ url()->current() }}" method="GET">
                                                <div class="input-group">

                                                    <input type="text" name="keyword" class="form-control"
                                                        value="{{ request('keyword') }}"
                                                        placeholder="{{ __('dashboard.search') }}">

                                                    <div class="input-group-append">
                                                        <button class="btn btn-primary" type="submit">
                                                            {{ __('dashboard.search') }}
                                                        </button>
                                                    </div>

                                                </div>
                                            </form>
                                        </div>

                                    </div>

                                    {{-- modal --}}
                                    @include('dashboard.brands.create')
                                    {{-- end create brand modal --}}

                                    <div class="table-responsive">
                                        <table id="brands-table"
                                            class="table table-striped table-bordered text-center align-middle">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{ __('dashboard.logo') }}</th>
                                                    <th>{{ __('dashboard.name') }}</th>
                                                    <th>{{ __('dashboard.products_count') }}</th>
                                                    <th>{{ __('dashboard.status') }}</th>
                                                    <th>{{ __('dashboard.created_at') }}</th>
                                                    <th>{{ __('dashboard.actions') }}</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                @foreach ($brands as $brand)
                                                    {{-- Parent --}}
                                                    <tr data-brand-id="{{ $brand->id }}">

                                                        <td>{{ $loop->iteration }}</td>

                                                        <td>
                                                            <img src="{{ asset('storage/' . $brand->logo) }}"
                                                                alt="{{ config('app.locale') == 'ar' ? $brand->name['ar'] : $brand->name['en'] }}"
                                                                width="30" height="30" class="img-fluid">
                                                        </td>

                                                        <td>
                                                            <a
                                                                href="{{ route('dashboard.brands.edit', $brand->id) }}">{{ config('app.locale') == 'ar' ? $brand->name['ar'] : $brand->name['en'] }}</a>
                                                        </td>

                                                        <td>
                                                            <div
                                                                class="badge badge-pill badge-border border-info success lg">
                                                                {{ $brand->products->count() }}
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <div id="status_{{ $brand->id }}"
                                                                class="badge badge-pill badge-border border-info success lg">
                                                                {{ $brand->format_status }}
                                                            </div>
                                                        </td>

                                                        <td>{{ $brand->created_at->format('Y-m-d') }}</td>

                                                        <td>
                                                            <input type="checkbox" class="switch change_status"
                                                                brand-id={{ $brand->id }} id="switch5"
                                                                @if ($brand->status) checked @endif
                                                                data-group-cls="btn-group-sm" />

                                                            <a href="#" data-brand-id="{{ $brand->id }}"
                                                                class="btn btn-danger btn-sm delete-brand">
                                                                <i class="la la-trash"></i>
                                                            </a>
                                                        </td>

                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        {{ $brands->appends(request()->input())->links() }}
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

@push('js')

    {{-- display errors during create brand --}}
    @if ($errors->any())
        <script>
            $(document).ready(function() {
                $('#exampleModal').modal('show');
            });
        </script>
    @endif
@endpush

@section('js')
    <script src="{{ asset('assets/dashboard') }}/vendors/js/forms/icheck/icheck.min.js" type="text/javascript"></script>
    <script src="{{ asset('assets/dashboard') }}/vendors/js/forms/toggle/bootstrap-checkbox.min.js" type="text/javascript">
    </script>
    <script src="{{ asset('assets/dashboard') }}/js/scripts/tables/components/table-components.js" type="text/javascript">
    </script>
    <script>
        $(document).on('change', '.change_status', function() {

            var id = $(this).attr('brand-id');
            var url = "{{ route('dashboard.brands.status', ':id') }}";
            url = url.replace(':id', id);
            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}"
                },

                success: function(response) {
                    if (response.status == true) {

                        $('.tostar_success').text(response.message);
                        $('.tostar_success').show();

                        // change status
                        $('#status_' + response.brand.id).empty();
                        $('#status_' + response.brand.id).text(response.brand.format_status);

                    } else {
                        $('#tostar_error').show();
                        $('#tostar_error').text(response.message);
                    }
                    setTimeout(function() {
                        $('.tostar_success').hide();
                    }, 5000);

                }

            });
        });
    </script>
@endsection
