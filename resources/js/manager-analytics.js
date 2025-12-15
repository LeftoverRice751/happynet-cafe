import Chart from 'chart.js/auto';
import { initManagerRealtime } from './realtime.js';

document.addEventListener('DOMContentLoaded', function() {
    // Initialize real-time polling
    initManagerRealtime();

    const revenueChartEl = document.getElementById('revenueChart');

    if (!revenueChartEl) return;

    // Get data from data attributes
    const chartLabels = JSON.parse(revenueChartEl.dataset.labels || '[]');
    const chartData = JSON.parse(revenueChartEl.dataset.values || '[]');

    // Revenue Line Chart
    new Chart(revenueChartEl, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Revenue (₱)',
                data: chartData,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 3,
                pointHoverRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₱' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
});
