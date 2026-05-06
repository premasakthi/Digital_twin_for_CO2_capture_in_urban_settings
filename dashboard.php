<?php
include("includes/db.php");

$row = null;

if ($conn) {
    $sql = "SELECT * FROM measure ORDER BY reading_time DESC LIMIT 1";
    $result = $conn->query($sql);
    $row = $result ? $result->fetch_assoc() : null;
}

$co2 = $row ? $row['co2_level'] : null;
$temp = $row ? $row['temperature'] : null;
$humidity = $row ? $row['humidity'] : null;

$dbOk = $conn ? $conn->ping() : false;
$dbStatusText = $dbOk ? "Connected" : "Disconnected";
$dbStatusClass = $dbOk ? "status-normal" : "status-critical";
$fixed_sync_display = "6 May 2026";

$historyLabels = [];
$historyValues = [];
$recentRows = [];

if ($conn) {
    $historySql = "SELECT reading_time, co2_level FROM measure ORDER BY reading_time DESC LIMIT 24";
    $historyResult = $conn->query($historySql);
    $historyRows = [];

    if ($historyResult) {
        while ($historyRow = $historyResult->fetch_assoc()) {
            $historyRows[] = $historyRow;
        }
    }

    $historyRows = array_reverse($historyRows);
    foreach ($historyRows as $historyRow) {
        $historyLabels[] = $historyRow['reading_time'];
        $historyValues[] = (float) $historyRow['co2_level'];
    }

    $recentSql = "SELECT reading_time, co2_level, temperature, humidity FROM measure ORDER BY reading_time DESC LIMIT 20";
    $recentResult = $conn->query($recentSql);
    if ($recentResult) {
        while ($recentRow = $recentResult->fetch_assoc()) {
            $recentRows[] = $recentRow;
        }
    }
}

$avgCo2 = $historyValues ? array_sum($historyValues) / count($historyValues) : null;
$avgCo2Display = $avgCo2 !== null ? round($avgCo2, 1) . " ppm" : "No data";
$lastCo2 = $co2 !== null ? (float) $co2 : null;
$lastCo2Display = $lastCo2 !== null ? $lastCo2 . " ppm" : "--";
$minCo2 = $historyValues ? min($historyValues) : null;
$maxCo2 = $historyValues ? max($historyValues) : null;
$minCo2Display = $minCo2 !== null ? round($minCo2, 1) . " ppm" : "--";
$maxCo2Display = $maxCo2 !== null ? round($maxCo2, 1) . " ppm" : "--";
$trendDelta = count($historyValues) > 1 ? end($historyValues) - $historyValues[0] : null;
$trendDeltaDisplay = $trendDelta !== null ? round($trendDelta, 1) . " ppm" : "--";
$avgTemp = $recentRows ? array_sum(array_column($recentRows, 'temperature')) / count($recentRows) : null;
$avgHumidity = $recentRows ? array_sum(array_column($recentRows, 'humidity')) / count($recentRows) : null;
$avgTempDisplay = $avgTemp !== null ? round($avgTemp, 1) . " °C" : "--";
$avgHumidityDisplay = $avgHumidity !== null ? round($avgHumidity, 1) . " %" : "--";
$anomalyCount = $historyValues ? count(array_filter($historyValues, function ($value) { return $value >= 900; })) : 0;

$sectorDefaults = [
    "transport" => 38,
    "power" => 29,
    "industry" => 33
];

