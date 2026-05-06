<?php
include("includes/db.php");

$latest = null;
if ($conn) {
    $sql = "SELECT * FROM measure ORDER BY reading_time DESC LIMIT 1";
    $result = $conn->query($sql);
    $latest = $result ? $result->fetch_assoc() : null;
}

$recentRows = [];
if ($conn) {
    $recentSql = "SELECT reading_time, co2_level, temperature, humidity FROM measure ORDER BY reading_time DESC LIMIT 6";
    $recentResult = $conn->query($recentSql);
    if ($recentResult) {
        while ($recentRow = $recentResult->fetch_assoc()) {
            $recentRows[] = $recentRow;
        }
    }
}

$co2 = $latest ? (float) $latest['co2_level'] : null;
$co2Status = $co2 === null ? "No data" : ($co2 < 600 ? "Normal" : ($co2 < 900 ? "Warning" : "Critical"));
$co2Class = $co2 === null ? "status-neutral" : ($co2 < 600 ? "status-normal" : ($co2 < 900 ? "status-warning" : "status-critical"));

$zones = [
    ["name" => "Library", "status" => "Warning"],
    ["name" => "Cafeteria", "status" => "Critical"],
    ["name" => "Engineering", "status" => "Normal"],
    ["name" => "Dorms", "status" => "Normal"],
    ["name" => "Gym", "status" => "Warning"],
    ["name" => "Admin", "status" => "Normal"],
    ["name" => "Parking", "status" => "Warning"],
    ["name" => "Greenhouse", "status" => "Normal"],
    ["name" => "Auditorium", "status" => "Warning"],
    ["name" => "Research Lab", "status" => "Critical"],
    ["name" => "Transit Hub", "status" => "Warning"],
    ["name" => "Rooftop", "status" => "Normal"]
];

$zoneCounts = ["Normal" => 0, "Warning" => 0, "Critical" => 0];
foreach ($zones as $zone) {
    if (isset($zoneCounts[$zone['status']])) {
        $zoneCounts[$zone['status']]++;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>EcoTwin | Sensor Map</title>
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
            <a class="nav-link active" href="sensors.php">Sensor Map</a>
            <a class="nav-link" href="database.php">Data Log</a>
            <a class="nav-link" href="exit.php">Exit</a>
        </nav>

        <div class="sidebar-card">
            <strong>Live sensor pulse</strong><br>
            Latest CO2: <?php echo $co2 !== null ? $co2 . " ppm" : "--"; ?>
            <div style="margin-top: 10px;">
                <span class="pill <?php echo $co2Class; ?>">Status: <?php echo $co2Status; ?></span>
            </div>
        </div>
    </aside>

    <main class="page">
        <div class="page-header">
            <div>
                <span class="eyebrow">Field Sensors</span>
                <h1>Sensor Map</h1>
            </div>
            <span class="pill status-neutral">Simulated zones</span>
        </div>

        <section class="grid-two">
            <div class="card">
                <h4>Campus Grid</h4>
                <div class="sensor-grid">
                    <?php foreach ($zones as $zone): ?>
                        <?php
                            $zoneClass = $zone['status'] === 'Critical' ? 'status-critical' : ($zone['status'] === 'Warning' ? 'status-warning' : 'status-normal');
                        ?>
                        <div class="sensor-tile">
                            <span><?php echo $zone['name']; ?></span>
                            <span class="pill <?php echo $zoneClass; ?>"><?php echo $zone['status']; ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="card">
                <h4>Deployment Notes</h4>
                <p class="lead">Attach zone metadata, GPS coordinates, and device health metrics here. This simulated map helps planners visualize hotspots before installing capture equipment.</p>
                <div class="mini-cards" style="margin-top: 16px;">
                    <div class="mini-card">
                        <span>Active sensors</span>
                        <strong>12</strong>
                    </div>
                    <div class="mini-card">
                        <span>Alerts today</span>
                        <strong>4</strong>
                    </div>
                    <div class="mini-card">
                        <span>Avg uptime</span>
                        <strong>98%</strong>
                    </div>
                    <div class="mini-card">
                        <span>Coverage</span>
                        <strong>8 zones</strong>
                    </div>
                    <div class="mini-card">
                        <span>Normal zones</span>
                        <strong><?php echo $zoneCounts['Normal']; ?></strong>
                    </div>
                    <div class="mini-card">
                        <span>Warning zones</span>
                        <strong><?php echo $zoneCounts['Warning']; ?></strong>
                    </div>
                    <div class="mini-card">
                        <span>Critical zones</span>
                        <strong><?php echo $zoneCounts['Critical']; ?></strong>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-block">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Recent Sensor Feed</span>
                    <h2>Latest Readings</h2>
                </div>
                <span class="pill status-neutral">Last 6 updates</span>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>CO2</th>
                            <th>Temp</th>
                            <th>Humidity</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($recentRows) === 0): ?>
                            <tr>
                                <td colspan="4">No readings found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentRows as $row): ?>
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
</body>
</html>
