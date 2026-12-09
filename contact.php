
<?php
session_start();
?>

<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "hotel";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database Connection Failed");
}

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['massage'];

    $sql = "INSERT INTO massages
            (name, email, phone, subject, massage)
            VALUES
            ('$name', '$email', $phone, '$subject', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Message sent successfully!');
              </script>";
    } 
    
    else {
        echo "<script>
                alert('Message could not be sent.');
              </script>";
    }
}

?>




<!DOCTYPE html>
<html>
      <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title>  My Hotel </title>
	   
	<link rel="stylesheet" href="style.css">     
	
		</head>
<body>

<?php include("header.php"); ?>

<br><br><br><br><br>

 <section class="brand">

    <div class="title">
        <div class="line"></div>

        <h1>INDIA'S STRONGEST BRAND 2026</h1>

        <div class="line"></div>
    </div>

    <p>
         The Royal is once again India's Strongest Brand across sectors as per
        Brand Finance 'India 100 2026' report. This marks the fifth
        consecutive year the brand has achieved this distinction.
    </p>

</section>


 <div class="dd">


 <img src="contact.png" width="80%">
 


 </div>
 
 
 <section class="container">

<div class="left">

<h2>Get In Touch</h2>

<p>
The Royal Hotel welcomes guests from all over the world.
Our friendly staff is dedicated to providing exceptional hospitality
and ensuring your stay is comfortable, memorable, and enjoyable.
</p>

<div class="info">

<div class="cbox">
         <h3>📍 Address</h3>
         <p>The Royal Hotel,<br>
          Palace Road,<br>
          Ahmedabad, Gujarat - 380001</p>
</div>

<div class="cbox">
          <h3>📞 Phone</h3>
          <p>+91 98765 43210</p>
</div>

<div class="cbox">
         <h3>✉ Email</h3>
         <p>info@theroyelhotel.com</p>
</div>

<div class="cbox">
          <h3>🌐 Website</h3>
          <p>www.theroyelhotel.com</p>
</div>

<div class="cbox">
         <h3>🕒 Working Hours</h3>
         <p>24 Hours / 7 Days</p>
</div>

</div>

</div>

<div class="right">

<h2>Send Us A Message</h2>

<form method="POST">

<input type="text" placeholder="Your Name" required name="name">

<input type="email" placeholder="Your Email" required name="email">

<input type="number" placeholder="Phone Number" required name="phone">

<input type="text" placeholder="Subject" name="subject">

<textarea placeholder="Write Your Message" name="massage"></textarea>

<button type="submit" name="submit" >
Send Message
</button>

</form>

</div>

</section>

 
 
 <footer class="premium-footer">
        <div class="footer-container">
           <div class="footer-row">
                
                <div class="footer-col brand-info">
                    <h3>The Royal</h3>
                    <p>Experience world-class luxury and heritage hospitality. India's strongest brand, delivering unmatched elegance and elite experiences globally.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fa-brands fa-facebook-f">F</i></a>
                        <a href="#"><i class="fa-brands fa-instagram">I</i></a>
                        <a href="#"><i class="fa-brands fa-x-twitter">T</i></a>
                        <a href="#"><i class="fa-brands fa-linkedin-in">in</i></a>
                    </div>
                </div>

                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="indexa.php">Home</a></li>
                        <li><a href="rooms.php">Rooms</a></li>
                        <li><a href="booking.php">Booking</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Our Services</h4>
                    <ul>
                        <li><a>Fine Dining</a></li>
                        <li><a>Spa & Wellness</a></li>
                        <li><a>Luxury Suites</a></li>
                        <li><a>Events & Weddings</a></li>
                    </ul>
                </div>

                <div class="footer-col contact-col">
                    <h4>Contact Us</h4>
                    <p><i class="fa-solid fa-location-dot"></i> The Royal Hotel,Ahmedabad, Gujarat - 380001</p>
                    <p><i class="fa-solid fa-phone"></i> +1 (234) 567-890</p>
                    <p><i class="fa-solid fa-envelope"></i> Hotel1307@theroyel.com</p>
                </div>

            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 The Royal. All Rights Reserved. Crafted for Luxury.</p>
        </div>
    </footer>
 
 
 
 
 
 
 

</body>		
</html>