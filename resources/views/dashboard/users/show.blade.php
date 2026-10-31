@extends('layouts.dashboard.app')
@section('title', $user->name)
@section('content')
<div class="app-content content"><div class="content-wrapper"><div class="row justify-content-center"><div class="col-md-10"><div class="card"><div class="card-header d-flex justify-content-between"><h4 class="card-title">{{ $user->name }}</h4><a href="{{ route('dashboard.users.index') }}" class="btn btn-secondary">{{ __('dashboard.back') }}</a></div><div class="card-body"><table class="table table-bordered">
<tr><th>{{ __('dashboard.name') }}</th><td>{{ $user->name }}</td></tr><tr><th>{{ __('dashboard.email') }}</th><td>{{ $user->email }}</td></tr><tr><th>{{ __('dashboard.phone') }}</th><td>{{ $user->phone }}</td></tr><tr><th>{{ __('dashboard.country') }}</th><td>{{ $user->country?->getTranslation('name', app()->getLocale()) }}</td></tr><tr><th>{{ __('dashboard.governorate') }}</th><td>{{ $user->governorate?->getTranslation('name', app()->getLocale()) }}</td></tr><tr><th>{{ __('dashboard.city') }}</th><td>{{ $user->city?->getTranslation('name', app()->getLocale()) }}</td></tr><tr><th>{{ __('dashboard.status') }}</th><td>{{ $user->is_active ? __('dashboard.active') : __('dashboard.inactive') }}</td></tr><tr><th>{{ __('dashboard.created_at') }}</th><td>{{ $user->created_at?->format('Y-m-d H:i') }}</td></tr>
</table></div></div></div></div></div>
@endsection
