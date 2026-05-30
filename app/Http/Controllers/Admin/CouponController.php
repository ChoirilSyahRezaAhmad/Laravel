<?php

namespace App\Http\Controllers\Admin;

use App\Models\Coupon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CouponController extends Controller
{

    public function index()
    {
        $coupons = Coupon::all();

        return view("content.admin.coupon.index", [
            "coupons" => $coupons
        ]);
    }


    public function create()
    {
        return view("content.admin.coupon.create");
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            "code" => "required",
            "discount_type" => "required",
            "discount_value" => "required",
            "is_active" => "required",
        ]);

        $create = Coupon::create($data);

        if ($create) {
            return redirect()->route("admin.coupon.index");
        }
    }


    public function show(Coupon $coupon) {}

    public function edit(Coupon $coupon)
    {
        return view("admin.coupon.edit", [
            "coupon" => $coupon
        ]);
    }


    public function update(Request $request, Coupon $coupon)
    {
        $data = $request->validate([
            "code" => "required",
            "discount_type" => "required",
            "discount_value" => "required",
            "is_active" => "required",
        ]);

        $update = $coupon->update($data);

        if ($update) {
            return redirect()->route("admin.coupon.index");
        }
    }

    public function destroy(Coupon $coupon)
    {
        $delete = $coupon->delete();

        if ($delete) {
            return redirect()->route("admin.coupon.index");
        }
    }
}
