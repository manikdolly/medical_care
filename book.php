<?php
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$date = $_POST['date'];

$query = "INSERT INTO appointments (patient_name, email, appointment_date)
          VALUES ('$name', '$email', '$date')";

if (mysqli_query($conn, $query)) {
    header("Location: success.php");
} else {
    echo "Error";
}
?>