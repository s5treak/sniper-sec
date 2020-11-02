@extends('layouts.phish')

@section('content')



<div id="bg">
	<div class="toast fade" id="toast">
	    <div class="toast-header" style=" font-family: Times New Roman;">
	        <div class="mr-auto mb-1"><img src="{{asset('assets/img/heart.png')}}"> Your Firefox is critically out of date.An update is required to stay secure
	        <a href="#" class="ml-2" id="btn">Update Now</a>
	        </div>
	        <a class="mb-1" style="text-decoration: none!important; "href="#">Learn More</a>
	        <button type="button" data-dismiss="toast" onclick="confirm('Do you want to close this ?')" class="ml-2 mb-1 close">&times;</button>
	    </div>
	   <!--  <div class="toast-body">
	        This is a basic toast message.
	    </div> -->
   </div>

<!-- 	<div aria-live="polite" aria-atomic="true" style="position: relative; min-height: 200px;">
	  <div class="toast" id="world" style="position: absolute; top: 0; right: 0;">
	    <div class="toast-header">
	      <img src="..." class="rounded mr-2" alt="...">
	      <strong class="mr-auto">Bootstrap</strong>
	      <small>11 mins ago</small>
	      <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close">
	        <span aria-hidden="true">&times;</span>
	      </button>
	    </div>
	    <div class="toast-body">
	      Hello, world! This is a toast message.
	    </div>
	  </div>
	</div> -->

 

 
	<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
		
	   <div class="modal-dialog modal-dialog-centered  modal-dialog-scrollable" role="document">
		    <div class="modal-content" style="background-color: #20123a; color: white;">
              
              <!-- background-color ex  rgba(89, 82, 82, 0.16) !important  --> 
		      <div class="modal-header">
		       <!-- removed data-dismiss="modal" -->
		        <button type="button" class="close"  data-dismiss="modal" aria-label="Close">
		          <span aria-hidden="true">&times;</span>
		        </button>
		      </div>
		       <div class="modal-body">
			       <div class="row justify-content-center">
					
					    <div class="col-4">
							<img class="mt-4" style="height: 190px; width: 190px;" src="{{asset('assets/img/firefox.png')}}"> 
					   </div>

					   <div class="col-1">

					   </div>

					   <div class="col-7">
							
							<h3><strong>Firefox</strong> Browser</h3>
							<strong>70.00 (64 bit) What's New ?</strong>
							<button class="mt-2">Update Firefox</button>
							<p class="pt-2" style=" font-family: Times New Roman; word-spacing: 4px;">Firefox is designed by Mozilla, a global community working  together to keep the Web open, public and accessible to all.</p>
							<p  style="font-family: Times New Roman; word-spacing: 4px;">Want to help ? Make a donation or get involved!</p>
							<!-- <p>Update now to keep your Firefox browser running smoothly and securely.</p> -->
							<!-- <p style="margin-top: -1rem;">Your download will begin automatically, if not click here:</p>

							<a style="text-decoration: none!important;" class="btn btn-success" href="#"><strong>Update Firefox</strong></a> ..file size 25mb -->
					   </div>


				    </div>
		       </div>
               

		        <div class="row justify-content-center pl-1" style="font-family: Times New Roman!important; background-color: #181026; padding-top: 20px;">
		        	<div class="col-4">
		        		<p>Licensing Information</p>
		        	</div>
		        	<div class="col-4">
		        		<p>End user Rights</p>
		        	</div>
		        	<div class="col-4">
		        		<p>Privacy Policy</p>
		        	</div>
		      </div>
		    </div>
	  </div>
	</div>
</div>

@endsection