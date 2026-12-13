@extends('master')
@section('title')
Edit Project | PMS
@endsection
@section('content')
@can('projects.update-progress')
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
                <div class="head"><h3><i class="fas fa-plus-circle text-orange"></i> Edit Project</h3></div>
            </div>
        </div>
        <form class="new-added-form" action="{{ route('UpdateProgress') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $projects->id }}">
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Project Name</label>
                    <input type="text" name="project_name" value="{{ $projects->project_name }}" class="form-control" disabled>
                </div>
                <div class="col-xl-3 col-lg-6 col-12 form-group">
                    <label>Project Progress</label>
                    <input type="text" name="project_progress" placeholder="0%" value="{{ $projects->project_progress }}" class="form-control">
                </div>
                <div class="col-12 form-group mg-t-8">
                    <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark" onclick="submitForm(this);">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Add New Project Area End Here -->

@endcan
@endsection
