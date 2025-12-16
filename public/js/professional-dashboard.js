// Professional Dashboard JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize dashboard components
    initSidebar();
    initCurrentTime();
    initSubmenuToggle();
    initMobileResponsive();
    initCharts();
    initCountingAnimations();
    initInteractiveCards();
    initProgressBars();
    
    // Sidebar functionality
    function initSidebar() {
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.professional-sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.toggle('show');
                    if (overlay) {
                        overlay.classList.toggle('show');
                    }
                }
            });
        }
        
        if (overlay) {
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            });
        }
    }
    
    // Current time update
    function initCurrentTime() {
        const timeElement = document.getElementById('currentTime');
        if (timeElement) {
            function updateTime() {
                const now = new Date();
                const options = {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                };
                timeElement.textContent = now.toLocaleTimeString('en-US', options);
            }
            
            updateTime();
            setInterval(updateTime, 60000); // Update every minute
        }
    }
    
    // Submenu toggle functionality
    function initSubmenuToggle() {
        const hasSubmenuItems = document.querySelectorAll('.nav-item.has-submenu > .nav-link');
        
        hasSubmenuItems.forEach(function(item) {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                
                const parentItem = this.parentElement;
                const isOpen = parentItem.classList.contains('menu-open');
                
                // Close all other submenus
                hasSubmenuItems.forEach(function(otherItem) {
                    if (otherItem !== item) {
                        otherItem.parentElement.classList.remove('menu-open');
                    }
                });
                
                // Toggle current submenu
                if (isOpen) {
                    parentItem.classList.remove('menu-open');
                } else {
                    parentItem.classList.add('menu-open');
                }
            });
        });
    }
    
    // Mobile responsive handling
    function initMobileResponsive() {
        function handleResize() {
            const sidebar = document.querySelector('.professional-sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (window.innerWidth > 768) {
                if (sidebar) sidebar.classList.remove('show');
                if (overlay) overlay.classList.remove('show');
            }
        }
        
        window.addEventListener('resize', handleResize);
        handleResize(); // Initial check
    }
    
    // Search functionality
    const searchInput = document.getElementById('sidebarSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const navItems = document.querySelectorAll('.nav-item');
            
            navItems.forEach(function(item) {
                const navText = item.querySelector('.nav-text');
                if (navText) {
                    const text = navText.textContent.toLowerCase();
                    const parentItem = item.closest('.nav-item');
                    
                    if (text.includes(searchTerm) || searchTerm === '') {
                        parentItem.style.display = '';
                    } else {
                        parentItem.style.display = 'none';
                    }
                }
            });
        });
    }
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    // Initialize tooltips if Bootstrap is available
    if (typeof bootstrap !== 'undefined') {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            if (alert && typeof bootstrap !== 'undefined') {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            } else if (alert) {
                alert.style.opacity = '0';
                setTimeout(function() {
                    if (alert.parentNode) {
                        alert.parentNode.removeChild(alert);
                    }
                }, 300);
            }
        }, 5000);
    });
    
    // Loading states for buttons
    function addLoadingState(button) {
        const originalText = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
        
        return function() {
            button.disabled = false;
            button.innerHTML = originalText;
        };
    }
    
    // Add loading state to forms
    const forms = document.querySelectorAll('form[data-loading="true"]');
    forms.forEach(function(form) {
        form.addEventListener('submit', function() {
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                addLoadingState(submitButton);
            }
        });
    });
    
    // Animate numbers on scroll
    function animateNumbers() {
        const numberElements = document.querySelectorAll('.stat-number, .legend-value');
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const finalValue = parseInt(element.textContent) || 0;
                    
                    let currentValue = 0;
                    const increment = finalValue / 30;
                    const timer = setInterval(function() {
                        currentValue += increment;
                        if (currentValue >= finalValue) {
                            element.textContent = finalValue;
                            clearInterval(timer);
                        } else {
                            element.textContent = Math.floor(currentValue);
                        }
                    }, 50);
                    
                    observer.unobserve(element);
                }
            });
        });
        
        numberElements.forEach(function(element) {
            observer.observe(element);
        });
    }
    
    // Initialize number animation
    animateNumbers();
    
    // Card hover effects
    const cards = document.querySelectorAll('.stat-card, .quick-action-card, .dashboard-card');
    cards.forEach(function(card) {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Data refresh functionality
    function refreshData() {
        // Simulate data refresh
        const refreshButton = document.getElementById('refreshDataBtn');
        if (refreshButton) {
            const removeLoading = addLoadingState(refreshButton);
            
            setTimeout(function() {
                removeLoading();
                
                // Show success message
                showNotification('Data refreshed successfully!', 'success');
                
                // Update timestamp
                const timestampElements = document.querySelectorAll('.last-updated');
                timestampElements.forEach(function(element) {
                    element.textContent = 'Last updated: ' + new Date().toLocaleTimeString();
                });
            }, 2000);
        }
    }
    
    // Notification system
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 1050; min-width: 300px;';
        
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(function() {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }
    
    // Initialize Charts with animations
    function initCharts() {
        // Animate donut chart (membership stats)
        const membershipChart = document.getElementById('membershipChart');
        if (membershipChart) {
            // Add animated stroke-dasharray for donut chart effect
            const circumference = 2 * Math.PI * 90; // radius = 90
            const strokeDasharray = `${circumference * 0.7} ${circumference}`;
            
            // Create animated path element if doesn't exist
            let path = membershipChart.querySelector('path');
            if (!path) {
                const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                svg.style.cssText = 'width: 200px; height: 200px; transform: rotate(-90deg);';
                
                path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                path.setAttribute('d', 'M 100,10 A 90,90 0 1,1 99.9,10');
                path.setAttribute('fill', 'none');
                path.setAttribute('stroke', '#3b82f6');
                path.setAttribute('stroke-width', '20');
                path.setAttribute('stroke-dasharray', strokeDasharray);
                path.setAttribute('stroke-linecap', 'round');
                path.style.animation = 'drawCircle 2s ease-in-out forwards';
                
                svg.appendChild(path);
                membershipChart.appendChild(svg);
            }
        }
    }
    
    // Initialize counting animations
    function initCountingAnimations() {
        const counters = document.querySelectorAll('.stat-number, .financial-content h4');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.textContent.replace(/[^0-9]/g, '')) || 0;
                    let count = 0;
                    
                    const increment = target / 60; // 60 frames for 1 second
                    
                    const timer = setInterval(() => {
                        count += increment;
                        if (count >= target) {
                            counter.textContent = target.toLocaleString();
                            clearInterval(timer);
                        } else {
                            counter.textContent = Math.floor(count).toLocaleString();
                        }
                    }, 16); // ~60fps
                    
                    observer.unobserve(counter);
                }
            });
        }, { threshold: 0.7 });
        
        counters.forEach(counter => observer.observe(counter));
    }
    
    // Initialize interactive cards
    function initInteractiveCards() {
        const cards = document.querySelectorAll('.stat-card');
        
        cards.forEach(card => {
            // Add ripple effect on click
            card.addEventListener('click', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const ripple = document.createElement('div');
                ripple.style.cssText = `
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255,255,255,0.6);
                    transform: scale(0);
                    animation: ripple 0.6s linear;
                    left: ${x - 10}px;
                    top: ${y - 10}px;
                    width: 20px;
                    height: 20px;
                    pointer-events: none;
                `;
                
                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
            
            // Enhanced hover effects
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-12px) scale(1.03)';
                this.style.boxShadow = '0 25px 80px rgba(0,0,0,0.3)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
                this.style.boxShadow = '0 8px 32px rgba(0,0,0,0.1)';
            });
        });
    }
    
    // Initialize progress bars
    function initProgressBars() {
        const progressBars = document.querySelectorAll('.progress-bar, .legend-item');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    
                    // Animate progress bars
                    if (element.classList.contains('progress-bar')) {
                        const width = element.getAttribute('aria-valuenow') + '%';
                        element.style.width = '0%';
                        setTimeout(() => {
                            element.style.transition = 'width 1.5s ease-in-out';
                            element.style.width = width;
                        }, 200);
                    }
                    
                    // Animate legend items
                    if (element.classList.contains('legend-item')) {
                        element.style.opacity = '0';
                        element.style.transform = 'translateX(-20px)';
                        setTimeout(() => {
                            element.style.transition = 'all 0.6s ease-out';
                            element.style.opacity = '1';
                            element.style.transform = 'translateX(0)';
                        }, Math.random() * 300);
                    }
                    
                    observer.unobserve(element);
                }
            });
        }, { threshold: 0.5 });
        
        progressBars.forEach(bar => observer.observe(bar));
    }

    // Export functions for global access
    window.dashboardFunctions = {
        addLoadingState: addLoadingState,
        showNotification: showNotification,
        refreshData: refreshData,
        initCharts: initCharts,
        initCountingAnimations: initCountingAnimations,
        initInteractiveCards: initInteractiveCards,
        initProgressBars: initProgressBars
    };
});

