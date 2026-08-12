@extends('layouts.admin')

@section('title', 'Employee Details')
@section('page-title', 'Employee Details')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employees</a></li>
<li class="breadcrumb-item active">Details</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-profile">
            <div class="card-body box-profile">
                <div class="text-center">
                    @if($employee->image)
                    <img src="{{ asset('storage/' . $employee->image) }}" class="img-fluid img-thumbnail" style="max-height: 200px; object-fit: contain;">
                    @else
                    <img src="https://via.placeholder.com/200" class="img-fluid img-thumbnail" alt="No Image">
                    @endif
                </div>
                <h3 class="profile-username text-center">{{ $employee->name }}</h3>
                <p class="text-muted text-center">{{ $employee->company->name ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header card-header-custom">
                <h3 class="card-title"><i class="bi bi-person me-2"></i> Employee Information</h3>
                <div class="card-tools">
                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-edit btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('employees.index') }}" class="btn btn-back btn-sm">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-details">
                    <tr>
                        <th>Employee Name</th>
                        <td>{{ $employee->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $employee->email }}</td>
                    </tr>
                    <tr>
                        <th>Company</th>
                        <td>{{ $employee->company->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Mobile Number</th>
                        <td>{{ $employee->mobile_number }}</td>
                    </tr>
                    <tr>
                        <th>Join Date</th>
                        <td>{{ $employee->join_date->format('Y-m-d') }}</td>
                    </tr>
                    <tr>
                        <th>Created By</th>
                        <td>{{ $employee->creator->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Created At</th>
                        <td>{{ $employee->created_at->format('Y-m-d h:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Updated By</th>
                        <td>{{ $employee->updater->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Updated At</th>
                        <td>{{ $employee->updated_at->format('Y-m-d h:i A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection