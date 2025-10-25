<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/admin/auth.php");

include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/db.php");
?>
<?php

$sql = "SELECT * FROM flights ORDER BY departure_time DESC";
$result = $conn->query($sql);

echo "<h2>All Flights</h2>";







?>

<!-- header and nav -->
<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/header.php");

?>

<!-- About Section -->
 <!--<section class="section text-center">-->
  
      
 <section class="section text-center">

       <!------------------------------------->

<div class="container-fluid" style="border-top:1px groove gainsboro;border-bottom:1px groove gainsboro;margin-bottom:-60px;margin-top:-26px;">
  <div class="row">
     
    <!-- Sidebar -->
    <nav class="col-md-2 d-none d-md-block bg-dark sidebar" style="">
      <ul class="nav flex-column text-white p-3">
        <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/admin/dashboard.php">Dashboard</a></li>
       <!-- <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/search.php">Search Flights</a></li>-->
         <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/admin/add_flight.php">Add Flights</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/admin/view_flight.php">View Flights</a></li>
     <!--   <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/admin/manage_booking.php">Manage Booking</a></li>--->
        <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/admin/logout.php">Logout</a></li>
      </ul>
    </nav>


 <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
     <h2 class="mt-4">Available Flights ✈️</h2>
      
  
<div class="card p-3 mb-4"  style="min-height: 500px;text-indent: 50px;">
    <!-- Main Content -->
    
      
      
      <!-- Flight Search -->

       <h2><u></u></h2>
        <p class="lead mt-3">
            <?php
          while ($row = $result->fetch_assoc()) {
    ?>
    <div>
        <strong>
            <?php echo $row['airline']; ?> 
        </strong> - 
        <?php echo $row['flight_number'];?>
        <br>
        <?php echo $row['origin'];?> 
        to <?php echo $row['destination'];?>
        <br>
        Departure: 
        <?php  echo $row['departure_time']; ?>
         | Arrival: 
         <?php echo $row['arrival_time'];?>
         <br>
        Seats:
        <?php  echo $row['seats_available'];?> 
        | Price: Rs.
        <?php echo $row['price'];?>
        <br>
        <hr>
    </div>
<?php }?>
    </div>


      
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
</body>
</html>
