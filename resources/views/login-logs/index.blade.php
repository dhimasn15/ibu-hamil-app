@extends('layouts.sidebar')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">Riwayat Login Admin</h3>
                
            </div>
            <hr class="mt-2">
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th width="20%">Nama Admin</th>
                                    <th width="15%">IP Address</th>
                                    <th width="25%">Waktu Login</th>
                                    <th width="40%">Browser / Device</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $log)
                                <tr>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            {{ $log->user->name }}
                                        </div>
                                    </td>
                                    <td class="align-middle">{{ $log->ip_address }}</td>
                                    <td class="align-middle">
                                        {{ \Carbon\Carbon::parse($log->logged_in_at)->translatedFormat('d M Y') }}<br>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($log->logged_in_at)->format('H:i:s') }}</small>
                                    </td>
                                    <td class="align-middle">
                                        <small class="text-break">{{ $log->user_agent }}</small>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">Tidak ada data login ditemukan</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Menampilkan <span class="font-weight-bold">{{ $logs->firstItem() }}</span> - 
                            <span class="font-weight-bold">{{ $logs->lastItem() }}</span> dari 
                            <span class="font-weight-bold">{{ $logs->total() }}</span> entri
                        </div>
                        {{ $logs->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table th {
        border-top: none;
        font-weight: 500;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c757d;
    }
    .card {
        border: none;
        border-radius: 0.5rem;
    }
    .text-break {
        white-space: normal;
        word-break: break-word;
    }
</style>

<script>
    $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endsection