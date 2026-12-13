@extends('master')
@section('title')
Add Project Expense | PMS
@endsection
@section('content')

@can('expenses.create')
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
        <li>Add Project Expense</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Add Project Expense Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head">
                    <h3><i class="fas fa-cart-plus text-blue"></i> Add Project Expense</h3>
                </div>
            </div>
        </div>
        <form class="new-added-form from-prevent-multiple-submits" action="{{ route('PostExpense') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Choose Project</label>
                    <select class="select2 form-control @error('project') is-invalid @enderror" value="{{ old('project') }}" name="project" id="project" style="border: 1px solid #000 !important;">
                        <option value="">Select Project</option>
                        @foreach ($projects as $project)
                            @if($project->status == 2)
                                <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                            @endif
                        @endforeach
                    </select>
                    @error('project')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Expense Type</label>
                    <select class="select2 form-control" name="expense_type">
                        <option value="">Select Expense Type</option>
                        @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Expense Name</label>
                    <input type="text" name="expense_name" placeholder="Item Name" class="form-control @error('expense_name') is-invalid @enderror" value="{{ old('expense_name') }}" id="expense_name">
                    @error('expense_name')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Amount</label>
                    <input type="text" name="amount" placeholder="€ 000.00 " class="form-control" id="input_amount">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Given Date</label>
                    <input type="date" name="given_date" class="form-control">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Invoice</label>
                    <input type="file" name="invoice" class="form-control @error('invoice') is-invalid @enderror" value="{{ old('invoice') }}" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv">
                    @error('invoice')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 form-group mg-t-8">
                    <button type="submit" id="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark from-prevent-multiple-submits" onclick="return validateForm(this);">Save</button>
                    <span class="text-danger" id="submit_error"></span>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Add Project Expense Area End Here -->
@endcan

@endsection
