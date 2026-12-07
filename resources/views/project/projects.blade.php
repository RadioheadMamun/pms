@extends('master')
@section('title')
All Projects | PMS
@endsection
@section('content')
<style>
    .ppd {
        font-size: 24px;
        padding: 5px;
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
        <li>All Projects</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Project Table Area Start Here -->
<div class="card height-auto">
    <div class="card-body">
        <div class="heading-layout1">
            <div class="item-title row">
                <div class="head">
                    <h3><i class="fas fa-city text-orange-peel"></i> All Projects</h3>
                </div>
            </div>
            @if (session('AddProject'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('AddProject') }}
                </div>
            @endif
            @if (session('UpdateProject'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('UpdateProject') }}
                </div>
            @endif
            @if (session('DeleteProject'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('DeleteProject') }}
                </div>
            @endif
            @if (session('RestoreProject'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('RestoreProject') }}
                </div>
            @endif
            @if (session('PendingProject'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('PendingProject') }}
                </div>
            @endif
            @if (session('AcceptProject'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('AcceptProject') }}
                </div>
            @endif
            @if (session('ProjectComplete'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('ProjectComplete') }}
                </div>
            @endif
        </div>
        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tender ID</th>
                        <th>Project Name</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Remaining Days</th>
                        <th>Project Cost</th>
                        <th>Expenses</th>
                        <th>Remaining Funds</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projects as $project)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td class="text-left"><a href="{{ route('ManageProject', $project->id) }}">{{ $project->get_project->tender_id ?? 'N/A' }}</a></td>
                            <td><a href="{{ route('ManageProject', $project->id) }}" width="10%" style="white-space: pre-wrap">{{ $project->get_project->project_name ?? 'N/A' }}</a></td>
                            <td>{{ Carbon\Carbon::parse($project->start_date)->format('d-m-Y') ?? 'N/A' }}</td>
                            <td>{{ Carbon\Carbon::parse($project->end_date)->format('d-m-Y') ?? 'N/A' }}</td>
                            <td>
                                <span>@if ($project->end_date < \Carbon\Carbon::now())
                                    -
                                @else
                                    +
                                @endif </span> {{ Carbon\Carbon::parse($project->end_date)->diffInDays() ?? 'N/A' }} Days
                            </td>
                            <td style="color: black;"><span>€ </span> {{ $project->get_project->project_cost ?? '000' }}</td>
                            <td style="color: red;"><span>€ </span> {{ App\Models\Expenses::where('project', '=', $project->id)->sum('amount') ?? '000' }}</td>
                            <td style="color: green;"><span>€ </span> {{ $project->get_project->project_cost - App\Models\Expenses::where('project', '=', $project->id)->sum('amount') ?? '000' }}</td>
                            <td class="text-center">
                                @if ($project->status == 1)
                                    <span class="badge-pill badge-warning s2">Ongoing</span>
                                @elseif($project->status == 2)
                                    <span class="badge-pill badge-primary s2">Running</span>
                                @elseif($project->status == 3)
                                    <span class="badge-pill badge-success s2">Success</span>
                                @endif
                            </td>
                            <td>
                                @can('project_add')
                                    @if ($project->status == 1)
                                        <a class="item-title" href="{{ route('AcceptProject', $project->id) }}" data-toggle="tooltip" data-placement="top" title="Accept"><i class="fas fa-check text-orange-peel text-primary"></i></a>&nbsp;&nbsp;&nbsp;
                                    @elseif($project->status == 2)
                                        <a class="item-title" href="{{ route('ProjectPending', $project->id) }}" data-toggle="tooltip" data-placement="top" title="Unaccept"><i class="fas fa-times text-orange"></i></a>&nbsp;&nbsp;&nbsp;
                                        <a class="item-title" href="{{ route('ProjectComplete', $project->id) }}" data-toggle="tooltip" data-placement="top" title="Complete"><i class="fas fa-check-double text-orange-peel text-primary"></i></a>&nbsp;&nbsp;&nbsp;
                                        @elseif($project->status == 3)
                                            <a class="item-title" href="{{ route('AcceptProject', $project->id) }}" data-toggle="tooltip" data-placement="top" title="Incomplete"><i class="fas fa-times text-orange-peel"></i></a>&nbsp;&nbsp;&nbsp;
                                    @endif
                                @endcan
                                @can('project_edit')
                                    <a class="item-title" href="{{ route('EditProject', $project->id) }}" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fas fa-edit text-dark-pastel-green"></i></a>&nbsp;&nbsp;&nbsp;
                                @endcan
                                @can('project_delete')
                                    <a class="item-title" href="{{ route('DeleteProject', $project->id) }}" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fas fa-trash-alt text-orange-red"></i></a>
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
@endsection
