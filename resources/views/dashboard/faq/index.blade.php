@extends('layouts.dashboard.app')
@section('title')
    {{ __('dashboard.faq') }}
@endsection

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
                    <h3 class="content-header-title mb-0 d-inline-block">{{ __('dashboard.faq') }}</h3>
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a
                                        href="{{ route('dashboard.welcome') }}">{{ __('dashboard.dashboard') }}</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('dashboard.faqs.index') }}">
                                        {{ __('dashboard.faq') }}</a>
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
                                    {{ __('dashboard.faq') }}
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
                                                data-target="#createFaqModal">
                                                {{ __('dashboard.create_faq') }}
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

                                        @include('dashboard.faq._create')
                                        @include('dashboard.faq._update')
                                    </div>


                                    <!-- Collapsible with Border Color -->
                                    <div class="col-xl-12 col-lg-12">
                                        <div class="mb-1">
                                            <h5 class="mb-0">Faqs</h5>
                                        </div>
                                        <div class="card" id="headingCollapse51">
                                            @forelse ($faqs as $faq)
                                                <div class="faq-item" id="faq-{{ $faq->id }}">

                                                    <div role="tabpanel" class="card-header border-success">
                                                        <a data-toggle="collapse" href="#answer{{ $faq->id }}"
                                                            class="font-medium-1 success">

                                                            {{ $faq->question }} #{{ $loop->iteration }}
                                                        </a>

                                                        <a href="#" class="delete-faq" data-id="{{ $faq->id }}">
                                                            <i class="la la-trash float-right text-danger"></i>
                                                        </a>

                                                        <a href="#" class="edit-faq" data-toggle="modal"
                                                            data-target="#updateFaqModal" data-id="{{ $faq->id }}"
                                                            data-question-en="{{ $faq->getTranslation('question', 'en') }}"
                                                            data-question-ar="{{ $faq->getTranslation('question', 'ar') }}"
                                                            data-answer-en="{{ $faq->getTranslation('answer', 'en') }}"
                                                            data-answer-ar="{{ $faq->getTranslation('answer', 'ar') }}">
                                                            <i class="la la-edit float-right"></i>
                                                        </a>
                                                    </div>

                                                    <div id="answer{{ $faq->id }}"
                                                        class="card-collapse collapse show">
                                                        <div class="card-body">
                                                            {{ $faq->answer }}
                                                        </div>
                                                    </div>

                                                </div>

                                            @empty
                                                <div class="card-header border-success">
                                                    <a data-toggle="collapse" href="#collapse51" aria-expanded="true"
                                                        aria-controls="collapse51" class="font-medium-1 success">No
                                                        Data</a>
                                                </div>
                                            @endforelse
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
    <script>
        $(document).on('click', '.edit-faq', function() {

            let id = $(this).data('id');

            $('#faq_id').val(id);

            $('#question_en').val($(this).data('question-en'));
            $('#question_ar').val($(this).data('question-ar'));

            $('#answer_en').val($(this).data('answer-en'));
            $('#answer_ar').val($(this).data('answer-ar'));

            let url = "{{ route('dashboard.faqs.update', ':id') }}";
            url = url.replace(':id', id);

            $('#update-faq-form').attr('action', url);

        });

        $('#create-faq-form').submit(function(e) {

            e.preventDefault();

            let form = $(this);

            $.ajax({

                url: "{{ route('dashboard.faqs.store') }}",
                type: "POST",
                data: form.serialize(),

                beforeSend: function() {
                    $('#create-faq-errors').html('');
                },

                success: function(response) {

                    if (response.status) {
                        $('#createFaqModal').modal('hide');

                        form.trigger('reset');

                        $('.tostar_success').text(response.message).show();

                        setTimeout(function() {
                            $('.tostar_success').hide();
                        }, 5000);

                        setTimeout(function() {
                            location.reload();
                        }, 800);
                    }
                },

                error: function(xhr) {

                    $('#create-faq-errors').html('');

                    if (xhr.status == 422) {

                        $.each(xhr.responseJSON.errors, function(key, value) {

                            $('#create-faq-errors').append(
                                '<div class="alert alert-danger">' +
                                value[0] +
                                '</div>'
                            );
                        });

                    } else {

                        $('.tostar_error').text('Something went wrong.').show();
                    }
                }
            });
        });

        $(document).on('click', '.delete-faq', function(e) {

            e.preventDefault();

            if (!confirm('Are you sure?')) {
                return;
            }

            let button = $(this);
            let id = button.data('id');

            $.ajax({

                url: "{{ route('dashboard.faqs.destroy', ':id') }}".replace(':id', id),

                type: "DELETE",

                data: {
                    _token: "{{ csrf_token() }}"
                },

                success: function(response) {

                    if (response.status) {

                        $('#faq-' + id).fadeOut(300, function() {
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
