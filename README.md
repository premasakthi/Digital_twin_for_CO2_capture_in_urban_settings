# Digital Twin for CO2 Capture (Urban Settings)

A lightweight PHP dashboard for visualizing CO2 capture metrics in an urban digital twin context.

## Features
- Analytics and sensor views
- Data endpoints for feeds and export
- Shared layout components (header/sidebar)

## Project layout
- `index.php` - landing page
- `dashboard.php`, `analytics.php`, `sensors.php` - primary views
- `sensor_feed.php`, `export.php` - data endpoints
- `database.php` - database helper/configuration
- `includes/` - shared PHP includes
- `script.js`, `style.css` - frontend assets

## Requirements
- PHP 7.4+ (tested with XAMPP)
- Apache (XAMPP recommended)
- MySQL (only if enabled in `includes/db.php`)

## Setup (local)
1. Copy the project into your XAMPP `htdocs` folder.
2. Start Apache (and MySQL if your `db.php` uses it).
3. Open `http://localhost/CO2/` in your browser.

## Configuration
- Update database settings in `includes/db.php` if you use MySQL.
- Adjust UI behavior or endpoints in `script.js` as needed.

## Endpoints
- `sensor_feed.php` - sensor data feed
- `export.php` - export data

## Notes
- This project is intended as a demo dashboard and can be extended with real-time data sources.
