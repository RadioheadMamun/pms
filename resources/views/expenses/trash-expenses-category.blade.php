@extends('master')
@section('title')
Trash Expenses Category | PMS
@endsection
@section('content')

@can('expense-categories.trash')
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
        <li>Trash Expenses Category</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Project Table Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head">
                    <div class="head"><h3>Trash Expense Category</h3></div>
                </div>
            </div>
            @if (session('CategoryRestored'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('CategoryRestored') }}
                </div>
            @endif
            @if (session('CategoryPermanentlyDeleted'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('CategoryPermanentlyDeleted') }}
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
                                    @can('expense-categories.restore')
<a class="item-title" href="{{ route('RestoreExpenseCategory', $category->id) }}" data-toggle="tooltip" data-placement="top" title="Restore"><i class="fas fa-recycle text-dark-pastel-green"></i></a>
@endcan&nbsp;&nbsp;&nbsp;
                                    @can('expense-categories.force-delete')
<a class="item-title" href="{{ route('PermanentDeleteExpenseyCategory', $category->id) }}" data-toggle="tooltip" data-placement="top" title="Permanent Delete"><i class="fas fa-trash-alt text-orange-red"></i></a>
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
