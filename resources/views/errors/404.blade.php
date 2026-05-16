@extends('layouts.error')

@section('title', '404')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-center" style="min-height: 80vh;">
            <div class="text-center">

                <div style="font-size: 80px; color: #ffc107;">
                    <i class="la la-search"></i>
                </div>

                <h1 style="font-size: 100px;">404</h1>

                <h4>@lang('dashboard.not_found')</h4>
                <p class="text-muted">@lang('dashboard.page_not_found')</p>

                <a href="{{ route('dashboard.welcome') }}" class="btn btn-warning">
                    <i class="la la-home"></i> @lang('dashboard.dashboard')
                </a>

            </div>
        </div>
    </div>
</div>
@endsection
