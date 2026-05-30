@extends('layout.admin-layout')

@section('content')

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded">
                        <div class="card-header">
                            <div class="row">
                                <div class="col">
                                    <h5>Data Event</h5> 
                                </div>
                                <div class="col d-flex justify-content-end">
                                    <a href="{{ route('admin.event.create') }}" class="btn btn-md btn-success">Tambah
                                        Event</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-striped">
                                    <thead>
                                        <tr>
                                            <th scope="col">Gambar</th>
                                            <th scope="col">Nama Event</th>
                                            <th scope="col">Deskripsi</th>
                                            <th scope="col">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($events as $event)
                                            <tr>
                                                <td>
                                                    <img src="{{ asset('storage/events/' . $event->images) }}"
                                                        alt="{{ $event->name }}" width="150">
                                                </td>
                                                <td>{{ $event->title }}</td>
                                                <td>{{ $event->description }}</td>
                                                <td>
                                                    <a href="{{ route('admin.event.show', $event->id) }}"
                                                        class="btn btn-sm btn-primary">Show</a>

                                                    <a href="{{ route('admin.event.edit', $event->id) }}"
                                                        class="btn btn-sm btn-success">Edit</a>

                                                    <form action="{{ route('admin.event.destroy', $event->id) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="btn btn-sm btn-danger">Hapus</button>
                                                    </form>
                                                </td>
                                            @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">
                                                    Data Event Belum Tersedia.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
@endsection