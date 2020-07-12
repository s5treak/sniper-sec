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

<div class="container container-full">
	<div class="page-inner mt-5">
		<div class="row mt-4">
			<div class="col-md-12">
				<div class="card full-height" id="article-card">
					<div class="card-body">
						<div class="card-title">Import from sources</div>
						<div class="d-none card-category">Daily information about statistics in system</div>
						<div class="d-flex flex-wrap justify-content-around	 pb-2 pt-4">
							<div class="px-2 pb-2 pb-md-0 text-center" id="rss">
								
								<i class=" fas fa-link"  style="font-size:74px;"></i>
								<h6 class="fw-bold mt-3 mb-0">URL</h6>
							</div>
							<div class="px-2 pb-2 pb-md-0 text-center" id="dev.to">
												
								<img style="height:80px;"src="{{asset('assets/img/dev.svg')}}"/>
									
								<h6 class="fw-bold mt-3 mb-0">DEV.to</h6>
							</div>
							<div class="px-2 pb-2 pb-md-0 text-center import" id="medium">
								<i class="fab fa-medium" style="font-size:70px;"></i>
										
								<h6 class="fw-bold mt-3 mb-0">Medium</h6>
							</div>
								
						</div>
						<p class="text-center">I'd rather add my articles manually, thanks.</p>
						
					</div>			
			   </div>
			</div>

			<div class="col-md-12 mt-3">
				<div class="card" id="add-card" style="display:none;">
								
					<div class="card-body">
						
						<form id="md-form" style="display:none;">
							
							<div class="form-group row" style="padding-top:1px;">
								<label for="to" class="col-form-label col-md-4">Add Medium Username</label>
								<div class="col-md-11">
									<input type="text" class="form-control" id="medium-name">
								</div>
							</div>
													
							<a onclick="fetchMediumPosts()" class="mt-1 btn btn-primary text-white">Submit</a>
						</form>

						<form id="rss-form" style="display:none;">
							
							<div class="form-group row" style="padding-top:1px;">
							   <label for="to" class="col-form-label col-md-4">Add URL to your RSS feed</label>
								<div class="col-md-11">
									<input type="password" name="current" class="form-control" id="to" name="to">
								</div>
							</div>
													
							
							<a onclick="fetchRssPosts()" class="mt-1 btn btn-primary text-white">Submit</a>
								
						</form>

						<form id="dev-form" style="display:none;">
							
							<div class="form-group row" style="padding-top:1px;">
							  <label for="to" class="col-form-label col-md-4">Add Dev.to Username</label>
								<div class="col-md-11">
									<input type="text" id="devto-name" class="form-control">
								</div>
							</div>

							<a onclick="fetchDevPosts()" class="mt-1 btn btn-primary text-white">Submit</a>
													
							
						</form>	
									
										
				   </div>
				</div>
			</div>
           
		   {{-- search forms end here --}}


			<div class="col-md-12">
				<div class="card" style="display:none;" id="data-table">
								
					<div class="card-body">
						<div class="table-responsive">
							<table class="display table table-striped table-hover" >
								<thead>
									<tr>
										<th>Title</th>
										<th>Url to Blog</th>
										<th>Action</th>
													
									</tr>
								</thead>
											
								<tbody id="tbodyfordata">
												
										
								</tbody>
							</table>
						</div>
					</div>
				</div>
            
				<div class="card" style="display:none;" id="writer">
					<div class="card-header">
						<div class="card-title">ScratchPad</div>
					</div>
					<div class="card-body">
						
						
                        <div id="editor">Hello Summernote</div>

						<button onclick="getValue()">CLick me</button>
						
					</div>
				</div>
			</div>	








		</div>	
	</div>	
    


</div>
{{-- 
<div style="padding-top: -10px; margin-top: 5rem; ">
@include('include.footer')
</div> --}}

@endsection


@push('extra-script')

