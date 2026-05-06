<!DOCTYPE html>
<html>
<head>
    <title>EcoTwin | Exit</title>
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
            <a class="nav-link" href="dashboard.php">Live Dashboard</a>
            <a class="nav-link" href="analytics.php">Emissions Model</a>
            <a class="nav-link" href="sensors.php">Sensor Map</a>
            <a class="nav-link" href="database.php">Data Log</a>
            <a class="nav-link active" href="exit.php">Exit</a>
        </nav>

        <div class="sidebar-card">
            <strong>Session closed</strong><br>
            Thank you for using EcoTwin.
        </div>
    </aside>

    <main class="page">
        <section class="hero">
            <span class="eyebrow">Goodbye</span>
            <h1>Session complete.</h1>
            <p class="lead">
                Your latest scenarios are saved locally. Return anytime to continue planning and
                refining the CO2 capture strategy.
            </p>
            <div class="hero-actions">
                <a href="home.php" class="btn btn-primary">Return Home</a>
                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </section>
    </main>
</div>
</body>
</html>
