/**
 * ==========================================================================
 * CHART-INIT.JS - Chart.js Initialization Helpers
 * Project: Lapak Pedagang Desa Pangkalan
 * Description: Helper functions for creating and configuring Chart.js charts
 *              with theme-matching colors (greens, golds), Rupiah formatting,
 *              and responsive options.
 * Dependency: Chart.js v3+ (loaded via CDN)
 * ==========================================================================
 */

'use strict';

/**
 * --------------------------------------------------------------------------
 * 1. Theme Color Palette for Charts
 * --------------------------------------------------------------------------
 * Color arrays that match the project's green/gold/amber theme.
 */
var ChartColors = {
    /** Primary green shades */
    primary: '#1a5632',
    primaryLight: '#2a7a4a',
    primaryDark: '#0f3d22',

    /** Accent gold/amber shades */
    accent: '#c9a84c',
    accentLight: '#ddc06e',
    accentDark: '#b08e30',

    /** Semantic colors */
    success: '#198754',
    danger: '#dc3545',
    warning: '#ffc107',
    info: '#0dcaf0',
    gray: '#6c757d',

    /**
     * Ordered palette for multi-data charts.
     * Alternates between greens and golds for visual variety.
     */
    palette: [
        '#1a5632', // dark green
        '#c9a84c', // gold
        '#2a7a4a', // medium green
        '#b08e30', // dark gold
        '#198754', // bootstrap green
        '#ddc06e', // light gold
        '#0f3d22', // very dark green
        '#e8d48b', // pale gold
        '#3a9d5e', // light green
        '#a0893a'  // brown gold
    ],

    /**
     * Transparent versions for background fills.
     * Useful for area charts and bar chart fills.
     */
    paletteAlpha: [
        'rgba(26, 86, 50, 0.6)',
        'rgba(201, 168, 76, 0.6)',
        'rgba(42, 122, 74, 0.6)',
        'rgba(176, 142, 48, 0.6)',
        'rgba(25, 135, 84, 0.6)',
        'rgba(221, 192, 110, 0.6)',
        'rgba(15, 61, 34, 0.6)',
        'rgba(232, 212, 139, 0.6)',
        'rgba(58, 157, 94, 0.6)',
        'rgba(160, 137, 58, 0.6)'
    ],

    /**
     * Slot status colors for doughnut/pie charts.
     */
    slotStatus: {
        available: '#28a745',
        occupied: '#dc3545',
        reserved: '#ffc107',
        maintenance: '#6c757d'
    }
};

/**
 * --------------------------------------------------------------------------
 * 2. Rupiah Formatter for Chart Labels
 * --------------------------------------------------------------------------
 * Formats a number value into Indonesian Rupiah string.
 *
 * @param {number} value - The numeric value to format
 * @param {boolean} [abbreviated=false] - If true, abbreviate large numbers (e.g., 1.5jt)
 * @returns {string} Formatted Rupiah string
 */
function formatChartRupiah(value, abbreviated) {
    if (typeof value !== 'number' || isNaN(value)) return 'Rp 0';

    if (abbreviated) {
        if (value >= 1000000000) {
            return 'Rp ' + (value / 1000000000).toFixed(1) + 'M';
        } else if (value >= 1000000) {
            return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
        } else if (value >= 1000) {
            return 'Rp ' + (value / 1000).toFixed(0) + 'rb';
        }
    }

    return 'Rp ' + value.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

/**
 * --------------------------------------------------------------------------
 * 3. Responsive Chart Default Options
 * --------------------------------------------------------------------------
 * Base configuration options shared by all charts.
 */
var chartDefaultOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom',
            labels: {
                padding: 20,
                usePointStyle: true,
                pointStyleWidth: 12,
                font: {
                    family: "'Segoe UI', system-ui, sans-serif",
                    size: 12
                },
                color: '#343a40'
            }
        },
        tooltip: {
            backgroundColor: 'rgba(27, 42, 56, 0.9)',
            titleFont: {
                family: "'Segoe UI', system-ui, sans-serif",
                size: 13,
                weight: '600'
            },
            bodyFont: {
                family: "'Segoe UI', system-ui, sans-serif",
                size: 12
            },
            padding: 12,
            cornerRadius: 8,
            displayColors: true,
            boxPadding: 4
        }
    }
};

