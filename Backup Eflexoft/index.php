<?php?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eflexoft Solutions Sdn Bhd</title>
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <!-- Bootstrap -->
    <link href="css/bootstrap-4.4.1.css?ver=1.0.0" rel="stylesheet">
	<script src="js/jquery-3.4.1.min.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap-4.4.1.js"></script>
	<style>
      	@media all and (max-width: 959px) {
      .font-size-cls {
        font-size:3rem;
		padding-top:10px;
      }
}

@media all and (max-width: 700px) {
       .font-size-cls {
        font-size:1.8rem;
		padding-top:10px;
      }
     
      
    }

    
	.navbar-toggler {
  padding: 0.25rem 0.45rem;
  font-size: 1.25rem;
  line-height: 1;
  background-color: transparent;
  border: 1px solid transparent;
  border-radius: 0.25rem;
}

.navbar-dark .navbar-toggler {
  color: rgba(255, 255, 255, 0.5);
  border-color: rgba(255, 255, 255, 0.1);
  margin-right: 0.5rem;
}

	</style>
    <style>html {scroll-behavior: smooth;}</style>
	    <script>
  window.fbAsyncInit = function() {
    FB.init({
      appId      : '55890852435',
      xfbml      : true,
      version    : 'v7.0'
    });
    FB.AppEvents.logPageView();
  };

  (function(d, s, id){
     var js, fjs = d.getElementsByTagName(s)[0];
     if (d.getElementById(id)) {return;}
     js = d.createElement(s); js.id = id;
     js.src = "https://connect.facebook.net/en_US/sdk.js";
     fjs.parentNode.insertBefore(js, fjs);
   }(document, 'script', 'facebook-jssdk'));
</script>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <a class="navbar-brand" href="#home" id="logo"><img src="img/logo.png" alt="logo"></a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul id="nav" class="navbar-nav mr-auto">
          <li class="nav-item active" id="homebtn">
            <a class="nav-link" href="#home">Home</a>
          </li>
          <li class="nav-item" id="solutionbtn">
            <a class="nav-link" href="#solution">Solution</a>
          </li>
		  <li class="nav-item" id="portfoliobtn">
            <a class="nav-link" href="#portfolio">Portfolio</a>
          </li>
          <li class="nav-item" id="contactbtn">
            <a class="nav-link" href="#contact">Contact</a>
          </li>
        </ul>
</div>
    </nav>
    <section id="home">
      <div class="jumbotron text-center">
        <div class="container" style="max-width: 100%; margin-top: 6rem;">
          <div class="row">
            <div class="col-12 col-xl-5" style="padding-left: 20px;padding-right: 20px;align-self: center;">
              <h1 align="left" class="font-size-cls" style="vertical-align: bottom">From Stunning Design to flawless Code. We Help You Stand Out From The Crowd !</h1>
              <p align="left"><a class="btn btn-primary btn-lg" href="#portfolio" id="learnmore" role="button">Learn more »</a><a class="btn btn-primary btn-lg" href="#contact" id="mainpagecon" role="button">Contact »</a></p>
            </div>
			<div class="col-12 col-xl-7">
              <img style="max-width: 100%" src="img/main.png" alt="main">
            </div>
          </div>
        </div>
      </div>
    </section>
    <section id="solution">
      <div class="container">
        <div class="row">
          <div class="col-12 text-center">
            <h1 style="color: #cadb2a; padding-top: 150px;">Solution</h1>
            
          </div>
        </div>
      </div>
    </section>
    <section>
      <div class="container mt-2">
        <div class="row">
          <div class="col-md-3 col-12">
            <ul class="list-unstyled">
              <li align="center">
                <img class="mr-3" src="img/1.png" alt="img1">
                <div class="media-body">
                  <h2 class="mt-0 mb-1">Software Solution Provider</h2>
                </div>
              </li>
            </ul>
          </div>
          <div class="col-md-3 col-12">
            <ul class="list-unstyled">
              <li align="center">
                <img class="mr-3" src="img/2.png" alt="img2">
                <div class="media-body">
                  <h2 class="mt-0 mb-1">Distribution Caching &
