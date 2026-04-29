<?php
session_start();

if(isset($_GET['id'])) {
    $_SESSION['cart'][] = $_GET['id'];
}

echo "<h2>Your Cart</h2>";

if(!empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $id) {
        echo "Book ID: $id <br>";
    }
} else {
    echo "Cart is empty";
}
?>