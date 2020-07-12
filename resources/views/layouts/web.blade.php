<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Tweenybee</title>
<!-- Fonts and icons -->
	<script src="{{asset('assets/js/plugin/webfont/webfont.min.js')}}"></script>

  <script src="{{asset('js/download.js')}}"></script>
     <!-- Fonts -->
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Cookie" />

	<script>
		WebFont.load({
			google: {"families":["Lato:300,400,700,900"]},
			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['{{asset('assets/css/fonts.min.css')}}']},
			active: function() {
				sessionStorage.fonts = true;
			}
		});
        
function kalu(){



      // Left to Right - Javascript
var jurassiclr = document.getElementById('kalu');
jurassiclr.src = '{{asset('img/waveaudio2.svg')}}';
jurassiclr.onload = function () {
  Loadgo.init(jurassiclr, {
    'direction': 'lr',


  });
};

  

}  

	</script>
        
        <!-- Stylesheets -->

        <!-- code pacific -->
        


        <link rel="stylesheet" id="wp-block-library-css" href="{{asset('css/codepc1.css')}}" type="text/css" media="all">
      
        <link rel="stylesheet" id="style-css" href="{{asset('css/codepc2.css')}}" type="text/css" media="all">
        <link rel="stylesheet" id="mfn-base-css" href="{{asset('css/codepc3.css')}}"type="text/css" media="all">
      
       

        <!-- code pacific ends here -->
        <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}"/>
        <link rel="stylesheet" href="{{asset('css/font-awesome.min.css')}}"/>
        <link rel="stylesheet" href="{{asset('css/owl.carousel.min.css')}}"/>
        <link rel="stylesheet" href="{{asset('css/slicknav.min.css')}}"/>

        <!-- Main Stylesheets -->
        <link rel="stylesheet" href="{{asset('css/style.css')}}"/>
        <link rel="stylesheet" href="{{asset('css/overide.css')}}"/>

        <link rel="stylesheet" type="text/css" href="{{asset('nucleo-test-pack/iconfont/nc-demo_outline/css/style.css')}}">

        <style>



@media (min-width: 1200px) {
 .top-line-lg {
  position:relative
 }
 .top-line-lg:before {
  content:"";
  display:inline-block;
  width:160px;
  height:80px;
  z-index:-1;
  background:transparent;
  border:none;
  border-top:dashed 2px #515bec;
  padding:30px;
  border-radius:50%;
  position:absolute;
  right:-80px;
  top:-10px
 }
 .bottom-line-lg {
  position:relative
 }
 .bottom-line-lg:before {
  content:"";
  display:inline-block;
  width:160px;
  height:80px;
  z-index:-1;
  background:transparent;
  border:none;
  border-bottom:dashed 2px #515bec;
  padding:30px;
  border-radius:50%;
  position:absolute;
  right:-80px;
  bottom:-10px
 }
}

.shadow{
    height: 110px;
}          

.theme-bg-light {
    background: 
    #f5f6fe;
}

.item-inner{

    background-color: #fff; padding: 1.5rem;
box-shadow: 0 0.125rem 0.25rem
rgba(0,0,0,0.075);
border: 1px solid
#f5f6fe;
height: 100%;"
}


        </style>


      
    </head>
    <body>

        <!-- Page Preloder -->
        <div id="preloder">
            <div class="loader"></div>
        </div>

        @include('include.webheader')

        @yield('content')

        @include('include.webfooter')

        <!--====== Javascripts & Jquery ======-->
        
        <script src="{{asset('assets/js/core/jquery.3.2.1.min.js')}}"></script>
        <script src="{{asset('js/bootstrap.min.js')}}"></script>
        <script src="{{asset('js/jquery.slicknav.min.js')}}"></script>
        <script src="{{asset('js/owl.carousel.min.js')}}"></script>
        <script src="{{asset('js/mixitup.min.js')}}"></script>
        <script src="{{asset('js/main.js')}}"></script>
         <script src="{{asset('js/popper.min.js')}}"></script>
        <script src="{{asset('js/loadgo-nojquery.js')}}"></script>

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

@stack('script')

        
    </body>
</html>
