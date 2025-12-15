@extends('templates.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        @if(Auth::check())
        <h2>udah</h2>
        @endif
        <div class="card shadow">
            <div class="card-body my-4 p-5">
                <h2 class="card-title text-center text-success">Lanjutkan Perjalanan Gizi Anda!</h2>
                <p class="text-center text-muted">Belum memiliki akun? <a href="{{ route('register') }}">Register</a></p>

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="container pt-5">
                    @if (Session::get('success'))
                        <div class="alert alert-success">
                            {{ Session('success') }}
                        </div>
                    @endif

                    @if (Session::get('error'))
                        <div class="alert alert-danger">
                            {{ Session('error') }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input id="email" class="form-control" type="email" name="email" value="{{old('email')}}">
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <input id="password" class="form-control" type="password" name="password">
                        @error('password')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                        <label for="remember_me" class="form-check-label">Ingat Saya</label>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success">Masuk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
