<?php
include("includes/db.php");

header('Content-Type: application/json; charset=UTF-8');

$rows = [];

if ($conn) {
    $sql = "SELECT reading_time, co2_level, temperature, humidity FROM measure ORDER BY reading_time DESC LIMIT 20";
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
    }
}

echo json_encode(["rows" => $rows]);
