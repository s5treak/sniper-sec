@extends('layouts.master')
@section('content')

@push('script')
    

    <script src="{{asset('assets/js/core/jquery.3.2.1.min.js')}}"></script>
    <script src="{{asset('assets/js/core/popper.min.js')}}"></script>
    <script src="{{asset('assets/js/core/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/js/plugin/sweetalert/sweetalert.min.js')}}"></script>
    <script src="{{asset('assets/js/atlantis.min.js')}}"></script>
    <script src="{{asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js')}}"></script>
    <script src="{{asset('js/jscolor.js')}}"></script>

@endpush




  
    <div class="container-fluid mt-5">
        

        <div class="page-inner pt-5 mt-3" id="kalu"> 
           

       <!-- div above should have id kalu -->
            <playersettings-component></playersettings-component>
                    
        </div>
    </div>                  
    <!-- footer should be here -->



@endsection


@push('extra-script')
<script>
    
    document.getElementById('play').onclick = function(){

       this.style.display = "none";

        document.getElementById('pause').style.display="block";
    }

     document.getElementById('pause').onclick = function(){

       this.style.display = "none";

        document.getElementById('play').style.display="block";

    }
</script>

@endpush