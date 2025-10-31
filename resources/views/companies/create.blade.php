@extends('layouts.app')

@section('content')
<div class="container">
    <x-card title="Add New Company">
        <form action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Name --}}
            <div class="form-group mb-3">
                <label for="name">Company Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" placeholder="Enter company name" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="form-group mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="Enter company email">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Website --}}
            <div class="form-group mb-3">
                <label for="website">Website</label>
                <input type="url" name="website" class="form-control @error('website') is-invalid @enderror"
                       value="{{ old('website') }}" placeholder="https://example.com">
                @error('website')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Logo --}}
            <div class="form-group mb-3">
                <label for="logo">Company Logo (min 100×100)</label>
                <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
                @error('logo')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('companies.index') }}" class="btn btn-secondary">Back</a>
                <button type="submit" class="btn btn-primary">Save Company</button>
            </div>
        </form>
    </x-card>
</div>
@endsection
