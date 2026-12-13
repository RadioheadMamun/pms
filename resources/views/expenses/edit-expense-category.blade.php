@extends('master')
@section('title')
Expense Category Edit | PMS
@endsection
@section('content')

@can('expense-categories.edit')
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
        <li>Expense Category Edit</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Income Table Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title">
                <h3><i class="fas fa-edit text-green"></i> Edit Expense Category</h3>
            </div>
        </div>
        <form class="new-added-form" action="{{ route('UpdateExpenseCategory') }}"  method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $category->id }}">
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-12 form-group">
                    <label>Category Name</label>
                    <input type="text" name="category_name" value="{{ $category->category_name }}" placeholder="Category Name" class="form-control" required>
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Set Default?</label>
                    <select class="form-control input-sm" name="default" id="default">
                        <option @if ($category->default == 'NO') selected @endif value="NO">NO</option>
                        <option @if ($category->default == 'YES') selected @endif value="YES">YES</option>
                    </select>
                </div>
                <div class="col-12 form-group mg-t-8">
                    <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark" onclick="submitForm(this);">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Income Table Area End Here -->
@endcan

@endsection
