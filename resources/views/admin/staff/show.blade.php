@extends('template.app')

@section('content')
<div class="container mt-5">
    <h2>Staff Details</h2>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $staff->name }}</h5>
            <p class="card-text"><strong>Email:</strong> {{ $staff->email }}</p>
            <p class="card-text"><strong>Role:</strong> {{ ucfirst($staff->role) }}</p>
            <p class="card-text"><strong>Created At:</strong> {{ $staff->created_at->format('d M Y H:i') }}</p>
            <p class="card-text"><strong>Updated At:</strong> {{ $staff->updated_at->format('d M Y H:i') }}</p>
        </div>
    </div>

    <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary mt-3">Back to List</a>
</div>
@endsection
