<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "marketplace";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve form data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Debugging - Log the POST data
    error_log(print_r($_POST, true));
    error_log(print_r($_FILES, true));

    // Check if form fields are set
    if (isset($_POST['productName'], $_POST['productDescription'], $_POST['productPrice'])) {
        $productName = $_POST['productName'];
        $productDescription = $_POST['productDescription'];
        $productPrice = $_POST['productPrice'];

        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO products (name, description, price) VALUES (?, ?, ?)");
        if ($stmt === false) {
            die("Prepare failed: " . $conn->error);
        }
        
        $stmt->bind_param("ssd", $productName, $productDescription, $productPrice);

        if ($stmt->execute() === TRUE) {
            echo "New product listed successfully";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "All form fields are required.";
    }
}

$conn->close();
?>
