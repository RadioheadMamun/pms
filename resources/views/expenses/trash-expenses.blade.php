@extends('master')
@section('title')
Expenses Trash | PMS
@endsection
@section('content')

@can('expenses.trash')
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
        <li>Expenses Trash</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Project Table Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head">
                    <div class="head"><h3>Expense Trash</h3></div>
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
                        <th width="5%" class="text-center">ID</th>
                        <th>Expense Name</th>
                        <th>Project Name</th>
                        <th>Expense Type</th>
                        <th>Amount</th>
                        <th>Requested</th>
                        <th>Given Date</th>
                        <th>User</th>
                        <th width="10%" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($expenses as $expense)
                        <tr>
                            <td class="text-center">{{ $loop->index + 1 }}</td>
                            <td class="text-left">{{ $expense->get_project->project_name ?? 'N/A' }}</td>
                            <td class="text-left">{{ $expense->exp_category->category_name ?? 'N/A' }}</td>
                            <td class="text-left">{{ $expense->expense_name ?? 'N/A' }}</td>
                            <td class="text-right">{{ $expense->amount ?? '000' }} €</td>
                            <td class="text-left">{{ $expense->requested ?? 'N/A' }}</td>
                            <td class="text-left">{{ \Carbon\Carbon::parse($expense->given_date)->format('d/m/Y') ?? 'N/A' }}</td>
                            <td class="text-left">
                                @if ($expense->update_user == NULL)
                                    {{ $expense->get_user->name ?? 'N/A' }}
                                @elseif($expense->update_user == $expense->add_user)
                                    {{ $expense->get_user->name ?? 'N/A' }}
                                @else
                                    {{ $expense->get_user->name ?? 'N/A' }} (<span style="color: #0000ff">Update by {{ $expense->up_user->name ?? 'N/A' }}</span>)
                                @endif
                            </td>
                            <td class="text-center">
                                @can('expenses.restore')
                                    <a class="item-title" href="{{ route('RestoreExpense', $expense->id) }}" data-toggle="tooltip" data-placement="top" title="Restore"><i class="fas fa-recycle text-dark-pastel-green"></i></a>&nbsp;&nbsp;&nbsp;
                                @endcan
                                @can('expenses.force-delete')
                                    <a class="item-title" href="{{ route('PermanentDeleteExpensey', $expense->id) }}" data-toggle="tooltip" data-placement="top" title="Permanent Delete"><i class="fas fa-trash-alt text-orange-red"></i></a>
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
