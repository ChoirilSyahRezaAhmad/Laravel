@extends('layout.user-layout')

@section('content')
    <div class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-between">
                                <h4>Detail registration</h4>
                                {{-- <a href="{{ route('history') }}" class="btn btn-close"></a> --}}
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-column gap-4">
                                <div class="">
                                    <img src="{{ asset('storage/events/' .  $registration->event->images) }}"
                                        alt="" class="shadow rounded-4 img-fluid">
                                </div>
                                <h4>{{ $registration->event->title }}</h4>
                                <table class="table table-borderless">
                                    <tr>
                                        <td>Category</td>
                                        <td>:</td>
                                        <td>{{ $registration->event->category }}</td>
                                    </tr>
                                    <tr>
                                        <td>Event Price</td>
                                        <td>:</td>
                                        <td>{{ $registration->event->price }}</td>
                                    </tr>
                                    <tr>
                                        <td>Coupon</td>
                                        <td>:</td>
                                        <td>{{ $registration->coupon->code ?? 'Tidak menggunakan kupon' }}</td>
                                    </tr>
                                    <tr>
                                        <td>Potongan</td>
                                        <td>:</td>
                                        <td>{{ $registration->coupon->discount_value ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td>Final Price</td>
                                        <td>:</td>
                                        <td>{{ $registration->final_price }}</td>
                                    </tr>
                                </table>

                                <hr>

                                @if (!Auth::guard('pengguna')->check())
                                    <div class="">
                                        Silahkan <a href="{{ route('login') }}">login</a> terlebih dahulu
                                    </div>
                                @else
                                    @if ($registration->status == 'rejected')
                                        Rejected
                                    @else
                                        @if ($registration->payment_proof)
                                            <div class="">
                                                Sudah Dibayar
                                            </div>
                                        @else
                                            <div class="">
                                                <form action="{{ route('pay', $registration) }}" method="POST"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @method('POST')
                                                    <input type="hidden" name="code" value="{{ $registration->code }}">
                                                    <div class="mb-3">
                                                        <label for="payment_proof" class="form-label">Bayar</label>
                                                        <input type="file" name="payment_proof" id="payment_proof"
                                                            class="form-control @error('payment_proof') is-invalid @enderror">
                                                        @error('payment_proof')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                    <button class="btn btn-primary">Bayar</button>
                                                </form>
                                            </div>
                                        @endif
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
