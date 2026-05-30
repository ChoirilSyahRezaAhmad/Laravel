@extends('layout.admin-layout')

@section('content')
    <div class="p-3">
        <div class="mb-3">
            <div class="col d-flex justify-content-end">
                <a href="{{ route('admin.coupon.create') }}" class="btn btn-md btn-info mb-2">Tambah coupon</a>
            </div>
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        {{-- <th>#</th> --}}
                        <th>Code</th>
                        <th>Discount type</th>
                        <th>Discount value</th>
                        <th>Is Active</th>
                        <th>kouta</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($coupons as $coupon)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $coupon->code }}</td>
                            <td>{{ $coupon->discount_type }}</td>
                            <td>{{ $coupon->discount_value }}</td>
                            <td>{{ $coupon->is_active }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.event.edit', $coupon) }}" class="btn btn-sm btn-success">edit</a>
                                    <form action="{{ route('admin.event.destroy', $coupon->id) }}" method="POST">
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
    @endsection
