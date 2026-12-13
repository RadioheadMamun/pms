@extends('master')
@section('title')
Progress Project | PMS
@endsection
@section('content')
@can('projects.view-all')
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
        <li>Project Progress</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Project Table Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head">
                    <div class="head"><h3><i class="fa fa-chart-line text-green"></i> Project Progress</h3></div>
                </div>
            </div>
            @if (session('UpdateProgress'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('UpdateProgress') }}
                </div>
            @endif
        </div>
        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th width="5%">ID</th>
                        <th>Project Name</th>
                        <th>Progress</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projects as $project)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $project->project_name ?? 'N/A' }}</td>
                            <td><a href="{{ route('ProgressEdit', $project->id) }}">{{ $project->project_progress ?? '0' }}%</a></td>
                            <td class="text-center">
                                @can('projects.update-progress')
                                    <a class="item-title text-dark-pastel-green" href="{{ route('ProgressEdit', $project->id) }}"><i class="fas fa-chart-line"></i> Progress Update</a>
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
