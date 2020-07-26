@extends('layouts.master') 

@section('content')

<div class="container container-full mt-5">
        <div class="page-inner page-inner-fill" id="fill">

        	<span role="alert" class="error" id="err" style="margin-top: 30px; margin-bottom: -25px;" v-for="error in messages">
                <strong style="color: red; font-weight:900; font-size: 16px;">@{{error}}</strong>
            </span>

            @if(session('status'))
			    <p class="alert mt-5 btn-success status text-white" id="id">{{session('status')}}</p>
			@endif



<!-- 
        	<span role="alert" class="d-block error" v-else-if="type == 'success'">
                <strong style="color: red; font-weight:900; font-size: 16px;">@{{messages}}</strong>
            </span> -->

			<div class="col-md-12 mt-5">
				<div class="card" id="card">
					<div class="card-header">
						
						
						   <div id="extract-form" class="d-flex">
                                
								<input type="search" id="url" v-model="geturl" class="form-control form-control-lg" placeholder="Add URL">
								<button v-if="extracts == 'No details are available'" class="btn btn-primary btn-round" @click="extract" style="margin-left:1rem;">
								Fetch
								</button>

								<a v-if="extracts !== 'No details are available'" class="btn btn-primary btn-round" href="/delete/extracts" style="margin-left:1rem;">
								Delete Records
								</a>
						   </div>
						
					</div>
					<div class="card-body">
						
						<div class="table-responsive">
							<div id="add-row_wrapper"  class="dataTables_wrapper container-fluid dt-bootstrap4"><div class="row"><div class="col-sm-12 col-md-6"><div class="dataTables_length" id="add-row_length"></div></div><div class="col-sm-12 col-md-6"><div id="add-row_filter" class="dataTables_filter">
                                
                                <small id="ext" class="alert d-none btn-success text-white">
									
									Copied!!
								</small>


								<button class="btn btn-primary btn-round" onclick="copyEmail(event)" style="margin-left:1rem;">Copy Emails</button>

								</div></div></div><div class="row"><div class="col-sm-12"><table id="table" class="display table table-striped table-hover dataTable" role="grid" aria-describedby="add-row_info">
								<thead>
									<tr role="row"><th class="sorting_asc" tabindex="0" aria-controls="add-row" rowspan="1" colspan="1" style="width: 195.3px;" aria-sort="ascending" aria-label="Name: activate to sort column descending">ID</th><th class="sorting" tabindex="0" aria-controls="add-row" rowspan="1" colspan="1" style="width: 287.967px;" aria-label="Position: activate to sort column ascending">Email</th><th class="sorting" tabindex="0" aria-controls="add-row" rowspan="1" colspan="1" style="width: 150.417px;" aria-label="Office: activate to sort column ascending">URL</th></tr>
								</thead>
								<tfoot>
									<tr><th rowspan="1" colspan="1">ID</th><th rowspan="1" colspan="1">Email</th><th rowspan="1" colspan="1">URL</th></tr>
								</tfoot>
								<tbody>
	
								<tr v-if="extracts !== 'No details are available'" v-for="(detail, index) in extracts" role="row" class="odd">
										
					
									<td  class="sorting_1">@{{index + 1}}</td>

									<td>
									
										<div v-if="typeof(detail.emails) !== 'undefined' && detail.emails.length == 1" class="emails">@{{detail.emails.toString()}}</div>
										
										<div v-else-if="typeof(detail.emails) !== 'undefined' && detail.emails.length > 1" class="emails">@{{detail.emails.join(' , ')}}</div>
										
										
										<div v-else>No email on this url</div> 
								    </td>		
									
									<td>@{{detail.url}}</td>

						
									
									
								</tr>
								
								</tbody>
							</table></div></div><div class="row d-none"><div class="col-sm-12 col-md-5"><div class="dataTables_info" id="add-row_info" role="status" aria-live="polite">Showing 1 to 5 of 10 entries</div></div><div class="col-sm-12 col-md-7"><div class="dataTables_paginate paging_simple_numbers" id="add-row_paginate"><ul class="pagination"><li class="paginate_button page-item previous disabled" id="add-row_previous"><a href="#" aria-controls="add-row" data-dt-idx="0" tabindex="0" class="page-link">Previous</a></li><li class="paginate_button page-item active"><a href="#" aria-controls="add-row" data-dt-idx="1" tabindex="0" class="page-link">1</a></li><li class="paginate_button page-item "><a href="#" aria-controls="add-row" data-dt-idx="2" tabindex="0" class="page-link">2</a></li><li class="paginate_button page-item next" id="add-row_next"><a href="#" aria-controls="add-row" data-dt-idx="3" tabindex="0" class="page-link">Next</a></li></ul></div></div></div></div>
						</div>
					</div>
				</div>
			</div>

        </div>
    </div>

	<div style="margin-top: 3.2rem;">
	@include('include.footer')
	</div>

</div>




@endsection

@push('extra-script')


