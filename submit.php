<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admissions_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$full_name = $_POST['full_name'];
$email = $_POST['email'];
$department = $_POST['department'];
$gender = $_POST['gender'];
$address = $_POST['address'];

$sql = "INSERT INTO applications (full_name, email, department, gender, address)
        VALUES ('$full_name', '$email', '$department', '$gender', '$address')";

if ($conn->query($sql) === TRUE) {
    header("Location: thankyou.html");
    exit();
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
