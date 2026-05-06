<?php
include("includes/db.php");

$avg_co2_display = "DB offline";
$last_reading_display = "DB offline";
$fixed_sync_display = "6 May 2026";

if ($conn) {
    $sql = "SELECT AVG(co2_level) as avg_co2 FROM measure";
    $result = $conn->query($sql);
    $row = $result ? $result->fetch_assoc() : null;
    $avg_co2 = ($row && $row['avg_co2'] !== null) ? round($row['avg_co2'], 1) : null;
    $avg_co2_display = $avg_co2 !== null ? $avg_co2 . " ppm" : "No data";

    $latestSql = "SELECT reading_time FROM measure ORDER BY reading_time DESC LIMIT 1";
    $latestResult = $conn->query($latestSql);
    $latestRow = $latestResult ? $latestResult->fetch_assoc() : null;
    $last_reading_display = $latestRow ? $latestRow['reading_time'] : "No data";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>EcoTwin | Home</title>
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
            <a class="nav-link active" href="home.php">Home</a>
            <a class="nav-link" href="index.php">Enter Platform</a>
        </nav>

        <div class="sidebar-card">
            <strong>System pulse</strong><br>
            Last sync: <?php echo $fixed_sync_display; ?>
        </div>
    </aside>

    <main class="page">
        <section class="hero">
            <span class="eyebrow">Urban Carbon Intelligence</span>
            <h1>Welcome to EcoTwin.</h1>
            <p class="lead">
                Build digital twins of urban CO2 flow, test capture strategies, and compare outcomes
                before investing in physical infrastructure.
            </p>

            <div class="hero-actions">
                <a href="index.php" class="btn btn-primary">Enter Platform</a>
                <a href="dashboard.php" class="btn btn-secondary">Jump to Dashboard</a>
            </div>

            <div class="hero-metrics">
                <div class="metric-card">
                    <h3>Average CO2</h3>
                    <p><?php echo $avg_co2_display; ?></p>
                </div>
                <div class="metric-card">
                    <h3>Active Sensors</h3>
                    <p>12</p>
                </div>
                <div class="metric-card">
                    <h3>Planner Scenarios</h3>
                    <p>6 saved</p>
                </div>
            </div>
        </section>

        <section class="panel-grid">
            <article class="panel">
                <h3>Model Emissions</h3>
                <p>Simulate transport, power, and industry contributions with adjustable baselines.</p>
            </article>
            <article class="panel">
                <h3>Test Capture Plans</h3>
                <p>Compare ventilation boosts, capture efficiency, and traffic reduction scenarios.</p>
            </article>
            <article class="panel">
                <h3>Predict Air Quality</h3>
                <p>Translate CO2 shifts into AQI outcomes and health risk bands.</p>
            </article>
        </section>
    </main>
</div>
</body>
</html>
