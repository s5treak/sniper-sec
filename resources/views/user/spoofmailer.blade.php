@extends('layouts.master') 

@section('content')

<div class="container container-full mt-5">
        <div class="page-inner page-inner-fill">
            <div class="page-with-aside mail-wrapper">
                {{-- <div class="page-aside bg-black">
                    <div class="aside-header">
                        <div class="title">Mail Service</div>
                        <div class="description">Service Description</div>
                        <a class="btn btn-primary toggle-email-nav" data-toggle="collapse" href="#email-nav" role="button" aria-expanded="false" aria-controls="email-nav">
                            <span class="btn-label">
                                <i class="icon-menu"></i>
                            </span>
                            Menu
                        </a>
                    </div>
                    <div class="aside-nav collapse" id="email-nav">
                        <ul class="nav">
                            <li>
                                <a href="#">
                                    <i class="flaticon-inbox"></i> Inbox
                                    <span class="badge badge-primary float-right">8</span>
                                </a>
                            </li>
                            <li class="active">
                                <a href="#">
                                    <i class="fa fa-envelope"></i> Sent Mail
                                </a>
                            </li>
                            <li>
                                <a href="#">             
                                    <i class="flaticon-exclamation"></i> Important
                                    <span class="badge badge-secondary float-right">4</span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="flaticon-envelope-3"></i> Drafts
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="flaticon-price-tag"></i> Tags
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="flaticon-interface-5"></i> Trash
                                </a>
                            </li>

                        </ul>

                        <span class="label">Labels</span>
                        <ul class="nav nav-pills nav-stacked">
                            <li>
                                <a href="#">
                                    <i class="flaticon-inbox"></i> Inbox
                                    <span class="badge badge-primary float-right">8</span>
                                </a>
                            </li>
                            <li class="active">
                                <a href="#">
                                    <i class="fa fa-envelope"></i> Sent Mail
                                </a>
                            </li>
                            <li>
                                <a href="#">             
                                    <i class="flaticon-exclamation"></i> Important
                                    <span class="badge badge-secondary float-right">4</span>
                                </a>
                            </li>
                        </ul>
                        <div class="aside-compose"><a href="#" class="btn btn-primary btn-block fw-mediumbold">Compose Email</a></div>
                    </div>
                </div> --}}

                
    
                <div class="page-content mail-content bg-black2">
                    <div class="email-head d-lg-flex d-block">
                        <h3>
                            <i class="flaticon-pen mr-1"></i>
                            Compose Spoof Mail
                        </h3>
                    </div>

                    @include('include.success')
                
				  
                    <form action="{{url('/spoof-mailer')}}" method="POST">
                        
                        @csrf
                        <div class="email-compose-fields">
                            
                            <div class="form-group row">
                                <label for="to" class="col-form-label col-md-1" style="padding-right:5rem!important;">From Name :</label>
                                <div class="col-md-4">
                                    <input type="text" class="form-control"  name="fromName">
                                    @if($errors->has('fromName'))
                                    <span  role="alert">
                                        <strong style="color: red;">{{$errors->first('fromName')}}</strong>
                                    </span>
                                    @endif
                                </div>

                                <label for="to" class="col-form-label col-md-1" style="padding-right:5rem!important;">From Email:</label>
                                <div class="col-md-4">
                                    <input type="text" class="form-control"  name="fromEmail">
                                    @if($errors->has('fromEmail'))
                                    <span  role="alert">
                                        <strong style="color: red;">{{$errors->first('fromEmail')}}</strong>
                                    </span>
                                    @endif
                                </div>

                                
                            </div>

                        
                            <div class="form-group row">
                                <label for="to" class="col-form-label col-md-1">To :</label>
                                <div class="col-md-11">
                                    <input type="text" class="form-control"  name="emails">
                                    @if($errors->has('emails'))
                                    <span  role="alert">
                                        <strong style="color: red;">{{$errors->first('emails')}}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group row d-none">
                                <label for="cc" class="col-form-label col-md-1">Cc :</label>
                                <div class="col-md-11">
                                    <input type="text" class="form-control" id="cc" name="cc">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="cc" class="col-form-label col-md-1">Reply To :</label>
                                <div class="col-md-11">
                                    <input type="text" class="form-control" id="cc" name="replyto">
                                    @if($errors->has('replyto'))
                                    <span  role="alert">
                                        <strong style="color: red;">{{$errors->first('replyto')}}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="subject" class="col-form-label col-md-1">Subject :</label>
                                <div class="col-md-11">
                                    <input type="text" class="form-control" id="subject" name="subject">
                                    @if($errors->has('subject'))
                                    <span  role="alert">
                                        <strong style="color: red;">{{$errors->first('subject')}}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-check">
                                <label class="form-check-label">
                                    <input class="form-check-input" name="is_track" type="checkbox" value="1">
                                    <span class="form-check-sign">Track this Message</span>
                                </label>
                            </div>
                        
                        </div>
                        <div class="email-editor">
                            @if($errors->has('body'))
                            <span  role="alert">
                                <strong style="color: red;">{{$errors->first('body')}}</strong>
                            </span>
                            @endif
                            <textarea id="editor" rows="5" name="body"></textarea>
                            <div class="email-action">
                                <button type="submit" class="btn btn-primary">Send</button>
                                <button class="btn btn-danger">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('include.footer')
   

</div>

@endsection