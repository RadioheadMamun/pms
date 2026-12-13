@extends('master')
@section('title')
All User | PMS
@endsection
@section('content')
@can('users.view')
<style>
    .ppd {
        font-size: 24px;
        padding: 0 5px;
        margin: 0 5px;
        line-height: 0;
    }
</style>
<!-- Breadcubs Area Start Here -->
<div class="breadcrumbs-area border">
    <ul>
        <li>
            <a href="{{ route('dashboard') }}">Home</a>
        </li>
        <li>All User</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Project Table Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head">
                    <h3><i class="fas fa-users text-warning"></i> All User List</h3>
                </div>
            </div>
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('UserDelete'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('UserDelete') }}
                </div>
            @endif
        </div>
        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr class="text-center">
                        <th class="text-center">ID</th>
                        <th class="text-center">Account Name</th>
                        <th class="text-center">User Post</th>
                        <th class="text-center">User Name</th>
                        <th style="width: 80px;" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                    <tr>
                        <td class="text-center">{{ $loop->index + 1 }}</td>
                        <td>{{ $user->name ?? 'N/A' }}</td>
                        <td>{{ $user->post ?? 'N/A' }}</td>
                        <td>{{ $user->email ?? 'N/A' }}</td>
                        <td class="text-center">
                            {{-- <a class="item-title" href="#" data-toggle="tooltip" data-placement="top" title="View"><i class="fas fa-eye text-orange-peel"></i></a>&nbsp;&nbsp; --}}
                            @can('users.edit')
                            <a class="item-title" href="{{ route('EditUser', $user->id) }}" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fas fa-edit text-dark-pastel-green"></i></a>&nbsp;&nbsp;
                            @endcan
                            @can('users.trash')
                            <a class="item-title" href="{{ route('DeleteUser', $user->id) }}" data-toggle="tooltip" data-placement="top" title="Delete User"><i class="fas fa-user-times text-red"></i></a>
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Project Table Area End Here -->
@endcan
@endsection
