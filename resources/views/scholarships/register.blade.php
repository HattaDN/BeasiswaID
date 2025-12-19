@extends('template.app')

@section('content')
<div class="container mt-5">
    <h2>Register for Scholarship: {{ $scholarship->scholarship_name }}</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('registrations.store', $scholarship->scholarship_id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="document" class="form-label">Upload Document (optional)</label>
            <input type="file" class="form-control" id="document" name="document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
            <div class="form-text">Supported formats: PDF, DOC, DOCX, JPG, JPEG, PNG. Max size: 2MB.</div>
        </div>
        <button type="submit" class="btn btn-primary">Submit Registration</button>
        <a href="{{ route('scholarships.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
