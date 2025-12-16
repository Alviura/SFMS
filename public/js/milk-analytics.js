/**
 * Milk Production Analytics Page JavaScript
 * Handles chart initialization and rendering for the milk production analytics page
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize charts
    initializeCharts();
    
    // Initialize date range picker
    initializeDateRangePicker();
    
    // Initialize select2 dropdowns
    initializeSelect2();
    
    // Initialize export buttons
    initializeExportButtons();
    
    // Initialize chart view buttons
    initializeChartViewButtons();
});

/**
 * Initialize all charts on the page
 */
function initializeCharts() {
    // Define chart colors
    const colors = {
        primary: '#2c7be5',
        success: '#00d97e',
        warning: '#f6c343',
        danger: '#e63757',
        info: '#39afd1',
        secondary: '#6c757d',
        light: '#f8f9fa',
        dark: '#343a40',
        primaryLight: 'rgba(44, 123, 229, 0.2)',
        successLight: 'rgba(0, 217, 126, 0.2)',
        warningLight: 'rgba(246, 195, 67, 0.2)',
        dangerLight: 'rgba(230, 55, 87, 0.2)',
        infoLight: 'rgba(57, 175, 209, 0.2)',
    };
    
    // Initialize Production Trend Chart
    const productionTrendChart = document.getElementById('productionTrendChart');
    if (productionTrendChart) {
        new Chart(productionTrendChart.getContext('2d'), {
            type: 'line',
            data: {
                labels: window.chartLabels || [],
                datasets: [{
                    label: 'Daily Production (L)',
                    data: window.chartData || [],
                    backgroundColor: colors.primaryLight,
                    borderColor: colors.primary,
                    borderWidth: 2,
                    pointBackgroundColor: colors.primary,
                    pointRadius: 3,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Milk Quantity (L)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Date'
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    }
                }
            }
        });
    }
    
    // Initialize Session Distribution Chart
    const sessionDistributionChart = document.getElementById('sessionDistributionChart');
    if (sessionDistributionChart) {
        new Chart(sessionDistributionChart.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Morning', 'Afternoon', 'Evening'],
                datasets: [{
                    data: [
                        window.morningTotal || 0,
                        window.afternoonTotal || 0,
                        window.eveningTotal || 0
                    ],
                    backgroundColor: [
                        colors.primary,
                        colors.warning,
                        colors.info
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                return `${label}: ${value.toFixed(1)}L (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }
    
    // Initialize Session Comparison Chart
    const sessionComparisonChart = document.getElementById('sessionComparisonChart');
    if (sessionComparisonChart) {
        new Chart(sessionComparisonChart.getContext('2d'), {
            type: 'bar',
            data: {
                labels: window.chartLabels || [],
                datasets: [
                    {
                        label: 'Morning',
                        data: window.morningData || [],
                        backgroundColor: colors.primary,
                        borderColor: colors.primary,
                        borderWidth: 1
                    },
                    {
                        label: 'Afternoon',
                        data: window.afternoonData || [],
                        backgroundColor: colors.warning,
                        borderColor: colors.warning,
                        borderWidth: 1
                    },
                    {
                        label: 'Evening',
                        data: window.eveningData || [],
                        backgroundColor: colors.info,
                        borderColor: colors.info,
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Milk Quantity (L)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Date'
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    }
                }
            }
        });
    }
    
    // Initialize Cow Production Trend Chart (if on individual cow page)
    const cowProductionTrendChart = document.getElementById('cowProductionTrendChart');
    if (cowProductionTrendChart) {
        new Chart(cowProductionTrendChart.getContext('2d'), {
            type: 'line',
            data: {
                labels: window.cowChartLabels || [],
                datasets: [{
                    label: 'Production (L)',
                    data: window.cowChartData || [],
                    backgroundColor: colors.successLight,
                    borderColor: colors.success,
                    borderWidth: 2,
                    pointBackgroundColor: colors.success,
                    pointRadius: 3,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Milk Quantity (L)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Date'
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    }
                }
            }
        });
    }
}

/**
 * Initialize date range picker
 */
function initializeDateRangePicker() {
    const dateRangePicker = $('#date_range');
    if (dateRangePicker.length) {
        dateRangePicker.daterangepicker({
            opens: 'left',
            autoUpdateInput: false,
            ranges: {
               'Today': [moment(), moment()],
               'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
               'Last 7 Days': [moment().subtract(6, 'days'), moment()],
               'Last 30 Days': [moment().subtract(29, 'days'), moment()],
               'This Month': [moment().startOf('month'), moment().endOf('month')],
               'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        });
        
        dateRangePicker.on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
            $('#start_date').val(picker.startDate.format('YYYY-MM-DD'));
            $('#end_date').val(picker.endDate.format('YYYY-MM-DD'));
            $('#period').val('custom');
        });
        
        dateRangePicker.on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
            $('#start_date').val('');
            $('#end_date').val('');
            $('#period').val('');
        });
    }
}

/**
 * Initialize select2 dropdowns
 */
function initializeSelect2() {
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
}

/**
 * Initialize export buttons
 */
function initializeExportButtons() {
    $('#export-excel').click(function(e) {
        e.preventDefault();
        window.location.href = $(this).data('url') + '?' + $('#filter-form').serialize();
    });
    
    $('#export-pdf').click(function(e) {
        e.preventDefault();
        window.location.href = $(this).data('url') + '?' + $('#filter-form').serialize();
    });
    
    $('#export-csv').click(function(e) {
        e.preventDefault();
        window.location.href = $(this).data('url') + '?' + $('#filter-form').serialize();
    });
}

/**
 * Initialize chart view buttons
 */
function initializeChartViewButtons() {
    $('[data-chart-view]').click(function() {
        const view = $(this).data('chart-view');
        
        // Update active state
        $('[data-chart-view]').removeClass('active');
        $(this).addClass('active');
        
        // Update hidden period field
        $('#period').val(view);
        
        // Submit the form
        $('#filter-form').submit();
    });
}
