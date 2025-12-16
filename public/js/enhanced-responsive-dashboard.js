/**
 * Enhanced Responsive Dashboard JavaScript - KingSmart Farm v2.0
 * Advanced interactive features and animations
 */

class EnhancedResponsiveDashboard {
    constructor() {
        this.isSidebarCollapsed = false;
        this.isMobile = window.innerWidth <= 991;
        this.isTablet = window.innerWidth <= 1199;
        
        this.initializeComponents();
        this.bindEvents();
        this.setupAnimations();
        this.initializeCharts();
        this.setupProgressBars();
        this.loadStoredPreferences();
    }

    /**
     * Initialize all dashboard components
     */
    initializeComponents() {
        this.setupSidebar();
        this.setupMobileMenu();
        this.setupSearch();
        this.setupNotifications();
        this.setupUserMenu();
        this.setupTooltips();
        this.setupModals();
        this.setupCards();
        this.setupTables();
        this.setupForms();
    }

    /**
     * Bind all event listeners
     */
    bindEvents() {
        // Window events
        window.addEventListener('resize', this.handleResize.bind(this));
        window.addEventListener('scroll', this.handleScroll.bind(this));

        // Keyboard shortcuts
        document.addEventListener('keydown', this.handleKeyboard.bind(this));

        // Theme toggle
        this.setupThemeToggle();
    }

