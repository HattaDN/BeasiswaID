@extends('template.app')

@section('content')
<div class="container mt-5">
    <h2>Verify Registration</h2>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Registration Details</h5>
            <p><strong>User:</strong> {{ $registration->user->name }} ({{ $registration->user->email }})</p>
            <p><strong>Scholarship:</strong> {{ $registration->scholarship->scholarship_name }}</p>
            <p><strong>Applied At:</strong> {{ $registration->applied_at->format('d M Y H:i') }}</p>
            @if($registration->document)
                <p><strong>Document:</strong> <a href="{{ asset('storage/' . $registration->document) }}" target="_blank">View Document</a></p>
            @endif
        </div>
    </div>

    <form action="{{ route('staff.verifications.update', $registration->registration_id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status" required>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="note" class="form-label">Note (optional)</label>
            <textarea class="form-control" id="note" name="note" rows="3" maxlength="500"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit Verification</button>
        <a href="{{ route('staff.verifications.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