<script>
	
   let dev = document.getElementById('dev.to');

   let rssForm = document.getElementById('rss-form');
   
   
   let addCard = document.getElementById('add-card');

   let mdForm = document.getElementById('md-form');

    let dataTable = document.getElementById('data-table');
   
    let articleCard = document.getElementById('article-card');

   let devForm = document.getElementById('dev-form');
 
   let medium = document.getElementById('medium');

   let rss = document.getElementById('rss');

  let tbodyref  = document.getElementById('tbodyfordata');

  let writer = document.getElementById('writer');

   
 window.addEventListener('load', function() {

	rss.addEventListener('click', function(event){

	  rssForm.style.display="block";
	  addCard.style.display="block";
	  articleCard.style.display="none"; 
   });

   	medium.addEventListener('click', function(event){

	   mdForm.style.display="block";
	     addCard.style.display="block";
	    articleCard.style.display="none"; 

   });

   dev.addEventListener('click', function(event){

	  devForm.style.display="block";
	    addCard.style.display="block";
	   articleCard.style.display="none"; 
   });
   

 });	 

  function fetchMediumPosts(){

	let userName = document.getElementById('medium-name').value;

	let mediumUrl = `https://api.rss2json.com/v1/api.json?rss_url=https://medium.com/feed/@${userName}`
	
	fetch(mediumUrl)
	.then(response => response.json())
	.then(function(data){
		let details  = data.items;

		console.log(details);
		
		dataTable.style.display="block";

		writer.style.display="none";

		
		tbodyref.innerHTML = '';
		
		details.forEach(function(detail, index){

			let tr = createNode('tr');

			let btn = createNode('button');
							
			btn.textContent = 'Click Me';
			btn.setAttribute('id', index);
							
			title = createNode('td');
			guid = createNode('td');
			button = createNode('td');
			button.appendChild(btn);

							
							
			title.innerText = detail.title;
			guid.innerText = detail.guid;
			append(tr,title);
			append(tr,guid);
			append(tr, btn);
			append(tbodyref,tr);

			btn.onclick = function(){
							
			writer.style.display="block";
			
			let editor = document.getElementsByClassName('note-editable')[0];
			
			editor.innerHTML = detail.description;
								
			}

						


		});

		
		
	});

	  
  }

  function fetchDevPosts(){
    
	
	let userName = document.getElementById('devto-name').value;

	let devUrl = `https://dev.to/api/articles?username=${userName}`;

	console.log(devUrl);

	fetch(devUrl)
	.then(response => response.json())
	.then(function(data){
       
	   let details = data;

	   console.log(details);

	   dataTable.style.display="block";
		
		tbodyref.innerHTML = '';
		writer.style.display="none";	

		details.forEach(function(detail, index){

			let tr = createNode('tr');

			let btn = createNode('button');
							
			btn.textContent = 'Click Me';
			btn.setAttribute('id', index);
							
			title = createNode('td');
			url = createNode('td');
			button = createNode('td');
			button.appendChild(btn);

							
							
			title.innerText = detail.title;
			url.innerText = detail.url;
			append(tr,title);
			append(tr,url);
			append(tr, btn);
			append(tbodyref,tr);

			btn.onclick = function(){
							
			writer.style.display="block";

			$articleId = detail.id

			let articleUrl = `https://dev.to/api/articles/${$articleId}`;

			fetch(articleUrl)
			.then(response=> response.json())
			.then(function(data){
               
			   	editor.innerHTML = data.body_html;

			})
			
	
			//performs new ajax request to get post
								
			} 

						


		});











	});		




  }
  


  function createNode(element)
	{
		return document.createElement(element);
	}

	function append(parent,el)
	{
		return parent.appendChild(el);
	}		
    
  function getValue(){

	
	 
	 let editor = document.getElementsByClassName('note-editable')[0];

	  document.write(editor.innerHTML);

  }
   
   
    		
</script>

@endpush