@extends('master')
@section('title')
Project View | PMS
@endsection
@section('content')
@can('projects.view')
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
        <li>Project View</li>
    </ul>
</div>
<!-- Breadcubs Area End Here -->
<!-- Project Details Area End Here -->
<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-body">
                <div class="heading-layout3">
                    <div class="item-title row">
                        <div class="head">
                            <h4><i class="fas fa-chart-bar text-orange-peel"></i> Project Details</h4>
                        </div>
                    </div>
                </div>
                <table class="table-striped table-bordered" width="100%">
                    <tbody>
                        <style>
                            tr td {
                                padding: 0px 5px;
                            }
                        </style>
                        <tr>
                            <td style="width: 30%;"><strong>Tender ID</strong></td>
                            <td>{{ $project->tender_id ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;"><strong>Project Name</strong></td>
                            <td>{{ $project->project_name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;"><strong>Ministry & Division</strong></td>
                            <td>{{ $project->mister ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;"><strong>Start Date</strong></td>
                            <td>{{ Carbon\Carbon::parse($project->start_date)->format('d-m-Y') ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;"><strong>End Date</strong></td>
                            <td>{{ Carbon\Carbon::parse($project->end_date)->format('d-m-Y') ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;"><strong>Project Cost</strong></td>
                            <td style="color: black;"><strong>€</strong><strong> {{ $project->project_cost ?? '000' }}</strong></td>
                        </tr>
                        <tr>
                            <td style="width: 30%;"><strong>Status</strong></td>
                            <td>
                                @if ($project->status == 1)
                                    <span class="badge-pill badge-warning s2">Ongoing</span>
                                @elseif($project->status == 2)
                                    <span class="badge-pill badge-primary s2">Running</span>
                                @elseif($project->status == 3)
                                    <span class="badge-pill badge-success s2">Complete</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Project Details Area End Here -->
    <!-- Project Expense Summary Start Here -->
    <!-- Project Expense Summary Start Here End Here -->
</div>
<!-- Project Expense Summary Table Area Start Here -->
<!-- Project Expense Summary Table Area End Here -->

@endcan
@endsection
