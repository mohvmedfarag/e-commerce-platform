@extends('layouts.dashboard.app')
@section('title')
    {{ __('dashboard.attributes') }}
@endsection

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
                    <h3 class="content-header-title mb-0 d-inline-block">{{ __('dashboard.attributes') }}</h3>
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a
                                        href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('dashboard.attributes.index') }}">
                                        {{ __('dashboard.attributes') }}</a>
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
                                    {{ __('dashboard.attributes') }}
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
                                                data-target="#createAttributeModal">
                                                {{ __('dashboard.create_attribute') }}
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

                                        @include('dashboard.attributes._create')
                                        @include('dashboard.attributes._update')
                                    </div>


                                    <!-- Collapsible with Border Color -->
                                    <div class="col-xl-12 col-lg-12">
                                        <div class="mb-1">
                                            <h5 class="mb-0">{{ __('dashboard.attributes') }}</h5>
                                        </div>
                                        <div class="row">

                                            @forelse($attributes as $attribute)
                                                <div class="col-lg-6 col-xl-4 mb-2">

                                                    <div class="card border-info">

                                                        <div
                                                            class="card-header d-flex justify-content-between align-items-center">

                                                            <div>
                                                                <h5 class="mb-0 font-weight-bold">
                                                                    {{ $attribute->name }}
                                                                </h5>
                                                            </div>

                                                            <div>

                                                                <a href="#"
                                                                    class="btn btn-sm btn-outline-primary edit-attribute"
                                                                    data-toggle="modal" data-target="#updateAttributeModal"
                                                                    data-id="{{ $attribute->id }}">
                                                                    <i class="la la-edit"></i>
                                                                </a>

                                                                <button
                                                                    class="btn btn-sm btn-outline-danger delete-attribute"
                                                                    data-id="{{ $attribute->id }}">
                                                                    <i class="la la-trash"></i>
                                                                </button>

                                                            </div>

                                                        </div>

                                                        <div class="card-body">

                                                            <small class="text-muted d-block mb-1">
                                                                {{ __('dashboard.attribute_values') }}
                                                            </small>

                                                            @foreach ($attribute->values as $value)
                                                                <span class="badge badge-pill badge-info mr-1 mb-1">

                                                                    {{ $value->value }}

                                                                </span>
                                                            @endforeach

                                                        </div>

                                                        <div class="card-footer bg-white">

                                                            <small class="text-muted">

                                                                {{ __('dashboard.created_at') }}

                                                                :

                                                                {{ $attribute->created_at->format('Y-m-d') }}

                                                            </small>

                                                        </div>

                                                    </div>

                                                </div>

                                            @empty

                                                <div class="col-12">

                                                    <div class="alert alert-info text-center">

                                                        {{ __('dashboard.no_data') }}

                                                    </div>

                                                </div>
                                            @endforelse

                                        </div>

                                        <div class="mt-2">
                                            {{ $attributes->links() }}
                                        </div>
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
    {{-- create attribute --}}
    <script>
        $('#create-attribute-form').submit(function(e) {

            e.preventDefault();

            let form = $(this);

            $.ajax({

                url: "{{ route('dashboard.attributes.store') }}",
                type: "POST",
                data: form.serialize(),

                beforeSend: function() {

                    $('#create-attribute-errors').html('');

                },

                success: function(response) {

                    $('#createAttributeModal').modal('hide');

                    form.trigger('reset');

                    // إعادة أول صف للقيم
                    $('#values-wrapper').html(`
                        <div class="row value-item">
                            <div class="col-md-5">
                                <input class="form-control"
                                    name="values[0][en]"
                                    placeholder="Value EN">
                            </div>

                            <div class="col-md-5">
                                <input class="form-control"
                                    name="values[0][ar]"
                                    placeholder="Value AR">
                            </div>

                            <div class="col-md-2">
                                <button type="button"
                                        class="btn btn-danger remove-value">
                                    <i class="la la-trash"></i>
                                </button>
                            </div>
                        </div>
                    `);

                    valueIndex = 1;

                    $('.tostar_success')
                        .text(response.message)
                        .show();

                    setTimeout(function() {

                        location.reload();

                    }, 800);

                },

                error: function(xhr) {

                    $('#create-attribute-errors').html('');

                    if (xhr.status == 422) {

                        $.each(xhr.responseJSON.errors, function(key, value) {

                            $('#create-attribute-errors').append(`
                        <div class="alert alert-danger">
                            ${value[0]}
                        </div>
                    `);

                        });

                    } else {

                        $('.tostar_error')
                            .text('Something went wrong.')
                            .show();

                    }

                }

            });

        });
    </script>

    <script>
        let valueIndex = 1;
        let updateValueIndex = 0;

        // for create attribute modal
        $('#add-value').click(function() {

            $('#values-wrapper').append(`

                <div class="row value-item mt-2">

                    <div class="col-md-5">

                        <input
                            class="form-control"
                            name="values[${valueIndex}][en]"
                            placeholder="Value EN">

                    </div>

                    <div class="col-md-5">

                        <input
                            class="form-control"
                            name="values[${valueIndex}][ar]"
                            placeholder="Value AR">

                    </div>

                    <div class="col-md-2">

                        <button
                            type="button"
                            class="btn btn-danger remove-value">

                            <i class="la la-trash"></i>

                        </button>

                    </div>

                </div>

            `);

            valueIndex++;

        });

        // for update attribute modal
        $(document).on('click', '#add-update-value', function() {

            updateValueIndex = $('#update-values-wrapper .value-item').length;

            $('#update-values-wrapper').append(`

                <div class="row value-item mt-2">

                    <div class="col-md-5">

                        <input
                            class="form-control"
                            name="values[${updateValueIndex}][en]"
                            placeholder="Value EN">

                    </div>

                    <div class="col-md-5">

                        <input
                            class="form-control"
                            name="values[${updateValueIndex}][ar]"
                            placeholder="Value AR">

                    </div>

                    <div class="col-md-2">

                        <button
                            type="button"
                            class="btn btn-danger remove-value">

                            <i class="la la-trash"></i>

                        </button>

                    </div>

                </div>

            `);

        });

        // remove value item
        $(document).on('click', '.remove-value', function() {

            $(this).closest('.value-item').remove();

        });
    </script>

    <script>
        $(document).on('click', '.edit-attribute', function(e) {

            e.preventDefault();

            let id = $(this).data('id');

            let url = "{{ route('dashboard.attributes.edit', ':id') }}";
            url = url.replace(':id', id);

            $.ajax({

                url: url,
                type: 'GET',

                success: function(response) {

                    let attribute = response.attribute;

                    // form action
                    let updateUrl = "{{ route('dashboard.attributes.update', ':id') }}";
                    updateUrl = updateUrl.replace(':id', id);

                    $('#update-attribute-form').attr('action', updateUrl);

                    $('#attribute_id').val(attribute.id);

                    $('#attribute_name_en').val(attribute.name.en);
                    $('#attribute_name_ar').val(attribute.name.ar);

                    $('#update-values-wrapper').empty();

                    attribute.values.forEach(function(value, index) {

                        $('#update-values-wrapper').append(`

                            <div class="row value-item mt-2">

                                <div class="col-md-5">

                                    <input
                                        class="form-control"
                                        name="values[${index}][en]"
                                        value="${value.value.en}">

                                </div>

                                <div class="col-md-5">

                                    <input
                                        class="form-control"
                                        name="values[${index}][ar]"
                                        value="${value.value.ar}">

                                </div>

                                <div class="col-md-2">

                                    <button
                                        type="button"
                                        class="btn btn-danger remove-value">

                                        <i class="la la-trash"></i>

                                    </button>

                                </div>

                            </div>
                        `);
                    });

                    $('#updateAttributeModal').modal('show');
                }
            });
        });

        $('#update-attribute-form').submit(function(e) {

            e.preventDefault();

            let form = $(this);

            $.ajax({

                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),

                beforeSend: function() {

                    $('#update-attribute-errors').html('');

                },

                success: function(response) {

                    $('#updateAttributeModal').modal('hide');

                    $('.tostar_success')
                        .text(response.message)
                        .show();

                    setTimeout(function() {

                        location.reload();

                    }, 800);

                },

                error: function(xhr) {

                    $('#update-attribute-errors').html('');

                    if (xhr.status == 422) {

                        $.each(xhr.responseJSON.errors, function(key, value) {

                            $('#update-attribute-errors').append(
                                `<div class="alert alert-danger">${value[0]}</div>`
                            );

                        });

                    } else {

                        $('.tostar_error')
                            .text('Something went wrong.')
                            .show();

                    }

                }

            });

        });
    </script>

    <script>
        $('#update-values-wrapper').empty();

        response.attribute.values.forEach(function(value, index) {

            $('#update-values-wrapper').append(`
                <div class="row value-item mt-2">

                    <div class="col-md-5">
                        <input
                            class="form-control"
                            name="values[${index}][en]"
                            value="${value.value.en}">
                    </div>

                    <div class="col-md-5">
                        <input
                            class="form-control"
                            name="values[${index}][ar]"
                            value="${value.value.ar}">
                    </div>

                    <div class="col-md-2">
                        <button
                            type="button"
                            class="btn btn-danger remove-value">

                            <i class="la la-trash"></i>

                        </button>
                    </div>

                </div>
            `);

        });
    </script>

    <script>
        $(document).on('click', '.delete-attribute', function(e) {

            e.preventDefault();

            if (!confirm('Are you sure?')) {
                return;
            }

            let button = $(this);
            let id = button.data('id');

            $.ajax({

                url: "{{ route('dashboard.attributes.destroy', ':id') }}".replace(':id', id),

                type: "DELETE",

                data: {
                    _token: "{{ csrf_token() }}"
                },

                success: function(response) {

                    if (response.status) {

                        $('#attribute-' + id).fadeOut(300, function() {
                            $(this).remove();
                        });

                        $('.tostar_success')
                            .text(response.message)
                            .show();

                        setTimeout(function() {
                            $('.tostar_success').hide();
                        }, 5000);
                    }

                },

                error: function() {

                    $('.tostar_error')
                        .text('Something went wrong.')
                        .show();

                    setTimeout(function() {
                        $('.tostar_error').hide();
                    }, 5000);
                }

            });

        });
    </script>
@endsection
