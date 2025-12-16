/**
 * Milk Record Detail Page JavaScript
 * Handles dynamic data loading and chart rendering for the milk record detail page
 */

document.addEventListener('DOMContentLoaded', function() {
    // Get the cow ID from the page
    const cowId = document.querySelector('[data-cow-id]')?.dataset.cowId;
    const milkRecordId = document.querySelector('[data-milk-record-id]')?.dataset.milkRecordId;
    
    if (!cowId) {
        console.error('Cow ID not found on page');
        return;
    }
    
    // Load historical milk production data
    loadMilkProductionHistory(cowId);
    
    // Load related records data
    loadRelatedRecordsData(cowId);
    
    // Load economic value data
    loadEconomicValueData(cowId, milkRecordId);
    
    // Load recent milk records
    loadRecentMilkRecords(cowId, milkRecordId);
});

/**
 * Load milk production history for the cow and render chart
 */
function loadMilkProductionHistory(cowId) {
    // Simulate API call - in production, this would be a real AJAX call
    // For demo purposes, we'll generate some sample data
    setTimeout(() => {
        const dates = [];
        const morningData = [];
        const afternoonData = [];
        const eveningData = [];
        const totalData = [];
        
        // Generate last 30 days of data
        const today = new Date();
        for (let i = 29; i >= 0; i--) {
            const date = new Date(today);
            date.setDate(date.getDate() - i);
            dates.push(date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }));
            
            // Generate random milk production data with some patterns
            // Morning usually has highest production
            const morning = Math.random() * 5 + 8; // 8-13 liters
            const afternoon = Math.random() * 4 + 5; // 5-9 liters
            const evening = Math.random() * 3 + 4; // 4-7 liters
            
            morningData.push(morning.toFixed(1));
            afternoonData.push(afternoon.toFixed(1));
            eveningData.push(evening.toFixed(1));
            totalData.push((morning + afternoon + evening).toFixed(1));
        }
        
        // Calculate statistics
        const avgDaily = (totalData.reduce((a, b) => parseFloat(a) + parseFloat(b), 0) / totalData.length).toFixed(1);
        const maxProduction = Math.max(...totalData.map(v => parseFloat(v))).toFixed(1);
        const maxIndex = totalData.findIndex(v => parseFloat(v) === parseFloat(maxProduction));
        const maxDate = dates[maxIndex];
        
        // Farm average (simulated)
        const farmAvg = 15.5;
        const comparisonPercent = ((avgDaily / farmAvg) * 100).toFixed(0);
        
        // Update statistics on page
        document.getElementById('avgDailyProduction').textContent = avgDaily;
        document.getElementById('maxProduction').textContent = maxProduction;
        document.getElementById('maxProductionDate').textContent = maxDate;
        document.getElementById('comparedToAverage').textContent = `${comparisonPercent}% of farm average`;
        
        // Set progress bar width based on comparison
        const progressBar = document.getElementById('comparisonProgressBar');
        progressBar.style.width = `${Math.min(comparisonPercent, 100)}%`;
        
        // Set progress bar color based on comparison
        if (comparisonPercent > 110) {
            progressBar.classList.add('bg-success');
            progressBar.classList.remove('bg-warning', 'bg-danger');
        } else if (comparisonPercent >= 90) {
            progressBar.classList.add('bg-warning');
            progressBar.classList.remove('bg-success', 'bg-danger');
        } else {
            progressBar.classList.add('bg-danger');
            progressBar.classList.remove('bg-success', 'bg-warning');
        }
        
        // Render chart
        renderMilkProductionChart(dates, morningData, afternoonData, eveningData, totalData);
    }, 500);
}

/**
 * Render milk production chart using Chart.js
 */
function renderMilkProductionChart(dates, morningData, afternoonData, eveningData, totalData) {
    const ctx = document.getElementById('milkProductionChart').getContext('2d');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: dates,
            datasets: [
                {
                    label: 'Total Daily',
                    data: totalData,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.4
                },
                {
                    label: 'Morning',
                    data: morningData,
                    backgroundColor: 'rgba(255, 206, 86, 0.2)',
                    borderColor: 'rgba(255, 206, 86, 1)',
                    borderWidth: 1,
                    fill: false,
                    tension: 0.4
                },
                {
                    label: 'Afternoon',
                    data: afternoonData,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1,
                    fill: false,
                    tension: 0.4
                },
                {
                    label: 'Evening',
                    data: eveningData,
                    backgroundColor: 'rgba(153, 102, 255, 0.2)',
                    borderColor: 'rgba(153, 102, 255, 1)',
                    borderWidth: 1,
                    fill: false,
                    tension: 0.4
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
                        text: 'Milk Production (liters)'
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
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.raw + ' liters';
                        }
                    }
                }
            }
        }
    });
}

