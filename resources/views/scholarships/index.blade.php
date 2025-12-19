@extends('template.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Available Scholarships</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($scholarships->count() > 0)
        <div class="row">
            @foreach($scholarships as $scholarship)
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $scholarship->scholarship_name }}</h5>
                            <p class="card-text">{{ $scholarship->description }}</p>
                            <p class="card-text"><strong>Quota:</strong> {{ $scholarship->quota }}</p>
                            <p class="card-text"><strong>Deadline:</strong> {{ $scholarship->deadline->format('d M Y') }}</p>
                            <a href="{{ route('scholarships.register', $scholarship->scholarship_id) }}" class="btn btn-primary">Register</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>No active scholarships available at the moment.</p>
    @endif
</div>
@endsection
