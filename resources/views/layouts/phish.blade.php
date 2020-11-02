<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">

      <title>Mozilla</title>
      <!-- Fonts and icons -->
    	<script src="{{asset('assets/js/plugin/webfont/webfont.min.js')}}"></script>

        <!-- Fonts -->
      <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css" />

    	<script>
    		WebFont.load({
    			google: {"families":["Lato:300,400,700,900"]},
    			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['{{asset('assets/css/fonts.min.css')}}']},
    			active: function() {
    				sessionStorage.fonts = true;
    			}
    		});
            
      </script>
        
  
       

      <!-- code pacific ends here -->
      <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}"/>
      

        <style>


        html , body{
          padding: 0;
          margin: 0;
         
          line-height: none!important;

        }

        .toast-header {
          color: #1e1f20!important;
           border-radius: none!important;
        }

        .modal-header{
          border: none!important;
        }

        /*body{
          background-color: black;
         
        }*/

        /*#f8fafc*/

        .toast{

          max-width: none!important;
          border-bottom: 0.4px solid black!important;
          border-top:  0.4px solid black!important;
          border-radius: none!important;
          border-top-width: none!important;
          border-bottom-width: none!important;
          background-color: rgba(89, 82, 82, 0.6) !important;
          box-shadow: none;
          border-radius: none!important;
          /*width: 100%!important;
*/

        }

        button:hover{
            
            background-color: rgba(255,255,255,.85)!important;

        }


        #btn{
          background-color: rgba(0, 0, 0, 0.11) !important;
          
          color: black;
          padding-left : 8px;
          padding-right : 8px;
          padding-bottom : 8px;
          padding-top: 4.5px;
          text-align: center;
          border:0.4px #00000036 solid !important;
          text-decoration: none!important;
        }

        #bg{
          background-size: cover;
          background-repeat: no-repeat;
          width: 100%;
          height: 590px;
        }

        .img{
          margin-left: 8.5rem;
        }

        .modal-header{
          padding-top: 0.3rem;
          padding-bottom:  0.3rem;
          padding-left: : 0.3rem;
           padding-right: 0.3rem;
        }


        .chrome{

          padding-top: 0.5rem!important;
          padding-right: 2rem!important;
          padding-bottom: 0.5rem!important;
          padding-left: 2rem!important;
        }






        </style>


      
    </head>
    <body>

      

      @yield('content')




        
      <script src="{{asset('assets/js/core/jquery.3.2.1.min.js')}}"></script>
      <script src="{{asset('js/popper.min.js')}}"></script>
      <script src="{{asset('js/bootstrap.min.js')}}"></script>

     
     <script>
$(document).ready(function(){
   
     $("#toast").toast({
   
        autohide: false

      });

      $("#toast").toast('show');

      var bg = document.getElementById('bg');



      setTimeout(() => { 
        
       
       bg.style.backgroundImage = "url(../assets/img/tagline.png)";

      

      }, 1000);


       setInterval(() => { 
        
      

       $("#exampleModalCenter").modal('show');


      }, 4000);
  
  


});
</script>
        
        
    </body>
</html>