<script>


	function getHostName(url) {
	    var match = url.match(/:\/\/(www[0-9]?\.)?(.[^/:]+)/i);
	    if (match != null && match.length > 2 && typeof match[2] === 'string' && match[2].length > 0) {
	    return match[2];
	    }
	    else {
	        return null;
	    }
    }
    
    var expression = /(https?:\/\/(?:www\.|(?!www))[a-zA-Z0-9][a-zA-Z0-9-]+[a-zA-Z0-9]\.[^\s]{2,}|www\.[a-zA-Z0-9][a-zA-Z0-9-]+[a-zA-Z0-9]\.[^\s]{2,}|https?:\/\/(?:www\.|(?!www))[a-zA-Z0-9]+\.[^\s]{2,}|www\.[a-zA-Z0-9]+\.[^\s]{2,})/gi; 
    var regex = new RegExp(expression); 
  
    function checkURL(url) { 
        var res = ""; 

        if(url.charAt(0) == 'w' && url.charAt(1) == 'w' && url.charAt(2) == 'w'){

        	res = "Invalid";
        }
        else if (url.charAt(0) !== 'w' && url.charAt(1) !== 'w' && url.charAt(2) !== 'w' && url.match(regex)) { 
            res = "Valid URL"; 
        } else { 
            res = "Invalid"; 
        } 

        return res;
        
    } 
	

	const extractURL = 'http://' + window.location.host + '/fetch-emails';

	var vm = new Vue({
	
	el : '#fill',

	data : {

		extracts : '',

		count : 0,

		geturl : "",

		copy : "",

		type : "",

		messages : ""
    },

	methods: {
       

		extract : function() {

			var field = this.geturl;

			console.log('validate');

			if(checkURL(field) == 'Invalid'){

                this.messages = ['The URL is Invalid, input url like containing http like http://roguedev.me/email-extractor....'];

                // $('#err').style.display ="none";

               


				setTimeout(() => { 


				    return this.messages = " ";


			    }, 3000);
			
                


               
                // err.classList.remove('d-none');

                // err.classList.add('d-block');                

                console.log('invald.....')

			}		

			else if(checkURL(field) == 'Valid URL'){
     
		        var hostname = getHostName(field);

				var path = new URL(field).pathname;


				field = 'http://'+hostname+path;

				field = field.charAt(field.length - 1) == '/'  ? field.slice(0,field.length - 1) : field;
				//link validation
		        

			
			    const link = 'http://' + window.location.host + '/email-extractor';

				// console.log(link);

					
				if(field !== null || field !== ''){
					
					this.messages = ['Working on it....'];

					console.log(field);
            

					fetch(link, {
					headers: { 
					
					'X-CSRF-TOKEN' : "{{ csrf_token() }}",
					'Content-Type': 'application/json',
					'X-Requested-With': 'XMLHttpRequest'

					},
					method: 'POST',
					body: JSON.stringify({
						url : field,
						host: hostname
					}),
					}).then(response => {

						if(!response.ok){
                            
                            this.messages = ['Could not reach website.']

						

						
							setTimeout(() => { 


							    return this.messages = " ";


						    }, 3000);

						    throw new Error("Could not reach website.");

						}

						return response.json()

					}).then((data) => {

						console.log(data);

						document.getElementById('url').value = " ";

						document.getElementById('url').placeholder = "Add URL";

						if(data.type == "error"){

		                   this.type = "error";

		                   this.messages = data.message;
					    }

					    else{

					    	this.type = "success";

		                   this.messages = data.message;
					    }

					    this.geturl = " ";
		    

		              
		               $('#err').delay(19900).fadeOut('fast');     

		    //            setTimeout(() => { 


						// 	return this.messages = " ";


						// }, 19800);        


					    // console.log(data.message);


					})
					.catch(function(e){
						
						console.log(e);
					});

				}

		    }
		},

        getData(){	


			fetch(extractURL,{


				headers: { 
				
			
				'Content-Type': 'application/json',
				'X-Requested-With': 'XMLHttpRequest'

				},

				method: 'GET',


			})
			.then(response => response.json())
			.then((data) => {
				
				console.log(data);

				//console.log(this.count ++);

				return this.extracts = data.message;

			}).then(()=> {

				let get_emails = Array.prototype.slice.call(document.getElementsByClassName('emails'));

				var results = [];

				get_emails.forEach(function(value,index){
			        
			        // results.push(value.innerText);

			        results.push(value.innerText);

				});

				
				results = results.toString().split(',');


				var final = [];

				results.forEach(function(value,index){

					let first_index = results.indexOf(value);

					let last_index = results.lastIndexOf(value);

				    if(first_index == last_index){

					    final.push(value);

				    }

				});

				console.log(results);

				this.count = results.length;

				console.log(final);

				this.copy = final;
			});
       }
		
	},

	mounted : function(){
		
       this.getData();
       
       var mutate;

       var mutationObserver = new MutationObserver(function(mutations) {
			mutations.forEach(function(mutation) {

    

    		});
	    });
       
	}

		
	});

    


	setInterval(vm.getData, 4000);


	// setTimeout(function(){ 


	//     const errordiv = document.querySelector('.error') 

 //        if(errordiv !== null){

	//        // errordiv.classList.remove('d-block');

	//        errordiv.style.display ="none!important";

	//        //$('.error').delay(2100).fadeOut('fast');
 //        }


 //    }, 2100);
			

	function copyEmail(event){
       
        var copyText = document.createElement("input");
	    copyText.type = "text";
	    copyText.style = "display: inline; width: 1px;";
	    copyText.value =  vm.copy.toString();
	    document.body.appendChild(copyText);
	    copyText.select();
	   
	    if(typeof document.execCommand("Copy") !== 'undefined'){
	    	document.execCommand("Copy");
	        copyText.remove();
	    }   
	    else{

	    window.prompt("Copy to clipboard: Ctrl+C, Enter", vm.copy.toString());

        }
        
        window.alert('copied!!');
	    //console.log(vm.copy.toString());



	}

	


	$('#id').delay(2100).fadeOut('fast');
 


	

</script>
@endpush

