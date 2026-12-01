<!DOCTYPE html>

<html> <head> <title>Login Form</title> </head> <body>

<h2>Login Form</h2>

<form method="POST" action="">

Username:
<input type="text" name="username" required>
<br><br>

Password:
<input type="password" name="password" required>
<br><br>

<input type="submit" name="login" value="Login">


</form>

<?php // Database connection
 $conn = mysqli_connect("localhost", "root", "", "logindb"); if(!$conn) { die("Connection failed: " . mysqli_connect_error()); } // Check login button 
 if(isset($_POST['login'])) { $username = trim($_POST['username']); $password = $_POST['password']; 
 // Check empty fields 
 if(empty($username) || empty($password)) { echo "<p style='color:red'>Please enter username and password</p>"; } else { 
 // Check username
 $sql = "SELECT * FROM users WHERE username = ?"; $stmt = mysqli_prepare($conn, $sql); mysqli_stmt_bind_param($stmt, "s", $username); mysqli_stmt_execute($stmt); $result = mysqli_stmt_get_result($stmt); if($row = mysqli_fetch_assoc($result)) { 
 // Check password
  if(hash('sha256', $password) === $row['password']) { echo "<h3 style='color:green'>Login Successful!</h3>"; } else { echo "<h3 style='color:red'>Invalid Password!</h3>"; } } else { echo "<h3 style='color:red'>Invalid Username!</h3>"; } mysqli_stmt_close($stmt); } } mysqli_close($conn); ?>

</body> </html>
