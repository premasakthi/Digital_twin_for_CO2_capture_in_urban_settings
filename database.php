<?php
include("includes/db.php");

$rows = [];
$dbOk = $conn ? $conn->ping() : false;
$dbStatusText = $dbOk ? "Connected" : "Disconnected";
$dbStatusClass = $dbOk ? "status-normal" : "status-critical";
$avgCo2 = null;
$maxCo2 = null;
$minCo2 = null;
$latestTime = null;

if ($conn) {
    $sql = "SELECT reading_time, co2_level, temperature, humidity FROM measure ORDER BY reading_time DESC LIMIT 200";
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
    }
}

if ($rows) {
    $co2Values = array_column($rows, 'co2_level');
    $avgCo2 = round(array_sum($co2Values) / count($co2Values), 1);
    $maxCo2 = max($co2Values);
    $minCo2 = min($co2Values);
    $latestTime = $rows[0]['reading_time'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>EcoTwin | Data Log</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="30">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@400;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="bg-orb orb-1"></div>
<div class="bg-orb orb-2"></div>
<div class="bg-orb orb-3"></div>

<div class="shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">E</div>
            EcoTwin
        </div>

        <nav class="nav-group">
            <a class="nav-link" href="home.php">Home</a>
            <a class="nav-link" href="index.php">Overview</a>
            <a class="nav-link" href="dashboard.php">Live Dashboard</a>
            <a class="nav-link" href="analytics.php">Emissions Model</a>
            <a class="nav-link" href="sensors.php">Sensor Map</a>
            <a class="nav-link active" href="database.php">Data Log</a>
            <a class="nav-link" href="exit.php">Exit</a>
        </nav>

        <div class="sidebar-card">
            <strong>Database status</strong><br>
            <div style="margin-top: 10px;">
                <span class="pill <?php echo $dbStatusClass; ?>">DB: <?php echo $dbStatusText; ?></span>
            </div>
        </div>
    </aside>

    <main class="page">
        <div class="page-header">
            <div>
                <span class="eyebrow">Data Lake</span>
                <h1>Sensor Data Log</h1>
            </div>
            <a class="btn btn-secondary" href="export.php">Export CSV</a>
        </div>

        <section class="cards">
            <div class="card">
                <h3>Latest Reading</h3>
                <p><?php echo $latestTime ? $latestTime : "--"; ?></p>
            </div>
            <div class="card">
                <h3>Average CO2</h3>
                <p><?php echo $avgCo2 !== null ? $avgCo2 . " ppm" : "--"; ?></p>
            </div>
            <div class="card">
                <h3>Peak CO2</h3>
                <p><?php echo $maxCo2 !== null ? $maxCo2 . " ppm" : "--"; ?></p>
            </div>
            <div class="card">
                <h3>Low CO2</h3>
                <p><?php echo $minCo2 !== null ? $minCo2 . " ppm" : "--"; ?></p>
            </div>
        </section>

        <section class="section-block">
            <div class="table-controls">
                <input id="tableFilter" type="text" placeholder="Filter by time, CO2, or temperature">
            </div>

            <div class="table-wrap">
                <table class="data-table" id="sensorTable">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>CO2</th>
                            <th>Temp</th>
                            <th>Humidity</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($rows) === 0): ?>
                            <tr>
                                <td colspan="4">No readings found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($rows as $row): ?>
                                <tr>
                                    <td><?php echo $row['reading_time']; ?></td>
                                    <td><?php echo $row['co2_level']; ?> ppm</td>
                                    <td><?php echo $row['temperature']; ?> °C</td>
                                    <td><?php echo $row['humidity']; ?> %</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<script src="script.js"></script>
</body>
</html>
