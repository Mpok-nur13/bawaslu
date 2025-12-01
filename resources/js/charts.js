import { Chart, registerables } from 'chart.js';

// Register all Chart.js components
Chart.register(...registerables);

// Initialize charts on page load
document.addEventListener('DOMContentLoaded', function() {
    // Posts by Status Chart
    const postsStatusCanvas = document.getElementById('postsStatusChart');
    if (postsStatusCanvas) {
        const ctx = postsStatusCanvas.getContext('2d');
        const data = JSON.parse(postsStatusCanvas.dataset.chartData);
        
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Published', 'Draft', 'Archived'],
                datasets: [{
                    data: [data.published, data.draft, data.archived],
                    backgroundColor: [
                        'rgb(34, 197, 94)',  // Green
                        'rgb(234, 179, 8)',  // Yellow
                        'rgb(107, 114, 128)' // Gray
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        });
    }

    // Posts Trend Chart (Last 7 days)
    const postsTrendCanvas = document.getElementById('postsTrendChart');
    if (postsTrendCanvas) {
        const ctx = postsTrendCanvas.getContext('2d');
        const data = JSON.parse(postsTrendCanvas.dataset.chartData);
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Posts Created',
                    data: data.values,
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }
});

export default Chart;
