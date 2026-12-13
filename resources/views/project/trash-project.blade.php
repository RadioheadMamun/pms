@extends('master')
@section('title')
Trash Projects | PMS
@endsection
@section('content')
@can('projects.trash')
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
        <li>Trash Projects</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Project Table Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title">
                <div class="head">
                    <h3><i class="far fa-trash-alt text-red"></i> Trash Projects</h3>
                    @if (session('PermanentDeleteProject'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('PermanentDeleteProject') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tender ID</th>
                        <th>Reference No</th>
                        <th>Project Name</th>
                        <th>Ministry & Division</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Remaining Days</th>
                        <th>Project Cost</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projects as $project)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td><a href="{{ route('ManageProject', $project->id) }}">{{ $project->tender_id ?? 'N/A' }}</a></td>
                            <td>{{ $project->reference_no ?? 'N/A' }}</td>
                            <td><a href="{{ route('ManageProject', $project->id) }}" width="10%" style="white-space: pre-wrap">{{ $project->project_name ?? 'N/A' }}</a></td>
                            <td width="10%" style="white-space: pre-wrap;">{{ $project->mister ?? 'N/A' }}</td>
                            <td>{{ Carbon\Carbon::parse($project->start_date)->format('d-m-Y') ?? 'N/A' }}</td>
                            <td>{{ Carbon\Carbon::parse($project->end_date)->format('d-m-Y') ?? 'N/A' }}</td>
                            <td>
                                <span>@if ($project->end_date < \Carbon\Carbon::now())
                                    -
                                @else
                                    +
                                @endif </span> {{ Carbon\Carbon::parse($project->end_date)->diffInDays() ?? 'N/A' }} Days
                            </td>
                            <td style="color: black;"><span>€ </span> {{ $project->project_cost ?? '000' }}</td>
                            <td>
                                @can('projects.restore')
                                <a class="item-title" href="{{ route('RestoreProject', $project->id) }}" data-toggle="tooltip" data-placement="top" title="Restore"><i class="fas fa-check-double text-dark-pastel-green"></i></a>&nbsp;&nbsp;&nbsp;
                                @endcan
                                @can('projects.force-delete')
                                <a class="item-title" href="{{ route('PermanentDeleteProject', $project->id) }}" data-toggle="tooltip" data-placement="top" title="Permanent Delete"><i class="fas fa-trash-alt text-orange-red"></i></a>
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
