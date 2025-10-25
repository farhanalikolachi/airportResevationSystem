<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/auth.php");


session_start();
include ($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/db.php"); // database connection file

// Default empty results
$flights = [];


   $sql = "SELECT * FROM flights";
    $res = mysqli_query($conn, $sql);
   // $res2 = mysqli_query($conn, $sql);
   // $res3 = mysqli_query($conn, $sql);
   while ($row = mysqli_fetch_array($res)) {
       $flights[] = $row;
    }


?>

 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



<?php  
if(isset($_GET['x'])){
?>
<script type="text/javascript">
alert("<?php echo $_GET['x'];?>");
</script>
<?php
}
?>



<!-- header and nav -->
<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/header.php");

?>


<!-- About Section -->
 <section class="section text-center">
  <!--<div class="container">
       <h2>Welcome to your Dashboard</h2>------>

  

       <!------------------------------------->

<div class="container-fluid" style="border-top:1px groove gainsboro;border-bottom:1px groove gainsboro;margin-bottom:-60px;margin-top:-28px;">
  <div class="row">
    
    <!-- Sidebar -->
    <nav class="col-md-2 d-none d-md-block bg-dark sidebar" style="">
      <ul class="nav flex-column text-white p-3">
        <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/user/dashboard.php">Dashboard</a></li>
       <!-- <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/search.php">Search Flights</a></li>--->
        <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/user/myBooking.php">My Bookings</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/bookings/booking.php">Book a Flight</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/user/logout.php">Logout</a></li>
      </ul>
    </nav>

    <!-- Main Content -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
      <h2 class="mt-4"><h3>Book A Flight ✈️</h3></h2>
      
      

      <!-- My Bookings -->
      <center>
   <div class="card p-3 col-lg-12" id="myBooking" style="min-height: 500px;" >
       
         
<table >
            <tr>
                <th>Flight No</th>
                <th>From</th>
                <th>To</th>
                <th>Departure Time</th>
                <th>Arrival Time</th>
                <th>Price</th>
                <th width="100px">Book</th>
            </tr>
            <?php foreach ($flights as $flight): ?>
                <tr>
                    <td><?php echo $flight['flight_number']; ?></td>
                    <td><?php echo $flight['origin']; ?></td>
                    <td><?php echo $flight['destination']; ?></td>
                    <td><?php echo $flight['departure_time']; ?></td>
                    <td><?php echo $flight['arrival_time']; ?></td>
                    <td><?php echo $flight['price']; ?> USD</td>
                    <td><a href="<?php $_SERVER['DOCUMENT_ROOT']?>/airportResevationSystem/bookings/book.php?flight_id=<?php echo $flight['id']; ?>">Book Now</a></td>
                    
                </tr>
            <?php endforeach; ?>
        </table>





        
      </div></center><br><br>
    </main>
  </div>
</div>

     
</section>

<!-- Footer -->

<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/footer.php");

?>



<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Optional confirmation alert
    document.getElementById('bookingForm').addEventListener('submit', function (e) {
      const confirmed = confirm("Are you sure you want to confirm this booking?");
      if (!confirmed) {
        e.preventDefault();
      }
    });
  </script>
</body>
</html>
