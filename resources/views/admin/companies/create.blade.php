@extends('layouts.admin')

@section('title', 'Add Company')
@section('page-title', 'Add New Company')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('companies.index') }}">Companies</a></li>
<li class="breadcrumb-item active">Add</li>
@endsection

@section('content')
<div class="card card-highlight">
    <div class="card-header card-header-custom">
        <h3 class="card-title"><i class="bi bi-building me-2"></i> Company Information</h3>
    </div>
    <form action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data" id="company-form">
        @csrf
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Company Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                            id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="contact_number">Contact Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('contact_number') is-invalid @enderror"
                            id="contact_number" name="contact_number" value="{{ old('contact_number') }}"
                            placeholder="Enter 10 digit mobile number" required>
                        @error('contact_number')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="text-muted">Enter 10 digit Indian mobile number (e.g., 9876543210)</small>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Company Description <span class="text-danger">*</span></label>
                <textarea class="form-control @error('description') is-invalid @enderror"
                    id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
                @error('description')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="annual_turnover">Annual Turnover (₹) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('annual_turnover') is-invalid @enderror"
                            id="annual_turnover" name="annual_turnover" value="{{ old('annual_turnover') }}"
                            placeholder="e.g., 50,00,000" required>
                        @error('annual_turnover')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="text-muted">Enter in Indian format (e.g., 50,00,000 for 50 Lakhs)</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="logo">Company Logo <span class="text-danger">*</span></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input @error('logo') is-invalid @enderror"
                                id="logo" name="logo" accept="image/*" required>
                            <label class="custom-file-label" for="logo">Choose file</label>
                        </div>
                        @error('logo')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <small class="text-muted">Upload JPG, PNG, JPEG (Max 2MB)</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-submit">
                <i class="bi bi-save"></i> Create Company
            </button>
            <a href="{{ route('companies.index') }}" class="btn btn-cancel">
                <i class="bi bi-arrow-left"></i> Cancel
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('logo').addEventListener('change', function(e) {
            var fileName = e.target.value.split('\\').pop();
            e.target.nextElementSibling.textContent = fileName;
        });

        document.getElementById('annual_turnover').addEventListener('input', function(e) {
            let value = this.value.replace(/,/g, '');
            if (value !== '') {
                let number = parseFloat(value);
                if (!isNaN(number)) {
                    let formatted = number.toLocaleString('en-IN');
                    this.value = formatted;
                }
            }
        });

        document.getElementById('company-form').addEventListener('submit', function(e) {
            var name = document.getElementById('name').value.trim();
            var description = document.getElementById('description').value.trim();
            var contact = document.getElementById('contact_number').value.trim();
            var turnover = document.getElementById('annual_turnover').value.replace(/,/g, '').trim();
            var logo = document.getElementById('logo').value;

            if (!name) {
                alert('Company Name is required.');
                e.preventDefault();
                return false;
            }
            if (!description) {
                alert('Company Description is required.');
                e.preventDefault();
                return false;
            }
            if (!contact) {
                alert('Contact Number is required.');
                e.preventDefault();
                return false;
            }
            var cleanContact = contact.replace(/\D/g, '');
            if (cleanContact.length !== 10) {
                alert('Please enter a valid 10 digit Indian mobile number.');
                e.preventDefault();
                return false;
            }
            if (!turnover) {
                alert('Annual Turnover is required.');
                e.preventDefault();
                return false;
            }
            var turnoverNumber = parseFloat(turnover);
            if (isNaN(turnoverNumber) || turnoverNumber < 0) {
                alert('Annual Turnover must be a positive number.');
                e.preventDefault();
                return false;
            }
            if (!logo) {
                alert('Company Logo is required.');
                e.preventDefault();
                return false;
            }
            var turnoverInput = document.getElementById('annual_turnover');
            turnoverInput.value = turnoverInput.value.replace(/,/g, '');
        });
    });
</script>
@endpush