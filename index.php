<?php include 'header.php'; ?>

<h2>Welcome to Online Book Store</h2>

<div class="books">
<?php
include 'config.php';
$result = $conn->query("SELECT * FROM books");

while($row = $result->fetch_assoc()) {
    echo "<div class='book'>
            <h3>{$row['title']}</h3>
            <p>Price: ₹{$row['price']}</p>
            <a href='cart.php?id={$row['id']}'>Add to Cart</a>
        </div>";
}
?>
</div>

<?php include 'footer.php'; ?>