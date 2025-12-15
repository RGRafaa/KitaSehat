@extends('templates.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Tambah User Baru</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- NAME --}}
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="name" name="name" class="form-control"
                       value="{{ old('name') }}" required>
            </div>

            {{-- EMAIL --}}
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email') }}" required>
            </div>

            {{-- PASSWORD --}}
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            {{-- ROLE --}}
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-control" id="roleSelect" required>
                    <option value="">Pilih Role</option>
                    <option value="staff">Staff</option>
                    <option value="client">Client</option>
                </select>
            </div>

            <hr>

            {{-- CLIENT FIELDS --}}
            <div id="clientFields" style="display: none;">

                <div class="mb-3">
                    <label class="form-label">Birth Date</label>
                    <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-control">
                        <option value="">Pilih Gender</option>
                        <option value="male"  {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
                </div>

            </div>

            {{-- BUTTONS --}}
            <div class="mb-3">
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
            </div>

        </form>
    </div>
</div>
@endsection

@push('script')

    <script>
        document.getElementById('roleSelect').addEventListener('change', function () {
        const clientFields = document.getElementById('clientFields');
        clientFields.style.display = this.value === 'client' ? 'block' : 'none';
        });
    </script>

@endpush
