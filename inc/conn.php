<?php 
// Initial database connection
$serverName = "localhost"; // Your SSMS Server Name
$databaseName = "mywebsitedb"; 

try {
    $conn = new PDO("sqlsrv:server=$serverName;Database=$databaseName", "", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Helps show detailed SQL errors
} catch (PDOException $e) {
    echo "Connection error: " . $e->getMessage();
}
?>
