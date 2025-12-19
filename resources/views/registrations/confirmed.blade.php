@extends('template.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="display-4 fw-bold text-primary mb-4">My Confirmed Scholarships</h1>
            <p class="lead text-muted mb-5">Here are the scholarships you have been confirmed for.</p>

            @if($confirmedRegistrations->count() > 0)
                <div class="row">
                    @foreach($confirmedRegistrations as $registration)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">{{ $registration->scholarship->title }}</h5>
                                    <p class="card-text text-muted">{{ Str::limit($registration->scholarship->description, 100) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-success">Confirmed</span>
                                        <small class="text-muted">Applied: {{ $registration->applied_at->format('d M Y') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-graduation-cap fa-4x text-muted mb-3"></i>
                    <h3 class="text-muted">No Confirmed Scholarships Yet</h3>
                    <p class="text-muted">You haven't been confirmed for any scholarships yet. Keep applying!</p>
                    <a href="{{ route('scholarships.index') }}" class="btn btn-primary">Browse Scholarships</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
