@extends('template.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-clock me-2"></i>Status Pendaftaran Beasiswa</h4>
                </div>
                <div class="card-body">
                    <p class="text-muted">Masukkan email Anda untuk melihat status pendaftaran beasiswa yang telah diajukan.</p>

                    <form action="{{ route('pending.check') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            @error('email')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Cek Status</button>
                    </form>

                    @if(isset($registrations))
                        <hr>
                        <h5>Hasil Pencarian untuk {{ $user->email }}</h5>
                        @if($registrations->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Beasiswa</th>
                                            <th>Tanggal Daftar</th>
                                            <th>Status</th>
                                            <th>Dokumen</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($registrations as $registration)
                                            <tr>
                                                <td>{{ $registration->scholarship->name }}</td>
                                                <td>{{ $registration->applied_at->format('d M Y') }}</td>
                                                <td>
                                                    @if($registration->status == 'pending')
                                                        <span class="badge bg-warning">Pending</span>
                                                    @elseif($registration->status == 'approved')
                                                        <span class="badge bg-success">Disetujui</span>
                                                    @elseif($registration->status == 'rejected')
                                                        <span class="badge bg-danger">Ditolak</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($registration->document)
                                                        <a href="{{ asset('storage/' . $registration->document) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat</a>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>Tidak ada pendaftaran beasiswa yang ditemukan untuk email ini.
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
