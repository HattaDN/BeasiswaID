@extends('template.app')

@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h3>{{ $scholarship->scholarship_name }}</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Scholarship Details</h5>
                    <p><strong>Description:</strong> {{ $scholarship->description }}</p>
                    <p><strong>Quota:</strong> {{ $scholarship->quota }}</p>
                    <p><strong>Deadline:</strong> {{ $scholarship->deadline->format('d M Y') }}</p>
                    <p><strong>Created By:</strong> {{ $scholarship->creator->name ?? 'N/A' }}</p>
                    <p><strong>Created At:</strong> {{ $scholarship->created_at->format('d M Y H:i') }}</p>
                </div>
                <div class="col-md-6">
                    <h5>Registrations ({{ $scholarship->registrations->count() }})</h5>
                    @if($scholarship->registrations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Applied At</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($scholarship->registrations as $registration)
                                        <tr>
                                            <td>{{ $registration->user->name }}</td>
                                            <td>{{ $registration->applied_at->format('d M Y H:i') }}</td>
                                            <td>
                                                @if($registration->status == 'pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @elseif($registration->status == 'approved')
                                                    <span class="badge bg-success">Approved</span>
                                                @elseif($registration->status == 'rejected')
                                                    <span class="badge bg-danger">Rejected</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p>No registrations yet.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.scholarships.index') }}" class="btn btn-secondary">Back to List</a>
            <a href="{{ route('admin.scholarships.edit', $scholarship) }}" class="btn btn-warning">Edit</a>
        </div>
    </div>
</div>
@endsection
