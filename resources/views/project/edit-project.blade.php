@extends('master')
@section('title')
Edit Project | PMS
@endsection
@section('content')
@can('projects.edit')
<!-- Breadcubs Area Start Here -->
<div class="breadcrumbs-area">
    <ul>
        <li>
            <a href="{{ route('dashboard') }}">Home</a>
        </li>
        <li>Edit Project</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Add New Project Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head"><h3><i class="fas fa-edit text-green"></i> Edit Project</h3></div>
            </div>
        </div>
        <form class="new-added-form from-prevent-multiple-submits" action="{{ route('UpdateProject') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $projects->id }}">
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Tender ID</label>
                    <input type="text" name="tender_id" placeholder="Type Tender ID" value="{{ $projects->tender_id }}" class="form-control">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Reference No</label>
                    <input type="text" name="reference_no"  placeholder="Type Reference No" value="{{ $projects->reference_no }}" class="form-control">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Project Name</label>
                    <input type="text" name="project_name" placeholder="Type Project Name" value="{{ $projects->project_name }}" class="form-control" id="project_name">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Ministry & Division</label>
                    <input type="text" name="mister" placeholder="Type Ministry & Division" value="{{ $projects->mister }}" class="form-control">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $projects->start_date }}">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $projects->end_date }}">
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Project Cost</label>
                    <input type="text" name="project_cost" placeholder="€" value="{{ $projects->project_cost }}" class="form-control" id="input_project_cost">
                </div>
                <div class="col-12 form-group mg-t-8">
                    <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark from-prevent-multiple-submits" onclick="return validateForm();">Update</button>
                    <span class="text-danger" id="submit_error"></span>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Add New Project Area End Here -->

@endcan
@endsection
