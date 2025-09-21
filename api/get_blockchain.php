<?php
include "config.php";

$sql = "SELECT * FROM blockchain ORDER BY block_id ASC";
$result = $conn->query($sql);

$blocks = [];
while ($row = $result->fetch_assoc()) {
    $blocks[] = $row;
}

echo json_encode($blocks);
?>
