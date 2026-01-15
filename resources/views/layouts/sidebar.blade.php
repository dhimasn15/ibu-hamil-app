@extends('layouts.app')

@php
    use SimpleSoftwareIO\QrCode\Facades\QrCode;
    use Illuminate\Support\Facades\Auth;
@endphp

@section('sidebar')
<nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar">
    <!-- Realtime Clock -->
    <div id="realtime-clock" class="p-2 text-muted small clock-box">
        Loading time...
    </div>

    <div class="sidebar-sticky">
        <!-- Brand -->
        <a class="navbar-brand" href="{{ route('ibu-hamil.index') }}">
            <i class="bi bi-heart-pulse-fill me-2"></i> Kampung Ilmu
        </a>

        <!-- Menu Navigasi -->
        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-house"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('ibu-hamil.index') ? 'active' : '' }}" href="{{ route('ibu-hamil.index') }}">
                    <i class="bi bi-people"></i> Data Ibu Hamil
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('ibu-hamil.create') ? 'active' : '' }}" href="{{ route('ibu-hamil.create') }}">
                    <i class="bi bi-plus-circle"></i> Tambah Data
                </a>
            </li>
        </ul>

        <!-- Akun -->
        <h6 class="sidebar-heading mt-4 px-3">Account</h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('register.user.form') ? 'active' : '' }}" href="{{ route('register.user.form') }}">
                    <i class="bi bi-person-plus"></i> Daftarkan Admin Baru
                </a>
                </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('login-logs.index') ? 'active' : '' }}" href="{{ route('login-logs.index') }}">
                    <i class="bi bi-clock-history"></i> Informasi Login
                </a>
            </li>
            <li class="nav-item">
                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="button" onclick="confirmLogout()" class="nav-link d-flex align-items-center gap-2 w-100 text-start bg-transparent border-0">
                        <i class="bi bi-box-arrow-left"></i> Keluar
                    </button>
                </form>
            </li>
        </ul>

        <!-- QR Code -->
        @if (Auth::check())
        <div class="qr-section text-center mt-4">
            <p class="mb-1">QR Code Anda:</p>
            {!! QrCode::size(120)->generate(Auth::user()->qr_code) !!}
        </div>

        <!-- Admin Info -->
        <div class="admin-info mt-4 text-center text-muted small">
            <div class="fw-semibold">Admin:</div>
            <div>{{ Auth::user()->name }}</div>
        </div>
        @endif
    </div>
</nav>
@endsection

<!-- Loader -->
<!-- <div id="loader-overlay" style="position: fixed; z-index: 9999; top: 0; left: 0; right: 0; bottom: 0; background: white; display: flex; align-items: center; justify-content: center;">
    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
        <span class="visually-hidden">Loading...</span>
    </div>
</div> -->

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmLogout() {
    Swal.fire({
        title: 'Yakin ingin keluar?',
        text: "Anda akan keluar dari sesi saat ini.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, keluar',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('logout-form').submit();
        }
    });
}
</script>

<!-- Clock Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const clockElement = document.getElementById('realtime-clock');

    function updateClock() {
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false,
            timeZone: 'Asia/Jakarta'
        };
        clockElement.textContent = now.toLocaleString('id-ID', options);
    }

    setInterval(updateClock, 1000);
    updateClock();
});
</script>

<!-- Loader Script -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const loader = document.getElementById('loader-overlay');
    setTimeout(() => {
        loader.style.opacity = '0';
        loader.style.transition = 'opacity 0.5s ease';
        setTimeout(() => loader.style.display = 'none', 500);
    }, 500);
});
</script>

@push('styles')
<style>
    .sidebar {
        position: fixed;
        top: 0;
        bottom: 0;
        left: 0;
        z-index: 100;
        padding: 48px 0 0;
        box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
        background-color: #fff;
    }

    .sidebar-sticky {
        height: calc(100vh - 48px);
        overflow-y: auto;
        padding: 1rem 0;
    }

    .navbar-brand {
        padding: 1rem 1.5rem;
        font-size: 1.1rem;
        font-weight: 700;
        color: #435ebe;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .nav-link {
        font-weight: 500;
        color: #333;
        padding: 0.75rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: background 0.2s, color 0.2s;
    }

    .nav-link:hover {
        background-color: rgba(67, 94, 190, 0.05);
        color: #435ebe;
    }

    .nav-link.active {
        background-color: rgba(67, 94, 190, 0.1);
        color: #435ebe;
    }

    .sidebar-heading {
        font-size: 0.75rem;
        text-transform: uppercase;
        color: #6c757d;
        font-weight: 600;
        padding-left: 1.5rem;
        margin-top: 1.5rem;
    }

    .qr-section {
        background-color: #f9f9f9;
        padding: 1rem;
        border-radius: 8px;
        margin: 0 1rem;
    }

    .admin-info {
        margin-top: 1rem;
        font-size: 0.85rem;
    }

    .clock-box {
        position: fixed;
        top: 10px;
        left: 10px;
        z-index: 9999;
        background: #EFEEEE;
        border-radius: 4px;
        font-weight: 500;
    }

    @media (max-width: 767.98px) {
        .sidebar {
            position: relative;
            width: 100%;
            height: auto;
            padding: 0;
            box-shadow: none;
        }

        .sidebar-sticky {
            height: auto;
        }

        main {
            margin-left: 0 !important;
        }
    }

    @media (min-width: 768px) {
        main {
            margin-left: 250px;
        }
    }
</style>
@endpush
