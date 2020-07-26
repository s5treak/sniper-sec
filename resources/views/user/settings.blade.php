@extends('layouts.master')

@section('content')

<div class="container">
	<div class="page-inner" style="padding-top:70px;">
		<h4 class="page-title">Settings</h4>
		<div class="row" id="vue-settings">
	


			<div class="col-md-7">
							<div class="card">
								<div class="card-header">
									<h4 class="card-title">Settings</h4>
								</div>

								@include('include.success')
             
                
								<div class="card-body">
									<ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
										<li class="nav-item">
											<a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true"><i class="fa fa-user-plus pr-1" aria-hidden="true"></i>
                                            <small>Referral Register</small></a>
										</li>
										<!-- <li class="nav-item">
											<a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">Account</a>
										</li> -->
										<li class="nav-item">
											<a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">Security</a>
										</li>
									</ul>
									<div class="tab-content mt-2 mb-3" id="pills-tabContent">
										<div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">


											<div style="padding-top:10px;">
												
													
													<!-- <div class="form-group row">
														<label for="to" class="col-form-label col-md-4">Name</label>
														<div class="col-md-11">
															<input type="text" name="name" value="{{Auth::user()->name}}" class="form-control" id="to">
														</div>
													</div> -->

													<h4 class="text-white pb-2">Refer a User to Sign Up</h4>
													<div class="form-group">
														<label for="basic-url">Your Referral URL</label>
														<div class="input-group mb-3">
															<div class="input-group-prepend">
																<span class="input-group-text" id="basic-addon3">http://snipersec.roguedev.ninja/refer</span>
															</div>
															<input type="text" value="{{Auth::user()->referral_id}}" class="form-control" style="background: #e8e8e8 !important; color: red!important;" id="basic-url" aria-describedby="basic-addon3" disabled>
														</div>
													</div>
															
						                            <button @click="copyRefer('http://snipersec.roguedev.ninja/refer/{{Auth::user()->referral_id}}')" class="mt-1 btn btn-primary">Copy</button>
											  
											</div>


										</div>
										<div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
											<div style="background-image: url('../assets/img/blogpost.jpg')">
												<div class="profile-picture text-center">
													<div class="avatar avatar-xl">
														<!-- <img src="/storage/upload/{{Auth::user()->avatar}}" id="img" alt="..." class="avatar-img rounded-circle"> -->
														<img src="/assets/img/logoproduct3.svg"  alt="..." class="avatar-img rounded-circle">
													</div>
												</div>
											</div>

											<div style="padding-top:10px;">
												<form method="POST" enctype="multipart/form-data" action="{{url('/account')}}">
						                            @csrf
													<input type="file" id="file" value="/storage/upload/{{Auth::user()->avatar}}" style="visibility:hidden;" name="avatar">
													<div class="form-group row">
														<label for="to" class="col-form-label col-md-4">Name</label>
														<div class="col-md-11">
															<input type="text" name="name" value="{{Auth::user()->name}}" class="form-control" id="to">
														</div>
													</div>
													<div class="form-group row">
														<label for="cc" class="col-form-label col-md-4">Email</label>
														<div class="col-md-11">
															<input type="text" value="{{Auth::user()->email}}" name="email" class="form-control" id="cc">
														</div>
													</div>
															
						                                <button type="submit" class="mt-1 btn btn-primary">Submit</button>
											   </form>
											</div>
										</div>
										<div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
											<div class="email-compose-fields">
												
												<div>
													<span role="alert" class="d-block error" v-for="error in messages">
						                                <strong style="color: red; font-weight:900; font-size: 16px;">@{{error}}</strong>
						                            </span>
					                            </div>
                                                
                                               <!--  <div v-else-if="[type == 'success']">
						                            <span role="alert" class="d-block error" v-for="success in messages">
						                                <strong class="bg-success text-white">@{{success}}</strong>
						                            </span>
					                            </div> -->
				                                   
												<div class="form-group row">
													<label for="to" class="col-form-label col-md-4">Current Password</label>
													<div class="col-md-11">
														<input type="password" class="form-control" id="current">                   
													</div>
												</div>
												<div class="form-group row">
													<label for="cc" class="col-form-label col-md-4">Password</label>
													<div class="col-md-11">
														<input type="password" class="form-control" id="password">
													</div>
												</div>
												<div class="form-group row">
													<label for="subject" class="col-form-label col-md-4">Password Confirmation :</label>
													<div class="col-md-11">
														<input type="password" class="form-control" id="password_confirmation">
														<span role="alert">
					                                        <strong style="color: red;"></strong>
					                                    </span>
													</div>
												</div>
			                                    <button @click="updatePassword" class="mt-1 btn btn-primary">Submit</button>
												
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>

			<!-- ends here -->
		</div>
	</div>
</div>
<!-- footer should be here -->
@include('include.footer')

@endsection

@push('extra-script')

<script>

// let img = document.querySelectorAll('#img')[0];

// img.onclick = function(){

// let file =  document.querySelectorAll('#file')[0];

// file.click();

// }



const secUrl = 'http://' + window.location.host + '/security';

console.log(secUrl);








var vm = new Vue({
	
	el : '#vue-settings',

	data : {

		extracts : '',

		count : 0,

		copy : "",

		messages : "",

		type : ""
    },

	methods: {
       
   
	    updatePassword :function(){

	      
	        fetch(secUrl, {
	  
			  headers: { 
					  
			  "X-CSRF-TOKEN" : "{{ csrf_token() }}",
			  "Content-Type": "application/json"

			  },
			  method: 'POST',
			  body: JSON.stringify({

			  	current: document.getElementById('current').value,
			  	password : document.getElementById('password').value,
			  	password_confirmation: document.getElementById('password_confirmation').value,
			  }),

			})
			.then(response => response.json())
			.then((data) => {

			    // this.messages = data.message;

			    if(data.type == "error"){

                   this.type = "error";

                   this.messages = data.message;

                   
					setTimeout(() => { 


					    return this.messages = " ";


				    }, 3000);
				
                
			    }else{

			    	this.type = "status";

                   this.messages = data.message;
			    }

			    console.log(data.message);

			})

        },

        copyRefer : function(value){
       
		    var copyText = document.createElement("input");
		    copyText.type = "text";
		    copyText.style = "display: inline; width: 1px;";
		    copyText.value =  value;
		    document.body.appendChild(copyText);
		    copyText.select();
		   
		    if(typeof document.execCommand("Copy") !== 'undefined'){
		    	document.execCommand("Copy");
		        copyText.remove();
		    }   
		    else{

		    window.prompt("Copy to clipboard: Ctrl+C, Enter", value);

		    }
		    
		    window.alert('copied!!');
		    //console.log(vm.copy.toString());
		} 
		
	},

	mounted : function(){
		
      console.log('mounted');


	}

		
});

    




// console.log(document.getElementById('password'));



 



</script>

@endpush