@extends('layouts.dashboard.app')
@section('title')
    {{ __('dashboard.coupons') }}
@endsection

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
                    <h3 class="content-header-title mb-0 d-inline-block">{{ __('dashboard.coupons') }}</h3>
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a
                                        href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('dashboard.coupons.index') }}">
                                        {{ __('dashboard.coupons') }}</a>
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
                                    {{ __('dashboard.coupons') }}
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
                                                data-target="#exampleModal">
                                                {{ __('dashboard.create_coupon') }}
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
                                    @include('dashboard.coupons.create')
                                    @include('dashboard.coupons.show')


                                    <div class="table-responsive" style="overflow-y: visible;">
                                        <table class="table table-striped table-bordered text-center align-middle">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{ __('dashboard.coupon_code') }}</th>
                                                    <th>{{ __('dashboard.discount_percentage') }}</th>
                                                    <th>{{ __('dashboard.end_date') }}</th>
                                                    <th>{{ __('dashboard.limit') }}</th>
                                                    <th>{{ __('dashboard.time_used') }}</th>
                                                    <th>{{ __('dashboard.status') }}</th>
                                                    <th>{{ __('dashboard.actions') }}</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                @forelse ($coupons as $coupon)
                                                    <tr data-coupon-id="{{ $coupon->id }}">

                                                        <td>{{ $loop->iteration }}</td>

                                                        <td>
                                                            <a href="{{ route('dashboard.coupons.edit', $coupon->id) }}">
                                                                {{ $coupon->code }}
                                                            </a>
                                                        </td>

                                                        <td>
                                                            <span class="badge badge-success">
                                                                {{ $coupon->discount_formatted }}
                                                            </span>
                                                        </td>

                                                        <td>
                                                            {{ $coupon->end_date?->format('Y-m-d') ?? '-' }}
                                                        </td>

                                                        <td>
                                                            {{ $coupon->limit ?? '∞' }}
                                                        </td>

                                                        <td>
                                                            {{ $coupon->time_used }}
                                                        </td>

                                                        <td>
                                                            <div id="status_{{ $coupon->id }}"
                                                                class="badge badge-pill badge-border border-info success lg">
                                                                {{ $coupon->status_text }}
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <input type="checkbox" class="switch change_status"
                                                                coupon-id="{{ $coupon->id }}"
                                                                @checked($coupon->is_active)
                                                                data-group-cls="btn-group-sm" />

                                                            <button type="button" class="btn btn-info btn-sm view-coupon"
                                                                data-toggle="modal" data-target="#couponDetailsModal"
                                                                data-code="{{ $coupon->code }}"
                                                                data-discount="{{ $coupon->discount_formatted }}"
                                                                data-start="{{ optional($coupon->start_date)->format('Y-m-d') }}"
                                                                data-end="{{ optional($coupon->end_date)->format('Y-m-d') }}"
                                                                data-created_at="{{ optional($coupon->created_at)->format('Y-m-d') }}"
                                                                data-limit="{{ $coupon->limit }}"
                                                                data-used="{{ $coupon->time_used }}"
                                                                data-remaining="{{ $coupon->remaining_uses }}"
                                                                data-status="{{ $coupon->status_text }}">
                                                                <i class="la la-eye"></i>
                                                            </button>

                                                            <button class="btn btn-danger btn-sm delete-coupon"
                                                                data-coupon-id="{{ $coupon->id }}">
                                                                <i class="la la-trash"></i>
                                                            </button>

                                                        </td>

                                                    </tr>

                                                @empty

                                                    <tr>
                                                        <td colspan="11">
                                                            Empty
                                                        </td>
                                                    </tr>
                                                @endforelse

                                            </tbody>
                                        </table>

                                        {{ $coupons->appends(request()->input())->links('pagination::bootstrap-5') }}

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
        // change coupon status
        $(document).on('change', '.change_status', function() {

            var id = $(this).attr('coupon-id');

            var url = "{{ route('dashboard.coupons.status', ':id') }}";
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
                        $('#status_' + response.data.id).empty();
                        $('#status_' + response.data.id)
                            .text(response.data.status_text);

                        setTimeout(function() {
                            $('.tostar_success').hide();
                        }, 5000);

                    } else {
                        $('#tostar_error').show();
                        $('#tostar_error').text(response.message);
                    }
                }

            });
        });


        // handle create coupon
        $(document).on('submit', '#coupon-form', function(e) {

            e.preventDefault();

            let form = $(this);

            $('#coupon-errors').html('');

            $.ajax({

                url: "{{ route('dashboard.coupons.store') }}",
                type: "POST",
                data: form.serialize(),

                success: function(response) {

                    if (response.status) {

                        $('#exampleModal').modal('hide');

                        $('.tostar_success')
                            .text(response.message)
                            .show();

                        form.trigger('reset');

                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    }
                },

                error: function(xhr) {

                    if (xhr.status === 422) {

                        let errors = xhr.responseJSON.errors;

                        let html = '<div class="alert alert-danger"><ul>';

                        $.each(errors, function(key, value) {
                            html += '<li>' + value[0] + '</li>';
                        });

                        html += '</ul></div>';

                        $('#coupon-errors').html(html);
                    }
                }

            });

        });

        $(document).on('click', '.delete-coupon', function(e) {

            e.preventDefault();

            if (!confirm('Are you sure you want to delete this coupon?')) {
                return;
            }

            let button = $(this);
            let id = button.data('coupon-id');
            let row = button.closest('tr');

            $.ajax({
                url: "{{ route('dashboard.coupons.destroy', ':id') }}"
                    .replace(':id', id),

                type: 'DELETE',

                data: {
                    _token: "{{ csrf_token() }}"
                },

                success: function(response) {

                    row.fadeOut(300, function() {
                        $(this).remove();
                    });

                    $('.tostar_success')
                        .text(response.message)
                        .show();

                    setTimeout(function() {
                        $('.tostar_success').hide();
                    }, 5000);
                },

                error: function(xhr) {

                    $('.tostar_error')
                        .text('Something went wrong.')
                        .show();

                    setTimeout(function() {
                        $('.tostar_error').hide();
                    }, 5000);
                }
            });
        });

        $(document).on('click', '.view-coupon', function() {
            $('couponDetailsModal').modal('show');
            $('#coupon-code').text($(this).data('code'));
            $('#coupon-discount').text($(this).data('discount'));
            $('#coupon-start').text($(this).data('start'));
            $('#coupon-end').text($(this).data('end'));
            $('#coupon-limit').text($(this).data('limit'));
            $('#coupon-used').text($(this).data('used'));
            $('#coupon-remaining').text($(this).data('remaining'));
            $('#coupon-status').text($(this).data('status'));
            $('#coupon-created_at').text($(this).data('created_at'));

        });
    </script>
@endsection
