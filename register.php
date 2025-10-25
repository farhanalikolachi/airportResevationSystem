<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/db.php");

if (isset($_POST['name1']) && isset($_POST['email1']) && isset($_POST['password1']) && isset($_POST['phone']) && isset($_POST['passport'])  ) {
    $name = $_POST["name1"];
    $email = $_POST["email1"];
$password = $_POST["password1"];
$phone = $_POST["phone"];
$passport = $_POST["passport"];
//$password =$_POST["password1"];

// 1. Check if email already exists
$check_query = "SELECT * FROM users WHERE email = '".$email."'";
$result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($result) > 0) {
   // echo "Email already registered!";
    header("Location:http://localhost/airportResevationSystem/user/register.php?x1=Email already registered!");
} 
else {


    $sql = "INSERT INTO users (name,email,password,phone,passport) VALUES ('".$name."', '".$email."'  , '".$password."','".$phone."','".$passport."'  )";
   
$mySql=mysqli_query($conn, $sql);
    if ($mySql) {
        header("Location:http://localhost/airportResevationSystem/user/login.php?x2=Registration successful!!");
        //echo "Registration successful. <a href='login.php'>Login here</a>";

          } else {
        echo "Error ";
    }

}

}
else{
	echo "values are not set";
}
?>


<?php  
if(isset($_GET['x1'])){
?>
<script type="text/javascript">
alert("<?php echo $_GET['x1'];?>");
</script>
<?php
}
?>

<!-- header and nav -->
<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/header.php");

?>



<!-- Register Section -->
<section class="section d-flex align-items-center ">
    <div class="container text-center">
       

       <br> <h2>Register</h2>
    <center>  
<form method="POST" action="register.php" class="contact-form">
    
    <div class="form-group">
      <label for="name">Full Name</label>
        <input type="text-center" name="name1" required>
    </div>

    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" name="email1" required>
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" name="password1" required>
    </div>
    <div class="form-group">
      <label for="phone">Phone</label>
      <input type="number" name="phone" required>
    </div>
    <div class="form-group">
      <label for="passport">Passport No.</label>
      <input type="text-center" name="passport" required>
    </div>


    <button type="submit" class="submit-btn">Register</button><br><br>
<h6 style="color:gray">Already have an account</h6><br>
   <a  href="http://localhost/airportResevationSystem/user/login.php" class="btn btn-success" style="padding:12px;width:420px">Login</a>
   
  </form>
</center>

<!---->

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
