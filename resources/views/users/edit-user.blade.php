@extends('master')
@section('title')
User Edit | PMS
@endsection
@section('content')
<style>
    form .form-group {
        position: relative;
        z-index: 1;
    }
    form .form-group .field-icon {
        position: absolute;
        z-index: 1;
        right: 30px;
        bottom: 18px;
        font-size: 14px;
        color: #898989;
    }
    form .form-group .field-icon:before {
        padding: 17px 10px;
    }
</style>
<!-- Breadcubs Area Start Here -->
<div class="breadcrumbs-area">
    <ul>
        <li>
            <a href="{{ route('dashboard') }}">Home</a>
        </li>
        <li>Edit User</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Edit User Area Start Here -->
<div class="card height-auto">
    @can('users.edit')
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title">
                <h3><i class="fas fa-edit text-green"></i> Edit User</h3>
                @if (session('UserUpdate'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('UserUpdate') }}
                    </div>
                @endif
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
            </div>
        </div>
        <form class="new-added-form" action="{{ route('UpdateUser') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" value="{{ $user->id }}" name="id">
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Name</label>
                    <input type="text" id="name" class="form-control" name="name" placeholder="Name" :value="old('name')" required autofocus autocomplete="name" value="{{ $user->name }}">
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-danger" />
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>User Post</label>
                    <input type="text" placeholder="User Post" name="post" id="post" value="{{ $user->post}}" class="form-control">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Email</label>
                    <input type="email" id="email" class="form-control"  value="{{ $user->email}}" disabled>
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Phone</label>
                    <input type="text" id="phone" class="form-control" name="phone" placeholder="Phone" :value="old('phone')" autocomplete="phone" value="{{ $user->phone}}">
                    <x-input-error :messages="$errors->get('phone')" class="mt-2 text-danger" />
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Image</label>
                    <input type="file" id="image" class="form-control" name="image" :value="old('image')" autofocus autocomplete="image">
                    <x-input-error :messages="$errors->get('image')" class="mt-2 text-danger" />
                </div>
                <div class="col-12 form-group mg-t-8">
                    <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark" onclick="submitForm(this);">Update</button>
                </div>
            </div>
        </form>
    </div>
    @endcan
    @can('users.update-password')
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title">
                <h3><i class="fas fa-edit text-green"></i> Edit Password</h3>
                @if (session('UserPasswordUpdate'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('UserPasswordUpdate') }}
                    </div>
                @endif
            </div>
        </div>
        <form class="new-added-form" action="{{ route('UpdatePassowrd') }}" method="POST">
            @csrf
            <input type="hidden" value="{{ $user->id }}" name="id">
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Old Password</label>
                    <input id="old_password" type="password" class="form-control" placeholder="Password" value="{{ $user->password_confirmation }}" disabled>
                    <i toggle="#old_password" class="fa fa-fw fa-eye toggle-password field-icon"></i>
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>New Password</label>
                    <input id="password" type="password" class="form-control" name="password" placeholder="Password">
                    <i toggle="#password" class="fa fa-fw fa-eye toggle-password field-icon"></i>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Confirm Password</label>
                    <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" placeholder="Confirm Password">
                    <i toggle="#password_confirmation" class="fa fa-fw fa-eye toggle-password field-icon"></i>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-danger" />
                </div>
                <div class="col-12 form-group mg-t-8">
                    <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark">Save</button>
                </div>
            </div>
        </form>
    </div>
    @endcan
</div>
<!-- Edit User Area End Here -->
@endsection
