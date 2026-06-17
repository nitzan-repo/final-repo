<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


$host     = 'final-rds-nitzan.cx248m4we6k7.us-east-1.rds.amazonaws.com';
$user     = 'admin';
$password = 'Flotz2003';
$dbname   = 'security';

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("<h1>Database Connection Failed</h1><p>" . mysqli_connect_error() . "</p>");
}

$sql = "SELECT id, email, pass, date_add FROM breached";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("<h1>Query Error</h1><p>" . mysqli_error($conn) . "</p>");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hello DevOps Class</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #0073e6; color: white; }
        tr:hover { background-color: #f5f5f5; }
    </style>
</head>
<body>

    <h1>Breached</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Email</th>
            <th>Password</th>
            <th>Date Added</th>
        </tr>

        <?php
        while ($row = mysqli_fetch_array($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>" . htmlspecialchars($row['pass']) . "</td>";
            echo "<td>" . htmlspecialchars($row['date_add']) . "</td>";
            echo "</tr>";
        }
        
        mysqli_close($conn);
        ?>
    </table>

</body>
</html>
