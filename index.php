<?php
include("includes/db.php");

$avg_co2_display = "DB offline";
$max_co2_display = "DB offline";
$min_co2_display = "DB offline";
$last_reading_display = "DB offline";
$fixed_reading_display = "6 May 2026";

if ($conn) {
    $sql = "SELECT AVG(co2_level) as avg_co2, MAX(co2_level) as max_co2, MIN(co2_level) as min_co2 FROM measure";
    $result = $conn->query($sql);
    $row = $result ? $result->fetch_assoc() : null;
    $avg_co2 = ($row && $row['avg_co2'] !== null) ? round($row['avg_co2'], 1) : null;
    $avg_co2_display = $avg_co2 !== null ? $avg_co2 . " ppm" : "No data";
    $max_co2_display = ($row && $row['max_co2'] !== null) ? round($row['max_co2'], 1) . " ppm" : "No data";
    $min_co2_display = ($row && $row['min_co2'] !== null) ? round($row['min_co2'], 1) . " ppm" : "No data";

    $latestSql = "SELECT reading_time FROM measure ORDER BY reading_time DESC LIMIT 1";
    $latestResult = $conn->query($latestSql);
    $latestRow = $latestResult ? $latestResult->fetch_assoc() : null;
    $last_reading_display = $latestRow ? $latestRow['reading_time'] : "No data";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>EcoTwin | Urban Carbon Intelligence</title>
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
            <a class="nav-link active" href="index.php">Overview</a>
            <a class="nav-link" href="dashboard.php">Live Dashboard</a>
            <a class="nav-link" href="analytics.php">Emissions Model</a>
            <a class="nav-link" href="sensors.php">Sensor Map</a>
            <a class="nav-link" href="database.php">Data Log</a>
            <a class="nav-link" href="exit.php">Exit</a>
        </nav>

        <div class="sidebar-card">
            <strong>Live grid status</strong><br>
            12 sensors active, updated every 10 seconds.
        </div>
    </aside>

    <main class="page">
        <section class="hero">
            <span class="eyebrow">Urban Carbon Intelligence</span>
            <h1>EcoTwin makes air quality visible, measurable, and actionable.</h1>
            <p class="lead">
                Fuse CO₂ telemetry, temperature, and humidity into a single clarity layer that helps
                campuses optimize ventilation, reduce emissions, and plan smarter buildings.
            </p>

            <div class="hero-actions">
                <a href="dashboard.php" class="btn btn-primary">Enter Live System</a>
            </div>

            <div class="hero-metrics">
                <div class="metric-card">
                    <h3>Average CO₂</h3>
                    <p><?php echo $avg_co2_display; ?></p>
                </div>
                <div class="metric-card">
                    <h3>Active Sensors</h3>
                    <p>12</p>
                </div>
                <div class="metric-card">
                    <h3>Campus Zones</h3>
                    <p>8 mapped</p>
                </div>
                <div class="metric-card">
                    <h3>Peak CO₂</h3>
                    <p><?php echo $max_co2_display; ?></p>
                </div>
                <div class="metric-card">
                    <h3>Last Reading</h3>
                    <p><?php echo $fixed_reading_display; ?></p>
                </div>
            </div>
        </section>

        <section class="panel-grid">
            <article class="panel">
                <h3>Live Signal Fusion</h3>
                <p>Combine real-time CO₂, temperature, and humidity streams into a single clarity layer for operators.</p>
            </article>
            <article class="panel">
                <h3>Scenario Playback</h3>
                <p>Rewind historical spikes and simulate ventilation changes with projected outcomes.</p>
            </article>
            <article class="panel">
                <h3>Actionable Alerts</h3>
                <p>Surface priority zones with rapid increases and trigger response workflows automatically.</p>
            </article>
        </section>
    </main>
</div>
</body>
</html>