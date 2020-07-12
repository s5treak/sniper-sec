@extends('layouts.master')

@push('script')
    

	<script src="{{asset('assets/js/core/jquery.3.2.1.min.js')}}"></script>
	<script src="{{asset('assets/js/core/popper.min.js')}}"></script>
	<script src="{{asset('assets/js/core/bootstrap.min.js')}}"></script>
	<script src="{{asset('assets/js/plugin/sweetalert/sweetalert.min.js')}}"></script>
	<script src="{{asset('assets/js/atlantis.min.js')}}"></script>
	<script src="{{asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js')}}"></script>

@endpush
@section('content')

<div id="kalu">
	<div class="container container-full">
		<div class="page-inner mt-5 kalu">
		
	        <div class="row mt-4" id="tippy">
				
				<!-- myeditor component -->
               <!--  <attribute-component :ssmls="ssmls"></attribute-component> -->
				<myeditor-component></myeditor-component>
		    </div>	
		</div>	
	   
	</div>

	<footer-component></footer-component>

</div>
 

@endsection



