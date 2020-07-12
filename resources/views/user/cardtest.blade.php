<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>Paystack</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="shortcut icon" href=":https://checkout.paystack.com/static/favicon.png" type="image/x-icon"/>
	<!-- Fonts and icons -->
	<script src="{{asset('assets/js/plugin/webfont/webfont.min.js')}}"></script>
  <script src="https://js.paystack.co/v2/paystack.js"></script>

	<script>
		WebFont.load({
			google: {"families":["Lato:300,400,700,900"]},
			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['{{asset('assets/css/fonts.min.css')}}']},
			active: function() {
				sessionStorage.fonts = true;
			}
		});
	</script>

	<!-- CSS Files -->
	<link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
	<link rel="stylesheet" href="{{asset('assets/css/atlantisv4.css')}}">

    
</head>
<body class="login">
	<div class="wrapper wrapper-login">

 
		<div class="container container-login animated fadeIn" style="padding-top: 30px; height: 450px;">
			<div class="text-center">
			<img src="{{asset('img/paystack.png')}}" class="mb-4"style="height: 50px; width: 50px;" />
		   </div>
			<h3 class="text-center" style="margin-bottom: 20px!important;">Enter your card details </h3>
			<div class="login-form">

                <form id="paystack-card-form">
                    @csrf
                    <div class="form-group">
                        <label for="name" class="placeholder text-uppercase">card number</label>
                        <input  id="number" name="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                       @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                   
                    <div class="form-group row">
                        
                        
                        <div class="position-relative col-6">
                        	<div class="row">
                        		<label for="name" class="placeholder text-uppercase pl-3">card expiry</label>
                        		<div class="col-6">
                        			
		                            <input id="month" type="text" class="form-control @error('password') is-invalid @enderror"  required autocomplete="new-password">

		                    
		                            @error('password')
		                                <span class="invalid-feedback" role="alert">
		                                    <strong>{{ $message }}</strong>
		                                </span>
		                            @enderror
		                            <small>Month</small>
                        		</div>

                        		<div class="col-6">
                        			
		                            <input  name="text" type="text" id="year" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

		                    
		                            @error('password')
		                                <span class="invalid-feedback" role="alert">
		                                    <strong>{{ $message }}</strong>
		                                </span>
		                            @enderror
		                            <small class="pl-1">Year</small>
                        		</div>
                        	</div>
                        	
                        </div>

                        <div class="position-relative col-6">
                        	<label for="name" class="placeholder text-uppercase">cvv</label>
                            <input  name="text" id="cvv" type="text" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                         

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                


                   
                    <div class="row form-action">
                       
                        <div class="col-md-12">
                            
                            <button style="border-color: #29b263; background-color:#29b263;" id="btn-submit" class="btn w-100 text-white fw-bold">
                                {{ __('Add card') }}
                            </button>
                        </div>
                    </div>
                </form>
			</div>

			<div class="text-center pt-5">
		      <img  src="{{asset('img/secure.svg')}}">

	       </div>
		</div>	   
	</div>


    
  <!--   Core JS Files   -->


	<script src="{{asset('assets/js/core/jquery.3.2.1.min.js')}}"></script>
   	
	<script src="{{asset('assets/js/core/bootstrap.min.js')}}"></script>
	<script src="{{asset('assets/js/atlantis.min.js')}}"></script>

	<script>


  

  // Charge the payment method
  // const chargeResponse = await transaction.card.charge();

  // Handle the charge responses


var form = document.getElementById("paystack-card-form");
 

document.getElementById('btn-submit').click(function(e){

  e.preventEventDefault();


      var email = document.getElementById('email').value;

      var amount = document.getElementById('amount').value;
      var number = document.getElementById('number').value;

      var cvv = document.getElementById('cvv').value;

      var month = document.getElementById('month').value;

      var year = document.getElementById('year').value;
    
 
  var card = new Paystack.Card({
    number: number,
    cvv: cvv,
    month: month,
    year: year
  });

  console.log(card, "card");

  // Payment method instances usually provide validation functions
  if (card.isValid()) {
    // Set the payment method on the transaction
     console.log('card is valid');
    // transaction.setPaymentMethod(Transaction.PaymentMethods.CARD, card);
  }

  else{
    
    console.log('card is not valid');

  }

   
  form.addEventListener("submit", submitFunction, true);
});




</script>

</body>
</html>

<!-- 

<form id="checkout-form" method="POST" action="{{route('card-setup')}}">
    <div id="checkout-error"></div>
    @csrf
    <input type="text" name="name"  placeholder="name" required="required">
    <input type="email" name="email" id="email" placeholder="email" required="required">
    <input type="number" name="amount" id="amount" placeholder="amount" required="required">
    <button type="submit" data-paystack="submit">Checkout</button>
</form>
 -->




