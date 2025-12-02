<?php

$conn = mysqli_connect("localhost","root","","complaint");

if (mysqli_connect_errno()) {
    printf("", mysqli_connect_error());
    exit(1);
}

$name=$_POST["fanme"];
$email=$_POST["email"];
$complaint=$_POST["complaint"];

$query = "INSERT INTO complaints (name, email, complaint) VALUES ('$name', '$email', '$complaint')";

    if (mysqli_query($conn, $query)) {
        echo "Complaint submitted successfully.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

// Close the database connection
mysqli_close($conn);