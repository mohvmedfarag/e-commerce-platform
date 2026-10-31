@extends('layouts.dashboard.app')
@section('title', __('dashboard.create_user'))
@section('content')
<div class="app-content content"><div class="content-wrapper"><div class="row justify-content-center"><div class="col-md-10"><div class="card"><div class="card-header"><h4 class="card-title">{{ __('dashboard.create_user') }}</h4></div><div class="card-body">
<div id="user-form-message"></div>
<form id="create-user-form" method="POST" action="{{ route('dashboard.users.store') }}">@csrf<div class="row">
<div class="col-md-6 form-group"><label>{{ __('dashboard.name') }}</label><input name="name" class="form-control" value="{{ old('name') }}" required>@error('name')<small class="text-danger">{{ $message }}</small>@enderror</div>
<div class="col-md-6 form-group"><label>{{ __('dashboard.email') }}</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required>@error('email')<small class="text-danger">{{ $message }}</small>@enderror</div>
<div class="col-md-6 form-group"><label>{{ __('dashboard.phone') }}</label><input name="phone" class="form-control" value="{{ old('phone') }}" required>@error('phone')<small class="text-danger">{{ $message }}</small>@enderror</div>
<div class="col-md-6 form-group"><label>{{ __('dashboard.password') }}</label><input type="password" name="password" class="form-control" required></div><div class="col-md-6 form-group"><label>{{ __('dashboard.password_confirmation') }}</label><input type="password" name="password_confirmation" class="form-control" required></div>
<div class="col-md-6 form-group"><label>{{ __('dashboard.country') }}</label><select name="country_id" id="country_id" class="form-control" required><option value="">--</option>@foreach ($countries as $country)<option value="{{ $country->id }}">{{ $country->getTranslation('name', app()->getLocale()) }}</option>@endforeach</select></div>
<div class="col-md-6 form-group"><label>{{ __('dashboard.governorate') }}</label><select name="governorate_id" id="governorate_id" class="form-control" required><option value="">--</option></select></div><div class="col-md-6 form-group"><label>{{ __('dashboard.city') }}</label><select name="city_id" id="city_id" class="form-control" required><option value="">--</option></select></div>
</div><button type="submit" class="btn btn-success" id="create-user-submit">{{ __('dashboard.save') }}</button> <a href="{{ route('dashboard.users.index') }}" class="btn btn-secondary">{{ __('dashboard.cancel') }}</a></form>
</div></div></div></div></div>
@endsection
@section('js')
<script>
const locations=@json($countries), locale=@json(app()->getLocale()); const nameOf=item=>item.name?.[locale]||item.name?.en||'';
$('#country_id').on('change',function(){const c=locations.find(x=>x.id==this.value), list=c?.governorates||[]; $('#governorate_id').html('<option value="">--</option>'); list.forEach(x=>$('#governorate_id').append(new Option(nameOf(x),x.id))); $('#city_id').html('<option value="">--</option>');});
$('#governorate_id').on('change',function(){const c=locations.find(x=>x.id==$('#country_id').val()), g=c?.governorates?.find(x=>x.id==this.value); $('#city_id').html('<option value="">--</option>'); (g?.cities||[]).forEach(x=>$('#city_id').append(new Option(nameOf(x),x.id)));});

$('#create-user-form').on('submit', function (event) {
    event.preventDefault();

    const form = $(this);
    const submit = $('#create-user-submit');
    const message = $('#user-form-message');
    form.find('.is-invalid').removeClass('is-invalid');
    form.find('.ajax-error').remove();
    submit.prop('disabled', true);

    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: form.serialize(),
        dataType: 'json',
        headers: { 'Accept': 'application/json' }
    }).done(function (response) {
        message.html('<div class="alert alert-success">' + response.message + '</div>');
        form[0].reset();
        $('#governorate_id, #city_id').html('<option value="">--</option>');
    }).fail(function (xhr) {
        if (xhr.status === 422 && xhr.responseJSON?.errors) {
            $.each(xhr.responseJSON.errors, function (field, errors) {
                const input = form.find('[name="' + field + '"]');
                input.addClass('is-invalid');
                input.after('<div class="text-danger ajax-error">' + errors[0] + '</div>');
            });
            message.html('<div class="alert alert-danger">{{ __('dashboard.validation_error') }}</div>');
            return;
        }

        message.html('<div class="alert alert-danger">{{ __('dashboard.error_msg') }}</div>');
    }).always(function () {
        submit.prop('disabled', false);
    });
});
</script>
@endsection
