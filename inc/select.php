<?php
$sql = "SELECT TOP 1 * FROM users ORDER BY NEWID()";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll();
?>