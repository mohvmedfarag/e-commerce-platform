@extends('layouts.dashboard.app')
@section('title')
    {{ __('dashboard.categories') }}
@endsection

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
                    <h3 class="content-header-title mb-0 d-inline-block">{{ __('dashboard.governorates_table') }}</h3>
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard.categories.index') }}">{{ __('dashboard.categories') }}</a>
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
                                    {{ __('dashboard.governorates') }}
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


                                    {{-- alert --}}
                                    @include('layouts.dashboard.includes.tostar-success')
                                    @include('layouts.dashboard.includes.tostar-error')

                                    <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-3">

                                        <div>
                                            <a href="{{ route('dashboard.categories.create') }}"
                                                class="btn btn-outline-success mr-2">
                                                {{ __('dashboard.create_category') }}
                                            </a>

                                            <a href="{{ route('dashboard.categories.export') }}" class="btn btn-success">
                                                <i class="la la-file-excel-o"></i>
                                                {{ __('dashboard.export_excel') }}
                                            </a>

                                            <button
                                                onclick="printJS({
                                                printable: 'categories-table',
                                                type: 'html',
                                                header: '{{ __('dashboard.categories') }}'
                                            })"
                                                class="btn btn-primary">
                                                {{ __('dashboard.print') }}
                                            </button>
                                        </div>

                                        <form action="{{ url()->current() }}" method="GET" class="d-flex">
                                            <input name="keyword" type="text" class="form-control mr-2"
                                                value="{{ request('keyword') }}"
                                                placeholder="{{ __('dashboard.search') }}">

                                            <button type="submit" class="btn btn-primary">
                                                {{ __('dashboard.search') }}
                                            </button>
                                        </form>

                                    </div>


                                    <div class="table-responsive">
                                        <table id="categories-table"
                                            class="table table-striped table-bordered language-file">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{ __('dashboard.name') }}</th>
                                                    <th>{{ __('dashboard.status') }}</th>
                                                    <th>{{ __('dashboard.products_count') }}</th>
                                                    <th>{{ __('dashboard.icon') }}</th>
                                                    <th>{{ __('dashboard.created_at') }}</th>
                                                    <th>{{ __('dashboard.actions') }}</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                @foreach ($parentCategories as $category)
                                                    {{-- Parent --}}
                                                    <tr data-category-id="{{ $category->id }}">
                                                        <td>{{ $loop->iteration }}</td>

                                                        <td>
                                                            @if ($category->children->count())
                                                                <a data-toggle="collapse"
                                                                    href=".children-{{ $category->id }}" role="button"
                                                                    class="toggle-category">
                                                                    <i class="la la-plus-square"></i>
                                                                </a>
                                                            @endif

                                                            <a
                                                                href="{{ route('dashboard.categories.edit', $category->id) }}">
                                                                {{ $category->name }}
                                                            </a>
                                                        </td>

                                                        <td>
                                                            <div id="status_{{ $category->id }}"
                                                                class="badge badge-pill badge-border border-info success lg">
                                                                {{ $category->format_status }}
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <div
                                                                class="badge badge-pill badge-border border-info success lg">
                                                                {{ $category->products_count }}</div>
                                                        </td>

                                                        <td>
                                                            <img src="{{ asset('storage/' . $category->icon) }}"
                                                                width="25">
                                                        </td>

                                                        <td>{{ $category->created_at->format('Y-m-d') }}</td>

                                                        <td>
                                                            <input type="checkbox" class="switch change_status"
                                                                category-id={{ $category->id }} id="switch5"
                                                                @if ($category->status) checked @endif
                                                                data-group-cls="btn-group-sm" />

                                                            <a href="#" data-category-id="{{ $category->id }}"
                                                                class="btn btn-danger btn-sm delete-category">
                                                                <i class="la la-trash"></i>
                                                            </a>
                                                        </td>

                                                    </tr>

                                                    {{-- Children --}}
                                                    @foreach ($category->children as $child)
                                                        <tr class="collapse children-{{ $category->id }}">
                                                            <td>{{ $loop->iteration }}</td>

                                                            <td>
                                                                <a
                                                                    href="{{ route('dashboard.categories.edit', $child->id) }}">
                                                                    {{ $child->name }}
                                                                </a>
                                                            </td>

                                                            <td>
                                                                <div id="status_{{ $child->id }}"
                                                                    class="badge badge-pill badge-border border-info success lg">
                                                                    {{ $child->format_status }}
                                                                </div>
                                                            </td>

                                                            <td>{{ $child->products_count }}</td>

                                                            <td>
                                                                <img src="{{ asset('storage/' . $child->icon) }}"
                                                                    width="25">
                                                            </td>

                                                            <td>{{ $child->created_at->format('Y-m-d') }}</td>

                                                            <td>
                                                                <input type="checkbox" class="switch change_status"
                                                                    category-id={{ $child->id }} id="switch5"
                                                                    @if ($child->status) checked @endif
                                                                    data-group-cls="btn-group-sm" />

                                                                <a href="#"
                                                                    class="btn btn-danger btn-sm delete-category"
                                                                    data-category-id="{{ $child->id }}">
                                                                    <i class="la la-trash"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                        {{ $parentCategories->appends(request()->input())->links() }}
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

@push('css')
    <link rel="stylesheet" href="https://printjs-4de6.kxcdn.com/print.min.css">
@endpush

@section('js')
    <script src="{{ asset('assets/dashboard') }}/vendors/js/forms/icheck/icheck.min.js" type="text/javascript"></script>
    <script src="{{ asset('assets/dashboard') }}/vendors/js/forms/toggle/bootstrap-checkbox.min.js" type="text/javascript">
    </script>
    <script src="{{ asset('assets/dashboard') }}/js/scripts/tables/components/table-components.js" type="text/javascript">
    </script>
    <script src="https://printjs-4de6.kxcdn.com/print.min.js"></script>
    <script>
        $(document).on('click', '.toggle-category', function() {

            let icon = $(this).find('i');

            if (icon.hasClass('la-plus-square')) {
                icon.removeClass('la-plus-square')
                    .addClass('la-minus-square');
            } else {
                icon.removeClass('la-minus-square')
                    .addClass('la-plus-square');
            }

        });
    </script>

    <script>
        $(document).on('change', '.change_status', function() {

            var id = $(this).attr('category-id');
            var url = "{{ route('dashboard.categories.status', ':id') }}";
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
                        $('#status_' + response.category.id).empty();
                        $('#status_' + response.category.id).text(response.category.format_status);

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

    <script>
        $(document).on('click', '.delete-category', function(e) {

            e.preventDefault();

            let button = $(this);
            let row = button.closest('tr');

            var id = button.data('category-id');

            if (!confirm('Are you sure you want to delete this category?')) {
                return;
            }

            $.ajax({
                url: "{{ route('dashboard.categories.destroy', ':id') }}".replace(':id', id),
                method: 'DELETE',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {

                    if (response.status) {

                        row.fadeOut(300, function() {
                            $(this).remove();
                            $('.children-' + id).remove();

                            $('.tostar_success')
                                .text(response.message)
                                .show();
                        });

                        setTimeout(function() {
                            $('.tostar_success').hide();
                        }, 5000);
                    }
                },
                error: function(response) {
                    $('.tostar_error')
                        .text('Something went wrong')
                        .show();

                    setTimeout(function() {
                        $('.tostar_error').hide();
                    }, 5000);
                }
            });
        });
    </script>
@endsection
