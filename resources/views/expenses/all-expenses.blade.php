
@extends('master')

@section('title')
Expenses List | PMS
@endsection

@section('content')

@can('expenses.view')
<style>
    .ppd {
        font-size: 24px;
        padding: 0 5px;
        margin: 0 5px;
        line-height: 0;
    }
</style>

<!-- Breadcrumbs Area Start -->
<div class="breadcrumbs-area border">
    <ul>
        <li>
            <a href="{{ route('dashboard') }}">Home</a>
        </li>
        <li>Expenses List</li>
    </ul>
</div>
<!-- Breadcrumbs Area End -->

<!-- Project Table Area Start -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head">
                    <div class="head">
                        <h3><i class="fas fa-list text-blue"></i> Expense List</h3>
                    </div>
                </div>

                <div class="button" style="padding-left: 15px;">
                    @can('expenses.create')
<a href="{{ route('AddExpense') }}"
                       class="btn btn-primary"
                       style="font-size: 14px; background:#0000ff; border:none;">
                        <i class="fas fa-plus"></i> Add
                    </a>
@endcan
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
            <table id="example"
                   class="table table-striped table-bordered nowrap example"
                   style="width:100%">

                <thead>
                    <tr class="text-center">
                        <th width="5%">ID</th>
                        <th>Project Name</th>
                        <th>Expense Type</th>
                        <th>Expense Name</th>
                        <th>Given Date</th>
                        <th>Amount</th>
                        <th>Invoice</th>
                        <th width="10%">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($expenses as $expense)
                        <tr>
                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td class="text-left">
                                @if ($expense->get_project)
                                    <a href="{{ route('ManageProject', $expense->get_project->id) }}">
                                        {{ $expense->get_project->project_name ?? 'N/A' }}
                                    </a>
                                @else
                                    N/A
                                @endif
                            </td>

                            <td class="text-left">
                                {{ $expense->exp_category->category_name ?? 'N/A' }}
                            </td>

                            <td class="text-left">
                                @can('expenses.view')
<a href="{{ route('ViewExpense', $expense->id) }}">
                                    {{ $expense->expense_name ?? 'N/A' }}
                                </a>
@endcan
                            </td>

                            <td class="text-left">
                                {{ $expense->given_date
                                    ? \Carbon\Carbon::parse($expense->given_date)->format('d-m-Y')
                                    : 'N/A' }}
                            </td>

                            <td class="text-right">
                                {{ $expense->amount ?? 'N/A' }} €
                            </td>

                            <td class="text-center">
                                @if ($expense->invoice)
                                    @php
                                        $extension = strtolower(pathinfo($expense->invoice, PATHINFO_EXTENSION));
                                        $invoiceUrl = asset('upload/expenses/' . $expense->invoice);
                                    @endphp

                                    @if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                        <a href="{{ $invoiceUrl }}" target="_blank">
                                            <img src="{{ $invoiceUrl }}"
                                                alt="Expense Invoice"
                                                width="50"
                                                style="max-height:50px; object-fit:contain;">
                                        </a>
                                    @else
                                        <a href="{{ $invoiceUrl }}" target="_blank"
                                        title="Open Invoice">
                                            <i class="fas fa-file-alt"></i>
                                            View File
                                        </a>
                                    @endif
                                @else
                                    N/A
                                @endif
                            </td>

                            <td class="text-center">
                                @can('expenses.view')
<a class="item-title"
                                   href="{{ route('ViewExpense', $expense->id) }}"
                                   data-toggle="tooltip"
                                   data-placement="top"
                                   title="View">
                                    <i class="fas fa-eye text-yellow"></i>
                                </a>
@endcan

                                &nbsp;&nbsp;&nbsp;

                                @can('expenses.edit')
<a class="item-title"
                                   href="{{ route('EditExpense', $expense->id) }}"
                                   data-toggle="tooltip"
                                   data-placement="top"
                                   title="Edit">
                                    <i class="fas fa-edit text-dark-pastel-green"></i>
                                </a>
@endcan

                                &nbsp;&nbsp;&nbsp;

                                @can('expenses.trash')
<a class="item-title"
                                   href="{{ route('DeleteExpense', $expense->id) }}"
                                   data-toggle="tooltip"
                                   data-placement="top"
                                   title="Delete">
                                    <i class="fas fa-trash-alt text-orange-red"></i>
                                </a>
@endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                No expenses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Project Table Area End -->

@endcan

@endsection
