<?php
include "db.php"; 
include "layout.php";

$message = "";

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $type = $_POST['type'];
    $style = $_POST['style'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $sql = "INSERT INTO shoes (name, brand, type, style, price, stock)
            VALUES ('$name', '$brand', '$type', '$style', '$price', '$stock')";

    if ($conn->query($sql)) {
        $message = "👟 Shoe added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<div class="card">
    <h2>➕ Add New Shoe</h2>

    <?php if ($message) echo "<p><b>$message</b></p>"; ?>

    <form method="POST">

        <input type="text" name="name" placeholder="Shoe Name" required><br><br>

        <input type="text" name="brand" placeholder="Brand (Nike, Adidas, etc)" required><br><br>

        <input type="text" name="type" placeholder="Type (Sneaker, Boot)" required><br><br>

        <input type="text" name="style" placeholder="Style (Casual, Sport)" required><br><br>

        <input type="number" step="0.01" name="price" placeholder="Price" required><br><br>

        <input type="number" name="stock" placeholder="Stock Quantity" required><br><br>

        <button type="submit" name="submit">Add Shoe</button>

    </form>

    <br>
    <a href="index.php">⬅ Back to Dashboard</a>
</div>

<?php include "footer.php"; ?>