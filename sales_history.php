<?php
include "db.php";
include "layout.php";
?>

<div class="card">
<h2>📜 Sales History</h2>
</div>

<div class="card">

<table width="100%" cellpadding="10">

<tr>
    <th>Shoe</th>
    <th>Qty</th>
    <th>Total</th>
    <th>Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
$result = $conn->query("
SELECT 
sales.id,
sales.quantity,
sales.total,
sales.created_at,
sales.status,
shoes.name,
shoes.brand
FROM sales
JOIN shoes ON sales.shoe_id = shoes.id
ORDER BY sales.id DESC
");

while($row = $result->fetch_assoc()){
?>

<tr>

    <td><?php echo $row['brand']." - ".$row['name']; ?></td>
    <td><?php echo $row['quantity']; ?></td>
    <td>$<?php echo number_format($row['total'],2); ?></td>

    <td>
    <?php
    echo date("m/d/Y h:i A", strtotime($row['created_at']));
    ?>
    </td>

    <td>
        <?php 
        if($row['status'] == "void"){
            echo "<span style='color:red;'>VOID</span>";
        } else {
            echo "<span style='color:green;'>COMPLETED</span>";
        }
        ?>
    </td>

    <td>
        <?php if($row['status'] != "void"){ ?>
        <a href="void_sale.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Void this sale?')"
           style="color:red;text-decoration:none;">
           ❌ Void
        </a>
        <?php } ?>
    </td>

</tr>

<?php } ?>

</table>

</div>

<?php include "footer.php"; ?>