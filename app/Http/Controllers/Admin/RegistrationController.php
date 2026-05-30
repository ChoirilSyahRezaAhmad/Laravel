<?php

namespace App\Http\Controllers\Admin;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class RegistrationController extends Controller
{
    
    public function rejected(Registration $registration)
     {
        $event = Event::findOrFail($registration->event_id);

        $quota = $event->quota + 1;
        $event->update([
            "quota" => $quota
        ]);
        
        $registration->update([
            "status" => "rejected"
        ]);
        
        if($registration) {
            return back();
        }
    }
    
    public function approved(Registration $registration)
    {
        $registration->update([
            "status" => "approved"
        ]);
        
        if($registration) {
            return back();
        }
    }
    
    public function destroy(Registration $registration)
    {
        $event = Event::findOrFail($registration->event_id);
    
        if($registration->payment_proof) {
            $path = 'images/payment/';
            Storage::delete($path . $registration->payment_proof);
        }

        $quota = $event->quota + 1;
        $event->update([
            "quota" => $quota
        ]);

        $registration->delete();
        
        if($registration) {
            return back();
        }
    }
}
