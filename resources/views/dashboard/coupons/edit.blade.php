@extends('layouts.dashboard.app')
@section('title', __('dashboard.update_coupon'))

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-9 mb-2 breadcrumb-new">
                    <h3 class="content-header-title mb-0 d-inline-block">{{ __('dashboard.update_coupon') }}</h3>
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a
                                        href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('dashboard.coupons.index') }}">
                                        {{ __('dashboard.coupons') }}</a>
                                </li>
                                <li class="breadcrumb-item active"><a href="">
                                        {{ __('dashboard.update_coupon') }}</a>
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
                                    {{-- @include('dashboard.includes.validations-errors') --}}

                                    <a href="{{ route('dashboard.coupons.index') }}" class="btn btn-sm btn-primary mb-2">
                                        <i class="la la-arrow-left"></i> {{ __('dashboard.back') }}
                                    </a>

                                    <form class="form" action="{{ route('dashboard.coupons.update', $coupon->id) }}"
                                        method="POST">

                                        @csrf
                                        @method('PUT')

                                        <div class="form-body">

                                            {{-- Coupon Code --}}
                                            <div class="form-group">
                                                <label>{{ __('dashboard.code') }}</label>
                                                <input type="text" name="code" class="form-control"
                                                    value="{{ old('code', $coupon->code) }}" placeholder="SUMMER25">
                                            </div>

                                            {{-- Discount --}}
                                            <div class="form-group">
                                                <label>{{ __('dashboard.discount_percentage') }}</label>
                                                <input type="number" name="discount_percentage" class="form-control"
                                                    min="1" max="100"
                                                    value="{{ old('discount_percentage', $coupon->discount_percentage) }}">
                                            </div>

                                            <div class="row">

                                                {{-- Start Date --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.start_date') }}</label>

                                                        <input type="date" name="start_date" class="form-control"
                                                            value="{{ old('start_date', optional($coupon->start_date)->format('Y-m-d')) }}">
                                                    </div>
                                                </div>

                                                {{-- End Date --}}
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('dashboard.end_date') }}</label>

                                                        <input type="date" name="end_date" class="form-control"
                                                            value="{{ old('end_date', optional($coupon->end_date)->format('Y-m-d')) }}">
                                                    </div>
                                                </div>

                                            </div>

                                            {{-- Usage Limit --}}
                                            <div class="form-group">
                                                <label>{{ __('dashboard.limit') }}</label>

                                                <input type="number" name="limit" class="form-control" min="1"
                                                    value="{{ old('limit', $coupon->limit) }}">
                                            </div>

                                            {{-- Time Used --}}
                                            <div class="form-group">
                                                <label>{{ __('dashboard.time_used') }}</label>

                                                <input type="number" class="form-control" value="{{ $coupon->time_used }}"
                                                    readonly>
                                            </div>

                                            {{-- Status --}}
                                            <div class="form-group">
                                                <label>{{ __('dashboard.status') }}</label>

                                                <div class="input-group">

                                                    <div class="d-inline-block custom-control custom-radio mr-1">
                                                        <input type="radio" value="1" name="is_active"
                                                            class="custom-control-input" id="active"
                                                            @checked(old('is_active', $coupon->is_active) == 1)>

                                                        <label class="custom-control-label" for="active">
                                                            {{ __('dashboard.active') }}
                                                        </label>
                                                    </div>

                                                    <div class="d-inline-block custom-control custom-radio">
                                                        <input type="radio" value="0" name="is_active"
                                                            class="custom-control-input" id="inactive"
                                                            @checked(old('is_active', $coupon->is_active) == 0)>

                                                        <label class="custom-control-label" for="inactive">
                                                            {{ __('dashboard.inactive') }}
                                                        </label>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>

                                        <div class="form-actions left">

                                            <a href="{{ route('dashboard.coupons.index') }}" class="btn btn-warning mr-1">
                                                <i class="ft-x"></i>
                                                {{ __('dashboard.cancel') }}
                                            </a>

                                            <button type="submit" class="btn btn-primary">
                                                <i class="la la-check-square-o"></i>
                                                {{ __('dashboard.save') }}
                                            </button>

                                        </div>

                                    </form>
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
    <script></script>
@endpush
