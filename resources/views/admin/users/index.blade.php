@extends('templates.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3>Data Users</h3>
        <div>
            <a href="{{ route('admin.users.export') }}" class="btn btn-secondary btn-sm me-2">
                Export(.xlsx)
            </a>
            <a href="{{ route('admin.users.trash') }}" class="btn btn-warning btn-sm me-2">
                Recycle Bin
            </a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
                Tambah User
            </a>
        </div>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table id="usersTable" class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection
@push('script')
    <script>
        $(document).ready(function () {
            $('#usersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.users.datatables') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'email', name: 'email' },
                    { data: 'role', name: 'role', orderable: false },
                    { data: 'buttons', name: 'buttons', orderable: false, searchable: false }
                ]
            });
        });
    </script>
@endpush