/**
 * Load related records data for the cow
 */
function loadRelatedRecordsData(cowId) {
    // Simulate API call - in production, this would be a real AJAX call
    setTimeout(() => {
        // Sample data
        const recentFeeding = {
            date: new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }),
            feed: 'Premium Dairy Mix',
            quantity: '12.5 kg'
        };
        
        const healthStatus = {
            status: 'Healthy',
            lastCheckup: new Date(new Date().setDate(new Date().getDate() - 15))
                .toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
        };
        
        const weightRecord = {
            weight: '650 kg',
            date: new Date(new Date().setDate(new Date().getDate() - 30))
                .toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
        };
        
        const vaccination = {
            type: 'Foot and Mouth Disease',
            date: new Date(new Date().setDate(new Date().getDate() - 60))
                .toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
        };
        
        // Update page with data
        document.getElementById('recentFeeding').innerHTML = 
            `<strong>${recentFeeding.feed}</strong> (${recentFeeding.quantity}) on ${recentFeeding.date}`;
        
        document.getElementById('healthStatus').innerHTML = 
            `<span class="badge badge-success">${healthStatus.status}</span> Last check: ${healthStatus.lastCheckup}`;
        
        document.getElementById('currentWeight').innerHTML = 
            `${weightRecord.weight} <small class="text-muted">(recorded on ${weightRecord.date})</small>`;
        
        document.getElementById('lastVaccination').innerHTML = 
            `${vaccination.type} <small class="text-muted">(${vaccination.date})</small>`;
    }, 700);
}

/**
 * Load economic value data for the milk record
 */
function loadEconomicValueData(cowId, milkRecordId) {
    // Simulate API call - in production, this would be a real AJAX call
    setTimeout(() => {
        // Sample data
        const marketPrice = 50; // per liter
        const quantity = parseFloat(document.querySelector('.info-box-number').textContent.split(' ')[0]);
        const marketValue = marketPrice * quantity;
        const productionCost = marketPrice * 0.6 * quantity; // 60% of market value
        const netProfit = marketValue - productionCost;
        const profitMargin = (netProfit / marketValue) * 100;
        
        // Update page with data
        document.getElementById('marketValue').innerHTML = 
            `KES ${marketValue.toFixed(2)} <small class="text-muted">(@ KES ${marketPrice}/liter)</small>`;
        
        document.getElementById('productionCost').innerHTML = 
            `KES ${productionCost.toFixed(2)}`;
        
        document.getElementById('netProfit').innerHTML = 
            `<strong class="text-success">KES ${netProfit.toFixed(2)}</strong>`;
        
        document.getElementById('profitMargin').innerHTML = 
            `<span class="badge badge-${profitMargin > 30 ? 'success' : 'warning'}">${profitMargin.toFixed(1)}%</span>`;
    }, 600);
}

/**
 * Load recent milk records for the cow
 */
function loadRecentMilkRecords(cowId, currentRecordId) {
    // Simulate API call - in production, this would be a real AJAX call
    setTimeout(() => {
        // Generate sample data for recent records
        const records = [];
        const today = new Date();
        const sessions = ['morning', 'afternoon', 'evening'];
        
        // Generate 10 sample records
        for (let i = 0; i < 10; i++) {
            const date = new Date(today);
            date.setDate(date.getDate() - Math.floor(i / 3)); // 3 sessions per day
            
            const session = sessions[i % 3];
            const quantity = (Math.random() * 5 + 5).toFixed(1); // 5-10 liters
            const fatPercentage = (Math.random() * 2 + 3).toFixed(1); // 3-5%
            const proteinPercentage = (Math.random() * 1 + 3).toFixed(1); // 3-4%
            const isContaminated = Math.random() < 0.1; // 10% chance of contamination
            
            records.push({
                id: 100 - i, // Fake IDs
                date: date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }),
                session: session,
                quantity: quantity,
                fatPercentage: fatPercentage,
                proteinPercentage: proteinPercentage,
                isContaminated: isContaminated
            });
        }
        
        // Build HTML for records
        let html = '';
        records.forEach(record => {
            const qualityBadge = record.isContaminated 
                ? '<span class="badge badge-danger">Contaminated</span>'
                : '<span class="badge badge-success">Good</span>';
                
            html += `
                <tr>
                    <td>${record.date}</td>
                    <td>${record.session.charAt(0).toUpperCase() + record.session.slice(1)}</td>
                    <td>${record.quantity} liters</td>
                    <td>${record.fatPercentage}%</td>
                    <td>${record.proteinPercentage}%</td>
                    <td>${qualityBadge}</td>
                    <td>
                        <a href="/milk-records/${record.id}" class="btn btn-xs btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
            `;
        });
        
        // Update table
        document.getElementById('recentMilkRecords').innerHTML = html;
    }, 800);
}
