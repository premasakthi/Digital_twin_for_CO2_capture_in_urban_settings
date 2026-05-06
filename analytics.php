<?php
include("includes/db.php");

$historyLabels = [];
$historyValues = [];
$historyMinValues = [];
$historyMaxValues = [];
$dailyRows = [];
$weeklyAvg = null;
$weeklyMin = null;
$weeklyMax = null;
$sectorTotals = [
    "transport" => 38,
    "power" => 29,
    "industry" => 33
];

if ($conn) {
    $historySql = "SELECT DATE(reading_time) as day, AVG(co2_level) as avg_co2, MIN(co2_level) as min_co2, MAX(co2_level) as max_co2 FROM measure GROUP BY DATE(reading_time) ORDER BY day DESC LIMIT 7";
    $historyResult = $conn->query($historySql);
    $historyRows = [];

    if ($historyResult) {
        while ($historyRow = $historyResult->fetch_assoc()) {
            $historyRows[] = $historyRow;
        }
    }

    $historyRows = array_reverse($historyRows);
    foreach ($historyRows as $historyRow) {
        $historyLabels[] = $historyRow['day'];
        $historyValues[] = $historyRow['avg_co2'] !== null ? round($historyRow['avg_co2'], 1) : 0;
        $historyMinValues[] = $historyRow['min_co2'] !== null ? round($historyRow['min_co2'], 1) : 0;
        $historyMaxValues[] = $historyRow['max_co2'] !== null ? round($historyRow['max_co2'], 1) : 0;
        $dailyRows[] = $historyRow;
    }

    if ($historyValues) {
        $weeklyAvg = round(array_sum($historyValues) / count($historyValues), 1);
        $weeklyMin = min($historyMinValues);
        $weeklyMax = max($historyMaxValues);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>EcoTwin | Emissions Model</title>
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
            <a class="nav-link active" href="analytics.php">Emissions Model</a>
            <a class="nav-link" href="sensors.php">Sensor Map</a>
            <a class="nav-link" href="database.php">Data Log</a>
            <a class="nav-link" href="exit.php">Exit</a>
        </nav>

        <div class="sidebar-card">
            <strong>Scenario builder</strong><br>
            Adjust sector baselines and review the last 7-day CO2 averages.
        </div>
    </aside>

    <main class="page">
        <div class="page-header">
            <div>
                <span class="eyebrow">Modeling Studio</span>
                <h1>Emissions Model</h1>
            </div>
            <span class="pill status-neutral">Last 7 days</span>
        </div>

        <section class="cards">
            <div class="card">
                <h3>Transport Share</h3>
                <p><?php echo $sectorTotals['transport']; ?>%</p>
            </div>
            <div class="card">
                <h3>Power Share</h3>
                <p><?php echo $sectorTotals['power']; ?>%</p>
            </div>
            <div class="card">
                <h3>Industry Share</h3>
                <p><?php echo $sectorTotals['industry']; ?>%</p>
            </div>
            <div class="card">
                <h3>Weekly Avg</h3>
                <p><?php echo $weeklyAvg !== null ? $weeklyAvg . " ppm" : "--"; ?></p>
            </div>
            <div class="card">
                <h3>Weekly Peak</h3>
                <p><?php echo $weeklyMax !== null ? $weeklyMax . " ppm" : "--"; ?></p>
            </div>
        </section>

        <section class="grid-two">
            <div class="chart-card">
                <h4>CO2 Daily Average</h4>
                <div class="chart-wrap">
                    <canvas id="dailyTrend" height="220"></canvas>
                </div>
            </div>
            <div class="card">
                <h4>Model Notes</h4>
                <p class="lead">Use this page to calibrate the sector mix and evaluate the daily CO2 baseline before applying capture scenarios. Integrate real transport counts or power grid data when available.</p>
            </div>
        </section>

        <section class="section-block">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Assumptions</span>
                    <h2>Baseline Factors</h2>
                </div>
                <span class="pill status-neutral">Editable</span>
            </div>
            <div class="grid-two">
                <div class="card">
                    <h4>Sector coefficients</h4>
                    <div class="mini-cards">
                        <div class="mini-card">
                            <span>Transport</span>
                            <strong>1.2</strong>
                        </div>
                        <div class="mini-card">
                            <span>Power</span>
                            <strong>0.9</strong>
                        </div>
                        <div class="mini-card">
                            <span>Industry</span>
                            <strong>1.1</strong>
                        </div>
                        <div class="mini-card">
                            <span>Urban Density</span>
                            <strong>0.8</strong>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <h4>Planned datasets</h4>
                    <div class="mini-cards">
                        <div class="mini-card">
                            <span>Transit counts</span>
                            <strong>Queued</strong>
                        </div>
                        <div class="mini-card">
                            <span>Grid mix</span>
                            <strong>Queued</strong>
                        </div>
                        <div class="mini-card">
                            <span>Industrial load</span>
                            <strong>Queued</strong>
                        </div>
                        <div class="mini-card">
                            <span>Weather data</span>
                            <strong>Connected</strong>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
</div>

<script>
    window.ecotwinAnalytics = {
        labels: <?php echo json_encode($historyLabels); ?>,
        values: <?php echo json_encode($historyValues); ?>,
        mins: <?php echo json_encode($historyMinValues); ?>,
        maxs: <?php echo json_encode($historyMaxValues); ?>
    };
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const analytics = window.ecotwinAnalytics || { labels: [], values: [] };
    const ctx = document.getElementById('dailyTrend');
    if (ctx && window.Chart) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: analytics.labels,
                datasets: [{
                    label: 'Daily average CO2 (ppm)',
                    data: analytics.values,
                    borderColor: '#ff7a4e',
                    backgroundColor: 'rgba(255, 122, 78, 0.15)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.35
                }, {
                    label: 'Daily min CO2 (ppm)',
                    data: analytics.mins,
                    borderColor: '#35d0c4',
                    backgroundColor: 'rgba(53, 208, 196, 0.1)',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.35
                }, {
                    label: 'Daily max CO2 (ppm)',
                    data: analytics.maxs,
                    borderColor: '#4f7cff',
                    backgroundColor: 'rgba(79, 124, 255, 0.1)',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.35
                }]
            },
            options: {
                plugins: {
                    legend: { labels: { color: '#9aa6bf' } }
                },
                scales: {
                    y: { ticks: { color: '#9aa6bf' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    x: { ticks: { color: '#9aa6bf' }, grid: { display: false } }
                }
            }
        });
    }
</script>
</body>
</html>
