@extends('layouts.master')

@section('content')

<div class="container">
	<div class="page-inner" style="padding-top:80px; margin-bottom: 21rem;">
		<h4 class="page-title">Spoof SMS.. Coming Soon</h4>
		

			<!-- ends here -->
		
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