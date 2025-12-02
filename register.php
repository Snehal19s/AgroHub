<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

// Establish connection to the database
$con = mysqli_connect('localhost', 'root', '', 'signupdata'); 

// Check if connection is successful
if (!$con) {
    echo "Connection failed: " . mysqli_connect_error();
    exit;
}

// Retrieve form data
$username = $_POST['email'];
$password = $_POST['password'];
$name = $_POST['name'];
$address = $_POST['address'];
$number = $_POST['number'];

// Check if the user already exists in the database
$query = "SELECT * FROM userdata WHERE mail = '$username'";
$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) > 0) {
    echo "User already exists";
} else {
    // Insert user data into the database
    $insert_query = "INSERT INTO userdata (mail, password, name, address, number) VALUES ('$username', '$password', '$name', '$address', '$number')";

    if (mysqli_query($con, $insert_query)) {
        echo "Registration successful";
    } else {
        echo "Error: " . $insert_query . "<br>" . mysqli_error($con);
    }
}
mysqli_close($con);
