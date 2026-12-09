
<?php
session_start();
?>

<!DOCTYPE html>
<html>
      <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title>  THE ROYAL HOTEL </title>
	   
	<link rel="stylesheet" href="style.css">     
	
		</head>
<body>

<?php include("header.php"); ?>

<br><br><br><br>


<div id="mm">

<form class="form1" method="POST">

Name:<input id="kk" type="text" name="name" placeholder="Customer Name" required><br><br>

Email:<input id="kk" type="email" name="email" placeholder="Email" required><br><br>

Phone_No:<input id="kk" type="text" name="phone" placeholder="Phone" required><br><br>

Room No:
<select  name="room"  required  style=" width:100%;	padding:10px; margin:1px; font-size:14px; border:1px solid rgb(204,204,204);  border-radius: 0px 5px 5px 5px;">
    <option>Select Room No</option>
    

<?php
$conn = mysqli_connect("localhost", "root", "", "Hotel");

$result = mysqli_query(
    $conn,
    "SELECT room_no FROM rooms
     WHERE status = 'Available'
     ORDER BY room_no"
);

while ($row = mysqli_fetch_assoc($result)) {
    echo '<option value="' . $row['room_no'] . '">' .
         $row['room_no'] .
         '</option>';
}
?>

</select><br><br>

Check-In Date:<input id="dt" type="date" name="checkin" required><br><br>

Check-Out Date:<input id="dt" type="date" name="checkout" required><br><br>

Member no:<input id="kk" type="number" name="members" required><br><br>

<input id="button" type="submit" value="Book Now" name="book">


</form>

</div>

<br><br><br><br>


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


 <img src="the.png" width="80%">
 


 </div>

<br><br><br>




<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "Hotel";
$conn = mysqli_connect($host,$username,$password,$database);

if($conn)
{


            if(isset($_POST['book']))
            {

            $name=$_POST['name'];
            $email=$_POST['email'];
            $phone=$_POST['phone'];
            $room=$_POST['room'];
            $checkin=$_POST['checkin'];
            $checkout=$_POST['checkout'];
            $members=$_POST['members'];

            $sql="INSERT INTO booking(customer_name,email,phone,room_no,check_in,check_out,members)
                  VALUES('$name','$email',$phone,$room,'$checkin','$checkout',$members)";

                if (mysqli_query($conn, $sql)) 
                    {
                        $roomUpdate = "UPDATE rooms
                                SET status = 'Booked'
                                WHERE room_no = '$room'";

                        mysqli_query($conn, $roomUpdate);

                        echo "<script>
                            alert('Your Room Is Booked Succesfully !');
                        </script>";

                    } 
                    
                    else 
                    {                                    
                        echo "<script>
                                alert('Your Room Is Not Booked !');
                                </script>";

                    }
            }
}

?>



<br><br><br><br>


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
                    <p><i class="fa-solid fa-location-dot"></i>The Royal Hotel,Ahmedabad, Gujarat - 380001</p>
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
