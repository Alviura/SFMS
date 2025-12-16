// Custom JavaScript for KingSmart Farm

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Add table hover effect
    $('.table-bordered').addClass('table-hover');
    
    // Smooth scrolling for tab links
    $('.cow-tab-link').on('click', function(e) {
        e.preventDefault();
        $(this).tab('show');
        
        // Scroll to tab content with a slight delay for animation
        setTimeout(function() {
            const target = $(e.target.getAttribute('href'));
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 300);
            }
        }, 150);
    });
    
    // Add animation classes to elements
    animateElements();
    
    // Add hover effects to cards
    $('.info-card').hover(
        function() {
            $(this).addClass('card-hover');
        },
        function() {
            $(this).removeClass('card-hover');
        }
    );
    
    // Add click effect to buttons
    $('.btn').on('mousedown', function() {
        $(this).addClass('btn-active');
    }).on('mouseup mouseleave', function() {
        $(this).removeClass('btn-active');
    });
    
    // Add ripple effect to clickable elements
    addRippleEffect('.btn, .nav-link, .stat-item');
    
    // Add chart initialization if charts are present
    initializeCharts();
});

// Function to animate elements as they come into view
function animateElements() {
    // Add animation to stat items with sequential delay
    $('.stat-item').each(function(index) {
        $(this).css('animation-delay', (index * 0.1) + 's');
    });
    
    // Add fade-in animation to tables
    $('.table-responsive').addClass('fade-in');
    
    // Add slide-in animation to cards
    $('.card').addClass('slide-in');
}

// Function to add ripple effect to elements
function addRippleEffect(selector) {
    $(selector).on('click', function(e) {
        const ripple = $('<span class="ripple-effect"></span>');
        const rippleContainer = $(this);
        
        // Set ripple size
        const size = Math.max(rippleContainer.outerWidth(), rippleContainer.outerHeight());
        ripple.css({
            width: size + 'px',
            height: size + 'px'
        });
        
        // Remove any existing ripples
        rippleContainer.find('.ripple-effect').remove();
        
        // Add ripple to element
        rippleContainer.append(ripple);
        
        // Set ripple position
        const position = rippleContainer.offset();
        const x = e.pageX - position.left - ripple.width() / 2;
        const y = e.pageY - position.top - ripple.height() / 2;
        
        ripple.css({
            top: y + 'px',
            left: x + 'px'
        });
        
        // Remove ripple after animation completes
        setTimeout(function() {
            ripple.remove();
        }, 600);
    });
}

// Function to initialize charts if they exist
function initializeCharts() {
    // Check if Chart.js is available
    if (typeof Chart !== 'undefined') {
        // Weight history chart
        const weightCtx = document.getElementById('weightHistoryChart');
        if (weightCtx) {
            initializeWeightChart(weightCtx);
        }
        
        // Milk production chart
        const milkCtx = document.getElementById('milkProductionChart');
        if (milkCtx) {
            initializeMilkChart(milkCtx);
        }
    }
}

// Initialize weight history chart
function initializeWeightChart(ctx) {
    // Get data from data attributes or API
    const labels = JSON.parse(ctx.getAttribute('data-labels') || '[]');
    const data = JSON.parse(ctx.getAttribute('data-values') || '[]');
    
    // Calculate min and max for better y-axis scaling
    const values = data.map(v => parseFloat(v));
    const min = Math.max(0, Math.min(...values) - 10);
    const max = Math.max(...values) + 10;
    
    // Create gradient fill
    const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(44, 123, 229, 0.4)');
    gradient.addColorStop(1, 'rgba(44, 123, 229, 0.0)');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Weight (kg)',
                data: data,
                backgroundColor: gradient,
                borderColor: 'rgba(44, 123, 229, 1)',
                borderWidth: 2,
                pointBackgroundColor: 'rgba(44, 123, 229, 1)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: false,
                    suggestedMin: min,
                    suggestedMax: max,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    title: {
                        display: true,
                        text: 'Weight (kg)',
                        font: {
                            weight: 'bold'
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Date',
                        font: {
                            weight: 'bold'
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        boxWidth: 12,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.7)',
                    padding: 10,
                    cornerRadius: 6,
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    },
                    callbacks: {
                        label: function(context) {
                            return `Weight: ${context.parsed.y} kg`;
                        }
                    }
                }
            },
            interaction: {
                mode: 'index',
                intersect: false
            },
            animation: {
                duration: 1000,
                easing: 'easeOutQuart'
            }
        }
    });
}

