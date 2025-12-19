@extends('template.app')

@section('content')
<div class="container mt-5">
    <h2>Pending Verifications</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($registrations->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Scholarship</th>
                        <th>Applied At</th>
                        <th>Document</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($registrations as $registration)
                        <tr>
                            <td>{{ $registration->user->name }}</td>
                            <td>{{ $registration->scholarship->scholarship_name }}</td>
                            <td>{{ $registration->applied_at->format('d M Y H:i') }}</td>
                            <td>
                                @if($registration->document)
                                    <a href="{{ asset('storage/' . $registration->document) }}" target="_blank" class="btn btn-sm btn-info">View</a>
                                @else
                                    No document
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('staff.verifications.show', $registration->registration_id) }}" class="btn btn-sm btn-primary">Verify</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p>No pending verifications.</p>
    @endif
</div>
@endsection
