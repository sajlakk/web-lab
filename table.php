<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
</head>
<body>

<h2>Student Details</h2>

<?php

$conn = mysqli_connect("localhost", "root", "", "college");

if(!$conn)
{
    die("Connection failed");
}

$sql = "SELECT * FROM student";

$result = mysqli_query($conn, $sql);

echo "<table border='1' cellpadding='10'>";

echo "<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Age</th>
</tr>";

while($row = mysqli_fetch_assoc($result))
{
    echo "<tr>";

    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['email']."</td>";
    echo "<td>".$row['age']."</td>";

    echo "</tr>";
}

echo "</table>";

mysqli_close($conn);

?>

</body>
</html>

