@extends('layout.user-layout')

@section('content')
    <div class="container">
        <div class="row mt-5">
            <div class="col-md-6 offset-md-3">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-header">
                        <h5>{{ $event->title }}</h5>
                    </div>
                    <div class="card-body">
                        <img src="{{ asset('storage/events/' . $event->images) }}" alt="{{ $event->title }}"
                            class="img-fluid mb-3">
                        <p><strong>Deskripsi:</strong> {{ $event->description }}</p>
                        <p><strong>Tanggal:</strong> {{ $event->date }}</p>
                        <p><strong>Harga:</strong> RP {{ number_format($event->price) }}</p>
                        @if (!Auth::guard('pengguna')->check())
                        <div class="">
                            Silahkan <a href="{{ route('login') }}">login</a> terlebih dahulu
                        </div>
                        @else
                            <div class="">
                                <form action="{{ route('daftar.event') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="event_id" value="{{ $event->id }}">
                                    <div class="mb-3">
                                        <label for="code" class="form-label">Kupon</label>
                                        <input type="text" name="code" id="code" class="form-control">
                                    </div>
                                    <a href="{{ route('pengguna.index') }}" class="btn btn-primary">Kembali </a>
                                    <button class="btn btn-primary">Daftar</button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endsection
