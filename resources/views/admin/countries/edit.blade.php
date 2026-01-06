@extends('admin.layouts.app')
@php
    $title = 'Edit Country';
    $subTitle = 'Update Country Information';
@endphp

@section('content')
    <div class="card h-100 p-0 radius-12">
        <div class="card-header border-bottom bg-base py-16 px-24 d-flex align-items-center">
            <a href="{{ route('admin.countries.index') }}"
               class="btn btn-outline-light text-secondary-light border-secondary-light px-16 py-8">
                <iconify-icon icon="solar:arrow-left-linear" class="icon text-xl line-height-1 me-8"></iconify-icon>
                Back to Countries
            </a>
        </div>
        <div class="card-body p-24">
            <form action="{{ route('admin.countries.update', $country) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-20">
                            <label for="country_name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                Country Name <span class="text-danger-600">*</span>
                            </label>
                            <input type="text"
                                   class="form-control radius-8 @error('country_name') is-invalid @enderror"
                                   id="country_name"
                                   name="country_name"
                                   value="{{ old('country_name', $country->country_name) }}"
                                   placeholder="Enter country name"
                                   required>
                            @error('country_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-20">
                            <label for="country_code" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                Country Code <span class="text-danger-600">*</span>
                            </label>
                            <input type="text"
                                   class="form-control radius-8 @error('country_code') is-invalid @enderror"
                                   id="country_code"
                                   name="country_code"
                                   value="{{ old('country_code', $country->country_code) }}"
                                   placeholder="e.g. US, UK, SA"
                                   maxlength="10"
                                   style="text-transform: uppercase;"
                                   required>
                            @error('country_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-20">
                            <label for="price" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                Service Price ($) <span class="text-danger-600">*</span>
                            </label>
                            <input type="number"
                                   class="form-control radius-8 @error('price') is-invalid @enderror"
                                   id="price"
                                   name="price"
                                   value="{{ old('price', $country->price) }}"
                                   step="0.01"
                                   min="0"
                                   placeholder="0.00"
                                   required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-20">
                            <label class="form-label fw-semibold text-primary-light text-sm mb-8">
                                Orders Count
                            </label>
                            <div class="bg-neutral-50 p-12 radius-8">
                                <span class="bg-info-focus text-info-main px-12 py-4 rounded-pill fw-medium text-sm">
                                    {{ $country->orders()->count() }} Orders
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-center gap-3 mt-24">
                    <button type="button"
                            class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-md px-56 py-11 radius-8"
                            onclick="window.history.back()">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary-600 text-md px-56 py-12 radius-8">
                        Update Country
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
<script>
    // Convert country code to uppercase
    document.getElementById('country_code').addEventListener('input', function() {
        this.value = this.value.toUpperCase();
    });
</script>
@endpush
