@extends('layout.main-layout')

@section('content')
    <div class="container">
        <div class="vh-100 row align-items-center">
            <div class="col-md-4 offset-md-4 border shadow p-3 rounded-4">
                <form action="{{ route("register.store") }}" method="POST">
                    @csrf   
                    <div class="mb-3">
                        <h3 class="text-center">Register</h3>
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label text-capitalize">name</label>
                        <input type="text" name="name" id="name"
                            class="form-control @error('name') is-invalid @enderror">
                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label text-capitalize">email</label>
                        <input type="email" name="email" id="email"
                            class="form-control @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label text-capitalize">Password</label>
                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror">
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label text-capitalize">password confirmation</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="form-control @error('password_confirmation') is-invalid @enderror">
                        @error('password_confirmation')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-primary w-100">Submit</button>
                    </div>
                    <div class="mb-3">
                        <div class="text-center">Sudah memiliki akun? silahkan <a href="{{ route("login") }}">masuk</a></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection