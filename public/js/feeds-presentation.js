/**
 * Feeds Presentation JavaScript
 * This file handles the interactive presentation for the feeds page
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize the feeds presentation
    initFeedsPresentation();
    
    // Initialize charts
    initFeedTypeChart();
    initNutritionalValueChart();
    initFeedQuantityChart();
});

/**
 * Initialize the feeds presentation
 */
function initFeedsPresentation() {
    // Set up the presentation carousel
    const carousel = document.getElementById('feedsCarousel');
    if (carousel) {
        // Initialize the carousel with Bootstrap
        $(carousel).carousel({
            interval: 5000, // 5 seconds per slide
            pause: 'hover'
        });
        
        // Add event listeners for carousel controls
        document.querySelectorAll('.carousel-control-prev, .carousel-control-next').forEach(control => {
            control.addEventListener('click', function(e) {
                e.preventDefault();
                const action = this.classList.contains('carousel-control-prev') ? 'prev' : 'next';
                $(carousel).carousel(action);
            });
        });
    }
}

/**
 * Initialize the feed type distribution chart
 */
function initFeedTypeChart() {
    const ctx = document.getElementById('feedTypeChart');
    if (!ctx) return;
    
    // Get feed data from the data attribute
    const feedData = JSON.parse(ctx.getAttribute('data-feed-types'));
    
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: Object.keys(feedData),
            datasets: [{
                data: Object.values(feedData),
                backgroundColor: [
                    '#4CAF50', // Green
                    '#2196F3', // Blue
                    '#FFC107', // Yellow
                    '#FF5722', // Orange
                    '#9C27B0', // Purple
                    '#607D8B'  // Blue Grey
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                },
                title: {
                    display: true,
                    text: 'Feed Type Distribution'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

/**
 * Initialize the nutritional value comparison chart
 */
function initNutritionalValueChart() {
    const ctx = document.getElementById('nutritionalValueChart');
    if (!ctx) return;
    
    // Get nutritional data from the data attribute
    const nutritionalData = JSON.parse(ctx.getAttribute('data-nutritional-values'));
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: nutritionalData.labels,
            datasets: [
                {
                    label: 'Protein (%)',
                    data: nutritionalData.protein,
                    backgroundColor: '#4CAF50',
                },
                {
                    label: 'Fat (%)',
                    data: nutritionalData.fat,
                    backgroundColor: '#2196F3',
                },
                {
                    label: 'Fiber (%)',
                    data: nutritionalData.fiber,
                    backgroundColor: '#FFC107',
                },
                {
                    label: 'Moisture (%)',
                    data: nutritionalData.moisture,
                    backgroundColor: '#FF5722',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Nutritional Value Comparison'
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                }
            },
            scales: {
                x: {
                    stacked: false,
                },
                y: {
                    stacked: false,
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });
}

/**
 * Initialize the feed quantity and value chart
 */
function initFeedQuantityChart() {
    const ctx = document.getElementById('feedQuantityChart');
    if (!ctx) return;
    
    // Get quantity data from the data attribute
    const quantityData = JSON.parse(ctx.getAttribute('data-quantity-values'));
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: quantityData.labels,
            datasets: [
                {
                    label: 'Quantity',
                    data: quantityData.quantities,
                    backgroundColor: '#4CAF50',
                    yAxisID: 'y',
                },
                {
                    label: 'Value ($)',
                    data: quantityData.values,
                    backgroundColor: '#FFC107',
                    type: 'line',
                    yAxisID: 'y1',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Feed Quantity and Value'
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Quantity'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    grid: {
                        drawOnChartArea: false,
                    },
                    title: {
                        display: true,
                        text: 'Value ($)'
                    }
                }
            }
        }
    });
}
