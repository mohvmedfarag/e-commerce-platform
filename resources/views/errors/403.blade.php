@extends('layouts.error')

@section('title', '403')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-center" style="min-height: 80vh;">
            <div class="text-center">

                <div style="font-size: 80px; color: #dc3545;">
                    <i class="la la-lock"></i>
                </div>

                <h1 style="font-size: 100px;">403</h1>

                <h4>@lang('dashboard.forbidden')</h4>
                <p class="text-muted">@lang('dashboard.no_permission')</p>

                <a href="{{ route('dashboard.welcome') }}" class="btn btn-danger">
                    <i class="la la-home"></i> @lang('dashboard.dashboard')
                </a>

            </div>
        </div>
    </div>
</div>
@endsection
