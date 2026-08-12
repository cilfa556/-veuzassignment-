@extends('layouts.admin')

@section('title', 'Edit Employee')
@section('page-title', 'Edit Employee')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employees</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card card-highlight">
    <div class="card-header card-header-custom">
        <h3 class="card-title"><i class="bi bi-person me-2"></i> Edit Employee: {{ $employee->name }}</h3>
    </div>
    <form action="{{ route('employees.update', $employee) }}" method="POST" enctype="multipart/form-data" id="employee-form">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Employee Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                            id="name" name="name" value="{{ old('name', $employee->name) }}"
                            placeholder="Enter full name" required>
                        @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                            id="email" name="email" value="{{ old('email', $employee->email) }}"
                            placeholder="Enter email address" required>
                        @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="text-muted">Enter a valid email address</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="company_id">Company <span class="text-danger">*</span></label>
                        <select class="form-control @error('company_id') is-invalid @enderror"
                            id="company_id" name="company_id" required>
                            <option value="">Select Company</option>
                            @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ old('company_id', $employee->company_id) == $company->id ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('company_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="mobile_number">Mobile Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('mobile_number') is-invalid @enderror"
                            id="mobile_number" name="mobile_number" value="{{ old('mobile_number', $employee->mobile_number) }}"
                            placeholder="Enter 10 digit mobile number" required>
                        @error('mobile_number')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="text-muted">Enter 10 digit Indian mobile number (e.g., 9876543210)</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="join_date">Join Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('join_date') is-invalid @enderror"
                            id="join_date" name="join_date" value="{{ old('join_date', $employee->join_date->format('Y-m-d')) }}" required>
                        @error('join_date')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="image">Employee Image</label>
                        @if($employee->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $employee->image) }}" width="80" height="80" class="img-thumbnail img-thumbnail-custom" alt="Current Image">
                        </div>
                        @endif
                        <div class="custom-file">
                            <input type="file" class="custom-file-input @error('image') is-invalid @enderror"
                                id="image" name="image" accept="image/*">
                            <label class="custom-file-label" for="image">Choose file</label>
                        </div>
                        @error('image')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <small class="text-muted">Upload JPG, PNG, JPEG, GIF, WebP (Max 2MB). Leave empty to keep current image.</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-update">
                <i class="bi bi-save"></i> Update Employee
            </button>
            <a href="{{ route('employees.index') }}" class="btn btn-cancel">
                <i class="bi bi-arrow-left"></i> Cancel
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('image').addEventListener('change', function(e) {
            var fileName = e.target.value.split('\\').pop();
            e.target.nextElementSibling.textContent = fileName || 'Choose file';
        });

        document.getElementById('mobile_number').addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '');
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10);
            }
        });

        document.getElementById('employee-form').addEventListener('submit', function(e) {
            var name = document.getElementById('name').value.trim();
            var email = document.getElementById('email').value.trim();
            var company = document.getElementById('company_id').value;
            var mobile = document.getElementById('mobile_number').value.trim();
            var joinDate = document.getElementById('join_date').value;
            var image = document.getElementById('image').value;

            if (!name) {
                alert('Employee Name is required.');
                e.preventDefault();
                return false;
            }
            if (name.length < 2) {
                alert('Employee Name must be at least 2 characters long.');
                e.preventDefault();
                return false;
            }
            if (!email) {
                alert('Email Address is required.');
                e.preventDefault();
                return false;
            }
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert('Please enter a valid email address.');
                e.preventDefault();
                return false;
            }
            if (!company) {
                alert('Please select a company.');
                e.preventDefault();
                return false;
            }
            if (!mobile) {
                alert('Mobile Number is required.');
                e.preventDefault();
                return false;
            }
            if (mobile.length !== 10) {
                alert('Please enter a valid 10 digit mobile number.');
                e.preventDefault();
                return false;
            }
            if (!/^[6-9]/.test(mobile)) {
                alert('Mobile number must start with 6, 7, 8, or 9.');
                e.preventDefault();
                return false;
            }
            if (!joinDate) {
                alert('Join Date is required.');
                e.preventDefault();
                return false;
            }
            var fileInput = document.getElementById('image');
            var file = fileInput.files[0];
            if (file) {
                var allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Please upload a valid image (JPG, PNG, JPEG, GIF, or WebP).');
                    e.preventDefault();
                    return false;
                }
                if (file.size > 2 * 1024 * 1024) {
                    alert('Image size should not exceed 2MB.');
                    e.preventDefault();
                    return false;
                }
            }
        });
    });
</script>
@endpush