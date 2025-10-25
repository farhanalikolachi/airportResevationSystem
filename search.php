<?php
//session_start();
include ($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/db.php"); // database connection file

// Default empty results
$flights = [];

if (isset($_POST['search'])) {
    $from = mysqli_real_escape_string($conn, $_POST['from']);
    $to   = mysqli_real_escape_string($conn, $_POST['to']);

    $sql = "SELECT * FROM flights WHERE origin='$from' AND destination ='$to'";
    $res = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_array($res)) {
        $flights[] = $row;
    }
}

   include ($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/header.php"); 
?>
<section class="section d-flex align-items-center " style="border:0px solid red;min-height:600px ">
    <div class="container text-center">
    <h2><br><br>Search Flights</h2>
    <form method="POST" action="">
        From: <input type="text" name="from" required>
        To: <input type="text" name="to" required>
        <input type="submit" name="search" value="Search">
    </form>

    <?php if (!empty($flights)): ?>
        <h3><br><br>Available Flights</h3>
        <table>
            <tr>
                <th>Flight No</th>
                <th>From</th>
                <th>To</th>
                <th>Departure Time</th>
                <th>Arrival Time</th>
                <th>Price</th>
           <th>Book</th>
            </tr>
            <?php foreach ($flights as $flight): ?>
                <tr>
                    <td><?php echo $flight['flight_number']; ?></td>
                    <td><?php echo $flight['origin']; ?></td>
                    <td><?php echo $flight['destination']; ?></td>
                    <td><?php echo $flight['departure_time']; ?></td>
                    <td><?php echo $flight['arrival_time']; ?></td>
                    <td><?php echo $flight['price']; ?> USD</td>
                  <td><a href="http://localhost/airportResevationSystem/bookings/book.php?flight_id=<?php echo $flight['id']; ?>">Book Now</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php elseif (isset($_POST['search'])): ?>
        <p>No flights found for your route.</p>
    <?php endif; ?>
</div>
</section>
<?php
include ($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/footer.php"); 

?>