<?php

mysqli_report(MYSQLI_REPORT_OFF);

$host = '127.0.0.1';
$username = 'root';
$password = ''; 
$database = 'explore_galgamuwa';
$port = 3307;

$conn = @mysqli_connect($host, $username, $password, $database, $port);

if (!$conn) {
    die("<div style='font-family: Arial; padding: 20px; background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; border-radius: 5px; margin: 20px;'>
            <h3>Database Connection Failed</h3>
            <p><b>Error Details:</b> " . mysqli_connect_error() . "</p>
         </div>");
}
?>