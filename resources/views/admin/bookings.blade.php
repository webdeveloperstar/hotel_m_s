



<!DOCTYPE html>
<html>
  <head> 
   @include('admin.css')

   <style>


      .booking-table{
width:100%;
border-collapse:collapse;
}

.booking-table th,
.booking-table td{
border:1px solid #ddd;
padding:10px;
text-align:center;
}

.booking-table th{
background:#f4f4f4;
}

/* MOBILE DESIGN */

@media (max-width:768px){

.booking-table thead{
display:none;
}

.booking-table,
.booking-table tbody,
.booking-table tr,
.booking-table td{
display:block;
width:100%;
}

.booking-table tr{
margin-bottom:15px;
border:1px solid #ddd;
padding:10px;
background:#fff;
}

.booking-table td{
text-align:right;
padding-left:50%;
position:relative;
}

.booking-table td::before{
content:attr(data-label);
position:absolute;
left:10px;
width:45%;
font-weight:bold;
text-align:left;
}

}




   </style>


  </head>
  <body>
    
    @include('admin.header')


    @include('admin.sidebar')


    <table class="booking-table">

<tr>
    <th>Room Id</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Arrival Date</th>
    <th>Departure Date</th>
    <th>Status</th>
    <th>Room Type</th>
    <th>Price</th>
    <th>Image</th>
    <th>Delete</th>
    <th>Status Update</th>
</tr>

@foreach ($data as $booking)

<tr>
    <td data-label="Room Id">{{ $booking->room_id }}</td>
    <td data-label="Name">{{ $booking->name }}</td>
    <td data-label="Email">{{ $booking->email }}</td>
    <td data-label="Phone">{{ $booking->phone }}</td>
    <td data-label="Arrival Date">{{ $booking->start_date }}</td>
    <td data-label="Departure Date">{{ $booking->end_date }}</td>
    <td data-label="Status">{{ $booking->status }}</td>

    <td data-label="Room Type">{{ $booking->room->room_type }}</td>
    <td data-label="Price">{{ $booking->room->price }}</td>

    <td data-label="Image">
        <img src="{{ asset('images/'.$booking->room->image) }}" width="80">
    </td>

    <td data-label="Delete">
        <a href="{{ url('delete_booking',$booking->id) }}" 
        class="btn btn-danger"
        onclick="return confirm('Are you sure?')">Delete</a>
    </td>

    <td data-label="Status Update">
        <a href="{{ url('approve_booking',$booking->id) }}" class="btn btn-success">Approve</a>
        <a href="{{ url('reject_booking',$booking->id) }}" class="btn btn-warning" style="margin-top: 10px;">Reject</a>
    </td>

</tr>

@endforeach

</table>



    <!-- JavaScript files-->

    @include('admin.js')
    
  </body>
</html>