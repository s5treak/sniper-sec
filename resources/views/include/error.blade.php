@if(count($errors) >  0)

 @foreach($errors->all() as $error)

 <small class="alert btn-danger error text-white" id="id">{{$error}}</small>

@endforeach

@endif