/**
 * --------------------------------------------------------------------------
 * 4. Create Bar Chart (Monthly Income)
 * --------------------------------------------------------------------------
 * Creates a vertical bar chart for displaying monthly income/revenue data.
 *
 * @param {string} canvasId - The ID of the canvas element
 * @param {Object} config - Configuration object
 * @param {string[]} config.labels - Array of month labels (e.g., ['Jan', 'Feb', ...])
 * @param {number[]} config.data - Array of income values
 * @param {string} [config.label='Pendapatan'] - Dataset label
 * @param {string} [config.color] - Bar color (defaults to primary green)
 * @param {boolean} [config.showValues=false] - Show values on top of bars
 * @returns {Chart|null} Chart.js instance or null if canvas not found
 */
function createBarChart(canvasId, config) {
    var canvas = document.getElementById(canvasId);
    if (!canvas) {
        console.warn('Chart canvas not found: #' + canvasId);
        return null;
    }

    var ctx = canvas.getContext('2d');
    var barColor = config.color || ChartColors.primary;
    var barColorAlpha = config.color
        ? config.color.replace(')', ', 0.8)').replace('rgb(', 'rgba(')
        : 'rgba(26, 86, 50, 0.8)';

    // Create gradient fill
    var gradient = ctx.createLinearGradient(0, 0, 0, canvas.parentElement.clientHeight || 300);
    gradient.addColorStop(0, barColor);
    gradient.addColorStop(1, barColorAlpha);

    var chartConfig = {
        type: 'bar',
        data: {
            labels: config.labels || [],
            datasets: [{
                label: config.label || 'Pendapatan',
                data: config.data || [],
                backgroundColor: gradient,
                borderColor: barColor,
                borderWidth: 1,
                borderRadius: 6,
                borderSkipped: false,
                maxBarThickness: 50
            }]
        },
        options: Object.assign({}, chartDefaultOptions, {
            plugins: Object.assign({}, chartDefaultOptions.plugins, {
                legend: {
                    display: false
                },
                tooltip: Object.assign({}, chartDefaultOptions.plugins.tooltip, {
                    callbacks: {
                        label: function (context) {
                            return formatChartRupiah(context.parsed.y);
                        }
                    }
                })
            }),
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: "'Segoe UI', system-ui, sans-serif",
                            size: 11
                        },
                        color: '#6c757d'
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: "'Segoe UI', system-ui, sans-serif",
                            size: 11
                        },
                        color: '#6c757d',
                        callback: function (value) {
                            return formatChartRupiah(value, true);
                        },
                        maxTicksLimit: 6
                    }
                }
            }
        })
    };

    // Add datalabels plugin config if showValues is true
    if (config.showValues) {
        chartConfig.options.plugins.datalabels = {
            anchor: 'end',
            align: 'top',
            formatter: function (value) {
                return formatChartRupiah(value, true);
            },
            font: {
                size: 10,
                weight: '600',
                family: "'Segoe UI', system-ui, sans-serif"
            },
            color: ChartColors.primary
        };
    }

    return new Chart(ctx, chartConfig);
}

/**
 * --------------------------------------------------------------------------
 * 5. Create Doughnut Chart (Slot Occupancy)
 * --------------------------------------------------------------------------
 * Creates a doughnut chart for displaying slot occupancy or distribution data.
 *
 * @param {string} canvasId - The ID of the canvas element
 * @param {Object} config - Configuration object
 * @param {string[]} config.labels - Array of status labels (e.g., ['Tersedia', 'Terisi', ...])
 * @param {number[]} config.data - Array of count values
 * @param {string[]} [config.colors] - Array of colors (defaults to slot status colors)
 * @param {string} [config.centerText] - Text to display in center (optional)
 * @returns {Chart|null} Chart.js instance or null if canvas not found
 */
