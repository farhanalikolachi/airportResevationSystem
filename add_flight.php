<?php
//include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/auth.php");
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $flight_number = $_POST["flight_number"];
    $airline = $_POST["airline"];
    $origin = $_POST["origin"];
    $destination = $_POST["destination"];
    $departure_time = $_POST["departure_time"];
    $arrival_time = $_POST["arrival_time"];
    $seats = $_POST["seats"];
    $price = $_POST["price"];

    $sql = "INSERT INTO flights (flight_number, airline, origin, destination, departure_time, arrival_time, seats_available, price) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssii", $flight_number, $airline, $origin, $destination, $departure_time, $arrival_time, $seats, $price);

    if ($stmt->execute()) {

        header("Location:http://localhost/airportResevationSystem/admin/dashboard.php?x=Flight added successfully!!!");
       // echo "Flight added successfully. <a href='dashboard.php'>Back to Dashboard</a>";
    } else {
        echo "Error: " . $stmt->error;
    }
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
      <h2 class="mt-4">Add New Flight ✈️</h2>
      
  
<div class="card p-3 mb-4"  style="min-height: 500px;text-align: left;text-indent: 50px;">
  <!-- Profile Information -->
    <!-- Register Section -->
<section class="section d-flex align-items-center ">
    <div class="container text-center">
       

        <h2></h2>
    <center>  
<form method="POST" action="add_flight.php" class="contact-form" >
    
    <div class="form-group">
      <label for="flight_number">Flight Number:</label>
      <input type="text-center" name="flight_number" required>
    </div>

    <div class="form-group">
      <label for="Airline"> Airline: </label>
      <input type="text-center" name="airline" required>
    </div>

    <div class="form-group">
      <label for="Origin ">Origin: </label>
       <input type="text-center" name="origin" required>
    </div>
    <div class="form-group">
      <label for=" Destination"> Destination: </label>
     <input type="text-center" name="destination" required>
    </div>
     <div class="form-group">
      <label for=" Departure Time">  Departure Time: </label>
     <input type="datetime-local" name="departure_time" required>
    </div>
     <div class="form-group">
      <label for="Arrival Time"> Arrival Time: </label>
     <input type="datetime-local" name="arrival_time" required>
    </div>
     <div class="form-group">
      <label for=" Seats Available"> Seats Available:  </label>
      <input type="number" name="seats" required>
    </div>
     <div class="form-group">
      <label for="  Price">  Price (Rs):</label>
    <input type="number" name="price" step="0.01" required>
    </div>


    <button type="submit" class="submit-btn">Add Flight</button>
  </form>
</center>

<!---->

    </div>
</section>

  
 
</div>
</main>
<!-- Footer -->

<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/footer.php");

?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