if ($co2 === null) {
    $status = "No data";
    $statusClass = "status-neutral";
    $co2_display = "--";
    $temp_display = "--";
    $humidity_display = "--";
} elseif ($co2 < 600) {
    $status = "Normal";
    $statusClass = "status-normal";
    $co2_display = $co2;
    $temp_display = $temp;
    $humidity_display = $humidity;
} elseif ($co2 < 900) {
    $status = "Warning";
    $statusClass = "status-warning";
    $co2_display = $co2;
    $temp_display = $temp;
    $humidity_display = $humidity;
} else {
    $status = "Critical";
    $statusClass = "status-critical";
    $co2_display = $co2;
    $temp_display = $temp;
    $humidity_display = $humidity;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>EcoTwin Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
            <a class="nav-link active" href="dashboard.php">Live Dashboard</a>
            <a class="nav-link" href="analytics.php">Emissions Model</a>
            <a class="nav-link" href="sensors.php">Sensor Map</a>
            <a class="nav-link" href="database.php">Data Log</a>
            <a class="nav-link" href="exit.php">Exit</a>
        </nav>

        <div class="sidebar-card">
            <strong>Last sync</strong><br>
            <?php echo $fixed_sync_display; ?>
            <div style="margin-top: 10px;">
                <span class="pill <?php echo $dbStatusClass; ?>">DB: <?php echo $dbStatusText; ?></span>
            </div>
        </div>
    </aside>

    <main class="page">
        <div class="page-header">
            <div>
                <span class="eyebrow">Live Monitoring</span>
                <h1>Campus Air Intelligence</h1>
            </div>
            <span class="pill <?php echo $statusClass; ?>">Status: <?php echo $status; ?></span>
        </div>

        <section class="section-block">
            <div class="section-header">
                <div>
                    <span class="eyebrow">IBM Cognos</span>
                    <h2>Executive Dashboard</h2>
                </div>
                <span class="pill status-neutral">Embedded view</span>
            </div>

            <div class="card" style="padding: 12px;">
                <iframe
                    title="IBM Cognos Dashboard"
                    src="https://eu2.ca.analytics.ibm.com/bi/?perspective=dashboard&pathRef=.my_folders%2FBI&action=view&mode=dashboard&subView=model0000019d8fb0889f_00000002&nav_filter=true"
                    style="width: 100%; height: 620px; border: 0;"
                    loading="lazy"
                    allowfullscreen
                ></iframe>
            </div>
        </section>

        <section class="cards">
            <div class="card">
                <h3>CO₂ Level</h3>
                <p><?php echo $co2_display; ?> ppm</p>
            </div>
            <div class="card">
                <h3>Temperature</h3>
                <p><?php echo $temp_display; ?> °C</p>
            </div>
            <div class="card">
                <h3>Humidity</h3>
                <p><?php echo $humidity_display; ?> %</p>
            </div>
            <div class="card">
                <h3>Average CO₂ (24)</h3>
                <p><?php echo $avgCo2Display; ?></p>
            </div>
        </section>

        <section class="cards" style="margin-top: 18px;">
            <div class="card">
                <h3>Peak CO₂ (24)</h3>
                <p><?php echo $maxCo2Display; ?></p>
            </div>
            <div class="card">
                <h3>Low CO₂ (24)</h3>
                <p><?php echo $minCo2Display; ?></p>
            </div>
            <div class="card">
                <h3>24h Delta</h3>
                <p><?php echo $trendDeltaDisplay; ?></p>
            </div>
            <div class="card">
                <h3>Avg Temp (20)</h3>
                <p><?php echo $avgTempDisplay; ?></p>
            </div>
            <div class="card">
                <h3>Avg Humidity (20)</h3>
                <p><?php echo $avgHumidityDisplay; ?></p>
            </div>
        </section>

        <section class="grid-two">
            <div class="card status-panel">
                <h4>System Narrative</h4>
                <p>Telemetry fusion highlights the highest CO₂ levels in the Library and Cafeteria zones. Ventilation response is recommended when the average exceeds 700 ppm.</p>
                <span class="pill <?php echo $statusClass; ?>">Response: <?php echo $status; ?></span>
            </div>
            <div class="data-panel">
                <h4>Operational Snapshot</h4>
                <ul>
                    <li><span>Ventilation:</span> Auto-balanced</li>
                    <li><span>Capture Efficiency:</span> 78%</li>
                    <li><span>Predicted Peak:</span> 15:30</li>
                    <li><span>Active Zones:</span> 8 / 8</li>
                    <li><span>24h Peak:</span> <?php echo $maxCo2Display; ?></li>
                    <li><span>Anomalies:</span> <?php echo $anomalyCount; ?> alerts</li>
                </ul>
            </div>
        </section>

        <section class="section-block">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Emissions Model</span>
                    <h2>Sector Breakdown</h2>
                </div>
                <span class="pill status-neutral" id="sectorStatus">Baseline mix</span>
            </div>

            <div class="grid-two">
                <div class="chart-card">
                    <h4>CO₂ Trend (24 readings)</h4>
                    <div class="chart-wrap">
                        <canvas id="co2Trend" height="220"></canvas>
                    </div>
                </div>
                <div class="chart-card">
                    <h4>Sector Emissions Share</h4>
                    <div class="chart-wrap">
                        <canvas id="sectorChart" height="220"></canvas>
                    </div>
                </div>
                <div class="card">
                    <h4>Adjust Sector Load</h4>
                    <div class="form-grid">
                        <div class="control">
                            <label for="transportRange">Transport (%)</label>
                            <input id="transportRange" class="range" type="range" min="10" max="60" value="<?php echo $sectorDefaults['transport']; ?>">
                            <span class="range-value" id="transportValue"><?php echo $sectorDefaults['transport']; ?>%</span>
                        </div>
                        <div class="control">
                            <label for="powerRange">Power (%)</label>
                            <input id="powerRange" class="range" type="range" min="10" max="60" value="<?php echo $sectorDefaults['power']; ?>">
                            <span class="range-value" id="powerValue"><?php echo $sectorDefaults['power']; ?>%</span>
                        </div>
                        <div class="control">
                            <label for="industryRange">Industry (%)</label>
                            <input id="industryRange" class="range" type="range" min="10" max="60" value="<?php echo $sectorDefaults['industry']; ?>">
                            <span class="range-value" id="industryValue"><?php echo $sectorDefaults['industry']; ?>%</span>
                        </div>
                        <div class="control">
                            <label>Total</label>
                            <span class="range-total" id="sectorTotal">100%</span>
                        </div>
                        <div class="control">
                            <button class="btn btn-secondary" id="balanceSectors" type="button">Balance to 100%</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid-two">
                <div class="card">
                    <h4>Baseline Emissions (tCO2e/day)</h4>
                    <div class="mini-cards">
                        <div class="mini-card">
                            <span>Transport</span>
                            <strong id="transportEmission">--</strong>
                        </div>
                        <div class="mini-card">
                            <span>Power</span>
                            <strong id="powerEmission">--</strong>
                        </div>
                        <div class="mini-card">
                            <span>Industry</span>
                            <strong id="industryEmission">--</strong>
                        </div>
                        <div class="mini-card">
                            <span>Total</span>
                            <strong id="totalEmission">--</strong>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <h4>Projected Emissions (tCO2e/day)</h4>
                    <div class="mini-cards">
                        <div class="mini-card">
                            <span>Projected total</span>
                            <strong id="projectedEmission">--</strong>
                        </div>
                        <div class="mini-card">
                            <span>Reduction</span>
                            <strong id="emissionReduction">--</strong>
                        </div>
                        <div class="mini-card">
                            <span>Notes</span>
                            <strong id="emissionNote">--</strong>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-block">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Capture Strategy</span>
                    <h2>Scenario Simulator</h2>
                </div>
                <span class="pill status-neutral">What-if analysis</span>
            </div>

            <div class="grid-two">
                <div class="card">
                    <h4>Intervention Controls</h4>
                    <div class="form-grid">
                        <div class="control">
                            <label for="captureRange">Capture Efficiency (%)</label>
                            <input id="captureRange" class="range" type="range" min="5" max="80" value="35">
                            <span class="range-value" id="captureValue">35%</span>
                        </div>
                        <div class="control">
                            <label for="ventilationRange">Ventilation Boost (%)</label>
                            <input id="ventilationRange" class="range" type="range" min="0" max="40" value="15">
                            <span class="range-value" id="ventilationValue">15%</span>
                        </div>
                        <div class="control">
                            <label for="trafficRange">Traffic Reduction (%)</label>
                            <input id="trafficRange" class="range" type="range" min="0" max="30" value="10">
                            <span class="range-value" id="trafficValue">10%</span>
                        </div>
                    </div>
                </div>
                <div class="chart-card">
                    <h4>Predicted CO₂ Shift</h4>
                    <div class="impact-grid">
                        <div>
                            <span class="impact-label">Baseline</span>
                            <span class="impact-value" id="baselineCo2"><?php echo $lastCo2Display; ?></span>
                        </div>
                        <div>
                            <span class="impact-label">Projected</span>
                            <span class="impact-value" id="projectedCo2">--</span>
                        </div>
                        <div>
                            <span class="impact-label">Reduction</span>
                            <span class="impact-value" id="reductionValue">--</span>
                        </div>
                    </div>
                    <div class="chart-wrap">
                        <canvas id="impactChart" height="220"></canvas>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-block">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Air Quality Forecast</span>
                    <h2>Impact Prediction</h2>
                </div>
                <span class="pill status-neutral">Model: Heuristic</span>
            </div>

            <div class="cards">
                <div class="card">
                    <h3>Baseline AQ Index</h3>
                    <p id="baselineAqi">--</p>
                </div>
                <div class="card">
                    <h3>Post-Intervention AQI</h3>
                    <p id="projectedAqi">--</p>
                </div>
                <div class="card">
                    <h3>Risk Band</h3>
                    <p id="riskBand">--</p>
                </div>
            </div>
        </section>

        <section class="section-block">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Decision Support</span>
                    <h2>Scenario Comparison</h2>
                </div>
                <span class="pill status-neutral">Planner view</span>
            </div>

            <div class="table-controls table-controls-row">
                <input id="scenarioName" type="text" placeholder="Scenario name (e.g., Peak-hour capture)">
                <button class="btn btn-secondary" id="addScenario" type="button">Add scenario</button>
                <button class="btn btn-secondary" id="clearScenarios" type="button">Clear saved</button>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Scenario</th>
                            <th>Capture %</th>
                            <th>Ventilation %</th>
                            <th>Traffic %</th>
                            <th>Projected CO₂</th>
                            <th>Impact</th>
                        </tr>
                    </thead>
                    <tbody id="scenarioTable">
                        <tr>
                            <td>Baseline</td>
                            <td>0%</td>
                            <td>0%</td>
                            <td>0%</td>
                            <td id="baselineRowCo2"><?php echo $lastCo2Display; ?></td>
                            <td>Current operations</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="section-block">
            <div class="section-header">
                <div>
                    <span class="eyebrow">Sensor Feed</span>
                    <h2>Recent Readings</h2>
                </div>
                <a class="btn btn-secondary" href="export.php">Export CSV</a>
            </div>

            <div class="table-controls">
                <input id="tableFilter" type="text" placeholder="Filter by time or value">
            </div>

            <div class="table-wrap">
                <table class="data-table" id="sensorTable" data-live="dashboard">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>CO₂</th>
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
                            <?php foreach ($recentRows as $recentRow): ?>
                                <tr>
                                    <td><?php echo $recentRow['reading_time']; ?></td>
                                    <td><?php echo $recentRow['co2_level']; ?> ppm</td>
                                    <td><?php echo $recentRow['temperature']; ?> °C</td>
                                    <td><?php echo $recentRow['humidity']; ?> %</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<script>
    window.ecotwinData = {
        labels: <?php echo json_encode($historyLabels); ?>,
        values: <?php echo json_encode($historyValues); ?>,
        lastCo2: <?php echo $lastCo2 !== null ? $lastCo2 : 'null'; ?>,
        avgCo2: <?php echo $avgCo2 !== null ? round($avgCo2, 1) : 'null'; ?>,
        sectorDefaults: <?php echo json_encode($sectorDefaults); ?>
    };
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="script.js"></script>
</body>
</html>