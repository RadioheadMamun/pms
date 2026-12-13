@extends('master')
@section('title')
Users Trash | PMS
@endsection
@section('content')
@can('users.trash')
<style>
    .ppd {
        font-size: 24px;
        padding: 0 5px;
        margin: 0 5px;
        line-height: 0;
    }
    .html5buttons a {
        display: none;
    }
</style>
<!-- Breadcubs Area Start Here -->
<div class="breadcrumbs-area border">
    <ul>
        <li>
            <a href="{{ route('dashboard') }}">Home</a>
        </li>
        <li>Trash Users</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Project Table Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head">
                    <h3><i class="fas fa-user-times text-red"></i>&nbsp; Trash User List</h3>
                </div>
            </div>
            @if (session('UserRestore'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('UserRestore') }}
                </div>
            @endif
            @if (session('UserPermanentDelete'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('UserPermanentDelete') }}
                </div>
            @endif
        </div>
        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr style="text-align: center;">
                        <th class="text-center">ID</th>
                        <th class="text-center">Account Name</th>
                        <th class="text-center">User Post</th>
                        <th class="text-center">User Name</th>
                        <th class="text-center">User Type</th>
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
                            
                        </td>
                        <td class="text-center">
                            @can('users.restore')
                            <a class="item-title" href="{{ route('RestoreUser', $user->id) }}" data-toggle="tooltip" data-placement="top" title="Restore"><i class="fas fa-recycle text-dark-pastel-green"></i></a>&nbsp;&nbsp;
                            @endcan
                            @can('users.force-delete')
                            <a class="item-title" href="{{ route('PermanentDeleteUser', $user->id) }}" data-toggle="tooltip" data-placement="top" title="Permanent Delete"><i class="fas fa-user-times text-red"></i></a>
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
