@extends('templates.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                <i class="bi bi-chat-dots me-2"></i>Daftar Complaint Masuk
            </h5>
        </div>

        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table id="complaintsTable" class="table align-middle table-bordered table-striped">
                    <thead class="table-success">
                        <tr>
                            <th>#</th>
                            <th>Nama Client</th>
                            <th>Tanggal</th>
                            <th>Keluhan</th>
                            <th>Lampiran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- DataTables server-side --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@push('script')
    <script>
        $(document).ready(function () {
            $('#complaintsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('staff.complaints.datatables') }}",
                order: [[2, 'desc']], // urutkan berdasarkan tanggal
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'client_name', name: 'client_name' },
                    { data: 'date', name: 'date' },
                    { data: 'description', name: 'description' },
                    { data: 'attachment', name: 'attachment', orderable: false, searchable: false },
                    { data: 'status', name: 'status' },
                    { data: 'buttons', name: 'buttons', orderable: false, searchable: false }
                ]
            });
        });
    </script>
@endpush
