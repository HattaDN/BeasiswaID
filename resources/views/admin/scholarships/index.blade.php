@extends('template.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Scholarship Management</h2>
        <a href="{{ route('admin.scholarships.create') }}" class="btn btn-primary">Create New Scholarship</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="scholarshipsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Quota</th>
                            <th>Deadline</th>
                            <th>Created By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($scholarships as $scholarship)
                            <tr>
                                <td>{{ $scholarship->scholarship_id }}</td>
                                <td>{{ $scholarship->scholarship_name }}</td>
                                <td>{{ Str::limit($scholarship->description, 50) }}</td>
                                <td>{{ $scholarship->quota }}</td>
                                <td>{{ $scholarship->deadline->format('d M Y') }}</td>
                                <td>{{ $scholarship->creator->name ?? 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('admin.scholarships.show', $scholarship) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('admin.scholarships.edit', $scholarship) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.scholarships.destroy', $scholarship) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
    $(document).ready(function() {
        $('#scholarshipsTable').DataTable();
    });
</script>
@endpush
@endsection