// Add CSS animations programmatically
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    @keyframes drawCircle {
        to {
            stroke-dashoffset: 0;
        }
    }
    
    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }
    
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .stat-card {
        animation: slideInUp 0.6s ease-out forwards;
    }
    
    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; }
    
    .quick-action-card {
        animation: slideInUp 0.6s ease-out forwards;
    }
    
    .quick-action-card:nth-child(1) { animation-delay: 0.1s; }
    .quick-action-card:nth-child(2) { animation-delay: 0.2s; }
    .quick-action-card:nth-child(3) { animation-delay: 0.3s; }
    .quick-action-card:nth-child(4) { animation-delay: 0.4s; }
`;
document.head.appendChild(style);

// Utility functions
function formatNumber(num) {
    if (num >= 1000000) {
        return (num / 1000000).toFixed(1) + 'M';
    } else if (num >= 1000) {
        return (num / 1000).toFixed(1) + 'K';
    }
    return num.toString();
}

function formatCurrency(amount, currency = '$') {
    return currency + parseFloat(amount).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

// Theme switcher (if needed)
function switchTheme(theme) {
    document.body.className = document.body.className.replace(/theme-\w+/, '');
    document.body.classList.add('theme-' + theme);
    localStorage.setItem('dashboard-theme', theme);
}

// Load saved theme
const savedTheme = localStorage.getItem('dashboard-theme');
if (savedTheme) {
    switchTheme(savedTheme);
}
