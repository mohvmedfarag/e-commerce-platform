@extends('layouts.dashboard.app')
@section('title', __('dashboard.users'))
@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-8 col-12 mb-2">
                    <h3 class="content-header-title mb-0">{{ __('dashboard.users') }}</h3>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-11">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">{{ __('dashboard.users') }}</h4><a
                                href="{{ route('dashboard.users.create') }}"
                                class="btn btn-outline-success">{{ __('dashboard.create_user') }}</a>
                        </div>
                        <div class="card-body">@include('layouts.dashboard.includes.tostar-success')
                            <form method="GET" action="{{ route('dashboard.users.index') }}" class="row mb-3">
                                <div class="col-md-6"><input name="keyword" class="form-control"
                                        value="{{ request('keyword') }}"
                                        placeholder="{{ __('dashboard.user_search_placeholder') }}"></div>
                                <div class="col-md-3"><select name="status" class="form-control">
                                        <option value="">{{ __('dashboard.all_statuses') }}</option>
                                        <option value="1" @selected(request('status') === '1')>{{ __('dashboard.active') }}
                                        </option>
                                        <option value="0" @selected(request('status') === '0')>{{ __('dashboard.inactive') }}
                                        </option>
                                    </select></div>
                                <div class="col-md-3"><button
                                        class="btn btn-primary mr-1">{{ __('dashboard.search') }}</button><a
                                        href="{{ route('dashboard.users.index') }}"
                                        class="btn btn-secondary">{{ __('dashboard.reset') }}</a></div>
                            </form>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered text-center">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('dashboard.name') }}</th>
                                            <th>{{ __('dashboard.email') }}</th>
                                            <th>{{ __('dashboard.phone') }}</th>
                                            <th>{{ __('dashboard.address') }}</th>
                                            <th>{{ __('dashboard.status') }}</th>
                                            <th>{{ __('dashboard.actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($users as $user)
                                            <tr>
                                                <td>{{ $users->firstItem() + $loop->index }}</td>
                                                <td><a
                                                        href="{{ route('dashboard.users.show', $user) }}">{{ $user->name }}</a>
                                                </td>
                                                <td>{{ $user->email }}</td>
                                                <td>{{ $user->phone }}</td>
                                                <td>
                                                    {{ collect([
                                                        $user->country?->getTranslation('name', app()->getLocale()),
                                                        $user->governorate?->getTranslation('name', app()->getLocale()),
                                                        $user->city?->getTranslation('name', app()->getLocale()),
                                                    ])->filter()->join(', ') ?:
                                                        '-' }}
                                                </td>
                                                <td><span id="user-status-{{ $user->id }}"
                                                        class="badge badge-{{ $user->is_active ? 'success' : 'danger' }}">{{ $user->is_active ? __('dashboard.active') : __('dashboard.inactive') }}</span>
                                                </td>
                                                <td>
                                                    <input type="checkbox" class="change-user-status"
                                                        user-id="{{ $user->id }}" @checked($user->is_active)>
                                                    <a href="{{ route('dashboard.users.show', $user) }}"
                                                        class="btn btn-info btn-sm" title="{{ __('dashboard.show') }}">
                                                        <i class="la la-eye"></i>
                                                    </a>
                                                    <form action="{{ route('dashboard.users.destroy', $user) }}"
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
                                        </tr>@empty<tr>
                                                <td colspan="7">{{ __('dashboard.no_data') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center">{{ $users->links() }}</div>
                </div>
            </div>
        </div>
    @endsection
    @section('js')
        <script>
            $(document).on('change', '.change-user-status', function() {
                const checkbox = $(this),
                    id = checkbox.attr('user-id');
                $.post("{{ route('dashboard.users.status', ':id') }}".replace(':id', id), {
                    _token: "{{ csrf_token() }}"
                }).done(function(response) {
                    const badge = $('#user-status-' + response.user.id);
                    badge.removeClass('badge-success badge-danger').addClass(response.user.is_active ?
                        'badge-success' : 'badge-danger').text(response.user.is_active ?
                        @json(__('dashboard.active')) : @json(__('dashboard.inactive')));
                }).fail(function() {
                    checkbox.prop('checked', !checkbox.prop('checked'));
                });
            });
        </script>
    @endsection
