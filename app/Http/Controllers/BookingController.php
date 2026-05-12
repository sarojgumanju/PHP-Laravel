<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{

    public function create()
    {
        return view('booking.create');
    }

    public function index()
    {
        $bookings = Booking::all();
        // return $bookings;  ( for testing purpose)
        return view('booking.index', compact('bookings'));
    }

    public function store(Request $req){
        // Handle form submission and store booking data
        // return $req;  (for testing purpose)
        $booking = new Booking();
        $booking->full_name = $req->full_name;
        $booking->email = $req->email;
        $booking->phone = $req->phone;
        $booking->education = $req->education;
        $booking->gender = $req->gender;
        $booking->review = $req->review;
        $booking->privacy_policy = $req->privacy_policy ? 'accepted' : 'not accepted';
        //return $booking;  (for testing purpose)
        $booking->save();
        toast("Your request has been submitted successfully!","success");
        return redirect('/booking/create');
    }


    public function delete(string $id){
        // Handle booking deletion
        $booking = Booking::findOrFail($id);
        
        $booking->delete();
        toast("Booking deleted successfully!","success");
        return redirect('/booking');
    }

    public function edit(string $id){
        $booking = Booking::find($id);
        return view('booking.edit', compact('booking'));
    }

    public function update(Request $req, string $id){
        // Handle booking update
        $booking = Booking::findOrFail($id);
        $booking->full_name = $req->full_name;
        $booking->email = $req->email;
        $booking->phone = $req->phone;
        $booking->education = $req->education;
        $booking->gender = $req->gender;
        $booking->review = $req->review;
        $booking->privacy_policy = $req->privacy_policy ? 'accepted' : 'not accepted';
        $booking->save();
        toast("Booking updated successfully!","success");
        return redirect('/booking');
    }
}
