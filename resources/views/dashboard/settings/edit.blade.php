@extends('layouts.dashboard.app')

@section('title')
    {{ __('dashboard.settings') }}
@endsection


@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
                    <h3 class="content-header-title mb-0 d-inline-block">
                        {{ __('dashboard.settings') }}
                    </h3>
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard.welcome') }}">
                                        {{ __('dashboard.dashboard') }}
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">
                                    {{ __('dashboard.settings') }}
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
                @include('layouts.dashboard.includes.button-header')
            </div>
            <div class="row" style="display:flex;justify-content:center">
                <div class="col-md-11">
                    <div class="content-body">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">
                                    {{ __('dashboard.settings') }}
                                </h4>
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    @include('layouts.dashboard.includes.tostar-success')
                                    @include('layouts.dashboard.includes.tostar-error')
                                    <form action="{{ route('dashboard.settings.update') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-body">
                                            {{-- Site Name --}}
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>
                                                            {{ __('dashboard.site_name_en') }}
                                                        </label>
                                                        <input type="text" name="site_name[en]" class="form-control"
                                                            value="{{ $setting->getTranslation('site_name', 'en') }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>
                                                            {{ __('dashboard.site_name_ar') }}
                                                        </label>
                                                        <input type="text" name="site_name[ar]" class="form-control"
                                                            value="{{ $setting->getTranslation('site_name', 'ar') }}">
                                                    </div>

                                                </div>

                                            </div>



                                            {{-- Description --}}

                                            <div class="row">

                                                <div class="col-md-6">

                                                    <div class="form-group">

                                                        <label>
                                                            {{ __('dashboard.site_desc_en') }}
                                                        </label>

                                                        <textarea name="site_desc[en]" class="form-control" rows="4">{{ $setting->getTranslation('site_desc', 'en') }}</textarea>

                                                    </div>

                                                </div>


                                                <div class="col-md-6">

                                                    <div class="form-group">

                                                        <label>
                                                            {{ __('dashboard.site_desc_ar') }}
                                                        </label>

                                                        <textarea name="site_desc[ar]" class="form-control" rows="4">{{ $setting->getTranslation('site_desc', 'ar') }}</textarea>

                                                    </div>

                                                </div>

                                            </div>



                                            {{-- Contact --}}

                                            <div class="row">


                                                <div class="col-md-4">

                                                    <div class="form-group">

                                                        <label>
                                                            {{ __('dashboard.phone') }}
                                                        </label>

                                                        <input type="text" name="site_phone" class="form-control"
                                                            value="{{ $setting->site_phone }}">

                                                    </div>

                                                </div>



                                                <div class="col-md-4">

                                                    <div class="form-group">

                                                        <label>
                                                            {{ __('dashboard.email') }}
                                                        </label>

                                                        <input type="email" name="site_email" class="form-control"
                                                            value="{{ $setting->site_email }}">

                                                    </div>

                                                </div>



                                                <div class="col-md-4">

                                                    <div class="form-group">

                                                        <label>
                                                            {{ __('dashboard.support_email') }}
                                                        </label>

                                                        <input type="email" name="email_support" class="form-control"
                                                            value="{{ $setting->email_support }}">

                                                    </div>

                                                </div>


                                            </div>



                                            {{-- Address --}}

                                            <div class="row">


                                                <div class="col-md-6">

                                                    <div class="form-group">

                                                        <label>
                                                            {{ __('dashboard.site_address_en') }}
                                                        </label>

                                                        <input type="text" name="site_address[en]" class="form-control"
                                                            value="{{ $setting->getTranslation('site_address', 'en') }}">

                                                    </div>

                                                </div>



                                                <div class="col-md-6">

                                                    <div class="form-group">

                                                        <label>
                                                            {{ __('dashboard.site_address_ar') }}
                                                        </label>

                                                        <input type="text" name="site_address[ar]" class="form-control"
                                                            value="{{ $setting->getTranslation('site_address', 'ar') }}">

                                                    </div>

                                                </div>


                                            </div>




                                            {{-- Social Media --}}

                                            <div class="row">


                                                <div class="col-md-4">
                                                    <input type="text" name="facebook" class="form-control"
                                                        placeholder="Facebook" value="{{ $setting->facebook }}">
                                                </div>


                                                <div class="col-md-4">
                                                    <input type="text" name="instagram" class="form-control"
                                                        placeholder="Instagram" value="{{ $setting->instagram }}">
                                                </div>


                                                <div class="col-md-4">
                                                    <input type="text" name="youtube" class="form-control"
                                                        placeholder="Youtube" value="{{ $setting->youtube }}">
                                                </div>


                                            </div>



                                            <br>



                                            {{-- Images --}}


                                            <div class="row">


                                                <div class="col-md-6">


                                                    <label>
                                                        {{ __('dashboard.logo') }}
                                                    </label>


                                                    <input type="file" name="logo" class="form-control">


                                                    @if ($setting->logo)
                                                        <img src="{{ asset($setting->logo) }}" width="100"
                                                            class="mt-2">
                                                    @endif


                                                </div>



                                                <div class="col-md-6">


                                                    <label>
                                                        {{ __('dashboard.favicon') }}
                                                    </label>


                                                    <input type="file" name="favicon" class="form-control">


                                                    @if ($setting->favicon)
                                                        <img src="{{ asset($setting->favicon) }}"
                                                            width="50" class="mt-2">
                                                    @endif


                                                </div>


                                            </div>



                                        </div>



                                        <div class="form-actions mt-3">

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
