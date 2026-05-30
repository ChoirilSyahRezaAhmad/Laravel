<?php

namespace App\Http\Controllers\user;

use App\Models\Event;
use App\Models\Coupon;
use Illuminate\Support\Str;
use App\Models\Registration;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $events = Event::all();
        return view('content.pengguna.index', [
            'events' => $events,
        ]);
    }

    public function detail($slug)
    {
        $event = Event::where('slug', $slug)->first();
        return view('content.pengguna.detail', [
            'event' => $event,
        ]);
    }

    public function daftar(Request $request)
    {
        $data = $request->validate([
            'event_id' => 'required',
        ]);

        $data['user_id'] = Auth::guard('pengguna')->user()->id;
        $data['status'] = 'awaiting_payment';


        $event = Event::findOrFail($request->event_id);

        $quota = $event->quota - 1;
        $event->update([
            "quota" => $quota
        ]);

        $final_price = $event->price;

        if ($request->code) {
            $coupon = Coupon::where("code", $request->code)->first();

            if ($coupon->discount_type == "precent") {
                $discount = $event->price * $coupon->discount_value;
                $final_price = $discount / 100;
            } else {
                $discount = $event->price - $coupon->discount_value;
                $final_price = $discount;
            }

            $data["coupon_id"] = $coupon->id;
        }

        $data['final_price'] = $final_price;

        $regist = Registration::create($data);

        if ($regist) {
            return redirect()->route('pengguna.payment', $regist->id);
        }
    }

    public function payment(Registration $registration)
    {
        return view('content.pengguna.payment', [
            'registration' => $registration,
        ]);
    }

    public function pay(Registration $registration, Request $request)
    {
        $data = $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jepg,png,jfif,webp,gif',
        ]);

        if (! $registration) {
            abort(404);
        }

        $file = $request->file('payment_proof');
        $filename = time() . '-' . $file->getClientOriginalName();
        $path = 'images/payment/';
        $file->storeAs($path, $filename);

        $registration->update([
            'payment_proof' => $filename,
            'status' => 'pending',
        ]);

        if ($registration) {
            return redirect()->route('pengguna.index');
        }
    }

    public function history()
    {
        $registrations = Registration::where('user_id', Auth::guard("pengguna")->user()->id)->get();

        return view('content.pengguna.history', [
            'registrations' => $registrations,
        ]);
    }
}
