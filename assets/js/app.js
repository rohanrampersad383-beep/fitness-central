document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert');

    alerts.forEach(function (alertBox) {
        setTimeout(function () {
            alertBox.style.opacity = '0';
            alertBox.style.transition = 'opacity 0.4s ease';
        }, 3500);
    });

    renderWeightChart();
});

function renderWeightChart() {
    var chartHost = document.getElementById('weight-chart');
    if (!chartHost) {
        return;
    }

    var rawData = chartHost.getAttribute('data-chart');
    if (!rawData) {
        chartHost.innerHTML = '<p class="chart-empty">Add at least one weight entry to see your progress graph.</p>';
        return;
    }

    var points;
    try {
        points = JSON.parse(rawData);
    } catch (error) {
        chartHost.innerHTML = '<p class="chart-empty">Unable to load chart data.</p>';
        return;
    }

    if (!points || points.length === 0) {
        chartHost.innerHTML = '<p class="chart-empty">Add at least one weight entry to see your progress graph.</p>';
        return;
    }

    if (points.length === 1) {
        chartHost.innerHTML = '<div class="chart-empty"><strong>Only one entry so far.</strong><span>Add more measurements to draw a trend line.</span></div>';
        return;
    }

    var width = 760;
    var height = 320;
    var padding = 34;
    var values = points.map(function (point) {
        return Number(point.weight);
    });
    var minValue = Math.min.apply(null, values);
    var maxValue = Math.max.apply(null, values);
    var range = maxValue - minValue;

    if (range === 0) {
        range = 1;
        minValue = minValue - 0.5;
        maxValue = maxValue + 0.5;
    }

    var stepX = (width - padding * 2) / (points.length - 1);
    var coordinates = points.map(function (point, index) {
        var x = padding + (stepX * index);
        var normalized = (Number(point.weight) - minValue) / range;
        var y = height - padding - (normalized * (height - padding * 2));
        return {
            x: x,
            y: y,
            date: point.date,
            weight: point.weight
        };
    });

    var polyline = '';
    for (var i = 0; i < coordinates.length; i++) {
        polyline += coordinates[i].x + ',' + coordinates[i].y + ' ';
    }

    var firstPoint = coordinates[0];
    var lastPoint = coordinates[coordinates.length - 1];
    var areaPoints = padding + ',' + (height - padding) + ' ' + polyline + (width - padding) + ',' + (height - padding);

    var labels = '';
    for (var j = 0; j < coordinates.length; j++) {
        if (j === 0 || j === coordinates.length - 1 || j % 2 === 0) {
            labels += '<text x="' + coordinates[j].x + '" y="' + (height - 10) + '" text-anchor="middle" class="chart-axis-label">' + escapeHtml(coordinates[j].date) + '</text>';
        }
    }

    var dots = '';
    for (var k = 0; k < coordinates.length; k++) {
        dots += '<circle cx="' + coordinates[k].x + '" cy="' + coordinates[k].y + '" r="5" class="chart-dot"></circle>';
        dots += '<text x="' + coordinates[k].x + '" y="' + (coordinates[k].y - 12) + '" text-anchor="middle" class="chart-value-label">' + escapeHtml(String(coordinates[k].weight)) + ' kg</text>';
    }

    chartHost.innerHTML =
        '<svg viewBox="0 0 ' + width + ' ' + height + '" class="progress-chart" role="img" aria-label="Weight progress chart">' +
            '<defs>' +
                '<linearGradient id="chartFill" x1="0%" y1="0%" x2="0%" y2="100%">' +
                    '<stop offset="0%" stop-color="rgba(249,115,22,0.35)"></stop>' +
                    '<stop offset="100%" stop-color="rgba(249,115,22,0.03)"></stop>' +
                '</linearGradient>' +
            '</defs>' +
            '<line x1="' + padding + '" y1="' + padding + '" x2="' + padding + '" y2="' + (height - padding) + '" class="chart-axis"></line>' +
            '<line x1="' + padding + '" y1="' + (height - padding) + '" x2="' + (width - padding) + '" y2="' + (height - padding) + '" class="chart-axis"></line>' +
            '<polygon points="' + areaPoints + '" fill="url(#chartFill)"></polygon>' +
            '<polyline points="' + polyline + '" class="chart-line"></polyline>' +
            dots +
            labels +
        '</svg>' +
        '<div class="chart-summary">' +
            '<div><span>Start</span><strong>' + escapeHtml(String(firstPoint.weight)) + ' kg</strong></div>' +
            '<div><span>Latest</span><strong>' + escapeHtml(String(lastPoint.weight)) + ' kg</strong></div>' +
        '</div>';
}

function escapeHtml(value) {
    return value
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
