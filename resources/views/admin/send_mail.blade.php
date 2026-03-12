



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
          
          
          <center>
                   <h1>Send mail To: {{ $data->name }}</h1>

                    <form action="{{ url('mail',$data->id) }}" method="post">

                @csrf
                
                     <div>
                           <label>Greeting</label>
                           <input type="text" name="greeting">
                     </div>
                     <div>
                           <label>Body</label>
                           <textarea name="body" rows="5" cols='20'></textarea>
                     </div>

                      <div>
                           <label>Action</label>
                           <input type="text" name="action">
                     </div>
                      <div>
                           <label>Action URL</label>
                           <input type="text" name="action_url">
                     </div>

                      <div>
                           <label>End Line</label>
                           <input type="text" name="endline">
                     </div>

                    

                     

                      <div>
                           
                           <input type="submit" value="Send Mail" class="btn btn-info">
                     </div>
                
                </form>
          </center>
          
          
          </div>
          </div>
    <!-- JavaScript files-->

    @include('admin.js')
    
  </body>
</html>