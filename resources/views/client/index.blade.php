@extends('templates.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-success text-white">
            <h5 class="mb-0">
                <i class="bi bi-clock-history me-2"></i>Riwayat Complaint Anda
            </h5>
            <a href="{{ route('client.create') }}" class="btn btn-light btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Buat Complaint Baru
            </a>
        </div>

        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            {{-- Jika data complaint kosong --}}
            @if ($complaints->count() == 0)
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 text-secondary"></i>
                    <p class="mt-3 text-muted">Belum ada complaint yang Anda kirim.</p>
                    <a href="{{ route('client.create') }}" class="btn btn-success">
                        Buat Complaint Sekarang
                    </a>
                </div>
            @else

                {{-- Jika data complaint ADA --}}
                <div class="table-responsive">
                    <table class="table align-middle table-bordered table-striped">
                        <thead class="table-success">
                            <tr>
                                <th>#</th>
                                <th>Tanggal</th>
                                <th>Keluhan</th>
                                <th>Lampiran</th>
                                <th>Status</th>
                                <th>Balasan Staff</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($complaints as $key => $c)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($c->date)->format('d M Y') }}</td>
                                <td>{{ Str::limit($c->description, 50) }}</td>
                                <td>
                                    @if ($c->attachment)
                                        <a href="{{ asset('storage/complaints/' . $c->attachment) }}"
                                           target="_blank" class="btn btn-sm btn-primary">
                                            <i class="bi bi-file-earmark-arrow-down"></i> Lihat
                                        </a>
                                    @else
                                        <span class="text-muted">Tidak ada</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($c->status == 'open')
                                        <span class="badge bg-secondary">Dibuka</span>
                                    @elseif ($c->status == 'pending')
                                        <span class="badge bg-warning text-dark">Diproses</span>
                                    @elseif ($c->status == 'closed')
                                        <span class="badge bg-success">Selesai</span>
                                    @endif
                                </td>
                                <td> 
                                    @if ($c->staff_notes)
                                        <div class="alert alert-info mb-0 p-2">
                                            <strong>Balasan Staff:</strong><br>
                                            {{ $c->staff_notes }}
                                        </div>
                                    @else
                                        <span class="text-muted">Belum ada balasan</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