function createDoughnutChart(canvasId, config) {
    var canvas = document.getElementById(canvasId);
    if (!canvas) {
        console.warn('Chart canvas not found: #' + canvasId);
        return null;
    }

    var ctx = canvas.getContext('2d');

    // Default colors match slot statuses
    var defaultColors = [
        ChartColors.slotStatus.available,
        ChartColors.slotStatus.occupied,
        ChartColors.slotStatus.reserved,
        ChartColors.slotStatus.maintenance
    ];

    var colors = config.colors || defaultColors.slice(0, config.data.length);

    var chartConfig = {
        type: 'doughnut',
        data: {
            labels: config.labels || [],
            datasets: [{
                data: config.data || [],
                backgroundColor: colors,
                borderColor: '#ffffff',
                borderWidth: 3,
                hoverBorderWidth: 0,
                hoverOffset: 8
            }]
        },
        options: Object.assign({}, chartDefaultOptions, {
            cutout: '65%',
            plugins: Object.assign({}, chartDefaultOptions.plugins, {
                tooltip: Object.assign({}, chartDefaultOptions.plugins.tooltip, {
                    callbacks: {
                        label: function (context) {
                            var total = context.dataset.data.reduce(function (a, b) { return a + b; }, 0);
                            var percentage = total > 0
                                ? ((context.parsed / total) * 100).toFixed(1)
                                : 0;
                            return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                        }
                    }
                })
            })
        })
    };

    var chart = new Chart(ctx, chartConfig);

    // Draw center text if specified
    if (config.centerText) {
        drawCenterText(chart, config.centerText);
    }

    return chart;
}

/**
 * --------------------------------------------------------------------------
 * 6. Draw Center Text in Doughnut Chart
 * --------------------------------------------------------------------------
 * Plugin-like function to render text in the center of a doughnut chart.
 *
 * @param {Chart} chart - The Chart.js instance
 * @param {string} text - Text to display in the center
 */
function drawCenterText(chart, text) {
    // Register as a plugin for persistent rendering
    var centerTextPlugin = {
        id: 'centerText',
        afterDraw: function (chartInstance) {
            var ctx = chartInstance.ctx;
            var width = chartInstance.width;
            var height = chartInstance.height;

            ctx.restore();

            // Calculate total
            var dataset = chartInstance.data.datasets[0];
            var total = dataset.data.reduce(function (a, b) { return a + b; }, 0);

            // Draw total number
            var fontSize = Math.min(width, height) / 8;
            ctx.font = 'bold ' + fontSize + 'px "Segoe UI", system-ui, sans-serif';
            ctx.textBaseline = 'middle';
            ctx.textAlign = 'center';
            ctx.fillStyle = '#1b2a38';

            var centerX = width / 2;
            var centerY = height / 2;

            ctx.fillText(total, centerX, centerY - 8);

            // Draw label text
            var labelSize = fontSize * 0.45;
            ctx.font = labelSize + 'px "Segoe UI", system-ui, sans-serif';
            ctx.fillStyle = '#6c757d';
            ctx.fillText(text, centerX, centerY + fontSize * 0.55);

            ctx.save();
        }
    };

    // Register the plugin to the chart
    if (chart.config.plugins) {
        chart.config.plugins.push(centerTextPlugin);
    } else {
        chart.config.plugins = [centerTextPlugin];
    }

    chart.update();
}

/**
 * --------------------------------------------------------------------------
 * 7. Create Line Chart (Trend Data)
 * --------------------------------------------------------------------------
 * Creates a line chart for displaying trend data over time.
 *
 * @param {string} canvasId - The ID of the canvas element
 * @param {Object} config - Configuration object
 * @param {string[]} config.labels - Array of time labels
 * @param {number[]} config.data - Array of values
 * @param {string} [config.label='Data'] - Dataset label
 * @param {string} [config.color] - Line color (defaults to primary)
 * @param {boolean} [config.fill=true] - Whether to fill area under line
 * @param {boolean} [config.isRupiah=false] - Format Y axis as Rupiah
 * @returns {Chart|null} Chart.js instance or null if canvas not found
 */
