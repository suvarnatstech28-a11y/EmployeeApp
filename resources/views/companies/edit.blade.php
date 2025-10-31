@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Company</h2>

    <form action="{{ route('companies.update', $company->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Company Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $company->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $company->email) }}">
        </div>

        <div class="mb-3">
            <label for="website" class="form-label">Website</label>
            <input type="text" name="website" class="form-control" value="{{ old('website', $company->website) }}">
        </div>

        <div class="mb-3">
            <label for="logo" class="form-label">Logo</label><br>
            @if($company->logo)
                <img src="{{ asset('storage/'.$company->logo) }}" width="100" height="100" class="mb-2"><br>
            @endif
            <input type="file" name="logo" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('companies.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
