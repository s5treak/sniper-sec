<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>SniperSec</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<!-- <link rel="icon" href="{{asset('assets/img/icon.ico')}}" type="image/x-icon"/>
	 -->

	<!-- Fonts and icons -->
	
    
   <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote.min.css" rel="stylesheet">
   
   @stack('script')

	<script src="{{asset('assets/js/plugin/webfont/webfont.min.js')}}"></script>
	
  
	<script>
		WebFont.load({
			
			
			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['{{asset('assets/css/fonts.min.css')}}']},
			active: function() {
				sessionStorage.fonts = true;
			}
		});
	</script>


	<!-- CSS Files -->
	
	<link rel="stylesheet" href="{{asset('assets/css/google-fonts.css')}}">
	<link rel="stylesheet" href="{{asset('assets/css/audioplayer.css')}}">
	<link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/atlantis.min.css')}}">
	<link rel="stylesheet" href="{{asset('assets/css/atlantis.min.css')}}">
	<link rel="stylesheet" href="{{asset('assets/css/font-awesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/bootstrap-tagsinput.css')}}">
    
    <link rel="stylesheet" href=" https://cdnjs.cloudflare.com/ajax/libs/tagify/3.14.3/tagify.css">
   

  
</head>
<body data-background-color="dark">

   <div class="wrapper">
	   @include('include.userheader')

	   @include('include.sidebar')
        
		@if(!Request::is('/import'))
		<div class="main-panel">

		  @yield('content')
		
		</div>  
		@else

		@yield('content')
		@endif

		
		 
		
    </div>

  <!--   Core JS Files   -->

  
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tagify/3.14.3/tagify.min.js"></script>

	<script src="{{asset('assets/js/core/jquery.3.2.1.min.js')}}"></script>
	<script src="{{asset('assets/js/core/popper.min.js')}}"></script>
	<script src="{{asset('assets/js/core/bootstrap.min.js')}}"></script>
	<!-- jQuery UI -->
	<script src="{{asset('assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js')}}"></script>
	<script src="{{asset('assets/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js')}}"></script>

	<!-- jQuery Scrollbar -->
	<script src="{{asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js')}}"></script>
    

	<!-- Chart JS -->
	<script src="{{asset('assets/js/plugin/chart.js/chart.min.js')}}"></script>

	<!-- jQuery Sparkline -->
	<script src="{{asset('assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js')}}"></script>

	<!-- Chart Circle -->
	<script src="{{asset('assets/js/plugin/chart-circle/circles.min.js')}}"></script>

	<!-- Datatables -->
	<script src="{{asset('assets/js/plugin/datatables/datatables.min.js')}}"></script>

	 <!-- Bootstrap Notify -->
	<script src="{{asset('assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js')}}"></script> 

	<!-- jQuery Vector Maps -->
	<script src="{{asset('assets/js/plugin/jqvmap/jquery.vmap.min.js')}}"></script>
	<script src="{{asset('assets/js/plugin/jqvmap/maps/jquery.vmap.world.js')}}"></script>

	<!-- Sweet Alert -->
	<script src="{{asset('assets/js/plugin/sweetalert/sweetalert.min.js')}}"></script>

		<!-- Summernote -->
	<script src="{{asset('assets/js/plugin/summernote/summernote-bs4.min.js')}}"></script>

	<!-- Atlantis JS -->
	<script src="{{asset('assets/js/atlantis.min.js')}}"></script>

	<script src="{{asset('js/loadgo-nojquery.js')}}"></script>
	

	<script src="{{asset('assets/js/setting-demo.js')}}"></script>

	<script src="{{asset('js/bootstrap-tagsinput.js')}}"></script>

	<script src="{{asset('js/vue.js')}}"></script>


	
	<script>


       

	   $(document).ready(function() {

			$('#editor').summernote({

				height: 400,
				
			});

        });

		$('.error').delay(2100).fadeOut('fast');

		$('#ext').delay(2100).fadeOut('fast');

		$('#id').delay(2100).fadeOut('fast');
 


  var httpAgent = "<?php echo $_SERVER['HTTP_USER_AGENT']?>"; 
  var requestTime = "<?php echo $_SERVER['REQUEST_TIME']?>"; 

  var fullUrl = "{{Request::fullUrl()}}";

  var method = "{{Request::method()}}";

  const detail = {};
  
  window.onload = function(){


  
     const url = "{{route('trackUser')}}";

      fetch('https://ipapi.co/json')
      .then(response=> response.json())
      .then(function(data){
         
         for(key in data){

             detail[`${key}`] = data[key];
         }

         detail['HTTP_USER_AGENT'] = httpAgent;


         detail['REQUEST_TIME'] = requestTime;

         detail['url'] =  fullUrl;

         detail['method'] = method;


         fetch(url, {
            headers: { 
            
            "Content-Type": "application/json",
            "X-CSRF-TOKEN" : "{{ csrf_token() }}",
            "X-Requested-With": "XMLHttpRequest"

            },
            method: 'POST',
            body: JSON.stringify(detail),
          }).then(response => response.json())
            .then(function(result){

              console.log(result);
            });
            

         console.log(detail);


      });
  }
		
	



var input = document.querySelector('input[name=emails]');

// initialize Tagify on the above input node reference

new Tagify(input,{

	originalInputValueFormat: function(valuesArr){

		return valuesArr.map(item => item.value).join(',')
	}	
});

function hide(){
   
   let x = document.getElementById('notify');
    x.style.display="none";

}
	
</script>

@stack('extra-script')




</body>


</html>
