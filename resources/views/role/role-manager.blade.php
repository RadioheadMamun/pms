@extends('master')
@section('title')
Role Manager | PMS
@endsection

@section('content')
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
@can('roles.view')
<!-- User Role & Permission Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title">
                <h3 style="margin-bottom: 5px;">User Role Permission &nbsp; @can('roles.assign-to-users')
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#user-role" style="font-size: 20px; background:#0000ff; border:none;"><i class="fas fa-plus"></i> User Role Add</button></h3>
                @if (session('RolePermission'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('RolePermission') }}
                    </div>
                @endif
                @if (session('UserExtraPermissionUpdate'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('UserExtraPermissionUpdate') }}
                    </div>
                @endif
                @if (session('UserRoleUpdate'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('UserRoleUpdate') }}
                    </div>
                @endif
                @endcan
                @can('roles.assign-to-users')
                <!-- Role Add Modal -->
                <div class="modal sign-up-modal fade" id="user-role" tabindex="-1" role="dialog"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-body">
                                <div class="close-btn">
                                    <button type="button" class="close" data-dismiss="modal"
                                        aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form class="login-form" action="{{ route('UserRole') }}" method="POST">
                                    @csrf
                                    <div class="row gutters-15">
                                        <div class="form-group col-12">
                                            <label for="userid">Select User</label>
                                            <select class="form-control" name="userid" id="userid">
                                                @foreach ($users as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name ?? 'N/A' }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-12">
                                            <label for="rolename">Select Role</label>
                                            <select class="form-control" name="rolename" id="rolename">
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role->name }}">{{ $role->name ?? 'N/A' }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-12">
                                            <button type="submit" class="btn-gradient-yellow btn-hover-bluedark text-white border-0" onclick="submitForm(this);">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
                @endcan
        <div class="table-responsive">
            <table class="table table-bordered display example">
                <thead>
                    <tr class="text-center">
                        <th class="text-center" width="2%">SN</th>
                        <th class="text-center" width="15%">User Name</th>
                        <th class="text-center" width="8%">Role Name</th>
                        <th class="text-center">Permission Name </th>
                        <th class="text-center" class="text-center" width="5%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $user->name ?? 'N/A' }}</td>
                            <td>
                                @foreach ($user->getRoleNames() as $item)
                                    <li style="list-style: none;">{{ $item ?? 'N/A' }}</li>
                                @endforeach
                            </td>
                            <td>
                                @foreach ($user->getAllPermissions() as $item)
                                    <li style="list-style: none; display: inline; background: #ffae01; color: #fff; margin-right: 5px; padding: 0 5px; border-radius: 5px;">{{ $item->name ?? 'N/A' }} </li>
                                @endforeach
                            </td>
                            <td class="text-center">
                                @can('roles.assign-extra-permissions')
                                <a class="dropdown-item task_action" href="{{ route('UserExtraPermission', $user->id) }}" data-toggle="tooltip" data-placement="top" title="Extra Permission"><i class="fas fa-universal-access text-blue"></i></a>
                                @endcan
                                @can('roles.assign-to-users')
                                <a class="dropdown-item task_action" href="{{ route('UserRoleEdit', $user->id) }}" data-toggle="tooltip" data-placement="top" title="Role Edit"><i class="fas fa-edit text-green"></i></a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- User Role & Permission Area End Here -->
