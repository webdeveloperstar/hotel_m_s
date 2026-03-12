

<!DOCTYPE html>
<html lang="en">
   <head>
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
      <!-- end header -->
      <!-- banner -->
      
      <!-- gallery -->
     @include('home.gallery')
      <!-- end gallery -->
      <!-- blog -->
     
      <!-- end contact -->
      <!--  footer -->
     @include('home.footer')
   </body>
</html>