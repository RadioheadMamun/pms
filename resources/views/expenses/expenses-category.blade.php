@extends('master')
@section('title')
Expenses Category | PMS
@endsection
@section('content')

@can('expense-categories.view')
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
        <li>Expenses Category</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Project Table Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head">
                    <div class="head"><h3><i class="fas fa-list text-blue"></i> Expense Category List</h3></div>
                </div>
                <div class="button" style="padding-left: 15px;">
                    @can('expense-categories.create')
<button type="button" class="btn btn-primary" data-toggle="modal" data-target=".ExpensesCategoryAdd" style="font-size: 14px; background:#0000ff; border:none;"><i class="fas fa-plus"></i> Add</button>
@endcan
                </div>
                <!-- Model -->
                <div class="modal fade ExpensesCategoryAdd" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="card height-auto">
                                <div class="card-body">
                                    <div class="heading-layout1">
                                        <div class="item-title row">
                                            <div class="head"><h3><i class="fas fa-plus-circle text-orange"></i> Add Expense Category</h3></div>
                                        </div>
                                    </div>
                                    <form class="new-added-form from-prevent-multiple-submits" action="{{ route('PostExpenseCategory') }}"  method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-xl-6 col-lg-6 col-12 form-group">
                                                <label>Category Name</label>
                                                <input type="text" name="category_name" placeholder="Category Name" class="form-control @error('category_name') is-invalid @enderror" value="{{ old('category_name') }}" required>
                                                @error('category_name')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-xl-3 col-lg-6 col-12 form-group">
                                                <label>Set Default?</label>
                                                <select class="form-control input-sm" name="default" id="default">
                                                    <option value="NO">NO</option>
                                                    <option value="YES">YES</option>
                                                </select>
                                            </div>
                                            <div class="col-12 form-group mg-t-8">
                                                <button type="submit" id="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark from-prevent-multiple-submits" onclick="return validateForm(this);">Save</button>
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
            @if (session('CategoryDeleted'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('CategoryDeleted') }}
                </div>
            @endif
        </div>
        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">ID</th>
                        <th>Expense Name</th>
                        <th width="5%" class="text-center">Set Default?</th>
                        <th width="20%" class="text-center">User</th>
                        <th width="10%" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td class="text-center">{{ $loop->index + 1 }}</td>
                            <td>{{ $category->category_name ?? 'N/A' }}</td>
                            <td class="text-center">
                                @if ($category->default == 'YES')
                                    <span class="badge-pill badge-success s2">Yes</span>
                                @else
                                    <span class="badge-pill badge-danger s2">No</span>
                                @endif
                            </td>
                            <td>
                                @if ($category->update_user == NULL)
                                    {{ $category->get_user->name ?? 'N/A' }}
                                @elseif($category->update_user == $category->add_user)
                                    {{ $category->get_user->name ?? 'N/A' }}
                                @else
                                    {{ $category->get_user->name ?? 'N/A' }} (<span style="color: #0000ff">Update by {{ $category->up_user->name ?? 'N/A' }}</span>)
                                @endif
                            </td>
                            <td class="text-center">
                                @can('expense-categories.edit')
                                    <a class="item-title" href="{{ route('EditExpenseCategory', $category->id) }}" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fas fa-edit text-dark-pastel-green"></i></a>&nbsp;&nbsp;&nbsp;
                                @endcan
                                @can('expense-categories.trash')
                                    <a class="item-title" href="{{ route('DeleteExpenseCategory', $category->id) }}" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fas fa-trash-alt text-orange-red"></i></a>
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
