@extends('master')
@section('title')
User Add | PMS
@endsection
@section('content')
@can('users.create')

<style>
    .ppd {
        font-size: 24px;
        padding: 0 5px;
        margin: 0 5px;
        line-height: 0;
    }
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
<div class="breadcrumbs-area border">
    <ul>
        <li>
            <a href="{{ route('dashboard') }}">Home</a>
        </li>
        <li>Add New User</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Add User Table Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head"><h3><i class="fas fa-user-plus text-primary"></i> Add New User</h3></div>
            </div>
        </div>
        <form class="new-added-form from-prevent-multiple-submits" action="{{ route('PostUser') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>User Name</label>
                    <input type="text" placeholder="User Name" name="name" id="name" class="form-control" :value="old('name')" required autofocus autocomplete="name">
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-danger alert"/>
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>User Post</label>
                    <input type="text" placeholder="User Post" name="post" id="post" class="form-control">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>User Email</label>
                    <input type="email" placeholder="User Email" name="email" id="email" class="form-control" :value="old('email')" required autofocus autocomplete="email">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger alert"/>
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>User Phone</label>
                    <input type="text" placeholder="User Phone" name="phone" id="phone" class="form-control" :value="old('phone')" autofocus autocomplete="phone">
                    <x-input-error :messages="$errors->get('phone')" class="mt-2 text-danger alert"/>
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>User Image</label>
                    <input type="file" class="form-control" name="image">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Password</label>
                    <input type="password" placeholder="Password" name="password" id="password" class="form-control" :value="old('password')" required autofocus autocomplete="password">
                    <i toggle="#password" class="fa fa-fw fa-eye toggle-password field-icon"></i>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger alert"/>
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Confirm Password</label>
                    <input type="password" placeholder="Confirm Password" name="password_confirmation" id="password_confirmation" class="form-control" :value="old('password_confirmation')" required autofocus autocomplete="password_confirmation">
                    <i toggle="#password_confirmation" class="fa fa-fw fa-eye toggle-password field-icon"></i>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-danger alert"/>
                </div>
                <div class="col-12 form-group mg-t-8">
                    <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark from-prevent-multiple-submits" onclick="return validateForm();">Save</button>
                    <span class="text-danger" id="submit_error"></span>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Add User Table Area End Here -->
@endcan
@endsection
