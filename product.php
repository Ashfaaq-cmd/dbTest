<?php
session_start();
$conn = mysqli_connect("127.0.0.1", "root", "admin", "store_db", 3307);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
            text-align: center;
        }
        .product-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        .product {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.1);
            width: 250px;
        }
        img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }
        h2 { font-size: 1.2em; }
        p { font-size: 0.9em; color: #555; }
        .price { font-weight: bold; color: #007BFF; }
    </style>
</head>
<body>
<?php
if(isset($_SESSION["uname"])){
    echo "<h2>Welcome, " . $_SESSION["uname"] . "!</h2>";
} else {
    header('Location: loginExample.php');
    exit;
}
?>
<h1>Available Products</h1>
<div class="product-container">
<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='product'>";
        echo "<img src='images/" . $row['image'] . "' alt='" . $row['name'] . "'>";
        echo "<h2>" . $row['name'] . "</h2>";
        echo "<p class='price'>$" . number_format($row['price'], 2) . "</p>";
        echo "<p>" . $row['description'] . "</p>";
        echo "</div>";
    }
} else {
    echo "<p>No products found.</p>";
}
mysqli_close($conn);
?>
</div>
</body>
</html>