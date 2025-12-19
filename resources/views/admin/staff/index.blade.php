@extends('template.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>{{ isset($isTrashedView) && $isTrashedView ? 'Data Sampah Staff' : 'Manage Staff' }}</h2>
        <div>
            @if(isset($isTrashedView) && $isTrashedView)
                <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            @else
                <a href="{{ route('admin.staff.index') }}?trashed=1" class="btn btn-warning me-2">
                    <i class="fas fa-trash"></i> Data Sampah ({{ $trashedStaff->count() }})
                </a>
                <a href="{{ route('admin.staff.create') }}" class="btn btn-primary">Add New Staff</a>
                <a href="{{ route('admin.staff.export.excel') }}" class="btn btn-success">export excel(.xlsx)</a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table id="staffTable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($staff as $member)
                        <tr>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->created_at->format('d M Y') }}</td>
                            <td>
                                @if(isset($isTrashedView) && $isTrashedView)
                                    <form action="{{ route('admin.staff.restore', $member->user_id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Apakah Anda yakin ingin memulihkan staff ini?')">
                                            <i class="fas fa-undo"></i> Pulihkan
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.staff.force-delete', $member->user_id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus permanen staff ini?')">
                                            <i class="fas fa-times"></i> Hapus Permanen
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.staff.show', $member) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('admin.staff.edit', $member) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.staff.destroy', $member) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus staff ini?')">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    $(document).ready(function() {
        $('#staffTable').DataTable({
            "pageLength": 10,
            "ordering": true,
            "searching": true,
            "paging": true,
            "info": true,
            "responsive": true,
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Data tidak ditemukan",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data yang tersedia",
                "infoFiltered": "(difilter dari _MAX_ total data)",
                "search": "Cari:",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            }
        });
    });
</script>
@endpush
