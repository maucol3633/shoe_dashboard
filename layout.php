<!DOCTYPE html>
<html>
<head>
    <title>Shoe Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f8;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            background: #111;
            color: white;
            position: fixed;
            padding-top: 20px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #333;
        }

        .main {
            margin-left: 220px;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            margin: 10px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .title {
            font-size: 22px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>👟 Admin</h2>

    <a href="index.php">Dashboard</a>
    <a href="add_shoe.php">Add Shoe</a>
    <a href="sales.php">Sales</a>
    <a href="reports.php">Reports</a>
    <a href="sales_history.php">Sales History</a>
</div>

<div class="main">