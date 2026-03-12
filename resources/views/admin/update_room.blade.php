




<!DOCTYPE html>
<html>
  <head> 
   @include('admin.css')

   <style>
   
       label{
        display: inline-block;
        width:200px;
        margin-bottom: 20px;
       }

       .div_deg{
        display: flex;
        justify-content: center;
        align-items: center;
        padding-top: 30px;
       }
   
   </style>
  </head>
  <body>
    
    @include('admin.header')


    @include('admin.sidebar')


    <div class="page-content">
        
          <div class="container-fluid">
          
          
          <h1>Update Room</h1>

          <div class="div_deg">
          
          
                <form action="{{ url('edit_room', $data->id) }}" method="post" enctype="multipart/form-data">

                @csrf
                
                     <div>
                           <label>Room Title</label>
                           <input type="text" name="room_title" value="{{ $data->room_title }}">
                     </div>
                     <div>
                           <label>Description</label>
                           <textarea name="description" rows="5" cols='20'>{{ $data->description }}</textarea>
                     </div>
                      <div>
                           <label>Price</label>
                           <input type="number" name="price" value="{{ $data->price }}">
                     </div>

                      <div>
                           <label>Room Type</label>
                           
                           <select name="type">

                           <option selected value="{{ $data->room_type }}">{{ $data->room_type }}</option>
                           
                                <option value="regular" selected>Regular</option>
                                <option value="premium">Premium</option>
                                <option value="deluxe">Deluxe</option>
                                

                           </select>

                     </div>
                      <div>
                           <label>Free wifi</label>
                           
                           <select name="wifi">

                           <option selected value="{{ $data->wifi }}">{{ $data->wifi }}</option>
                           
                                <option value="yes" selected>Yes</option>
                                <option value="no">No</option>
                                
                                

                           </select>

                     </div>

                     
                      <div>
                           <label>Current Image</label>
                           <img src="/images/{{ $data->image }}" width="100px;" height="100px">
                     </div>
                      <div>
                           <label>Upload Image</label>
                           <input type="file" name="image">
                     </div>

                      <div>
                           
                           <input type="submit" value="Update Room" class="btn btn-info">
                     </div>
                
                </form>
          
          </div>
          
          
          </div>
          </div>

    <!-- JavaScript files-->

    @include('admin.js')
    
  </body>
</html>