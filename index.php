<!-- header and nav -->
<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/header.php");
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/db.php");

?>
<?php
if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['phone']) && isset($_POST['subject']) && isset($_POST['message']) ){

  $name=$_POST['name'];
  $email=$_POST['email'];
  $phone=$_POST['phone'];
  $subject=$_POST['subject'];
  $message=$_POST['message'];

  $q=mysqli_query($conn,"insert into contact values('','".$name."','".$email."','".$phone."','".$subject."','".$message."')");


  if($q){

      header("Location:index.php?y=Message-added-Successfully!!");
    }
    else{
header("Location:index.php?y=Error-in-Message!!");
    }
}





?>
<!-- Hero Section -->
<header class="hero d-flex align-items-center">
    <div class="container text-center">
        <h1>Welcome to Sky Gates</h1>
        <p class="lead">Book your flights with ease, comfort, and speed.</p>
        <a href="http://localhost/airportResevationSystem/search.php" class="btn btn-primary btn-lg m-2">Search Flights</a>
        <a href="http://localhost/airportResevationSystem/user/register.php" class="btn btn-outline-light btn-lg m-2">Get Started</a>
    </div>
</header>


<!-- About Section -->


<!-- About Section for SkyGate -->
<section id="about" style="padding: 70px 20px; background-color: #ffffff;">
  <div style="max-width: 1200px; margin: auto; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;">

    <!-- Left Image -->
    <div style="flex: 1 1 450px; padding: 20px; text-align: center;">
      <img src="images/ab.jpg" alt="About SkyGate" style="max-width: 100%; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
    </div>

    <!-- Right Content -->
    <div style="flex: 1 1 600px; padding: 20px;">
      <h2 style="font-size: 36px; margin-bottom: 20px; color: #333;">Welcome to SkyGate</h2>
      <p style="font-size: 18px; line-height: 1.7; color: #555;">
        At <strong>SkyGate</strong>, we are committed to making your air travel experience smooth, fast, and secure. Whether you're traveling for business or leisure, our intelligent reservation system helps you find the best flights, book your seats with ease, and manage your journey from one simple platform.
      </p>
      <p style="font-size: 18px; margin-top: 15px; color: #555;">
        With user-friendly design, real-time availability, and top-notch customer support, SkyGate is your ultimate gateway to the skies.
      </p>
      <a href="http://localhost/airportResevationSystem/user/register.php" style="display: inline-block; margin-top: 30px; padding: 12px 28px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; font-size: 16px;">
        Start Your Journey
      </a>
    </div>

  </div>


</section>

<!-- Booking Section on Home Page -->
<section id="booking" style="padding: 60px 20px; background-color: #f5f5f5;">
  <div style="max-width: 1200px; margin: auto; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;">
    
    <!-- Left Content -->
    <div style="flex: 1 1 500px; padding: 20px;">
      <h2 style="font-size: 32px; margin-bottom: 20px;">Book Your Flight with Ease</h2>
      <p style="font-size: 18px; color: #555;">
        Find and reserve your flights quickly with our seamless booking process. Get the best deals, choose your seat, and check-in online — all in one place.
      </p>
      <a href="http://localhost/airportResevationSystem/user/register.php" style="display: inline-block; margin-top: 30px; padding: 15px 30px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; font-size: 16px;">
        Start Booking Now
      </a>
    </div>

    <!-- Right Image or Icon (Optional) -->
    <div style="flex: 1 1 400px; padding: 20px; text-align: center;">
      <img src="images/booking.jpg" alt="Booking" style=" border-radius:10px;max-width: 100%; height: auto;">
    </div>

  </div>
</section>
<!-- Contact Section -->
<section class=" cnct1 section d-flex align-items-center" id="contact"
           >
    <div class="container text-center">
        <h2 style="color: #333;">Contact Us</h2>
    <center>  
<form class="contact-form" action="index.php" method="POST">
    
    <div class="form-group">
      <label for="name">Full Name</label>
      <input type="text-center" id="name" name="name" required>
    </div>

    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" required>
    </div>

    <div class="form-group">
      <label for="phone">Phone Number</label>
      <input type="tel" id="phone" name="phone">
    </div>

    <div class="form-group">
      <label for="subject">Inquiry Type</label>
      <select id="subject" name="subject">
        <option value="general">General Inquiry</option>
        <option value="booking">Booking Assistance</option>
        <option value="cancellation">Cancellation Request</option>
        <option value="support">Technical Support</option>
      </select>
    </div>

    <div class="form-group">
      <label for="message">Message</label>
      <textarea id="message" name="message" required></textarea>
    </div>

    <button type="submit" class="submit-btn">Send Message</button>
  </form>
</center>
    </div>
</section>


<!-- FAQ's Section -->
<section class="section text-center" id="faq">
    <div class="container">
        <h2>FAQ's</h2>
      

  <div class="faq-container">
    <div class="faq-item">
      <div class="faq-question">What is SkyGate?</div>
      <div class="faq-answer">
        <p>SkyGate is a comprehensive airport reservation platform that allows travelers to book flights online. We simplify your airport experience with a seamless booking process.</p>
      </div>
    </div>
    <div class="faq-item">
      <div class="faq-question">How do I make a reservation on SkyGate?</div>
      <div class="faq-answer">
        <p>To book a service, simply visit our homepage , Choose the service you want then Enter your travel details and Browse available options at the end Confirm and pay securely.</p>
      </div>
    </div>
    <div class="faq-item">
      <div class="faq-question">Do I need to create an account to make a reservation?</div>
      <div class="faq-answer">
        <p>You can browse without an account, but to make a booking or manage existing reservations, you’ll need to sign up or log in to your SkyGate account.</p>
      </div>
    </div>
  </div>

 

      
    </div>
</section>


<!-- Footer -->

<?php

include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/footer.php");

?>



<script>
    const faqs = document.querySelectorAll(".faq-item");

    faqs.forEach(faq => {
      faq.querySelector(".faq-question").addEventListener("click", () => {
        faq.classList.toggle("active");

        // Optional: close others when one opens
        faqs.forEach(item => {
          if (item !== faq) item.classList.remove("active");
        });
      });
    });
  </script>