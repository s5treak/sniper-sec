@extends('layouts.master')

@section('content')
  
    <div class="container-fluid mt-5">

       
        <div class="page-inner pt-5 mt-3">

          <h2>Welcome back, {{Auth::user()->name}}</h2>
         

            <div class="row mt-5 pt-1">
                <div class="col-sm-6 col-lg-4">
                    <div class="card p-3">
                        <div class="d-flex align-items-center">
                            <span class="stamp stamp-md bg-secondary mr-3">
                              <i class="fa fa-biohazard" style="font-size:20px;"></i>
                            </span>
                            <div>
                                <h5 class="mb-1"><b><a href="#">0 <small>Virus Payloads</small></a></b></h5>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="card p-3">
                        <div class="d-flex align-items-center">
                            <span class="stamp stamp-md bg-success mr-3">
                              <i class="fas fa-inbox" style="font-size:20px;"></i>
                            </span>
                            <div>
                                <h5 class="mb-1"><b><a href="#">0 <small>Email Extractor</small></a></b></h5>
                                
                            </div>
                        </div>
                    </div>
                </div>
                        <!-- <div class="col-sm-6 col-lg-4">
                            <div class="card p-3">
                                <div class="d-flex align-items-center">
                                    <span class="stamp stamp-md bg-danger mr-3">
                                         <i class="fas fa-cookie-bite"></i>
                                    </span>
                                    <div>
                                        <h5 class="mb-1"><b><a href="#">12 <small>Cookie Heist </small></a></b></h5>
                                        
                                    </div>
                                </div>
                            </div>
                        </div> -->
                <div class="col-sm-6 col-lg-4">
                    <div class="card p-3">
                        <div class="d-flex align-items-center">
                            <span class="stamp stamp-md bg-warning mr-3">
                                
                                <i class="fas fa-phone" style="font-size:20px;"></i>
                            </span>
                            <div>
                                <h5 class="mb-1"><b><a href="#">0 <small>Spoof Calls</small></a></b></h5>
                           </div>
                        </div>
                    </div>
                </div>

              <!-- second one-->

               <div class="col-sm-6 col-lg-4 pt-4">
                    <div class="card p-3">
                        <div class="d-flex align-items-center">
                            <span class="stamp stamp-md bg-success mr-3">
                               <i class="fas fa-sms" style="font-size: 20px;"></i>
                            </span>
                            <div>
                                <h5 class="mb-1"><b><a href="#">0 <small>Spoof SMS</small></a></b></h5>
                                
                            </div>
                        </div>
                    </div>
                </div>
               <!--  <div class="col-sm-6 col-lg-3 pt-4">
                    <div class="card p-3">
                        <div class="d-flex align-items-center">
                            <span class="stamp stamp-md bg-secondary mr-3">
                             <i class="fas fa-map-marker-alt" style="font-size: 20px;"></i>
                            </span>
                            <div>
                                <h5 class="mb-1"><b><a href="#">72 <small>Ip Spoof</small></a></b></h5>
                                
                            </div>
                        </div>
                    </div>
                </div> -->
                <div class="col-sm-6 col-lg-4 pt-4">
                    <div class="card p-3">
                        <div class="d-flex align-items-center">
                            <span class="stamp stamp-md bg-warning mr-3">
                               
                                <i class="fa fa-envelope"></i>
                            </span>
                            <div>
                                <h5 class="mb-1"><b><a href="#">0 <small>Spoof Mails </small></a></b></h5>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 pt-4">
                    <div class="card p-3">
                        <div class="d-flex align-items-center">
                            <span class="stamp stamp-md bg-danger mr-3">
                                
                                 <i class="fas fa-mail-bulk"></i>
                            </span>
                            <div>
                                <h5 class="mb-1"><b><a href="#">0 <small>Bulk Mails</small></a></b></h5>
                           </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>                  
    <!-- footer should be here -->

<div style="margin-top: 5.2rem;">
@include('include.footer')
</div>
 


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
