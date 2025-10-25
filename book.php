<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/auth.php");
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/db.php");

$flight_id = $_GET['flight_id'];
$user_id = $_SESSION['user_id'];
?>
<script >
	//alert("<?php //echo $flight_id; ?>");
</script>
<?php
$sql ="insert into bookings(user_id,flight_id) values ('".$user_id."','".$flight_id."') ";
$sql1=mysqli_query($conn,$sql);

//$stmt = $conn->prepare($sql);
//$stmt->bind_param("ii", $user_id, $flight_id);

//if ($stmt->execute()) 
if ($sql1){

	header("Location:http://localhost/airportResevationSystem/bookings/booking.php?x=Booking successful!");
    //echo "Booking successful! <a href='history.php'>View your bookings</a>";
} else {
    echo "Booking failed.";
}
?>
