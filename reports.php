<?php
include "db.php"; 
include "layout.php";

// TOTAL REVENUE
$totalRevenueQuery = $conn->query("
SELECT SUM(total) AS total
FROM sales
WHERE status != 'void'
");

$totalRevenue = $totalRevenueQuery->fetch_assoc()['total'] ?? 0;

// TOTAL UNITS SOLD
$totalUnitsQuery = $conn->query("
SELECT SUM(quantity) AS qty
FROM sales
WHERE status != 'void'
");

$totalUnits = $totalUnitsQuery->fetch_assoc()['qty'] ?? 0;

// TOP SELLING SHOE
$topShoeQuery = $conn->query("
SELECT shoes.name, SUM(sales.quantity) AS total_sold
FROM sales
JOIN shoes ON sales.shoe_id = shoes.id
WHERE sales.status != 'void'
GROUP BY shoes.name
ORDER BY total_sold DESC
LIMIT 1
");

$topShoe = $topShoeQuery->fetch_assoc();
?>

<div class="card">

<h2>📊 Sales Reports</h2>

</div>

<div class="card">
Total Revenue:
<br>
<span style="font-size:22px;font-weight:bold;">
$<?php echo number_format($totalRevenue,2); ?>
</span>
</div>

<div class="card">
Total Units Sold:
<br>
<span style="font-size:22px;font-weight:bold;">
<?php echo $totalUnits; ?>
</span>
</div>

<div class="card">
Top Selling Shoe:
<br>
<span style="font-size:22px;font-weight:bold;">
<?php echo $topShoe['name'] ?? 'No sales yet'; ?>
</span>
</div>

<?php include "footer.php"; ?>