// Initialize milk production chart
function initializeMilkChart(ctx) {
    // Get data from data attributes or API
    const labels = JSON.parse(ctx.getAttribute('data-labels') || '[]');
    const morningData = JSON.parse(ctx.getAttribute('data-morning') || '[]');
    const afternoonData = JSON.parse(ctx.getAttribute('data-afternoon') || '[]');
    const eveningData = JSON.parse(ctx.getAttribute('data-evening') || '[]');
    
    // Calculate total for each day
    const totalData = morningData.map((val, idx) => {
        return (parseFloat(val) || 0) + 
               (parseFloat(afternoonData[idx]) || 0) + 
               (parseFloat(eveningData[idx]) || 0);
    });
    
    // Calculate max value for better y-axis scaling
    const allValues = [...morningData, ...afternoonData, ...eveningData].map(v => parseFloat(v) || 0);
    const maxValue = Math.max(...allValues) * 1.2; // Add 20% headroom
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Morning (L)',
                    data: morningData,
                    backgroundColor: 'rgba(57, 175, 209, 0.8)',
                    borderColor: 'rgba(57, 175, 209, 1)',
                    borderWidth: 1,
                    borderRadius: 4,
                    barPercentage: 0.8,
                    categoryPercentage: 0.8
                },
                {
                    label: 'Afternoon (L)',
                    data: afternoonData,
                    backgroundColor: 'rgba(246, 195, 67, 0.8)',
                    borderColor: 'rgba(246, 195, 67, 1)',
                    borderWidth: 1,
                    borderRadius: 4,
                    barPercentage: 0.8,
                    categoryPercentage: 0.8
                },
                {
                    label: 'Evening (L)',
                    data: eveningData,
                    backgroundColor: 'rgba(0, 217, 126, 0.8)',
                    borderColor: 'rgba(0, 217, 126, 1)',
                    borderWidth: 1,
                    borderRadius: 4,
                    barPercentage: 0.8,
                    categoryPercentage: 0.8
                },
                {
                    label: 'Total (L)',
                    data: totalData,
                    type: 'line',
                    backgroundColor: 'rgba(44, 123, 229, 0.2)',
                    borderColor: 'rgba(44, 123, 229, 1)',
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(44, 123, 229, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    tension: 0.3,
                    fill: false,
                    order: 0
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    suggestedMax: maxValue,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    title: {
                        display: true,
                        text: 'Milk Production (Liters)',
                        font: {
                            weight: 'bold'
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Date',
                        font: {
                            weight: 'bold'
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        boxWidth: 12,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.7)',
                    padding: 10,
                    cornerRadius: 6,
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    },
                    callbacks: {
                        afterTitle: function(context) {
                            const idx = context[0].dataIndex;
                            const total = totalData[idx];
                            return `Total: ${total} L`;
                        }
                    }
                }
            },
            interaction: {
                mode: 'index',
                intersect: false
            },
            animation: {
                duration: 1000,
                easing: 'easeOutQuart'
            }
        }
    });
}

// Function to handle sticky tabs on scroll
function initializeStickyTabs() {
    const tabsNav = document.querySelector('.nav-tabs');
    if (!tabsNav) return;
    
    const tabsNavTop = tabsNav.offsetTop;
    const tabsNavHeight = tabsNav.offsetHeight;
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > tabsNavTop) {
            tabsNav.classList.add('sticky-tabs');
            document.body.style.paddingTop = tabsNavHeight + 'px';
        } else {
            tabsNav.classList.remove('sticky-tabs');
            document.body.style.paddingTop = '0';
        }
    });
}

// Function to add print functionality
function addPrintButton() {
    const cowProfileHeader = document.querySelector('.cow-profile-header');
    if (!cowProfileHeader) return;
    
    const actionsContainer = cowProfileHeader.querySelector('.cow-profile-actions');
    if (!actionsContainer) return;
    
    const printButton = document.createElement('button');
    printButton.className = 'btn btn-default';
    printButton.innerHTML = '<i class="fas fa-print"></i> Print';
    printButton.addEventListener('click', function() {
        window.print();
    });
    
    actionsContainer.appendChild(printButton);
}

// Initialize sticky tabs and print button
document.addEventListener('DOMContentLoaded', function() {
    initializeStickyTabs();
    addPrintButton();
    
    // Add tab change event to URL hash for bookmarking
    $('.cow-tab-link').on('shown.bs.tab', function(e) {
        const id = $(e.target).attr('href').substr(1);
        window.location.hash = id;
    });
    
    // Check for hash in URL to activate correct tab
    if (window.location.hash) {
        const hash = window.location.hash.substr(1);
        const tabLink = document.querySelector(`.cow-tab-link[href="#${hash}"]`);
        if (tabLink) {
            $(tabLink).tab('show');
        }
    }
});

// Add CSS for dynamic effects
document.head.insertAdjacentHTML('beforeend', `
<style>
    /* Animation classes */
    .fade-in {
        animation: fadeIn 0.5s ease-out forwards;
    }
    
    .slide-in {
        animation: slideIn 0.5s ease-out forwards;
    }
    
    .card-hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1.5rem rgba(18, 38, 63, 0.2);
    }
    
    .btn-active {
        transform: scale(0.98);
    }
    
    /* Ripple effect */
    .ripple-effect {
        position: absolute;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.4);
        transform: scale(0);
        animation: ripple 0.6s linear;
        pointer-events: none;
    }
    
    /* Sticky tabs */
    .sticky-tabs {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        background: white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        padding: 10px 25px;
        transition: all 0.3s ease;
    }
    
    /* Print styles */
    @media print {
        .main-header, .main-sidebar, .main-footer, .cow-profile-actions, .card-footer {
            display: none !important;
        }
        
        .content-wrapper {
            margin-left: 0 !important;
            background-color: white !important;
        }
        
        .cow-profile-header {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }
        
        .card {
            break-inside: avoid;
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }
        
        .tab-content > .tab-pane {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
            margin-bottom: 30px;
        }
        
        .nav-tabs {
            display: none !important;
        }
        
        .cow-tab-content {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }
    }
    
    @keyframes ripple {
        to {
            transform: scale(2);
            opacity: 0;
        }
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    /* Add relative positioning to elements that need ripple effect */
    .btn, .nav-link, .stat-item {
        position: relative;
        overflow: hidden;
    }
</style>
`);
