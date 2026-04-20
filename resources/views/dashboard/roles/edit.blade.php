@extends('layouts.dashboard.app')
@section('title')
    Update Role
@endsection

@section('content')
<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
                <h3 class="content-header-title mb-0 d-inline-block">Basic Forms</h3>
                <div class="row breadcrumbs-top d-inline-block">
                    <div class="breadcrumb-wrapper col-12">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('dashboard.welcome')}}">Home</a>
                            </li>
                            <li class="breadcrumb-item"><a href="{{route('dashboard.roles.index')}}">Roles</a>
                            </li>
                            <li class="breadcrumb-item active"><a href="{{route('dashboard.roles.edit', $role->id)}}">Edit Role</a>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
           
        </div>
        
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title" id="basic-layout-colored-form-control">Update Role</h4>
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
                <div class="card-content collapse show">
                    <div class="card-body">

                        <form class="form" method="post" action="{{route('dashboard.roles.update', $role->id)}}">
                            @csrf
                            @method('PUT')
                            <div class="form-body">
                                {{-- <input hidden name="id" value="{{$role->id}}"> --}}
                                <h4 class="form-section"><i class="la la-eye"></i> About User</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="userinput1">Role English</label>
                                            <input type="text" id="userinput1" class="form-control border-primary"
                                                placeholder="Name" value="{{$role->getTranslation('role', 'en')}}" name="role[en]">
                                        </div>
                                        @error('role.en')
                                            <strong class="text-danger">{{$message}}</strong>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="userinput1">Role Arabic</label>
                                            <input type="text" id="userinput1" class="form-control border-primary"
                                                placeholder="Name" value="{{$role->getTranslation('role', 'ar')}}" name="role[ar]">
                                        </div>
                                        @error('role.ar')
                                            <strong class="text-danger">{{$message}}</strong>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                   @if (Config::get('app.locale') == 'ar')
                                   @foreach (config('permissions_ar') as $key=>$value)
                                   <div class="col-md-3">
                                       <input value="{{$key}}" type="checkbox" name="permissions[]" @checked(in_array($key, $role->permission))  class="checkbox">
                                       <label>{{$value}}</label>
                                   </div>
                                   @endforeach
                                   @error('permissions_ar')
                                       <strong class="text-danger">{{$message}}</strong>
                                   @enderror
                                   @else
                                   @foreach (config('permissions_en') as $key=>$value)
                                   <div class="col-md-3">
                                       <input value="{{$key}}" type="checkbox" name="permissions[]" @checked(in_array($key, $role->permission)) class="checkbox">
                                       <label>{{$value}}</label>
                                   </div>
                                   @endforeach
                                   @error('permissions_en')
                                       <strong class="text-danger">{{$message}}</strong>
                                   @enderror
                                   @endif
                                </div>
                            </div>
                            <div class="form-actions right">
                                <button type="button" class="btn btn-warning mr-1">
                                    <i class="ft-x"></i> Cancel
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="la la-check-square-o"></i> Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    @endsection
