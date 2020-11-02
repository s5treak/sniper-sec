@extends('layouts.phish')

@section('content')



<div>

	<!-- <div class="toast fade show" id="toast">
	    <div class="toast-header">
	        <div class="mr-auto mb-1"><img src="{{asset('assets/img/heart.png')}}"> Your Firefox is critically out of date.An update is required to stay secure
	        <a href="#" class="ml-2" id="btn">Update Now</a>
	        </div>
	        <a class="mb-1" href="#">Learn More</a>
	        <button type="button" class="ml-2 mb-1 close" data-dismiss="toast">&times;</button>
	    </div>
	    <div class="toast-body">
	        This is a basic toast message.
	    </div>
   </div>
 -->
   <div class="container">

	<div class="row">
		
	    <div class="col-12" style="margin-top: 1em;">
			<img class="img" style="height: 120px; width:350px;" src="{{asset('assets/img/chrome1.png')}}"> 
			<div class="text-center pt-3" style="font-family: Times New Roman!important;">
				<h1 style="font-size: 3rem;">You are using an older version of Chrome</h1>

				<p class="pt-1" style="font-size:1.4rem;">Update now to keep your Chrome browser running smoothly and securely.</p>

				<p class="pt-1" style="font-size:1.4rem">Your download will begin automatically, if not click here:</p>

				<a style="border-radius:none!important;" class="mt-2 chrome btn btn-success" href="#"><strong>Update Chrome</strong></a>

				<p class="pt-4"><img src="{{asset('assets/img/desktop.png')}}"> </p> 

		    </div>

			<!-- <div class="row">
				<div class="col">
				</div>
				<div class="col">
				</div>
				<div class="col">
				</div>
			</div> -->
	   </div>
	</div>


</div>

@endsection