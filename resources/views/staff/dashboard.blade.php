@extends('template.app')

@section('content')
<div class="container-fluid mt-4">
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="card-title mb-1"><i class="fas fa-user-tie me-2"></i>Dashboard Staff</h2>
                            <p class="mb-0">Selamat datang, {{ Auth::user()->name }}!</p>
                        </div>
                        <div class="text-end">
                            <small>{{ now()->format('l, d F Y') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-left-warning shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Menunggu Verifikasi
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\Registration::where('status', 'pending')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-left-success shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Sudah Diverifikasi
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\Registration::whereIn('status', ['approved', 'rejected'])->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-left-info shadow h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Beasiswa
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\Scholarship::count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-graduation-cap fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('staff.verifications.index') }}" class="btn btn-outline-warning btn-lg w-100">
                                <i class="fas fa-clipboard-check fa-2x d-block mb-2"></i>
                                Verifikasi Pendaftaran
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('home') }}" class="btn btn-outline-info btn-lg w-100">
                                <i class="fas fa-home fa-2x d-block mb-2"></i>
                                Lihat Halaman Utama
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Aktivitas Terbaru</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach(\App\Models\Verification::with(['registration.user', 'registration.scholarship'])->latest()->take(5)->get() as $verification)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-{{ $verification->verification_status == 'approved' ? 'success' : 'danger' }}"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">
                                        Pendaftaran {{ $verification->registration->user->name }} untuk {{ $verification->registration->scholarship->scholarship_name }}
                                    </h6>
                                    <p class="timeline-text">
                                        <strong>{{ ucfirst($verification->verification_status) }}</strong> - {{ $verification->verified_at->format('d M Y H:i') }}
                                        @if($verification->note)
                                            <br><small>Note: {{ $verification->note }}</small>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                        @if(\App\Models\Verification::count() == 0)
                            <p class="text-muted">Belum ada aktivitas verifikasi.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Pemberitahuan</h5>
                </div>
                <div class="card-body">
                    @if(\App\Models\Registration::where('status', 'pending')->count() > 0)
                        <div class="alert alert-warning">
                            <i class="fas fa-clock me-2"></i>
                            <strong>{{ \App\Models\Registration::where('status', 'pending')->count() }} pendaftaran</strong> menunggu verifikasi Anda.
                        </div>
                    @else
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Semua pendaftaran</strong> telah diverifikasi.
                        </div>
                    @endif
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Info:</strong> Pastikan untuk memverifikasi pendaftaran dengan teliti.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
.text-warning {
    color: #f6c23e !important;
}
.text-success {
    color: #1cc88a !important;
}
.text-info {
    color: #36b9cc !important;
}
.text-gray-800 {
    color: #5a5c69 !important;
}
.timeline {
    position: relative;
    padding-left: 30px;
}
.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}
.timeline-item {
    position: relative;
    margin-bottom: 20px;
}
.timeline-marker {
    position: absolute;
    left: -22px;
    top: 5px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    border: 2px solid #fff;
}
.timeline-title {
    font-size: 14px;
    margin-bottom: 5px;
    color: #5a5c69;
}
.timeline-text {
    font-size: 12px;
    color: #6c757d;
    margin: 0;
}
</style>
@endsection