@endcan
@can('roles.view')
<!-- Role Wise Permission Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title">
                <h3 style="margin-bottom: 5px;">Role Permission &nbsp; @can('roles.manage-permissions')
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#role-permision" style="font-size: 20px; background:#0000ff; border:none;"><i class="fas fa-plus"></i> Role Permission Add</button></h3>
                @if (session('RolePermission'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('RolePermission') }}
                    </div>
                @endif
                @if (session('RolePermissionUpdate'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('RolePermissionUpdate') }}
                    </div>
                @endif
                <!-- Role Add Modal -->
                <div class="modal sign-up-modal fade" id="role-permision" tabindex="-1" role="dialog"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-body">
                                <div class="close-btn">
                                    <button type="button" class="close" data-dismiss="modal"
                                        aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form class="login-form" action="{{ route('RolePermission') }}" method="POST">
                                    @csrf
                                    <div class="row gutters-15">
                                        <div class="form-group col-12">
                                            <label for="rolename">Select Role</label>
                                            <select class="form-control" name="rolename" id="rolename">
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role->name }}">{{ $role->name ?? 'N/A' }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-12">
                                            <label for="permission">Select Permission</label>
                                            @foreach ($permissions as $permission)
                                                <li style="list-style: none;" class="text-left">
                                                    <input type="checkbox" name="permission[]" value="{{ $permission->name }}"> {{ $permission->name ?? 'N/A' }}
                                                </li>
                                            @endforeach
                                        </div>
                                        <div class="form-group col-12">
                                            <button type="submit" class="btn-gradient-yellow btn-hover-bluedark text-white border-0" onclick="submitForm(this);">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
                @endcan
        <div class="table-responsive">
            <table class="table table-bordered display example">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">SN</th>
                        <th class="text-center" width="10%">Role Name</th>
                        <th class="text-center" width="80%">Permission Name </th>
                        <th class="text-center" width="5%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $role->name ?? 'N/A' }}</td>
                            <td>
                                @foreach ($role->getPermissionNames() as $item)
                                    <li style="list-style: none; display: inline; background: #ffae01; color: #fff; margin-right: 5px; padding: 0 5px; border-radius: 5px;">{{ $item ?? 'N/A' }} </li>
                                @endforeach
                            </td>
                            <td class="text-center">
                                @can('roles.manage-permissions')
                                <a class="dropdown-item task_action" href="{{ route('RolePermissionEdit', $role->id) }}" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fas fa-edit text-green"></i></a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Role Wise Permission Area End Here -->
@endcan
@can('roles.view')
<!-- Role Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title">
                <h3 style="margin-bottom: 5px;">All Role
                    {{-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#role-add" style="font-size: 20px;"><i class="fas fa-plus"></i> Role Add</button> --}}
                </h3>
                @if (session('RoleAdd'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('RoleAdd') }}
                    </div>
                @endif
                @if (session('RoleDelete'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('RoleDelete') }}
                    </div>
                @endif
                <!-- Role Add Modal -->
                {{-- <div class="modal sign-up-modal fade" id="role-add" tabindex="-1" role="dialog"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-body">
                                <div class="close-btn">
                                    <button type="button" class="close" data-dismiss="modal"
                                        aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form class="login-form" action="{{ route('AddRole') }}" method="POST">
                                    @csrf
                                    <div class="row gutters-15">
                                        <div class="form-group col-12">
                                            <label for="permissionname">Role Name</label>
                                            <input type="text" placeholder="Role Name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                                            @error('name')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-group col-12">
                                            <button type="submit" class="btn-gradient-yellow btn-hover-bluedark text-white border-0" onclick="submitForm(this);">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered display example">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">SN</th>
                        <th class="text-center" width="50%">Name</th>
                        <th class="text-center" width="10%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $role->name ?? 'N/A' }}</td>
                            <td class="text-center">
                                @can('roles.delete')
                                <a class="dropdown-item task_action" href="{{ route('DeleteRole', $role->id) }}" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fas fa-trash-alt text-orange-red"></i></a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Role Area End Here -->
@endcan
@can('roles.view')
<!-- Permission Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title">
                <h3 style="margin-bottom: 5px;">All Permission
                    {{-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#permission-add" style="font-size: 20px;"><i class="fas fa-plus"></i> Permission Add</button> --}}
                </h3>
                @if (session('PermissionAdd'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('PermissionAdd') }}
                    </div>
                @endif
                @if (session('PermissionDelete'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('PermissionDelete') }}
                    </div>
                @endif
                <!-- Permission Add Modal -->
                {{-- <div class="modal sign-up-modal fade" id="permission-add" tabindex="-1" role="dialog"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-body">
                                <div class="close-btn">
                                    <button type="button" class="close" data-dismiss="modal"
                                        aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form class="login-form" action="{{ route('AddPermission') }}" method="POST">
                                    @csrf
                                    <div class="row gutters-15">
                                        <div class="form-group col-12">
                                            <label for="permissionname">Permission Name</label>
                                            <input type="text" placeholder="Permission Name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                                            @error('name')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-group col-12">
                                            <button type="submit" class="btn-gradient-yellow btn-hover-bluedark text-white border-0" onclick="submitForm(this);">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered display example" width="100%">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">SN</th>
                        <th class="text-center" width="50%">Name</th>
                        <th class="text-center" width="10%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($permissions as $permission)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $permission->name ?? 'N/A' }}</td>
                            <td class="text-center">
                                @can('roles.manage-permissions')
                                <a class="dropdown-item task_action" href="{{ route('DeletePermission', $permission->id) }}" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fas fa-trash-alt text-orange-red"></i></a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Permission Area End Here -->
@endcan
@endsection
