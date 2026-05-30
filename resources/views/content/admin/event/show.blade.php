@extends('layout.admin-layout')

@section('content')
    <div class="p-3">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4>Detail event</h4>
                    <a href="{{ route('admin.event.index') }}" class="btn btn-close"></a>
                </div>
            </div>
            <div class="card-body">
                <h4>{{ $event->title }}</h4>
                <table class="table table-borderless">
                    <tr>
                        <td>Category</td>
                        <td>:</td>
                        <td >{{ $event->category}}</td>
                    </tr>
                    <tr>
                        <td>Price</td>
                        <td>:</td>
                        <td >Rp.{{ number_format($event->price) }}</td>                        
                    </tr>
                    <tr>
                        <td>Quota</td>
                        <td>:</td>
                        <td>{{ $event->quota }}</td>
                    </tr>
                    <tr>
                        <td>Date</td>
                        <td>:</td>
                        <td>{{ $event->date }}</td>
                    </tr>
                    <tr>
                        <td>reg open at</td>
                        <td>:</td>
                        <td>{{ $event->reg_open_at }}</td>
                    </tr>
                    <tr>
                        <td>reg closed at</td>
                        <td>:</td>
                        <td>{{ $event->reg_close_at }}</td>
                    </tr>
                </table>
                <div class="">
                    {{ $event->description }}
                </div>
                <hr>
                <div class="">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>Status</th>
                                <th>Final Price</th>
                                <th>Payment Proof</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($event->registration->sortByDesc("created_at") as $registration)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $registration->user->name }}</td>
                                    <td>{{ $registration->status }}</td>
                                    <td>{{ $registration->final_price }}</td>
                                    <td>
                                        @if ($registration->payment_proof)
                                            <img src="{{ asset("storage/images/payment/$registration->payment_proof") }}"
                                                alt="" style="max-height: 100px" class="image"
                                                data-bs-toggle="modal" data-bs-target="#images">
                                        @else
                                            Belum membayar
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <form action="{{ route('admin.registration.rejected', $registration) }}" method="POST">
                                                @csrf
                                                @method('put')
                                                <button class="btn btn-sm btn-primary">rejected</button>
                                            </form>
                                            <form action="{{ route('admin.registration.approved', $registration) }}" method="POST">
                                                @csrf
                                                @method('put')
                                                <button class="btn btn-sm btn-success">approved</button>
                                            </form>
                                            <form action="{{ route('admin.registration.destroy', $registration) }}" method="POST">
                                                @csrf
                                                @method('delete')
                                                <button class="btn btn-sm btn-danger">delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="images">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Payment Proof</h4>
                    <button class="btn btn-close"></button>
                </div>
                <div class="modal-body">
                    <img src="" style="width: 100%" id="imgModal">
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll(".image").forEach(img => {
            img.addEventListener("click", function() {
                document.getElementById("imgModal").src = img.src;
            });
        });
    </script>
@endsection