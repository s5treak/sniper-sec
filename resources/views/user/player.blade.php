<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Tweenybee</title>
    <!-- Fonts and icons -->
    <script src="{{asset('assets/js/plugin/webfont/webfont.min.js')}}"></script>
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
        

    </script>


        
    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}"/>
    <link rel="stylesheet" href="{{asset('css/font-awesome.min.css')}}"/>
    <link rel="stylesheet" href="{{asset('css/owl.carousel.min.css')}}"/>
    <link rel="stylesheet" href="{{asset('css/slicknav.min.css')}}"/>

    <!-- Main Stylesheets -->
    <link rel="stylesheet" href="{{asset('css/style.css')}}"/>
    <link rel="stylesheet" href="{{asset('css/overide.css')}}"/>

    <link rel="stylesheet" type="text/css" href="{{asset('nucleo-test-pack/iconfont/nc-demo_outline/css/style.css')}}">

    <style>

      h1{
        font-weight: 200;
      }

      .loading wave {
  background-image: url(https://placeholdit.imgix.net/~text?txtsize=0&bg=cccccc&w=1&h=10);
  background-repeat: repeat-x;
  background-position: center;
}

    </style>


      
    </head>
    <body>


    <header>  <a class="pl-4"> <img src="{{asset('img/logo.svg')}}"></a></header>


    <div class="listen" id="kalu" style="background: 022d47;">

      <audioplayer-component></audioplayer-component>
 
    </div>


    @include('include.webfooter')


     <!--====== Javascripts & Jquery ======-->
       
        <script src="{{asset('assets/js/core/jquery.3.2.1.min.js')}}"></script>
        <script src="{{asset('js/jquery.slicknav.min.js')}}"></script>
        <script src="{{asset('js/owl.carousel.min.js')}}"></script>
        <script src="{{asset('js/mixitup.min.js')}}"></script>
        <script src="{{asset('js/main.js')}}"></script>
        <script src="{{asset('js/howler.core.js')}}"></script>
        <script src="{{asset('js/loadgo-nojquery.js')}}"></script>
        <script src="{{asset('js/bootstrap.bundle.js')}}"></script>
        <script src="{{asset('js/bootstrap.min.js')}}"></script>
        <script src="{{asset('js/app.js')}}"></script>

        <script>



// var wavesurfer = WaveSurfer.create({
//   container: '#waveform',
//   waveColor: 'red',
//   progressColor: 'green',
//   width: '611px'
// });

// //set width 611px
// wavesurfer.load('{{asset('img/ighub.mp3')}}');

// wavesurfer.setHeight('300');

// wavesurfer.on('ready', function () {
//   $(wavesurfer.params.container).removeClass('loading');
//   $(wavesurfer.params.container).style.height = "280px";

//   $('#play-pause').click(function () {
//     wavesurfer.playPause();
//   });
// });

 // var progress = document.getElementById('progress');

 // var kalu = document.getElementById('kalu');

  //              var utils = {
  // formatTime: function (secs) {
  //   var minutes = Math.floor(secs / 60) || 0;
  //   var seconds = (secs - minutes * 60) || 0;
  //   return minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
  // },
  // updateTimeTracker: function (event) {
  //   var self = this;
  //   var seek = sound.seek() || 0;
  //   var currentTime = utils.formatTime(Math.round(seek));

  //   $('#timer').html(currentTime);
  //   // (((seek / self.duration()) * 100) || 0) + '%';
  //   let progressWidth = (((seek / self.duration()) * 100) || 0);

  //   var jurassiclr = document.getElementById('kalu');
  //   jurassiclr.src = '{{asset('img/waveaudio2.svg')}}';
  //   jurassiclr.onload = function () {
  //   Loadgo.init(jurassiclr, {
  //     'direction': 'lr',
  //      'opacity': 0.2,
      
         
  //   });

  // };


  //       jurassiclr.src = '{{asset('img/waveaudio2.svg')}}';
  //   Loadgo.setprogress(document.getElementById('kalu'), progressWidth);


      // let sub = 87 - (((seek / self.duration()) * 100) || 0) + '%';
    // kalu.src = '{{asset('img/waveaudio2.svg')}}'
    // // progress.style.display="block";
    // // progress.style.height="70%";
    // // progress.style.width = progressWidth;
    // // progress.style.marginTop = "-60px";
    // // progress.style.marginLeft = "75px";
    // kalu.style.width = sub;
    // kalu.style.height="70%";
    // kalu.style.marginTop = "10px";
  

    
//     if (self.playing()) {
//       requestAnimationFrame(utils.updateTimeTracker.bind(self));
//     }
//   },

// };


// var status;

// let sound = document.getElementById('sound');


// statusField.onchange = function statusChange(){
    
//   status = statusField.options[statusField.selectedIndex].value;
// }    



// var sound = new Howl({
//   src: ['{{asset('img/perfect.mp3')}}'],
//   volume : 1.0,

//   onplay: function() {
//     console.log('PLAYING ... ');
//     audioPlayed = true;
//     var time = Math.round(sound.duration());

//     $('#duration').html(utils.formatTime(time));
//     // Start upating the progress of the track.
//     requestAnimationFrame(utils.updateTimeTracker.bind(this));

      
//      document.getElementById('play').style.display="none";

//     document.getElementById('pause').style.display="block";
          

//   },
//   onpause: function() {
//     console.log('PAUSED ... ');
   
//      document.getElementById('play').style.display="block";

//       document.getElementById('pause').style.display="none";
//   },
//   onend: function() {
//     console.log('ENDED ...');
//     $('img.play').removeClass('hide');
//     $('img.pause').addClass('hide');


//      document.getElementById('play').style.display="block";

//       document.getElementById('pause').style.display="none";
//   }
// });


//     let speed;

//     speed = Array.prototype.slice.call(document.getElementsByClassName('speed'));

//     // console.log(speed);

//     let speedValue;

//     speed.forEach(function(value, index){

//       value.onclick = function(){

       
//       this.style.backgroundColor = 'red';
//       this.style.color = 'white';
//       speedValue = this.getAttribute('data-speed');

//       sound.rate(speedValue);

//     }


//     });

// var formatTime = function (time) {
//     return [
//         Math.floor((time % 3600) / 60), // minutes
//         ('00' + Math.floor(time % 60)).slice(-2) // seconds
//     ].join(':');
// };

// // Show current time
// wavesurfer.on('audioprocess', function () {
//     $('.waveform__counter').text( formatTime(wavesurfer.getCurrentTime()) );
// });

// // Show clip duration
// wavesurfer.on('ready', function () {
//     $('.waveform__duration').text( formatTime(wavesurfer.getDuration()) );
// });

//     var wavesurfer = WaveSurfer.create({
//     container: '#waveform',
//     waveColor: 'red',
//     progressColor: 'green',
   
// });


// wavesurfer.load('{{asset('img/perfect.mp3')}}');


// wavesurfer.on('ready', function () {
//   $(wavesurfer.params.container).removeClass('loading');
//   $('#play').click(function () {
//     wavesurfer.play();
//     this.style.display = "none";
//     document.getElementById('pause').style.display="block";
//   });

//   $('#pause').click(function () {
//     wavesurfer.pause();
//      this.style.display = "none";
//     document.getElementById('play').style.display="block";
//   });
// });


          
        
        </script>



    </body>



    </html>















