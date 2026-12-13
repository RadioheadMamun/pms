@extends('master')
@section('title')
Dashboard | PMS
@endsection
@section('content')
<!-- Breadcubs Area Start Here -->
<div class="breadcrumbs-area">
    <h3>Admin Dashboard</h3>
</div>
<!-- Breadcubs Area End Here -->
<!-- Dashboard summery Start Here -->
<div class="row gutters-20">
    @canany(['projects.view-all', 'projects.view-assigned'])
    @can('projects.view-all')
    <div class="col-3-xxxl col-lg-4 col-sm-6 col-12">
        <a href="{{ route('AllProjects') }}" class="dashboard-item-hover">
            <div class="dashboard-summery-one mg-b-20">
                <div class="row align-items-center">
                    <div class="col-12">
                        <div class="item-content">
                            <div class="item-title">Total Project</div>
                            <div class="item-number"><span class="counter" data-num="{{ $total_projects ?? '0' }}"></span></div>
                        </div>
                        <div class="item-icon">
                            <i class="fas fa-city text-orange-peel"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-3-xxxl col-lg-4 col-sm-6 col-12">
        <a href="{{ route('OngoingProjects') }}" class="dashboard-item-hover">
            <div class="dashboard-summery-one mg-b-20">
                <div class="row align-items-center">
                    <div class="col-12">
                        <div class="item-content">
                            <div class="item-title">Ongoing Project</div>
                            <div class="item-number"><span class="counter" data-num="{{ $ongoing_projects ?? '0' }}"></span></div>
                        </div>
                        <div class="item-icon">
                            <i class="fas fa-file-alt text-dark-pastel-green"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-3-xxxl col-lg-4 col-sm-6 col-12">
        <a href="{{ route('RunningProjects') }}" class="dashboard-item-hover">
            <div class="dashboard-summery-one mg-b-20">
                <div class="row align-items-center">
                    <div class="col-12">
                        <div class="item-content">
                            <div class="item-title">Running Project</div>
                            <div class="item-number"><span class="counter" data-num="{{ $running_projects ?? '0' }}"></span></div>
                        </div>
                        <div class="item-icon">
                            <i class="fas fa-cogs text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-3-xxxl col-lg-4 col-sm-6 col-12">
        <a href="{{ route('CompleteProjects') }}" class="dashboard-item-hover">
            <div class="dashboard-summery-one mg-b-20">
                <div class="row align-items-center">
                    <div class="col-12">
                        <div class="item-content">
                            <div class="item-title">Complete Project</div>
                            <div class="item-number"><span class="counter" data-num="{{ $complete_projects ?? '0' }}"></span></div>
                        </div>
                        <div class="item-icon">
                            <i class="fas fa-check-circle text-green"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    @endcanany
    @can('users.view')
    <div class="col-3-xxxl col-lg-4 col-sm-6 col-12">
        <a href="{{ route('AllUsers') }}" class="dashboard-item-hover">
            <div class="dashboard-summery-one mg-b-20">
                <div class="row align-items-center">
                    <div class="col-12">
                        <div class="item-content">
                            <div class="item-title">Total User</div>
                            <div class="item-number"><span class="counter" data-num="{{ $users ?? '0' }}"></span></div>
                        </div>
                        <div class="item-icon">
                            <i class="fas fa-users text-blue"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    @endcan
    <div class="col-3-xxxl col-lg-4 col-sm-6 col-12">
        <a href="{{ route('AllProjects') }}" class="dashboard-item-hover">
            <div class="dashboard-summery-one mg-b-20">
                <div class="row align-items-center">
                    <div class="col-12">
                        <div class="item-content">
                            <div class="item-title">Total Project Bujet</div>
                            <div class="item-number">€ <span class="counter" data-num="{{ $total_bujet ?? '0' }}">{{ $total_bujet ?? '0' }}</span></div>
                        </div>
                        <div class="item-icon">
                            <i class="fas fa-money-bill-alt text-green"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    @endcan
</div>
<!-- Dashboard summery End Here -->
<!-- Dashboard Content Start Here -->

<!-- Dashboard Content End Here -->
@endsection
