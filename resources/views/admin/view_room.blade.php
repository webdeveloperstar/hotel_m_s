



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


   </style>
  </head>
  <body>
    
    @include('admin.header')


    @include('admin.sidebar')


   <div class="page-content">
       
          <div class="container-fluid">
          
          
          <h1>View Room</h1>

          <table>
          
               <tr>
                    <th>Room Title</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Wifi</th>
                    <th>Room Type</th>
                    <th>Image</th>
                    <th>Update</th>
                    <th>Delete</th>
               </tr>

              @foreach ($data as $data)

               <tr>
                    <td>{{$data->room_title}}</td>
                    <td>{{$data->description}}</td>
                    <td>{{$data->price}}</td>
                    <td>{{$data->wifi}}</td>
                    <td>{{$data->room_type}}</td>

                    <td>
                       <img src="/images/{{$data->image}}" width="100px;" height="100px;">
                    </td>

                    <td>

                       <a href="{{url('update_room',
                       $data->id)}}" class="btn btn-info">Update</a>

                    </td>
                    <td>

                       <a href="{{url('delete_room',$data->id)}}" class="btn btn-danger">Delete</a>

                    </td>
                   
               </tr>
              
              @endforeach
          
          </table>
          
          
          </div>
          </div>

    @include('admin.js')
    
  </body>
</html>
