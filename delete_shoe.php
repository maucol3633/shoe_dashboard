<?php
include "db.php";
include "layout.php";

// Get ID
$id = $_GET['id'];

// Soft delete (NOT permanent delete)
$conn->query("UPDATE shoes SET is_deleted = 1 WHERE id='$id'");

header("Location: index.php");
exit;
?>

<?php include "footer.php"; ?>