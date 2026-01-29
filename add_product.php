<?php

$conn = mysqli_connect("localhost", "root", "", "product_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


$name = $_POST['name'];
$buying_price = $_POST['buying_price'];
$selling_price = $_POST['selling_price'];
$display = isset($_POST['display']) ? 1 : 0;


$sql = "INSERT INTO products (name, buying_price, selling_price, display)
        VALUES ('$name', '$buying_price', '$selling_price', '$display')";

if (mysqli_query($conn, $sql)) {
    echo "Product saved successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);


?>

