@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box small-box-primary">
            <div class="inner">
                <h3>{{ $stats['total_companies'] }}</h3>
                <p>Total Companies</p>
            </div>
            <div class="icon">
                <i class="bi bi-building"></i>
            </div>
            <span class="badge badge-active">
                <i class="bi bi-arrow-up"></i> Active
            </span>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box small-box-secondary">
            <div class="inner">
                <h3>{{ $stats['total_employees'] }}</h3>
                <p>Total Employees</p>
            </div>
            <div class="icon">
                <i class="bi bi-people"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box small-box-tertiary">
            <div class="inner">
                <h3>{{ $stats['new_companies_today'] }}</h3>
                <p>New Companies Today</p>
            </div>
            <div class="icon">
                <i class="bi bi-plus-circle"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box small-box-quaternary">
            <div class="inner">
                <h3>{{ $stats['new_employees_today'] }}</h3>
                <p>New Employees Today</p>
            </div>
            <div class="icon">
                <i class="bi bi-person-plus"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card card-highlight">
            <div class="card-header card-header-dark">
                <h5 class="card-title">Company Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="info-box">
                            <span class="info-box-icon info-box-icon-custom"><i class="bi bi-building"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">With Employees</span>
                                <span class="info-box-number">{{ $stats['companies_with_employees'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-box">
                            <span class="info-box-icon info-box-icon-custom"><i class="bi bi-building"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Without Employees</span>
                                <span class="info-box-number">{{ $stats['companies_without_employees'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-highlight">
            <div class="card-header card-header-dark">
                <h5 class="card-title">User Information</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-unbordered">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-person-circle me-2 icon-highlight"></i> Name</span>
                        <span class="fw-bold">{{ auth()->user()->name }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-envelope me-2 icon-highlight"></i> Email</span>
                        <span class="fw-bold">{{ auth()->user()->email }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-clock me-2 icon-highlight"></i> Timezone</span>
                        <span class="fw-bold highlight-text">{{ auth()->user()->timezone }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-calendar me-2 icon-highlight"></i> Member Since</span>
                        <span class="fw-bold">{{ auth()->user()->created_at->format('Y-m-d h:i A') }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card card-highlight">
            <div class="card-header card-header-dark">
                <h5 class="card-title"><i class="bi bi-building me-2"></i> Recent Companies</h5>
                <div class="card-tools">
                    <a href="{{ route('companies.index') }}" class="btn btn-sm highlight-btn">View All</a>
                </div>
            </div>
            <div class="card-body p-0">
                @if($recentCompanies->count() > 0)
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentCompanies as $company)
                        <tr>
                            <td>
                                @if($company->logo)
                                <img src="{{ asset('storage/' . $company->logo) }}" width="30" height="30" class="rounded-circle me-2" style="object-fit:cover;">
                                @endif
                                {{ $company->name }}
                            </td>
                            <td>{{ $company->contact_number }}</td>
                            <td><span class="badge badge-highlight">{{ $company->created_at->diffForHumans() }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="text-center text-muted p-3">
                    <p>No companies found.</p>
                    <a href="{{ route('companies.create') }}" class="btn btn-sm highlight-btn">
                        <i class="bi bi-plus-circle"></i> Add Your First Company
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-highlight">
            <div class="card-header card-header-dark">
                <h5 class="card-title"><i class="bi bi-people me-2"></i> Recent Employees</h5>
                <div class="card-tools">
                    <a href="{{ route('employees.index') }}" class="btn btn-sm highlight-btn">View All</a>
                </div>
            </div>
            <div class="card-body p-0">
                @if($recentEmployees->count() > 0)
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Company</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentEmployees as $employee)
                        <tr>
                            <td>
                                @if($employee->image)
                                <img src="{{ asset('storage/' . $employee->image) }}" width="30" height="30" class="rounded-circle" style="object-fit:cover;">
                                @else
                                <span class="badge bg-secondary">No Image</span>
                                @endif
                            </td>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->company->name ?? 'N/A' }}</td>
                            <td><span class="badge badge-highlight">{{ $employee->join_date->format('Y-m-d') }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="text-center text-muted p-3">
                    <p>No employees found.</p>
                    <a href="{{ route('employees.create') }}" class="btn btn-sm highlight-btn">
                        <i class="bi bi-plus-circle"></i> Add Your First Employee
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if($stats['total_companies'] == 0 && $stats['total_employees'] == 0)
<div class="row">
    <div class="col-md-12">
        <div class="card welcome-card">
            <div class="card-header">
                <h5 class="card-title"><i class="bi bi-rocket me-2"></i> Welcome to Your Admin Panel!</h5>
            </div>
            <div class="card-body text-center py-5">
                <h1 class="display-1 text-muted"><i class="bi bi-building" style="color: #8AF135; opacity: 0.3;"></i></h1>
                <h3>Get Started</h3>
                <p class="text-muted">Start by adding your first company and employees.</p>
                <div class="mt-3">
                    <a href="{{ route('companies.create') }}" class="btn me-2 highlight-btn">
                        <i class="bi bi-plus-circle"></i> Add Company
                    </a>
                    <a href="{{ route('employees.create') }}" class="btn btn-secondary-custom">
                        <i class="bi bi-plus-circle"></i> Add Employee
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {});
</script>
@endpush