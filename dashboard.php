<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/admin/auth.php");

include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/db.php");
?>
<?php
$sql=mysqli_query($conn,"select * from users where id='".$_SESSION['user_id']."' ");

$sql1=mysqli_fetch_array($sql);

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

<div class="container-fluid" style="border-top:1px groove gainsboro;border-bottom:1px groove gainsboro;margin-bottom:-60px;margin-top:20px;">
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

    <!-- Main Content -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
      <h2 class="mt-4">Welcome to your Dashboard, <?php echo $sql1['name']?> (Admin) ✈️</h2>
      
  
<div class="card p-3 mb-4"  style="min-height: 500px;text-align: left;text-indent: 50px;">
  <!-- Profile Information -->
       <h2>👤 My Profile</h2>
       <h6 style=""></h6>
        <p><strong>Name:</strong> <?php echo $sql1['name']?></p>
        <p><strong>Email:</strong><?php echo $sql1['email']?></p>
       <p><strong>Phone:</strong> +<?php echo $sql1['phone']?></p>
        <p><strong>Passport:</strong> <?php echo $sql1['passport']?></p>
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
