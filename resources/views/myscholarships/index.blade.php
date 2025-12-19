@extends('template.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">My Scholarships</h1>

    @if($registrations->count() > 0)
        <div class="row">
            @foreach($registrations as $registration)
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $registration->scholarship->name }}</h5>
                            <p class="card-text">{{ $registration->scholarship->description }}</p>
                            <p class="card-text"><strong>Applied At:</strong> {{ $registration->applied_at->format('d M Y') }}</p>

                            @if($registration->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($registration->status == 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif($registration->status == 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @endif

                            @if($registration->verification)
                                <p class="mt-2">
                                    <strong>Verification Status:</strong>
                                    @if($registration->verification->verification_status == 'valid')
                                        <span class="badge bg-success">Valid</span>
                                    @else
                                        <span class="badge bg-danger">Invalid</span>
                                    @endif
                                </p>
                                @if($registration->verification->note)
                                    <p><strong>Note:</strong> {{ $registration->verification->note }}</p>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            You have not applied for any scholarships yet.
        </div>
    @endif
</div>
@endsection

