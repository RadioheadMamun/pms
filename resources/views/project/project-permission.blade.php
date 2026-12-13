@extends('master')
@section('title')
Project Wise User Permission | PMS
@endsection
@section('content')
@can('projects.manage-user-access')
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
        <li>Project Wise User Permission</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Project Wise User Permission Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head">
                    <div class="head"><h3>Project Wise User Permission</h3></div>
                </div>
                <div class="button" style="padding-left: 15px;">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target=".ProjectPermission" style="font-size: 14px; background:#0000ff; border:none;"><i class="fas fa-plus"></i> Add</button>
                </div>
                <!-- Model -->
                <div class="modal fade ProjectPermission" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="card height-auto">
                                <div class="card-body">
                                    <div class="heading-layout1">
                                        <div class="item-title row">
                                            <div class="head">
                                                <h3><i class="fas fa-cart-plus text-primary"></i> Project Wise User Permission</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <form class="new-added-form" action="{{ route('PostProjectPermission') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-xl-6 col-lg-6 col-12 form-group">
                                                <label>Choose Project</label>
                                                <select class="form-control @error('project_id') is-invalid @enderror" name="project_id" style="border: 1px solid #000 !important;" value="{{ old('project_id') }}">
                                                    <option value="">Select Project</option>
                                                    @foreach ($projects as $project)
                                                        <option value="{{ $project->id }}">{{ $project->project_name ?? 'N/A' }}</option>
                                                    @endforeach
                                                </select>
                                                @error('project_id')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-12 form-group">
                                                <label>User</label>
                                                <select class="form-control @error('user_id') is-invalid @enderror"value="{{ old('user_id') }}" name="user_id" style="border: 1px solid #000 !important;">
                                                    <option value="">Select User</option>
                                                    @foreach ($users as $user)
                                                        <option value="{{ $user->id }}">{{ $user->name ?? 'N/A' }}</option>
                                                    @endforeach
                                                </select>
                                                @error('user_id')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-12 form-group mg-t-8">
                                                <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark" onclick="submitForm(this);">Save</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('delete'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('delete') }}
                </div>
            @endif
        </div>
        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">SN</th>
                        <th width="50%" class="text-center">Project Name</th>
                        <th width="10%" class="text-center">User Name</th>
                        <th width="10%" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($project_permissions as $project_permission)
                    <tr>
                        <td class="text-center">{{ $loop->index + 1 }}</td>
                        <td>{{ $project_permission->get_project->project_name ?? 'N/A' }}</td>
                        <td class="text-center">{{ $project_permission->get_user->name ?? 'N/A' }}</td>
                        <td class="text-center">
                            <a class="item-title" href="" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fas fa-edit text-dark-pastel-green"></i></a>&nbsp;&nbsp;&nbsp;
                            <a class="item-title" href="{{ route('DeleteProjectPermission', $project_permission->id) }}" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fas fa-trash-alt text-orange-red"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Project Wise User Permission Area End Here -->

@endcan
@endsection