function createLineChart(canvasId, config) {
    var canvas = document.getElementById(canvasId);
    if (!canvas) {
        console.warn('Chart canvas not found: #' + canvasId);
        return null;
    }

    var ctx = canvas.getContext('2d');
    var lineColor = config.color || ChartColors.primary;
    var fillEnabled = config.fill !== false;

    // Create gradient for fill
    var gradient = ctx.createLinearGradient(0, 0, 0, canvas.parentElement.clientHeight || 300);
    gradient.addColorStop(0, lineColor.replace(')', ', 0.2)').replace('#', 'rgba(26, 86, 50, ').replace('rgba(26, 86, 50, rgba(26, 86, 50, ', 'rgba(26, 86, 50, '));

    // Simpler gradient approach
    var fillGradient;
    if (fillEnabled) {
        fillGradient = ctx.createLinearGradient(0, 0, 0, 300);
        fillGradient.addColorStop(0, 'rgba(26, 86, 50, 0.15)');
        fillGradient.addColorStop(1, 'rgba(26, 86, 50, 0.01)');
    }

    var chartConfig = {
        type: 'line',
        data: {
            labels: config.labels || [],
            datasets: [{
                label: config.label || 'Data',
                data: config.data || [],
                borderColor: lineColor,
                backgroundColor: fillEnabled ? fillGradient : 'transparent',
                borderWidth: 2.5,
                fill: fillEnabled,
                tension: 0.4,
                pointBackgroundColor: lineColor,
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointHoverBackgroundColor: lineColor,
                pointHoverBorderColor: '#ffffff',
                pointHoverBorderWidth: 3
            }]
        },
        options: Object.assign({}, chartDefaultOptions, {
            plugins: Object.assign({}, chartDefaultOptions.plugins, {
                legend: {
                    display: false
                },
                tooltip: Object.assign({}, chartDefaultOptions.plugins.tooltip, {
                    callbacks: {
                        label: function (context) {
                            if (config.isRupiah) {
                                return formatChartRupiah(context.parsed.y);
                            }
                            return context.dataset.label + ': ' + context.parsed.y;
                        }
                    }
                })
            }),
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: "'Segoe UI', system-ui, sans-serif",
                            size: 11
                        },
                        color: '#6c757d'
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.04)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: "'Segoe UI', system-ui, sans-serif",
                            size: 11
                        },
                        color: '#6c757d',
                        callback: function (value) {
                            if (config.isRupiah) {
                                return formatChartRupiah(value, true);
                            }
                            return value;
                        },
                        maxTicksLimit: 6
                    }
                }
            }
        })
    };

    return new Chart(ctx, chartConfig);
}

/**
 * --------------------------------------------------------------------------
 * 8. Destroy Chart Safely
 * --------------------------------------------------------------------------
 * Safely destroys a Chart.js instance to prevent memory leaks.
 *
 * @param {Chart} chart - The Chart.js instance to destroy
 */
function destroyChart(chart) {
    if (chart && typeof chart.destroy === 'function') {
        chart.destroy();
    }
}

/**
 * --------------------------------------------------------------------------
 * 9. Update Chart Data
 * --------------------------------------------------------------------------
 * Updates chart data and re-renders without destroying and recreating.
 *
 * @param {Chart} chart - The Chart.js instance
 * @param {string[]} labels - New labels array
 * @param {number[]} data - New data array
 * @param {number} [datasetIndex=0] - Which dataset to update
 */
function updateChartData(chart, labels, data, datasetIndex) {
    if (!chart) return;

    datasetIndex = datasetIndex || 0;

    chart.data.labels = labels;
    chart.data.datasets[datasetIndex].data = data;
    chart.update('active');
}

/**
 * --------------------------------------------------------------------------
 * 10. Indonesian Month Labels
 * --------------------------------------------------------------------------
 * Pre-defined month label arrays for common use cases.
 */
var MonthLabels = {
    /** Full Indonesian month names */
    full: [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ],

    /** Abbreviated Indonesian month names */
    short: [
        'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'
    ]
};
