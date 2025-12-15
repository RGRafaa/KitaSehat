@extends('templates.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-chat-left-text me-2"></i>Detail Complaint & Berikan Balasan
                    </h5>
                </div>

                <div class="card-body">
                    {{-- Detail Complaint --}}
                    <div class="mb-4 pb-3 border-bottom">
                        <h6 class="fw-bold">Informasi Complaint</h6>
                        <p class="mb-2">
                            <strong>Nama Client:</strong> {{ Auth::user()->name ?? 'N/A' }}
                        </p>
                        <p class="mb-2">
                            <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($complaint->date)->format('d M Y') }}
                        </p>
                        <p class="mb-2" value="{{old('description', $complaint->description)}}">
                            <strong>Keluhan:</strong><br>
                            {{ $complaint->description }}
                        </p>
                        @if ($complaint->attachment)
                            <p>
                                <strong>Lampiran:</strong><br>
                                <a href="{{ asset('storage/complaints/' . $complaint->attachment) }}"
                                   target="_blank" class="btn btn-sm btn-primary">
                                    <i class="bi bi-file-earmark"></i> Lihat File
                                </a>
                            </p>
                        @endif
                    </div>

                    {{-- Form Balasan --}}
                    <form action="{{ route('staff.complaints.update', $complaint->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status"
                                    class="form-control @error('status') is-invalid @enderror">
                                <option value="">-- Pilih Status --</option>
                                <option value="open" {{ $complaint->status == 'open' ? 'selected' : '' }}>Dibuka</option>
                                <option value="pending" {{ $complaint->status == 'pending' ? 'selected' : '' }}>Diproses</option>
                                <option value="closed" {{ $complaint->status == 'closed' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="staff_notes" class="form-label">Balasan / Catatan</label>
                            <textarea name="staff_notes" id="staff_notes" rows="6"
                                      class="form-control @error('staff_notes') is-invalid @enderror"
                                      placeholder="Ketik balasan Anda di sini...">{{ old('staff_notes', $complaint->staff_notes) }}</textarea>
                            @error('staff_notes')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-2"></i>Simpan Balasan
                            </button>
                            <a href="{{ route('staff.complaints.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
