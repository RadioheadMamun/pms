@extends('master')
@section('title')
Add New Project | PMS
@endsection
@section('content')
@can('projects.create')
<!-- Breadcubs Area Start Here -->
<div class="breadcrumbs-area">
    <ul>
        <li>
            <a href="{{ route('dashboard') }}">Home</a>
        </li>
        <li>Add New Project</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Add New Project Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head"><h3><i class="fas fa-plus-circle text-orange"></i> All New Project</h3></div>
            </div>
        </div>
        <form class="new-added-form from-prevent-multiple-submits" action="{{ route('PostProject') }}"  method="POST">
            @csrf
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Tender ID</label>
                    <input type="text" name="tender_id" placeholder="Type Tender ID" class="form-control">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Reference No</label>
                    <input type="text" name="reference_no" placeholder="Type Reference No" class="form-control">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Project Name <span style="color:red">*</span></label>
                    <input type="text" name="project_name" placeholder="Type Project Name" class="form-control @error('project_name') is-invalid @enderror" value="{{ old('project_name') }}" id="project_name">
                    @error('project_name')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Ministry & Division</label>
                    <input type="text" name="mister" placeholder="Type Ministry & Division" class="form-control">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Start Date</label>
                    <input type="date" name="start_date" class="form-control">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>End Date</label>
                    <input type="date" name="end_date" class="form-control">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Project Cost</label>
                    <input type="text" name="project_cost" placeholder="000 €" class="form-control" id="input_project_cost">
                </div>
                <div class="col-12 form-group mg-t-8">
                    <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark from-prevent-multiple-submits" onclick="return validateForm();">Save</button>
                    <span class="text-danger" id="submit_error"></span>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Add New Project Area End Here -->

@endcan
@endsection
