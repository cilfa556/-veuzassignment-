@extends('layouts.admin')

@section('title', 'Edit Company')
@section('page-title', 'Edit Company')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('companies.index') }}">Companies</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card card-highlight">
    <div class="card-header card-header-custom">
        <h3 class="card-title"><i class="bi bi-building me-2"></i> Edit Company: {{ $company->name }}</h3>
    </div>
    <form action="{{ route('companies.update', $company) }}" method="POST" enctype="multipart/form-data" id="company-form">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Company Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                            id="name" name="name" value="{{ old('name', $company->name) }}"
                            placeholder="Enter company name" required>
                        @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="contact_number">Contact Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('contact_number') is-invalid @enderror"
                            id="contact_number" name="contact_number" value="{{ old('contact_number', $company->contact_number) }}"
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
                    id="description" name="description" rows="3"
                    placeholder="Enter company description" required>{{ old('description', $company->description) }}</textarea>
                @error('description')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="annual_turnover">Annual Turnover (₹) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('annual_turnover') is-invalid @enderror"
                            id="annual_turnover" name="annual_turnover"
                            value="{{ old('annual_turnover', number_format($company->annual_turnover, 0, '', ',')) }}"
                            placeholder="e.g., 50,00,000" required>
                        @error('annual_turnover')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="text-muted">Enter in Indian format (e.g., 50,00,000 for 50 Lakhs)</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="logo">Company Logo</label>
                        @if($company->logo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $company->logo) }}" width="80" height="80" class="img-thumbnail img-thumbnail-custom" alt="Current Logo">
                        </div>
                        @endif
                        <div class="custom-file">
                            <input type="file" class="custom-file-input @error('logo') is-invalid @enderror"
                                id="logo" name="logo" accept="image/*">
                            <label class="custom-file-label" for="logo">Choose file</label>
                        </div>
                        @error('logo')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <small class="text-muted">Upload JPG, PNG, JPEG (Max 2MB). Leave empty to keep current logo.</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-update">
                <i class="bi bi-save"></i> Update Company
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
            e.target.nextElementSibling.textContent = fileName || 'Choose file';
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

        document.getElementById('contact_number').addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '');
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10);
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
            if (name.length < 2) {
                alert('Company Name must be at least 2 characters long.');
                e.preventDefault();
                return false;
            }
            if (!description) {
                alert('Company Description is required.');
                e.preventDefault();
                return false;
            }
            if (description.length < 10) {
                alert('Company Description must be at least 10 characters long.');
                e.preventDefault();
                return false;
            }
            if (!contact) {
                alert('Contact Number is required.');
                e.preventDefault();
                return false;
            }
            if (contact.length !== 10) {
                alert('Please enter a valid 10 digit Indian mobile number.');
                e.preventDefault();
                return false;
            }
            if (!/^[6-9]/.test(contact)) {
                alert('Mobile number must start with 6, 7, 8, or 9.');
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
            var fileInput = document.getElementById('logo');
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
            var turnoverInput = document.getElementById('annual_turnover');
            turnoverInput.value = turnoverInput.value.replace(/,/g, '');
        });
    });
</script>
@endpush