@extends('master')
@section('title')
Edit Project Expense | PMS
@endsection
@section('content')

@can('expenses.edit')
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
        <li>Edit Project Expense</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Add Project Expense Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head">
                    <h3><i class="fas fa-edit text-green"></i> Edit Project Expense</h3>
                </div>
            </div>
        </div>
        <form class="new-added-form from-prevent-multiple-submits" action="{{ route('UpdateExpense') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{ $expense->id }}">
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Choose Project</label>
                    <select class="select2 form-control" name="project" id="select_project_name" onkeyup="validateProjectName()" style="border: 1px solid #000 !important;">
                        <option value="">Select Project</option>
                        @foreach ($projects as $project)
                            <option @if ($project->id == $expense->project) selected @endif value="{{ $project->id }}">{{ $project->project_name }}</option>
                        @endforeach
                    </select>
                    <p class="text-danger script_error" id="project_name_error"></p>
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Expense Type</label>
                    <select class="select2 form-control" name="expense_type" id="select_expense_type" onkeyup="validateExpenseType()">
                        <option value="">Select Expense Type</option>
                        @foreach ($categories as $category)
                            <option @if ($category->id == $expense->expense_type) selected @endif value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                    <p class="text-danger script_error" id="expense_type_error"></p>
                </div>

                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Expense Name</label>
                    <input type="text" name="expense_name" value="{{ $expense->expense_name }}" placeholder="Item Name" class="form-control" id="input_expense_name" onkeyup="validateExpenseName()">
                    <p class="text-danger script_error" id="expense_name_error"></p>
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Amount</label>
                    <input type="text" name="amount" value="{{ $expense->amount }}" placeholder="€ 0.00 " class="form-control" id="input_amount" onkeyup="validateAmount()">
                    <p class="text-danger script_error" id="amount_error"></p>
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Given Date</label>
                    <input type="date" name="given_date" class="form-control" value="{{ $expense->given_date }}">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Invoice</label>
                    <input type="file" name="invoice" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv">
                </div>
                <div class="col-12 form-group mg-t-8">
                    <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark from-prevent-multiple-submits" onclick="return validateForm(this);">Update</button>
                    <span class="text-danger" id="submit_error"></span>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Add Project Expense Area End Here -->
@endcan

@endsection