Centralize Data
Management</h2>
                </div>
              </li>
            </ul>
          </div>
          <div class="col-md-3 col-12">
            <ul class="list-unstyled">
              <li align="center">
                <img class="mr-3" src="img/3.png" alt="img3">
                <div class="media-body">
                  <h2 class="mt-0 mb-1">Software Architect & Design</h2>
                </div>
              </li>
            </ul>
          </div>
			<div class="col-md-3 col-12">
            <ul class="list-unstyled">
              <li align="center">
                <img class="mr-3" src="img/4.png" alt="img4">
                <div class="media-body">
                  <h2 class="mt-0 mb-1">Database Design</h2>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>
    <section id="portfolio">
      <div class="container" style="padding-top: 150px;">
        <div class="row">
          <div class="col-md-6 col-12 text-center" style="padding-left: 30px; padding-right: 30px;">
			<div class="w3-content">
  				<img class="mySlides" src="img/p1.png" alt="" style="width:100%">
 			    <img class="mySlides" src="img/p2.png" alt="" style="width:100%">
 			    <img class="mySlides" src="img/p3.png" alt="" style="width:100%">
				<img class="mySlides" src="img/p4.png" alt="" style="width:100%">
				<img class="mySlides" src="img/p5.png" alt="" style="width:100%">
 			    <img class="mySlides" src="img/p6.png" alt="" style="width:100%">
 			    <img class="mySlides" src="img/p7.png" alt="" style="width:100%">
				<img class="mySlides" src="img/p8.png" alt="" style="width:100%">
				<img class="mySlides" src="img/p9.png" alt="" style="width:100%">
			</div>

 			 <button class="sliderbtn green" onclick="currentDiv(1)"></button> 
 			 <button class="sliderbtn green" onclick="currentDiv(2)"></button> 
 			 <button class="sliderbtn green" onclick="currentDiv(3)"></button> 
 			 <button class="sliderbtn green" onclick="currentDiv(4)"></button> 
			 <button class="sliderbtn green" onclick="currentDiv(5)"></button> 
 			 <button class="sliderbtn green" onclick="currentDiv(6)"></button> 
 			 <button class="sliderbtn green" onclick="currentDiv(7)"></button> 
 			 <button class="sliderbtn green" onclick="currentDiv(8)"></button> 
			 <button class="sliderbtn green" onclick="currentDiv(9)"></button> 
          </div>
          <div class="col-md-6 col-12 text-center mt-md-0 mt-2" style="padding-left: 30px; padding-right: 30px; padding-top: 60px;">
<h1 style="color: #cadb2a; text-align: left;">Portfolio</h1>
            <h6 style="text-align: left;">We produce high quality of website design and development
services, as well as other services such as domain registration,
web hosting, flash animation, application design, database
development, multimedia creation, print and collateral media.</h6>
			  <p align="left"><a class="btn btn-primary btn-lg" href="#portfolio" role="button">View project »</a></p>
          </div>
        </div>
        
      </div>
    </section>
    <section id="contact">
      <div class="container">
        <div class="row">
          <div class="col-12 text-center contactbg"  style="margin-top: 150px;">
            <h1 style="color: #cadb2a; padding-bottom: 30px; padding-top: 40px;">Contact Us</h1>
            
          </div>
        </div>
      </div>
    </section>
    <section>
      <div class="container" style="padding-top: 30px;padding-bottom: 100px;">
        <div class="row">
          <div class="col-md-7 col-12 text-center" style="padding-left: 30px; padding-right: 30px;">
            <img style="max-width: 100%" src="img/contact.png" alt="">
          </div>
          <div class="col-md-5 col-12 text-center mt-md-0 mt-2" style="padding-left: 30px; padding-right: 30px;">
