@extends('layouts.admin')

@section('title', 'Employees')
@section('page-title', 'Manage Employees')
@section('breadcrumb')
<li class="breadcrumb-item active">Employees</li>
@endsection

@section('content')
<div class="card card-highlight">
    <div class="card-header card-header-custom">
        <h3 class="card-title"><i class="bi bi-people me-2"></i> Employee List</h3>
        <div class="card-tools">
            <a href="{{ route('employees.create') }}" class="btn btn-sm">
                <i class="bi bi-plus-circle"></i> Add Employee
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <form action="{{ route('employees.index') }}" method="GET" class="d-flex">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control"
                            placeholder="Search by name, email, or company..."
                            value="{{ request('search') }}">
                        <button class="btn btn-search" type="submit">
                            <i class="bi bi-search"></i> Search
                        </button>
                        @if(request('search'))
                        <a href="{{ route('employees.index') }}" class="btn btn-clear">
                            <i class="bi bi-x-circle"></i> Clear
                        </a>
                        @endif
                    </div>
                </form>
            </div>
            <div class="col-md-6 text-end">
                <small class="text-muted">
                    Total Employees: <span class="text-highlight fw-bold">{{ $employees->total() }}</span>
                </small>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover" id="employees-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Company</th>
                        <th>Join Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                    <tr>
                        <td>{{ $employee->id }}</td>
                        <td>
                            @if($employee->image)
                            <img src="{{ asset('storage/' . $employee->image) }}" width="50" height="50" class="img-circle elevation-2" style="object-fit:cover;">
                            @else
                            <span class="badge badge-no-image">No Image</span>
                            @endif
                        </td>
                        <td>{{ $employee->name }}</td>
                        <td>{{ $employee->email }}</td>
                        <td>{{ $employee->company->name ?? 'N/A' }}</td>
                        <td>{{ $employee->join_date->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('employees.show', $employee) }}" class="btn btn-view btn-sm" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-edit btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline" id="delete-form-{{ $employee->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-delete btn-sm" onclick="confirmDelete('delete-form-{{ $employee->id }}', 'Are you sure you want to delete this employee?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            @if(request('search'))
                            No employees found matching "<strong>{{ request('search') }}</strong>"
                            @else
                            No employees found. <a href="{{ route('employees.create') }}" class="text-highlight">Add your first employee</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Showing {{ $employees->firstItem() ?? 0 }} to {{ $employees->lastItem() ?? 0 }} of <span class="text-highlight fw-bold">{{ $employees->total() }}</span> employees
            </div>
            <div>
                {{ $employees->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    this.form.submit();
                }
            });
        }
    });
</script>
@endpush