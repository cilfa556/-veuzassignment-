@extends('layouts.admin')

@section('title', 'Companies')
@section('page-title', 'Manage Companies')
@section('breadcrumb')
<li class="breadcrumb-item active">Companies</li>
@endsection

@section('content')
<div class="card card-highlight">
    <div class="card-header card-header-custom">
        <h3 class="card-title"><i class="bi bi-building me-2"></i> Company List</h3>
        <div class="card-tools">
            <a href="{{ route('companies.create') }}" class="btn btn-sm">
                <i class="bi bi-plus-circle"></i> Add Company
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Search Form -->
        <div class="row mb-3">
            <div class="col-md-6">
                <form action="{{ route('companies.index') }}" method="GET" class="d-flex">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control"
                            placeholder="Search by name, contact, or description..."
                            value="{{ request('search') }}">
                        <button class="btn btn-search" type="submit">
                            <i class="bi bi-search"></i> Search
                        </button>
                        @if(request('search'))
                        <a href="{{ route('companies.index') }}" class="btn btn-clear">
                            <i class="bi bi-x-circle"></i> Clear
                        </a>
                        @endif
                    </div>
                </form>
            </div>
            <div class="col-md-6 text-end">
                <small class="text-muted">
                    Total Companies: <span class="text-highlight fw-bold">{{ $companies->total() }}</span>
                </small>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover" id="companies-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Logo</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Turnover</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($companies as $company)
                    <tr>
                        <td>{{ $company->id }}</td>
                        <td>
                            @if($company->logo)
                            <img src="{{ asset('storage/' . $company->logo) }}" width="50" height="50" class="img-circle elevation-2" style="object-fit:cover;">
                            @else
                            <span class="badge badge-no-logo">No Logo</span>
                            @endif
                        </td>
                        <td>{{ $company->name }}</td>
                        <td>{{ $company->contact_number }}</td>
                        <td>₹{{ number_format($company->annual_turnover, 0) }}</td>
                        <td>{{ $company->created_at->format('Y-m-d h:i A') }}</td>
                        <td>
                            <a href="{{ route('companies.show', $company) }}" class="btn btn-view btn-sm" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('companies.edit', $company) }}" class="btn btn-edit btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('companies.destroy', $company) }}" method="POST" class="d-inline" id="delete-form-{{ $company->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-delete btn-sm" onclick="confirmDelete('delete-form-{{ $company->id }}', 'Are you sure you want to delete this company?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            @if(request('search'))
                            No companies found matching "<strong>{{ request('search') }}</strong>"
                            @else
                            No companies found. <a href="{{ route('companies.create') }}" class="text-highlight">Add your first company</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Showing {{ $companies->firstItem() ?? 0 }} to {{ $companies->lastItem() ?? 0 }} of <span class="text-highlight fw-bold">{{ $companies->total() }}</span> companies
            </div>
            <div>
                {{ $companies->appends(request()->query())->links() }}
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