    /**
     * Setup sidebar functionality
     */
    setupSidebar() {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        if (!sidebar) return;

        // Desktop sidebar toggle
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                this.toggleSidebar();
            });
        }

        // Mobile sidebar overlay
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', () => {
                this.closeMobileSidebar();
            });
        }

        // Submenu handling
        this.setupSubmenuToggling();

        // Auto-collapse on mobile
        if (this.isMobile) {
            sidebar.classList.remove('active');
        }
    }

    /**
     * Setup submenu toggling
     */
    setupSubmenuToggling() {
        const submenuItems = document.querySelectorAll('.nav-item.has-submenu > .nav-link');
        
        submenuItems.forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const parent = item.closest('.nav-item');
                const isOpen = parent.classList.contains('open');
                
                // Close all other submenus
                document.querySelectorAll('.nav-item.has-submenu.open').forEach(openItem => {
                    if (openItem !== parent) {
                        openItem.classList.remove('open');
                    }
                });
                
                // Toggle current submenu
                parent.classList.toggle('open', !isOpen);
                
                // Animate submenu
                this.animateSubmenu(parent, !isOpen);
            });
        });
    }

    /**
     * Animate submenu opening/closing
     */
    animateSubmenu(parent, isOpening) {
        const submenu = parent.querySelector('.submenu');
        if (!submenu) return;

        if (isOpening) {
            submenu.style.maxHeight = submenu.scrollHeight + 'px';
        } else {
            submenu.style.maxHeight = '0';
        }
    }

    /**
     * Setup mobile menu
     */
    setupMobileMenu() {
        const mobileToggle = document.getElementById('mobile-menu-toggle');
        
        if (mobileToggle) {
            mobileToggle.addEventListener('click', () => {
                this.toggleMobileSidebar();
            });
        }
    }

    /**
     * Toggle sidebar (desktop)
     */
    toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.querySelector('.main-content');
        
        if (!sidebar) return;

        this.isSidebarCollapsed = !this.isSidebarCollapsed;
        
        sidebar.classList.toggle('collapsed', this.isSidebarCollapsed);
        
        // Store preference
        localStorage.setItem('sidebar-collapsed', this.isSidebarCollapsed);
        
        // Trigger resize event for charts
        setTimeout(() => {
            window.dispatchEvent(new Event('resize'));
        }, 300);
    }

    /**
     * Toggle mobile sidebar
     */
    toggleMobileSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const mobileToggle = document.getElementById('mobile-menu-toggle');
        
        if (!sidebar) return;

        const isActive = sidebar.classList.contains('active');
        
        sidebar.classList.toggle('active', !isActive);
        overlay.classList.toggle('active', !isActive);
        mobileToggle.classList.toggle('active', !isActive);
        
        // Prevent body scroll when sidebar is open
        document.body.style.overflow = !isActive ? 'hidden' : '';
    }

    /**
     * Close mobile sidebar
     */
    closeMobileSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const mobileToggle = document.getElementById('mobile-menu-toggle');
        
        if (!sidebar) return;

        sidebar.classList.remove('active');
        overlay.classList.remove('active');
        mobileToggle.classList.remove('active');
        document.body.style.overflow = '';
    }

    /**
     * Setup search functionality
     */
    setupSearch() {
        const searchInputs = document.querySelectorAll('.search-input');
        
        searchInputs.forEach(input => {
            let debounceTimer;
            
            input.addEventListener('input', (e) => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    this.performSearch(e.target.value);
                }, 300);
            });

            // Focus handling
            input.addEventListener('focus', () => {
                input.closest('.search-wrapper').classList.add('focused');
            });

            input.addEventListener('blur', () => {
                input.closest('.search-wrapper').classList.remove('focused');
            });
        });

        // Sidebar search specifically for filtering menu items
        const sidebarSearch = document.getElementById('sidebar-search');
        if (sidebarSearch) {
            sidebarSearch.addEventListener('input', (e) => {
                this.filterSidebarItems(e.target.value);
            });
        }
    }

    /**
     * Filter sidebar menu items
     */
    filterSidebarItems(query) {
        const navItems = document.querySelectorAll('.nav-item');
        const lowercaseQuery = query.toLowerCase();

        navItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            const shouldShow = text.includes(lowercaseQuery) || lowercaseQuery === '';
            
            item.style.display = shouldShow ? 'block' : 'none';
        });
    }

    /**
     * Perform global search
     */
    performSearch(query) {
        // This would typically make an API call
        console.log('Searching for:', query);
        
        // Show search results or suggestions
        this.showSearchResults(query);
    }

    /**
     * Show search results
     */
    showSearchResults(query) {
        // Implementation for showing search results
        // This could show a dropdown with suggestions
    }

    /**
     * Setup notifications
     */
    setupNotifications() {
        const notificationBtn = document.querySelector('[data-bs-toggle="dropdown"]:has(.fa-bell)');
        
        if (notificationBtn) {
            notificationBtn.addEventListener('click', () => {
                this.markNotificationsAsRead();
            });
        }

        // Auto-hide notifications after some time
        this.setupNotificationAutoHide();
    }

    /**
     * Mark notifications as read
     */
    markNotificationsAsRead() {
        const badge = document.querySelector('.badge-danger');
        if (badge) {
            setTimeout(() => {
                badge.style.opacity = '0.5';
            }, 1000);
        }
    }

    /**
     * Setup notification auto-hide
     */
    setupNotificationAutoHide() {
        const alerts = document.querySelectorAll('.alert-modern');
        
        alerts.forEach(alert => {
            if (alert.dataset.autohide !== 'false') {
                setTimeout(() => {
                    this.hideAlert(alert);
                }, 5000);
            }
        });
    }

    /**
     * Hide alert with animation
     */
    hideAlert(alert) {
        alert.style.opacity = '0';
        alert.style.transform = 'translateX(100%)';
        
        setTimeout(() => {
            alert.remove();
        }, 300);
    }

    /**
     * Setup user menu
     */
    setupUserMenu() {
        const userMenuItems = document.querySelectorAll('.user-menu-item');
        
        userMenuItems.forEach(item => {
            item.addEventListener('click', (e) => {
                // Add click effect
                this.addClickEffect(item);
            });
        });
    }

    /**
     * Setup tooltips
     */
    setupTooltips() {
        const tooltipElements = document.querySelectorAll('[data-tooltip]');
        
        tooltipElements.forEach(element => {
            element.classList.add('tooltip');
        });
    }

    /**
     * Setup modals
     */
    setupModals() {
        // Custom modal handling if needed
        document.addEventListener('show.bs.modal', (e) => {
            document.body.classList.add('modal-open');
        });

        document.addEventListener('hide.bs.modal', (e) => {
            document.body.classList.remove('modal-open');
        });
    }

    /**
     * Setup card interactions
     */
    setupCards() {
        const cards = document.querySelectorAll('.dashboard-card, .metric-card, .card-modern');
        
        cards.forEach(card => {
            // Add hover effects
            card.addEventListener('mouseenter', () => {
                this.addCardHoverEffect(card);
            });

            card.addEventListener('mouseleave', () => {
                this.removeCardHoverEffect(card);
            });

            // Add click effects for interactive cards
            if (card.dataset.clickable === 'true') {
                card.addEventListener('click', () => {
                    this.handleCardClick(card);
                });
            }
        });
    }

    /**
     * Add card hover effect
     */
    addCardHoverEffect(card) {
        card.style.transform = 'translateY(-4px)';
        card.style.boxShadow = 'var(--shadow-xl)';
    }

    /**
     * Remove card hover effect
     */
    removeCardHoverEffect(card) {
        card.style.transform = '';
        card.style.boxShadow = '';
    }

    /**
     * Handle card click
     */
    handleCardClick(card) {
        this.addClickEffect(card);
        
        // Navigate if href is specified
        const href = card.dataset.href;
        if (href) {
            window.location.href = href;
        }
    }

    /**
     * Setup enhanced tables
     */
    setupTables() {
        const tables = document.querySelectorAll('.table-modern');
        
        tables.forEach(table => {
            this.enhanceTable(table);
        });
    }

    /**
     * Enhance table functionality
     */
    enhanceTable(table) {
        // Add row selection
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            row.addEventListener('click', () => {
                this.toggleRowSelection(row);
            });
        });

        // Add sorting if headers are clickable
        const headers = table.querySelectorAll('th[data-sortable]');
        headers.forEach(header => {
            header.style.cursor = 'pointer';
            header.addEventListener('click', () => {
                this.sortTable(table, header);
            });
        });
    }

    /**
     * Toggle table row selection
     */
    toggleRowSelection(row) {
        row.classList.toggle('selected');
    }

    /**
     * Sort table by column
     */
    sortTable(table, header) {
        // Basic sorting implementation
        const columnIndex = Array.from(header.parentNode.children).indexOf(header);
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        const isAscending = header.dataset.sortDirection !== 'asc';
        header.dataset.sortDirection = isAscending ? 'asc' : 'desc';
        
        rows.sort((a, b) => {
            const aValue = a.children[columnIndex].textContent.trim();
            const bValue = b.children[columnIndex].textContent.trim();
            
            if (isAscending) {
                return aValue.localeCompare(bValue);
            } else {
                return bValue.localeCompare(aValue);
            }
        });
        
        // Re-append sorted rows
        rows.forEach(row => tbody.appendChild(row));
    }

    /**
     * Setup enhanced forms
     */
    setupForms() {
        const forms = document.querySelectorAll('form');
        
        forms.forEach(form => {
            this.enhanceForm(form);
        });
    }

    /**
     * Enhance form functionality
     */
    enhanceForm(form) {
        // Add floating labels
        const inputs = form.querySelectorAll('.form-control-modern');
        
        inputs.forEach(input => {
            this.setupFloatingLabel(input);
            this.setupInputValidation(input);
        });

        // Form submission
        form.addEventListener('submit', (e) => {
            this.handleFormSubmit(e, form);
        });
    }

    /**
     * Setup floating label effect
     */
    setupFloatingLabel(input) {
        const wrapper = input.closest('.form-group, .input-group-modern');
        if (!wrapper) return;

        input.addEventListener('focus', () => {
            wrapper.classList.add('focused');
        });

        input.addEventListener('blur', () => {
            if (!input.value) {
                wrapper.classList.remove('focused');
            }
        });

        // Check initial value
        if (input.value) {
            wrapper.classList.add('focused');
        }
    }

    /**
     * Setup input validation
     */
    setupInputValidation(input) {
        input.addEventListener('input', () => {
            this.validateInput(input);
        });

        input.addEventListener('blur', () => {
            this.validateInput(input);
        });
    }

    /**
     * Validate individual input
     */
    validateInput(input) {
        const value = input.value.trim();
        const isRequired = input.hasAttribute('required');
        const type = input.type;

        input.classList.remove('error', 'success');

        if (isRequired && !value) {
            input.classList.add('error');
            return false;
        }

        if (value) {
            // Type-specific validation
            if (type === 'email' && !this.isValidEmail(value)) {
                input.classList.add('error');
                return false;
            }

            input.classList.add('success');
        }

        return true;
    }

    /**
     * Validate email format
     */
    isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    /**
     * Handle form submission
     */
    handleFormSubmit(e, form) {
        const inputs = form.querySelectorAll('.form-control-modern[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!this.validateInput(input)) {
                isValid = false;
            }
        });

        if (!isValid) {
            e.preventDefault();
            this.showFormError('Please correct the errors above.');
        }
    }

    /**
     * Show form error message
     */
    showFormError(message) {
        // Implementation for showing form errors
        this.showToast('error', message);
    }

    /**
     * Setup animations
     */
    setupAnimations() {
        // Intersection Observer for scroll animations
        this.setupScrollAnimations();
        
        // Loading animations
        this.setupLoadingAnimations();
        
        // Page transition animations
        this.setupPageTransitions();
    }

    /**
     * Setup scroll animations
     */
    setupScrollAnimations() {
        const animatedElements = document.querySelectorAll('[data-animate]');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const animation = element.dataset.animate;
                    
                    element.classList.add('animate-' + animation);
                    observer.unobserve(element);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        animatedElements.forEach(element => {
            observer.observe(element);
        });
    }

    /**
     * Setup loading animations
     */
    setupLoadingAnimations() {
        // Remove skeleton loading states when content is loaded
        setTimeout(() => {
            const skeletons = document.querySelectorAll('.skeleton');
            skeletons.forEach(skeleton => {
                skeleton.classList.add('loaded');
                setTimeout(() => {
                    skeleton.remove();
                }, 300);
            });
        }, 1500);
    }

    /**
     * Setup page transitions
     */
    setupPageTransitions() {
        // Add page transition effects
        document.body.classList.add('page-loaded');
    }

    /**
     * Initialize charts
     */
    initializeCharts() {
        // Initialize Chart.js charts
        this.initializeChartJS();
        
        // Initialize ApexCharts
        this.initializeApexCharts();
    }

    /**
     * Initialize Chart.js charts
     */
    initializeChartJS() {
        const chartElements = document.querySelectorAll('[data-chart="chartjs"]');
        
        chartElements.forEach(element => {
            const type = element.dataset.chartType || 'line';
            const data = JSON.parse(element.dataset.chartData || '{}');
            
            new Chart(element, {
                type: type,
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f0f0f0'
                            }
                        },
                        x: {
                            grid: {
                                color: '#f0f0f0'
                            }
                        }
                    }
                }
            });
        });
    }

    /**
     * Initialize ApexCharts
     */
    initializeApexCharts() {
        const chartElements = document.querySelectorAll('[data-chart="apex"]');
        
        chartElements.forEach(element => {
            const config = JSON.parse(element.dataset.chartConfig || '{}');
            
            const chart = new ApexCharts(element, config);
            chart.render();
        });
    }

    /**
     * Setup progress bars
     */
    setupProgressBars() {
        const progressBars = document.querySelectorAll('.progress-fill');
        
        progressBars.forEach(bar => {
            const targetWidth = bar.dataset.progress || '0';
            
            // Animate progress bar
            setTimeout(() => {
                bar.style.width = targetWidth + '%';
            }, 500);
        });
    }

    /**
     * Load stored preferences
     */
    loadStoredPreferences() {
        // Load sidebar collapse state
        const sidebarCollapsed = localStorage.getItem('sidebar-collapsed');
        if (sidebarCollapsed === 'true') {
            this.isSidebarCollapsed = true;
            const sidebar = document.getElementById('sidebar');
            if (sidebar) {
                sidebar.classList.add('collapsed');
            }
        }

        // Load theme preference
        const theme = localStorage.getItem('theme');
        if (theme) {
            document.documentElement.setAttribute('data-theme', theme);
        }
    }

    /**
     * Setup theme toggle
     */
    setupThemeToggle() {
        const themeToggle = document.getElementById('theme-toggle');
        
        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                this.toggleTheme();
            });
        }
    }

    /**
     * Toggle theme
     */
    toggleTheme() {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);

        // Update theme toggle icon
        this.updateThemeIcon(newTheme);
    }

    /**
     * Update theme icon
     */
    updateThemeIcon(theme) {
        const themeIcon = document.querySelector('#theme-toggle i');
        if (themeIcon) {
            themeIcon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        }
    }

    /**
     * Handle window resize
     */
    handleResize() {
        const newIsMobile = window.innerWidth <= 991;
        const newIsTablet = window.innerWidth <= 1199;

        // Update responsive flags
        this.isMobile = newIsMobile;
        this.isTablet = newIsTablet;

        // Close mobile sidebar if switching to desktop
        if (!newIsMobile && this.isMobile) {
            this.closeMobileSidebar();
        }

        // Refresh charts
        this.refreshCharts();
    }

    /**
     * Handle window scroll
     */
    handleScroll() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        // Update header shadow based on scroll
        const header = document.querySelector('.main-header');
        if (header) {
            header.classList.toggle('scrolled', scrollTop > 10);
        }

        // Show/hide scroll to top button
        this.toggleScrollToTop(scrollTop);
    }

    /**
     * Toggle scroll to top button
     */
    toggleScrollToTop(scrollTop) {
        const scrollBtn = document.getElementById('scroll-to-top');
        if (scrollBtn) {
            scrollBtn.classList.toggle('visible', scrollTop > 300);
        }
    }

    /**
     * Handle keyboard shortcuts
     */
    handleKeyboard(e) {
        // Ctrl/Cmd + K for search
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            this.focusSearch();
        }

        // Escape to close modals/dropdowns
        if (e.key === 'Escape') {
            this.closeAllDropdowns();
            this.closeMobileSidebar();
        }

        // Ctrl/Cmd + B for sidebar toggle
        if ((e.ctrlKey || e.metaKey) && e.key === 'b') {
            e.preventDefault();
            this.toggleSidebar();
        }
    }

    /**
     * Focus search input
     */
    focusSearch() {
        const searchInput = document.querySelector('.search-input');
        if (searchInput) {
            searchInput.focus();
            searchInput.select();
        }
    }

    /**
     * Close all dropdowns
     */
    closeAllDropdowns() {
        const dropdowns = document.querySelectorAll('.dropdown-menu.show');
        dropdowns.forEach(dropdown => {
            dropdown.classList.remove('show');
        });
    }

    /**
     * Refresh charts
     */
    refreshCharts() {
        // Trigger Chart.js resize
        Chart.helpers.each(Chart.instances, (instance) => {
            instance.resize();
        });

        // Trigger ApexCharts resize
        if (typeof ApexCharts !== 'undefined') {
            ApexCharts.exec(null, 'updateOptions', {}, true);
        }
    }

    /**
     * Add click effect to element
     */
    addClickEffect(element) {
        element.style.transform = 'scale(0.98)';
        setTimeout(() => {
            element.style.transform = '';
        }, 150);
    }

    /**
     * Show toast notification
     */
    showToast(type, message, duration = 5000) {
        const toast = document.createElement('div');
        toast.className = `toast-notification toast-${type}`;
        toast.innerHTML = `
            <div class="toast-icon">
                <i class="fas ${this.getToastIcon(type)}"></i>
            </div>
            <div class="toast-content">
                <div class="toast-message">${message}</div>
            </div>
            <button class="toast-close">
                <i class="fas fa-times"></i>
            </button>
        `;

        // Add to container
        let container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
        }

        container.appendChild(toast);

        // Show with animation
        setTimeout(() => {
            toast.classList.add('show');
        }, 10);

        // Auto hide
        setTimeout(() => {
            this.hideToast(toast);
        }, duration);

        // Manual close
        toast.querySelector('.toast-close').addEventListener('click', () => {
            this.hideToast(toast);
        });
    }

    /**
     * Get toast icon based on type
     */
    getToastIcon(type) {
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };
        return icons[type] || icons.info;
    }

    /**
     * Hide toast notification
     */
    hideToast(toast) {
        toast.classList.remove('show');
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }

    /**
     * Create scroll to top button
     */
    createScrollToTop() {
        const scrollBtn = document.createElement('button');
        scrollBtn.id = 'scroll-to-top';
        scrollBtn.className = 'scroll-to-top-btn';
        scrollBtn.innerHTML = '<i class="fas fa-chevron-up"></i>';
        scrollBtn.title = 'Scroll to top';

        scrollBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        document.body.appendChild(scrollBtn);
    }

    /**
     * Initialize dashboard
     */
    static init() {
        document.addEventListener('DOMContentLoaded', () => {
            new EnhancedResponsiveDashboard();
        });
    }
}

// Auto-initialize when DOM is ready
EnhancedResponsiveDashboard.init();
