const data = window.ecotwinData || {};

const sectorRanges = {
    transport: document.getElementById('transportRange'),
    power: document.getElementById('powerRange'),
    industry: document.getElementById('industryRange')
};

const sectorValues = {
    transport: document.getElementById('transportValue'),
    power: document.getElementById('powerValue'),
    industry: document.getElementById('industryValue')
};

const sectorTotal = document.getElementById('sectorTotal');
const sectorStatus = document.getElementById('sectorStatus');
const balanceSectors = document.getElementById('balanceSectors');
const captureRange = document.getElementById('captureRange');
const captureValue = document.getElementById('captureValue');
const ventilationRange = document.getElementById('ventilationRange');
const ventilationValue = document.getElementById('ventilationValue');
const trafficRange = document.getElementById('trafficRange');
const trafficValue = document.getElementById('trafficValue');

const baselineCo2El = document.getElementById('baselineCo2');
const projectedCo2El = document.getElementById('projectedCo2');
const reductionValueEl = document.getElementById('reductionValue');
const baselineAqiEl = document.getElementById('baselineAqi');
const projectedAqiEl = document.getElementById('projectedAqi');
const riskBandEl = document.getElementById('riskBand');
const baselineRowCo2 = document.getElementById('baselineRowCo2');
const scenarioTable = document.getElementById('scenarioTable');
const scenarioName = document.getElementById('scenarioName');
const addScenario = document.getElementById('addScenario');
const clearScenarios = document.getElementById('clearScenarios');
const tableFilter = document.getElementById('tableFilter');
const sensorTable = document.getElementById('sensorTable');

const transportEmission = document.getElementById('transportEmission');
const powerEmission = document.getElementById('powerEmission');
const industryEmission = document.getElementById('industryEmission');
const totalEmission = document.getElementById('totalEmission');
const projectedEmission = document.getElementById('projectedEmission');
const emissionReduction = document.getElementById('emissionReduction');
const emissionNote = document.getElementById('emissionNote');

let sectorChart;
let impactChart;

function clamp(value, min, max) {
    return Math.min(Math.max(value, min), max);
}

function computeAqi(co2) {
    if (co2 === null || Number.isNaN(co2)) {
        return { aqi: '--', band: 'No data' };
    }

    const score = Math.round(clamp((co2 - 350) / 5, 0, 200));
    let band = 'Good';
    if (score > 120) band = 'Unhealthy';
    else if (score > 80) band = 'Moderate';
    return { aqi: score, band };
}

function getSectorValues() {
    const transport = Number(sectorRanges.transport?.value || 0);
    const power = Number(sectorRanges.power?.value || 0);
    const industry = Number(sectorRanges.industry?.value || 0);
    return { transport, power, industry, total: transport + power + industry };
}

function getSectorShares() {
    const { transport, power, industry, total } = getSectorValues();
    if (total <= 0) {
        return { transport: 0, power: 0, industry: 0, total: 0 };
    }
    return {
        transport: transport / total,
        power: power / total,
        industry: industry / total,
        total
    };
}

function updateSectorStatus(total) {
    if (!sectorTotal) return;
    const isBalanced = total === 100;
    sectorTotal.textContent = `${total}%`;
    sectorTotal.classList.toggle('warn', !isBalanced);
    if (sectorStatus) {
        sectorStatus.textContent = isBalanced ? 'Baseline mix' : 'Unbalanced mix';
        sectorStatus.classList.toggle('status-warning', !isBalanced);
        sectorStatus.classList.toggle('status-neutral', isBalanced);
    }
}

function computeEmissions(baseline, reductionFactor) {
    if (baseline === null || Number.isNaN(baseline)) return null;

    const baseEmissions = baseline * 0.05;
    const shares = getSectorShares();
    const transport = baseEmissions * shares.transport;
    const power = baseEmissions * shares.power;
    const industry = baseEmissions * shares.industry;
    const projected = baseEmissions * (1 - reductionFactor);

    return {
        baseEmissions,
        transport,
        power,
        industry,
        projected
    };
}

function updateSectorUI() {
    const { transport, power, industry, total } = getSectorValues();

    if (sectorValues.transport) sectorValues.transport.textContent = `${transport}%`;
    if (sectorValues.power) sectorValues.power.textContent = `${power}%`;
    if (sectorValues.industry) sectorValues.industry.textContent = `${industry}%`;
    updateSectorStatus(total);

    if (sectorChart) {
        sectorChart.data.datasets[0].data = [transport, power, industry];
        sectorChart.update();
    }
}