<h2>Drop your details below and 
our team will contact with you</h2>
  <form action="form.php" style="margin-left: auto; margin-right: auto; max-width: 450px;">
    <label style="width: 90%; text-align: left; color: #adadad;">Your Name</label>
    <input class="formcss" type="text" id="name" name="name" placeholder="">
	  
	<label style="width: 90%; text-align: left; color: #adadad; padding-top: 10px;">Company Name</label>
    <input class="formcss" type="text" id="companyname" name="companyname" placeholder="">

    <label  style="width: 90%; text-align: left; color: #adadad; padding-top: 10px;" for="email">Email</label>
    <input class="formcss" type="text" id="email" name="email" placeholder="">
    
    <label style="width: 90%; text-align: left; color: #adadad;padding-top: 10px;"  for="contact">Contact Number</label>
    <input class="formcss" type="text" id="number" name="number" placeholder="">
  
    <input class="btn-submit" type="submit" value="Submit">
  </form>
  <div
  class="fb-like"
  data-share="true"
  data-width="450"
  data-show-faces="true"
  data-layout="button_count">
</div>
          </div>
        </div>
        
      </div>
    </section>
    <hr>
    <footer class="text-center">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <p>Copyright © eflexoft. All rights reserved.</p>
          </div>
        </div>
		<div class="row">
          <div class="col-12">
		  <span style="text-decoration:underline;"><a href="privacy.html" target="_self">Privacy Policy</a></span>
		  </div>
        </div>
      </div>
    </footer>

<script>
var slideIndex = 1;
showDivs(slideIndex);

function plusDivs(n) {
  showDivs(slideIndex += n);
}

function currentDiv(n) {
  showDivs(slideIndex = n);
}

function showDivs(n) {
  var i;
  var x = document.getElementsByClassName("mySlides");
  var dots = document.getElementsByClassName("sliderbtn");
  if (n > x.length) {slideIndex = 1}    
  if (n < 1) {slideIndex = x.length}
  for (i = 0; i < x.length; i++) {
    x[i].style.display = "none";  
  }
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace("green", "");
  }
  x[slideIndex-1].style.display = "block";  
  dots[slideIndex-1].className += "green";
}
</script>
	
<script>
 $("#solutionbtn").click(function(){
		$("#solutionbtn").addClass("active"); $("#homebtn").removeClass("active"); $("#portfoliobtn").removeClass("active"); $("#contactbtn").removeClass("active");
    });
 $("#portfoliobtn").click(function(){
		$("#portfoliobtn").addClass("active"); $("#homebtn").removeClass("active"); $("#solutionbtn").removeClass("active"); $("#contactbtn").removeClass("active");
    });
 $("#learnmore").click(function(){
		$("#portfoliobtn").addClass("active"); $("#homebtn").removeClass("active"); $("#solutionbtn").removeClass("active"); $("#contactbtn").removeClass("active");
    });
 $("#homebtn").click(function(){
		$("#homebtn").addClass("active"); $("#solutionbtn").removeClass("active"); $("#portfoliobtn").removeClass("active"); $("#contactbtn").removeClass("active");
    });
 $("#logo").click(function(){
		$("#homebtn").addClass("active"); $("#solutionbtn").removeClass("active"); $("#portfoliobtn").removeClass("active"); $("#contactbtn").removeClass("active");
    });
 $("#contactbtn").click(function(){
		$("#contactbtn").addClass("active"); $("#homebtn").removeClass("active"); $("#portfoliobtn").removeClass("active"); $("#solutionbtn").removeClass("active");
    });
 $("#mainpagecon").click(function(){
		$("#contactbtn").addClass("active"); $("#homebtn").removeClass("active"); $("#portfoliobtn").removeClass("active"); $("#solutionbtn").removeClass("active");
    });
</script>  
	  
  </body>
</html>