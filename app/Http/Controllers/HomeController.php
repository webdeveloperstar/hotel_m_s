<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Contact;
use App\Models\Gallary;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $room = Room::all();

        $gallary = Gallary::all();

        return view('home.index', compact('room', 'gallary'));
    }

    public function room_details($id)
    {
        $data = Room::find($id);

        return view('home.room_details', compact('data'));

    }

    public function add_room(Request $request, $id)
        {
            if(!Auth::check())
                {
                    return redirect('/login');
                }

            $request->validate([
                'startDate' => 'required|date',
                'endDate' => 'required|date|after:startDate'
            ]);


            $data = new Booking;

            $data->room_id = $id;

            $data->name = $request->name;
            $data->email = $request->email;
            $data->phone = $request->phone;



            $startDate = $request->startDate;
            $endDate = $request->endDate;

            $isBooked = Booking::where('room_id', $id)
                ->where('start_date', '<=', $endDate)
                ->where('end_date', '>=', $startDate)->exists();

                if($isBooked)
                    {
                        return redirect()->back()->with('message', 
                        'Room is already booked for the selected dates.');
                    }

                    else
                        {
                             $data->start_date = $request->startDate;
                             $data->end_date = $request->endDate;

            
                             $data->save();

                           return redirect()->back()->with('message', 
                           'Room Booked Successfully.');
                        }
            
                
        }

        public function contact(Request $request)
        {
            $contact = new Contact;
           
            $contact->name = $request->name;
            $contact->email = $request->email;
            $contact->phone = $request->phone;
            $contact->message = $request->message;
            $contact->save();
            return redirect()->back()->with('message', 'Message sent successfully.');
        }

        public function our_rooms()
        {
            $room = Room::all();
            return view('home.our_rooms', compact('room'));
        }
        public function hotel_gallary()
        {
            $gallary = Gallary::all();
            return view('home.hotel_gallary', compact('gallary'));
        }
        public function contact_us()
        {
            $contact = Contact::all();
            return view('home.contact_us', compact('contact'));
        }
       

        
}
