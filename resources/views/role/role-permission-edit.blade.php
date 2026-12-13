@extends('master')
@section('title')
Role Wise Permission Edit | PMS
@endsection

@section('content')
@can('roles.manage-permissions')

<!-- Breadcubs Area Start Here -->
<div class="breadcrumbs-area">
    <ul>
        <li>
            <a href="{{ route('dashboard') }}">Home</a>
        </li>
        <li>Role Manager</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Role Wise Permission Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title">
                <h3 style="margin-bottom: 5px;">Role Wise Permission Edit &nbsp;</h3>
                @if (session('RolePermission'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('RolePermission') }}
                    </div>
                @endif
            </div>
        </div>
        <form class="login-form" action="{{ route('RolePermissionUpdate') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $role->id }}">
            <div class="row gutters-15">
                <div class="form-group col-4-xxxl col-xl-4 col-lg-4 col-md-6 col-12">
                    <label for="rolename">Role Name</label>
                    <input type="text" value="{{ $role->name }}" disabled name="rolename" id="rolename" class="form-control" style="border: none;">
                </div>
                <div class="form-group col-4-xxxl col-xl-4 col-lg-4 col-md-6 col-12">
                    <label for="permission">Select Permission</label>
                    @foreach ($permissions as $permission)
                        <li style="list-style: none;" class="text-left">
                            <input {{ $role->hasPermissionTo($permission->name) ? "checked" : '' }} type="checkbox" name="permission[]" value="{{ $permission->name }}"> {{ $permission->name ?? 'N/A' }}
                        </li>
                    @endforeach
                </div>
                <div class="form-group col-12">
                    <button type="submit" class="btn-gradient-yellow btn-hover-bluedark text-white border-0" onclick="submitForm(this);">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Role Wise Permission Area End Here -->

@else
    <div class="alert alert-danger">You do not have permission to access this page.</div>
@endcan
@endsection
