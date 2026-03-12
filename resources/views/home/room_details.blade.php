

<!DOCTYPE html>
<html lang="en">
   <head>
   <base href="/public">
      <!-- basic -->
     
       @include('home.css')

   </head>
   <!-- body -->
   <body class="main-layout">
      <!-- loader  -->
      <div class="loader_bg">
         <div class="loader"><img src="images/loading.gif" alt="#"/></div>
      </div>
      <!-- end loader -->
      <!-- header -->
       @include('home.header')
      <!-- end header inner -->
    

     
<div class="our_room">
   <div class="container">

      <!-- Title -->
      <div class="row">
         <div class="col-md-12">
            <div class="titlepage">
               <h2>Our Room</h2>
               <p>Lorem Ipsum available, but the majority have suffered</p>
            </div>
         </div>
      </div>

      <div class="row align-items-start">

         <!-- Image -->
         <div class="col-md-4">
            <div class="room_img">
               <figure>
                  <img src="/images/{{ $data->image }}" 
                  style="width:300px;height:300px;" alt="#">
               </figure>
            </div>
         </div>

         <!-- Room Details -->
         <div class="col-md-4">
            <div class="bed_room">
               <h3>Title: {{ $data->room_title }}</h3>
               <p><b>Description:</b> {{ $data->description }}</p>
               <p><b>Free Wifi:</b> {{ $data->wifi }}</p>
               <p><b>Room Type:</b> {{ $data->room_type }}</p>
               <p><b>Room Price:</b> {{ $data->price }}</p>

             
            </div>
         </div>

         <!-- Booking Form Right Side -->
         <div class="col-md-4">

             @if ($errors)

             @foreach ($errors->all() as $error)
             <div class="alert alert-danger">
                 {{ $error }}
             </div>
             @endforeach
             
             @endif

                   <h1>Book Rooms</h1>

                   @if (session()->has('message'))

                   <div class="alert alert-success">

                   <button type="button" class="close" data-dismiss="alert">X</button>
                         {{ session()->get('message') }}
                   </div>
                   
                   @endif

            <form action="{{url('add_room',$data->id)}}" method="post">

            @csrf

              <div class="mb-2">
              <label>Name</label>
             <input type="text"
              name="name"
              value="{{ auth()->user()->name ?? '' }}"
              class="form-control"
              required>
              </div>

               <div class="mb-2">
   <label>Email</label>
   <input type="text"
          name="email"
          value="{{ auth()->user()->email ?? '' }}"
          class="form-control"
          required>
</div>

               <div class="mb-2">
   <label>phone</label>
   <input type="number"
          name="phone"
          value="{{ auth()->user()->phone ?? '' }}"
          class="form-control"
          required>
</div>

               <div class="mb-2">
                  <label>Start date</label>
                  <input type="date" name="startDate" id="startDate" required class="form-control">
               </div>

               <div class="mb-2">
                  <label>End date</label>
                  <input type="date" name="endDate" id="endDate" required class="form-control">
               </div>

               <div class="mt-3">
                  <input type="submit" class="btn btn-info" value="Book Room">
               </div>

            </form>
         </div>

      </div>

   </div>
</div>



      <!--  footer -->
     @include('home.footer')


             <script>
    document.addEventListener("DOMContentLoaded", function () {

    let today = new Date().toISOString().split('T')[0];

    document.getElementById("startDate").setAttribute("min", today);
    document.getElementById("endDate").setAttribute("min", today);

    });
    </script>

   </body>
</html>