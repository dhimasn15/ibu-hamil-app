@extends('layouts.sidebar')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-xl-5 col-lg-6 col-md-8">
            <div class="card shadow-sm border-0 rounded-lg overflow-hidden">
                <!-- Header -->
                <div class="card-header bg-white py-4 border-bottom">
                    <div class="d-flex flex-column align-items-center">
                        <img src="https://kampungilmu.org/wp-content/uploads/2023/03/LOGO-KAMPUNG-ILMU.png" 
                             alt="Logo" class="img-fluid mb-3" style="height: 50px;">
                        <h4 class="mb-0 text-dark text-center">
                            <span class="text-primary">Daftar Admin Baru</span>
                        </h4>
                        <p class="text-muted small mt-2">Isi data untuk membuat akun admin baru</p>
                    </div>
                </div>

                <!-- Form Body -->
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('register.user.store') }}" method="POST" class="needs-validation" novalidate>
                        @csrf

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <div class="d-flex">
                                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                                    <div>
                                        <p class="mb-0 small">{{ $errors->first() }}</p>
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Nama -->
                        <div class="mb-3">
                            <label for="name" class="form-label small fw-semibold text-muted">NAMA LENGKAP</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-person text-muted"></i>
                                </span>
                                <input type="text" id="name" name="name"
                                    class="form-control border-start-0 @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" required autofocus
                                    placeholder="Masukkan nama lengkap">
                            </div>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold text-muted">EMAIL</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-envelope text-muted"></i>
                                </span>
                                <input type="email" id="email" name="email"
                                    class="form-control border-start-0 @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" required
                                    placeholder="email@contoh.com">
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label small fw-semibold text-muted">PASSWORD</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-lock text-muted"></i>
                                </span>
                                <input type="password" id="password" name="password"
                                    class="form-control border-start-0 @error('password') is-invalid @enderror"
                                    required placeholder="Minimal 8 karakter">
                                <button class="btn btn-light border toggle-password" type="button">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label small fw-semibold text-muted">KONFIRMASI PASSWORD</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-lock text-muted"></i>
                                </span>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="form-control border-start-0" required
                                    placeholder="Ketik ulang password">
                                <button class="btn btn-light border toggle-password" type="button">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary py-2 fw-semibold rounded-pill">
                                <i class="bi bi-person-plus me-2"></i> Daftarkan Admin
                            </button>
                        </div>

                        <!-- Notes -->
                        <div class="text-center mt-4 small text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Admin akan memiliki akses penuh untuk mengelola data
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border: 1px solid rgba(0, 0, 0, 0.08);
    }
    
    .form-control {
        padding: 0.5rem 0.75rem;
        border-radius: 0.375rem;
        transition: border-color 0.15s ease-in-out;
    }
    
    .form-control:focus {
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
        border-color: #86b7fe;
    }
    
    .input-group-text {
        background-color: transparent;
        border-radius: 0.375rem 0 0 0.375rem;
    }
    
    .btn-primary {
        background-color: #0d6efd;
        border: none;
        transition: all 0.2s ease;
    }
    
    .btn-primary:hover {
        background-color: #0b5ed7;
        transform: translateY(-1px);
    }
    
    .toggle-password {
        border-radius: 0 0.375rem 0.375rem 0;
    }
    
    .toggle-password:hover {
        background-color: #f8f9fa;
    }
    
    .invalid-feedback {
        font-size: 0.75rem;
    }
    
    .alert {
        border-radius: 0.375rem;
    }
    
    .rounded-pill {
        border-radius: 50rem !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(function(button) {
            button.addEventListener('click', function() {
                const input = this.closest('.input-group').querySelector('input');
                const icon = this.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('bi-eye', 'bi-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.replace('bi-eye-slash', 'bi-eye');
                }
            });
        });

        // Form validation
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(function(form) {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    });
</script>
@endsection