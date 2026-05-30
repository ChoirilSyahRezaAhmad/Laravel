@extends('layout.admin-layout')

@section('content')
    <div class="p-3">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4>Add coupon</h4>
                    <a href="{{ route('admin.coupon.index') }}" class="btn btn-close"></a>
                </div>
            </div>
            <form action="{{ route('admin.coupon.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('post')
                <div class="card-body">
                    <div class="mb-3">
                        <label for="code" class="form-label text-capitalize">code</label>
                        <input type="text" name="code" id="code"
                            class="form-control @error('code') is-invalid @enderror">
                        @error('code')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="discount_type" class="form-label text-capitalize">discount_type</label>
                        <select name="discount_type" id="discount_type"
                            class="form-select @error('discount_type') is-invalid @enderror">
                            <option value="flat">flat</option>
                            <option value="precent">percent</option>
                        </select>
                        @error('discount_type')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="discount_value" class="form-label text-capitalize">discount_value</label>
                        <input type="number" name="discount_value" id="discount_value"
                            class="form-control @error('discount_value') is-invalid @enderror">
                        @error('discount_value')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="is_active" class="form-label text-capitalize">Status</label>
                        <select name="is_active" id="is_active"
                            class="form-select @error('is_active') is-invalid @enderror">
                            <option value="1">Active</option>
                            <option value="0">Non-active</option>
                        </select>
                        @error('is_active')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
@endsection