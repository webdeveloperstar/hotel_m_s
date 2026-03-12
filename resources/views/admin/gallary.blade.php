



<!DOCTYPE html>
<html>
  <head> 
   @include('admin.css')
  </head>
  <body>
    
    @include('admin.header')


    @include('admin.sidebar')

        <div class="page-content">
    
          <div class="container-fluid">
          
          <h1>Gallary</h1>

         <div class="container" style="margin-top: 30px;">
         <div class="row">
         
          @foreach ($gallary as $gallary)

          <div class="col-md-2"> 
          <img src="/gallary/{{ $gallary->image }}" width="100px;" height="100px;">

            <a href="{{ url('delete_gallary', $gallary->id) }}" 
            class="btn btn-danger">Delete</a>

           </div>
          @endforeach
         
         </div>
         </div>



              <center style="margin-top: 40px;"> 
          <form action="{{ url('upload_gallary') }}" method="post" enctype="multipart/form-data">
          
          @csrf

           <div>
                 <label>Upload Image</label>
                 <input type="file" name="image">
           </div>
           <div style="margin-right: 150px; margin-top: 10px;">
                 
                 <input type="submit" class="btn btn-info" value="Add Image">
           </div>
          
          </form>
          </center>
          
          </div>
          </div>

    <!-- JavaScript files-->

    @include('admin.js')
    
  </body>
</html>