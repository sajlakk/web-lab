<!DOCTYPE html>

<html> <head> <title>PHP Form Validation</title> </head> <body>

<h2>Registration Form</h2>

<form method="POST" action=""> Name: <input type="text" name="name"> <br><br>

Email:
<input type="text" name="email">
<br><br>

Password:
<input type="password" name="password">
<br><br>

Age:
<input type="text" name="age">
<br><br>

<input type="submit" name="submit" value="Register">


</form>

<?php

if(isset($_POST['submit']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $age = trim($_POST['age']);

    $errors = array();

    // Name validation
    if(empty($name))
    {
        $errors[] = "Name is required";
    }

    // Email validation
    if(empty($email))
    {
        $errors[] = "Email is required";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $errors[] = "Invalid email format";
    }

    // Password validation
    if(empty($password))
    {
        $errors[] = "Password is required";
    }
    elseif(strlen($password) < 6)
    {
        $errors[] = "Password must contain at least 6 characters";
    }

    // Age validation
    if(empty($age))
    {
        $errors[] = "Age is required";
    }
    elseif(!filter_var($age, FILTER_VALIDATE_INT) || $age < 18)
    {
        $errors[] = "Age must be a valid integer of 18 or above";
    }

    // Display result
    if(count($errors) > 0)
    {
        foreach($errors as $error)
        {
            echo "<p style='color:red'>" .
            htmlspecialchars($error) . "</p>";
        }
    }
    else
    {
        echo "<h3 style='color:green'>
        Registration Successful!</h3>";
    }
}

?>


</body> </html>
