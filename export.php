<?php
include("includes/db.php");

if (!$conn) {
    header("Content-Type: text/plain");
    echo "Database not connected.";
    exit;
}

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=co2_readings.csv");

$output = fopen("php://output", "w");
fputcsv($output, ["reading_time", "co2_level", "temperature", "humidity"]);

$sql = "SELECT reading_time, co2_level, temperature, humidity FROM measure ORDER BY reading_time DESC LIMIT 200";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
}

fclose($output);
?>