function updateScenario() {
    const baseline = data.lastCo2 ?? data.avgCo2 ?? null;
    const capture = Number(captureRange?.value || 0);
    const ventilation = Number(ventilationRange?.value || 0);
    const traffic = Number(trafficRange?.value || 0);

    if (captureValue) captureValue.textContent = `${capture}%`;
    if (ventilationValue) ventilationValue.textContent = `${ventilation}%`;
    if (trafficValue) trafficValue.textContent = `${traffic}%`;

    if (baseline === null) {
        if (projectedCo2El) projectedCo2El.textContent = '--';
        if (reductionValueEl) reductionValueEl.textContent = '--';
        if (baselineAqiEl) baselineAqiEl.textContent = '--';
        if (projectedAqiEl) projectedAqiEl.textContent = '--';
        if (riskBandEl) riskBandEl.textContent = 'No data';
        if (transportEmission) transportEmission.textContent = '--';
        if (powerEmission) powerEmission.textContent = '--';
        if (industryEmission) industryEmission.textContent = '--';
        if (totalEmission) totalEmission.textContent = '--';
        if (projectedEmission) projectedEmission.textContent = '--';
        if (emissionReduction) emissionReduction.textContent = '--';
        if (emissionNote) emissionNote.textContent = 'No baseline data';
        return;
    }

    const reductionFactor = (capture * 0.6 + ventilation * 0.25 + traffic * 0.15) / 100;
    const projected = Math.max(350, baseline * (1 - reductionFactor));
    const reduction = Math.round(baseline - projected);

    if (projectedCo2El) projectedCo2El.textContent = `${projected.toFixed(0)} ppm`;
    if (reductionValueEl) reductionValueEl.textContent = `${reduction} ppm`;

    const baseAqi = computeAqi(baseline);
    const projectedAqi = computeAqi(projected);
    if (baselineAqiEl) baselineAqiEl.textContent = baseAqi.aqi;
    if (projectedAqiEl) projectedAqiEl.textContent = projectedAqi.aqi;
    if (riskBandEl) riskBandEl.textContent = projectedAqi.band;

    if (impactChart) {
        impactChart.data.datasets[0].data = [baseline, projected];
        impactChart.update();
    }

    const emissions = computeEmissions(baseline, reductionFactor);
    if (emissions) {
        if (transportEmission) transportEmission.textContent = emissions.transport.toFixed(1);
        if (powerEmission) powerEmission.textContent = emissions.power.toFixed(1);
        if (industryEmission) industryEmission.textContent = emissions.industry.toFixed(1);
        if (totalEmission) totalEmission.textContent = emissions.baseEmissions.toFixed(1);
        if (projectedEmission) projectedEmission.textContent = emissions.projected.toFixed(1);
        if (emissionReduction) emissionReduction.textContent = (emissions.baseEmissions - emissions.projected).toFixed(1);
        if (emissionNote) emissionNote.textContent = 'Heuristic model';
    }

    if (scenarioTable) {
        const rowId = 'scenario-active';
        let row = document.getElementById(rowId);
        if (!row) {
            row = document.createElement('tr');
            row.id = rowId;
            scenarioTable.appendChild(row);
        }
        row.innerHTML = `
            <td>Active Scenario</td>
            <td>${capture}%</td>
            <td>${ventilation}%</td>
            <td>${traffic}%</td>
            <td>${projected.toFixed(0)} ppm</td>
            <td>${reduction} ppm reduction</td>
        `;
    }
}

function balanceSectorInputs() {
    const { transport, power, industry, total } = getSectorValues();
    if (total <= 0) return;
    const scale = 100 / total;
    const nextTransport = Math.round(transport * scale);
    const nextPower = Math.round(power * scale);
    const nextIndustry = 100 - nextTransport - nextPower;

    if (sectorRanges.transport) sectorRanges.transport.value = nextTransport;
    if (sectorRanges.power) sectorRanges.power.value = nextPower;
    if (sectorRanges.industry) sectorRanges.industry.value = nextIndustry;
    updateSectorUI();
    updateScenario();
}

