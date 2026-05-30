@extends('layout.user-layout')

@section('content')
    <div class="p-5">
        <div class="row">

            @foreach ($events as $event)
                <div class="col-md-3">
                    <div class="card" style="width: 18rem;">
                        <img src="{{ asset('storage/events/' . $event->images) }}" class="card-img-top " alt="..."
                            height="200px">

                        <div class="card-body">
                            <h5 class="card-title">{{ $event->title }}</h5>
                            <p class="card-text">{{ $event->description }}</p>
                            <a href="{{ route('pengguna.detail', $event->slug) }}" class="btn btn-primary">Lihat
                                Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
@endsection
