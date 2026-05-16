@extends('layouts.error')

@section('title', '500')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-center" style="min-height: 80vh;">
            <div class="text-center">

                <div style="font-size: 80px; color: #343a40;">
                    <i class="la la-exclamation-triangle"></i>
                </div>

                <h1 style="font-size: 100px;">500</h1>

                <h4>@lang('dashboard.server_error')</h4>
                <p class="text-muted">@lang('dashboard.try_again_later')</p>

                <a href="{{ route('dashboard.welcome') }}" class="btn btn-dark">
                    <i class="la la-home"></i> @lang('dashboard.dashboard')
                </a>

            </div>
        </div>
    </div>
</div>
@endsection