function addScenarioRow() {
    if (!scenarioTable) return;
    const baseline = data.lastCo2 ?? data.avgCo2 ?? null;
    if (baseline === null) return;

    const capture = Number(captureRange?.value || 0);
    const ventilation = Number(ventilationRange?.value || 0);
    const traffic = Number(trafficRange?.value || 0);
    const reductionFactor = (capture * 0.6 + ventilation * 0.25 + traffic * 0.15) / 100;
    const projected = Math.max(350, baseline * (1 - reductionFactor));
    const reduction = Math.round(baseline - projected);
    const label = (scenarioName?.value || '').trim() || `Scenario ${scenarioTable.querySelectorAll('tr').length}`;

    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${label}</td>
        <td>${capture}%</td>
        <td>${ventilation}%</td>
        <td>${traffic}%</td>
        <td>${projected.toFixed(0)} ppm</td>
        <td>${reduction} ppm reduction</td>
    `;
    scenarioTable.appendChild(row);
    if (scenarioName) scenarioName.value = '';
}

function clearScenarioRows() {
    if (!scenarioTable) return;
    const rows = scenarioTable.querySelectorAll('tr');
    rows.forEach((row, index) => {
        if (index > 0 && row.id !== 'scenario-active') {
            row.remove();
        }
    });
}

function initCharts() {
    const sectorCtx = document.getElementById('sectorChart');
    if (sectorCtx && window.Chart) {
        const sector = getSectorValues();
        sectorChart = new Chart(sectorCtx, {
            type: 'doughnut',
            data: {
                labels: ['Transport', 'Power', 'Industry'],
                datasets: [{
                    data: [sector.transport, sector.power, sector.industry],
                    backgroundColor: ['#22d3ee', '#f59e0b', '#38bdf8'],
                    borderWidth: 0
                }]
            },
            options: {
                plugins: {
                    legend: {
                        labels: { color: '#94a3b8' }
                    }
                }
            }
        });
    }

    const impactCtx = document.getElementById('impactChart');
    if (impactCtx && window.Chart) {
        const baseline = data.lastCo2 ?? data.avgCo2 ?? 0;
        impactChart = new Chart(impactCtx, {
            type: 'bar',
            data: {
                labels: ['Baseline', 'Projected'],
                datasets: [{
                    label: 'CO₂ (ppm)',
                    data: [baseline, baseline],
                    backgroundColor: ['rgba(148, 163, 184, 0.5)', 'rgba(34, 211, 238, 0.6)']
                }]
            },
            options: {
                plugins: {
                    legend: { labels: { color: '#94a3b8' } }
                },
                scales: {
                    y: {
                        ticks: { color: '#94a3b8' },
                        grid: { color: 'rgba(255,255,255,0.05)' }
                    },
                    x: { ticks: { color: '#94a3b8' }, grid: { display: false } }
                }
            }
        });
    }

    const lineCtx = document.getElementById('co2Trend');
    if (lineCtx && window.Chart) {
        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: data.labels || [],
                datasets: [{
                    label: 'CO₂ trend (ppm)',
                    data: data.values || [],
                    borderColor: '#22d3ee',
                    backgroundColor: 'rgba(34, 211, 238, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.35
                }]
            },
            options: {
                plugins: {
                    legend: { labels: { color: '#94a3b8' } }
                },
                scales: {
                    y: {
                        ticks: { color: '#94a3b8' },
                        grid: { color: 'rgba(255,255,255,0.05)' }
                    },
                    x: { ticks: { color: '#94a3b8' }, grid: { display: false } }
                }
            }
        });
    }
}

function initFilter() {
    if (!tableFilter || !sensorTable) return;

    tableFilter.addEventListener('input', applySensorFilter);
    applySensorFilter();
}

function applySensorFilter() {
    if (!tableFilter || !sensorTable) return;
    const value = tableFilter.value.toLowerCase();
    const rows = sensorTable.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(value) ? '' : 'none';
    });
}

function updateSensorFeed() {
    if (!sensorTable || sensorTable.dataset.live !== 'dashboard') return;
    const tbody = sensorTable.querySelector('tbody');
    if (!tbody) return;

    fetch(`sensor_feed.php?ts=${Date.now()}`)
        .then(response => response.ok ? response.json() : null)
        .then(payload => {
            if (!payload || !Array.isArray(payload.rows)) return;

            if (payload.rows.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4">No readings found.</td></tr>';
                return;
            }

            tbody.innerHTML = payload.rows.map(row => `
                <tr>
                    <td>${row.reading_time}</td>
                    <td>${row.co2_level} ppm</td>
                    <td>${row.temperature} °C</td>
                    <td>${row.humidity} %</td>
                </tr>
            `).join('');

            applySensorFilter();
        })
        .catch(() => {});
}

document.addEventListener('DOMContentLoaded', () => {
    updateSectorUI();
    updateScenario();
    initCharts();
    initFilter();
    updateSensorFeed();
    if (sensorTable && sensorTable.dataset.live === 'dashboard') {
        setInterval(updateSensorFeed, 30000);
    }

    Object.values(sectorRanges).forEach(range => {
        if (range) range.addEventListener('input', updateSectorUI);
    });

    [captureRange, ventilationRange, trafficRange].forEach(range => {
        if (range) range.addEventListener('input', updateScenario);
    });

    if (balanceSectors) balanceSectors.addEventListener('click', balanceSectorInputs);
    if (addScenario) addScenario.addEventListener('click', addScenarioRow);
    if (clearScenarios) clearScenarios.addEventListener('click', clearScenarioRows);

    if (baselineCo2El && data.lastCo2) {
        baselineCo2El.textContent = `${data.lastCo2} ppm`;
    }

    if (baselineRowCo2 && data.lastCo2) {
        baselineRowCo2.textContent = `${data.lastCo2} ppm`;
    }
});
