@extends('layouts.admin')

@section('title', 'Company Details')
@section('page-title', 'Company Details')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('companies.index') }}">Companies</a></li>
<li class="breadcrumb-item active">Details</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-profile">
            <div class="card-body box-profile">
                <div class="text-center">
                    @if($company->logo)
                    <img src="{{ asset('storage/' . $company->logo) }}" class="img-fluid img-thumbnail" style="max-height: 200px; object-fit: contain;">
                    @else
                    <img src="https://via.placeholder.com/200" class="img-fluid img-thumbnail" alt="No Logo">
                    @endif
                </div>
                <h3 class="profile-username text-center">{{ $company->name }}</h3>
                <p class="text-muted text-center">Company Details</p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header card-header-custom">
                <h3 class="card-title"><i class="bi bi-building me-2"></i> Company Information</h3>
                <div class="card-tools">
                    <a href="{{ route('companies.edit', $company) }}" class="btn btn-edit btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('companies.index') }}" class="btn btn-back btn-sm">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-details">
                    <tr>
                        <th>Company Name</th>
                        <td>{{ $company->name }}</td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td>{{ $company->description }}</td>
                    </tr>
                    <tr>
                        <th>Contact Number</th>
                        <td>{{ $company->contact_number }}</td>
                    </tr>
                    <tr>
                        <th>Annual Turnover</th>
                        <td>₹{{ number_format($company->annual_turnover, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Total Employees</th>
                        <td>
                            <span class="badge badge-employees">{{ $company->employees->count() }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Created By</th>
                        <td>{{ $company->creator->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Created At</th>
                        <td>{{ $company->created_at->format('Y-m-d h:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Updated By</th>
                        <td>{{ $company->updater->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Updated At</th>
                        <td>{{ $company->updated_at->format('Y-m-d h:i A') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        @if($company->employees->count() > 0)
        <div class="card">
            <div class="card-header card-header-custom">
                <h3 class="card-title">
                    <i class="bi bi-people me-2"></i> Employees ({{ $company->employees->count() }})
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-striped table-employees">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Join Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($company->employees as $employee)
                        <tr>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->email }}</td>
                            <td>{{ $employee->mobile_number }}</td>
                            <td>{{ $employee->join_date->format('Y-m-d') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection