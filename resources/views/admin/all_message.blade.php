



<!DOCTYPE html>
<html>
  <head> 
   @include('admin.css')

   <style>
   
    th{
        border: 1px solid red;
        padding: 10px 20px;
        background-color: red;
        color: black;
    }
    td{
        border: 1px solid red;
        padding: 10px 20px;
        
    }
    table{
        margin-top: 30px;
    }
   
   </style>
  </head>
  <body>
    
    @include('admin.header')


    @include('admin.sidebar')


       <div class="page-content">
       
          <div class="container-fluid">
          
          
          <h1>All Message</h1>

          <div>
          
            <table>
            
               <tr>
                       <th>Name</th>
                       <th>Email</th>
                       <th>Phone</th>
                       <th>Message</th>
                       <th>Send Email</th>
               </tr>
             @foreach ($data as $data)
             
               <tr>
                   <td>{{ $data->name }}</td>
                   <td>{{ $data->email }}</td>
                   <td>{{ $data->phone }}</td>
                   <td>{{ $data->message }}</td>
                     <td>
                        <a href="{{ url('send_mail',$data->id) }}" 
                        class="btn btn-info">Send Email</a>
                     </td>
               </tr>
             @endforeach
            
            </table>
          
          </div>
          
          
          </div>
          </div>

    <!-- JavaScript files-->

    @include('admin.js')
    
  </body>
</html>