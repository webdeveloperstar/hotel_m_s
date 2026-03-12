<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Contact;
use App\Models\Gallary;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Notifications\SendEmailNotification;

class AdminController extends Controller
{
  public function index()
{
    if(!Auth::check())
    {
        return redirect()->route('login');
    }

    if(Auth::user()->usertype == 'user')
    {
        $room = Room::all();

        $gallary = Gallary::all();

        return view('home.index', compact('room', 'gallary'));
    }

    return view('admin.index');
}

   public function create_room()
   {
      return view('admin.create_room');
   }

   public function add_room(Request $request)
   {
        $room = new Room;

        $room->room_title = $request->room_title;
        $room->description = $request->description;
        $room->price = $request->price;
        $room->wifi = $request->wifi;
       
        $room->room_type = $request->type;

        $image = $request->image;

        if($image)
            {
                $imagename = time().'.'. $image->getClientOriginalExtension();

                $request->image->move('images', $imagename);

                $room->image = $imagename;
            }

        $room->save();

        return redirect()->back();
   }

        public function view_room()
        {

            $data = Room::all();

             return view('admin.view_room', compact('data'));
        }

        public function delete_room($id)
        {
            $data = Room::find($id);

            $data->delete();

            return redirect()->back();
        }

        public function update_room($id)
        {
            $data = Room::find($id);

              return view('admin.update_room', compact('data'));
        }

        public function edit_room(Request $request, $id)
        {
            $room = Room::find($id);

            $room->room_title = $request->room_title;
            $room->description = $request->description;
            $room->price = $request->price;
            $room->wifi = $request->wifi;
            $room->room_type = $request->type;

            $image = $request->image;

            if($image)
            {
                $imagename = time().'.'. $image->getClientOriginalExtension();

                $request->image->move('images', $imagename);

                $room->image = $imagename;
            }

            $room->save();

            return redirect()->back();
        }

        public function bookings()
        {
            $data = Booking::all();

            return view('admin.bookings', compact('data'));
        }

        public function delete_booking($id)
        {
            $data = Booking::find($id);

            $data->delete();

            return redirect()->back();
        }

        public function approve_booking($id)
        {
            $data = Booking::find($id);

            $data->status = 'approved';

            $data->save();

            return redirect()->back();
        }

        public function reject_booking($id)
        {
            $data = Booking::find($id);

            $data->status = 'rejected';

            $data->save();

            return redirect()->back();
        }

        public function view_gallary()
        {
            $gallary = Gallary::all();

            return view('admin.gallary', compact('gallary'));
        }

        public function upload_gallary(Request $request)
        {
            $data = new Gallary;

            $data->image = $request->image;

                $image = $request->image;

                 if($image)
                    {
                        $imagename = time().'.'. $image->getClientOriginalExtension();

                        $request->image->move('gallary', $imagename);

                        $data->image = $imagename;

                         $data->save();

                         return redirect()->back();
                    }

           
        }
        public function delete_gallary($id)
        {
            $data = Gallary::find($id);

            $data->delete();

            return redirect()->back();
        }

        public  function all_message()
        {
            $data = Contact::all();

            return view('admin.all_message', compact('data'));
        }

        public function send_mail($id)
        {

             $data = Contact::find($id);
            
              return view('admin.send_mail', compact('data'));
        }

        public function mail(Request $request, $id)
        {
            $data = Contact::find($id);

            $details = [
               'greeting' => $request->greeting,
               'body' => $request->body,
               'action' => $request->action,
               'action_url' => $request->action_url,
               'endline' => $request->endline
            ];

            $data->notify(new SendEmailNotification($details));

            return redirect()->back();
        }
}
