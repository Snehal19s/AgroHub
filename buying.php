<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy</title>
    <link rel="stylesheet" href="CSS/buying.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="img-container">
                <img src="path_to_your_logo_image" alt="Logo">
            </div>
            <div class="nav-buttons">
                <ul>
                    <li><a href="index.html">Home</a>
                        <ul class="dropdown-list">
                            <a href="#">About Us</a>
                            <a href="#">Our Services</a>
                            <a href="#">Testimony</a>
                        </ul>
                    </li>
                    <li><a href="selling.html">Sell</a>
                        <ul class="dropdown-list">
                            <a href="#">Sell Products</a>
                            <a href="#">Sell Services</a>
                        </ul>
                    </li>
                    <li><a href="buying.php">Buy</a>
                        <ul class="dropdown-list">
                            <a href="#">Buy Products</a>
                            <a href="#">Buy Services</a>
                        </ul>
                    </li>
                    <li><a href="education.html">Education</a>
                    </li>
                    <li><a href="help.html">Help & Complaint</a>
                        <ul class="dropdown-list">
                            <a href="#">FAQ</a>
                            <a href="#">Complaint</a>
                        </ul>
                    </li>
                    <li><a href="profile.html" target="_blank"><i class="fas fa-user"></i> Profile</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Common data area -->
    <section>
        <h1>Products for Sale</h1>
        <ul id="productList">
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

            // Fetch products from the database
            $sql = "SELECT id, name, description, price, created_at FROM products ORDER BY created_at DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data of each row
                while($row = $result->fetch_assoc()) {
                    echo "<li>";
                    echo "<h2>" . htmlspecialchars($row['name']) . "</h2>";
                    echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                    echo "<p>Price: $" . htmlspecialchars($row['price']) . "</p>";
                    echo "</li><hr>";
                }
            } else {
                echo "<li>No products available.</li>";
            }

            // Close the connection
            $conn->close();
            ?>
        </ul>
    </section>

    <footer>
        <a href="#" id="back-to-top" class="back-to-top">Back to top</a>
        <p>All rights reserved</p>
        <p>&copy; 2024</p>
</body>
</html>
