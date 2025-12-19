@extends('template.app')

@section('content')
    <!-- Hero Section -->
    <div class="bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Selamat Datang di BeasiswaID</h1>
                    <p class="lead mb-4">Gerbang Anda menuju kesempatan pendidikan. Daftar beasiswa dan buka potensi Anda dengan sistem manajemen beasiswa komprehensif kami.</p>
                    @if(Auth::check())
                        @if(Auth::user()->role == 'application')
                            <a href="{{ route('scholarships.index') }}" class="btn btn-light btn-lg me-3">Jelajahi Beasiswa</a>
                        @elseif(Auth::user()->role == 'staff')
                            <a href="{{ route('staff.dashboard') }}" class="btn btn-light btn-lg me-3">Staff Dashboard</a>
                        @elseif(Auth::user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-lg me-3">Admin Dashboard</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-light btn-lg me-3">Mulai Sekarang</a>
                        <a href="{{ route('sign_up') }}" class="btn btn-outline-light btn-lg">Daftar</a>
                    @endif
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Scholarship" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container py-5">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="display-5 fw-bold text-primary">Mengapa Memilih BeasiswaID?</h2>
                <p class="lead text-muted">Kami membuat aplikasi beasiswa menjadi sederhana, transparan, dan dapat diakses oleh semua orang.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-graduation-cap fa-3x text-primary mb-3"></i>
                        <h5 class="card-title fw-bold">Aplikasi Mudah</h5>
                        <p class="card-text text-muted">Proses aplikasi yang sederhana dan intuitif dengan panduan langkah demi langkah.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-clock fa-3x text-success mb-3"></i>
                        <h5 class="card-title fw-bold">Proses Cepat</h5>
                        <p class="card-text text-muted">Proses verifikasi dan persetujuan yang cepat oleh tim staf kami yang berdedikasi.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-shield-alt fa-3x text-info mb-3"></i>
                        <h5 class="card-title fw-bold">Aman & Transparan</h5>
                        <p class="card-text text-muted">Data Anda dilindungi dan prosesnya transparan di setiap langkah.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="bg-light py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3">
                    <h3 class="display-4 fw-bold text-primary">{{ \App\Models\Scholarship::count() }}</h3>
                    <p class="text-muted">Beasiswa Aktif</p>
                </div>
                <div class="col-md-3">
                    <h3 class="display-4 fw-bold text-success">{{ \App\Models\Registration::count() }}</h3>
                    <p class="text-muted">Aplikasi Diajukan</p>
                </div>
                <div class="col-md-3">
                    <h3 class="display-4 fw-bold text-info">{{ \App\Models\User::where('role', 'staff')->count() }}</h3>
                    <p class="text-muted">Anggota Staf</p>
                </div>
                <div class="col-md-3">
                    <h3 class="display-4 fw-bold text-warning">{{ \App\Models\User::where('role', 'application')->count() }}</h3>
                    <p class="text-muted">Pengguna Terdaftar</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="bg-primary text-white py-5">
        <div class="container text-center">
            <h2 class="display-5 fw-bold mb-4">Siap Memulai Perjalanan Anda?</h2>
            <p class="lead mb-4">Bergabunglah dengan ribuan siswa yang telah berhasil mendaftar beasiswa melalui platform kami.</p>
            @if(!Auth::check())
                <a href="{{ route('sign_up') }}" class="btn btn-light btn-lg me-3">Buat Akun</a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Masuk</a>
            @else
                @if(Auth::user()->role == 'application')
                    <a href="{{ route('scholarships.index') }}" class="btn btn-light btn-lg">Jelajahi Beasiswa</a>
                @endif
            @endif
        </div>
    </div>
@endsection
