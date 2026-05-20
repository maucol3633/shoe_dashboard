<?php
include "db.php";

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $conn->query("UPDATE sales SET status='void' WHERE id='$id'");
}

header("Location: sales_history.php");
exit;
?>