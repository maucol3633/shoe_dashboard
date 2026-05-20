<?php 
include "db.php"; 
include "layout.php";
?>

<div class="title">📊 Dashboard Overview</div>

<!-- STATS GRID -->
<div class="grid">

    <div class="card">
        <h3>Total Shoes</h3>
        <p>
            <?php
            echo $conn->query("SELECT COUNT(*) AS t FROM shoes WHERE is_deleted = 0")
            ->fetch_assoc()['t'];
            ?>
        </p>
    </div>

    <div class="card">
        <h3>Total Stock</h3>
        <p>
            <?php
            echo $conn->query("SELECT SUM(stock) AS s FROM shoes WHERE is_deleted = 0")
            ->fetch_assoc()['s'] ?? 0;
            ?>
        </p>
    </div>

    <div class="card">
        <h3>Total Revenue</h3>
        <p>
            <?php
            $rev = $conn->query("SELECT SUM(total) AS r FROM sales")
            ->fetch_assoc()['r'];
            echo "$".number_format($rev ?? 0,2);
            ?>
        </p>
    </div>

</div>

<!-- INVENTORY TABLE -->
<div class="card">

<h3>👟 Shoe Inventory</h3>

<table width="100%" cellpadding="10" border="0">

<tr>
    <th>Name</th>
    <th>Brand</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM shoes WHERE is_deleted = 0");

while($row = $result->fetch_assoc()){
?>

<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['brand']; ?></td>
    <td>$<?php echo $row['price']; ?></td>
    <td><?php echo $row['stock']; ?></td>

    <td>
        <a href="delete_shoe.php?id=<?php echo $row['id']; ?>" 
           onclick="return confirm('Are you sure you want to delete this shoe?')"
           style="color:red;text-decoration:none;">
           🗑️ Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>

</div>

<?php include "footer.php"; ?>