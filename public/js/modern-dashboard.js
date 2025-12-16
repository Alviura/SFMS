/**
 * Modern Dashboard JavaScript
 * Handles all interactive functionality for the modern dashboard layout
 */

class ModernDashboard {
    constructor() {
        this.sidebar = null;
        this.sidebarOverlay = null;
        this.sidebarToggle = null;
        this.sidebarClose = null;
        this.navGroups = [];
        this.dropdowns = [];
        this.alerts = [];
        this.isInitialized = false;
        
        // Bind methods to maintain context
        this.handleSidebarToggle = this.handleSidebarToggle.bind(this);
        this.handleSidebarClose = this.handleSidebarClose.bind(this);
        this.handleOverlayClick = this.handleOverlayClick.bind(this);
        this.handleNavGroupToggle = this.handleNavGroupToggle.bind(this);
        this.handleDropdownToggle = this.handleDropdownToggle.bind(this);
        this.handleAlertClose = this.handleAlertClose.bind(this);
        this.handleOutsideClick = this.handleOutsideClick.bind(this);
        this.handleKeyDown = this.handleKeyDown.bind(this);
        this.handleResize = this.handleResize.bind(this);
    }

    /**
     * Initialize the dashboard
     */
    static init() {
        if (!window.modernDashboardInstance) {
            window.modernDashboardInstance = new ModernDashboard();
        }
        return window.modernDashboardInstance.initialize();
    }

    /**
     * Initialize all dashboard components
     */
    initialize() {
        if (this.isInitialized) {
            return this;
        }

        try {
            this.initializeElements();
            this.initializeSidebar();
            this.initializeNavigation();
            this.initializeDropdowns();
            this.initializeAlerts();
            this.initializeEventListeners();
            this.initializeSearch();
            
            this.isInitialized = true;
            console.log('Modern Dashboard initialized successfully');
        } catch (error) {
            console.error('Error initializing Modern Dashboard:', error);
        }

        return this;
    }

    /**
     * Initialize DOM elements
     */
    initializeElements() {
        this.sidebar = document.getElementById('modern-sidebar');
        this.sidebarOverlay = document.getElementById('sidebar-overlay');
        this.sidebarToggle = document.getElementById('sidebar-toggle');
        this.sidebarClose = document.getElementById('sidebar-close');
        
        this.navGroups = Array.from(document.querySelectorAll('.nav-group'));
        this.dropdowns = Array.from(document.querySelectorAll('[data-dropdown]'));
        this.alerts = Array.from(document.querySelectorAll('.alert'));
    }

    /**
     * Initialize sidebar functionality
     */
    initializeSidebar() {
        if (!this.sidebar) return;

        // Set initial state based on screen size
        this.updateSidebarState();

        // Add event listeners
        if (this.sidebarToggle) {
            this.sidebarToggle.addEventListener('click', this.handleSidebarToggle);
        }

        if (this.sidebarClose) {
            this.sidebarClose.addEventListener('click', this.handleSidebarClose);
        }

        if (this.sidebarOverlay) {
            this.sidebarOverlay.addEventListener('click', this.handleOverlayClick);
        }

        // Handle sidebar persistence
        this.loadSidebarState();
    }

    /**
     * Initialize navigation functionality
     */
    initializeNavigation() {
        this.navGroups.forEach(group => {
            const toggle = group.querySelector('.nav-group-toggle');
            if (toggle) {
                toggle.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.handleNavGroupToggle(group);
                });
            }
        });

        // Load saved navigation state
        this.loadNavigationState();
    }

    /**
     * Initialize dropdown functionality
     */
    initializeDropdowns() {
        // Initialize notification dropdown
        const notificationDropdown = document.querySelector('.notification-dropdown');
        if (notificationDropdown) {
            this.initializeNotificationDropdown(notificationDropdown);
        }

        // Initialize user dropdown
        const userDropdown = document.querySelector('.user-dropdown');
        if (userDropdown) {
            this.initializeUserDropdown(userDropdown);
        }
    }

    /**
     * Initialize notification dropdown
     */
    initializeNotificationDropdown(dropdown) {
        const button = dropdown.querySelector('.notification-btn');
        const menu = dropdown.querySelector('.notification-menu');
        
        if (!button || !menu) return;

        let timeout;
        
        dropdown.addEventListener('mouseenter', () => {
            clearTimeout(timeout);
            this.showDropdown(menu);
        });
        
        dropdown.addEventListener('mouseleave', () => {
            timeout = setTimeout(() => {
                this.hideDropdown(menu);
            }, 300);
        });

        // Handle click for mobile
        button.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.toggleDropdown(menu);
        });
    }

    /**
     * Initialize user dropdown
     */
    initializeUserDropdown(dropdown) {
        const button = dropdown.querySelector('.user-btn');
        const menu = dropdown.querySelector('.user-menu');
        
        if (!button || !menu) return;

        let timeout;
        
        dropdown.addEventListener('mouseenter', () => {
            clearTimeout(timeout);
            this.showDropdown(menu);
        });
        
        dropdown.addEventListener('mouseleave', () => {
            timeout = setTimeout(() => {
                this.hideDropdown(menu);
            }, 300);
        });

        // Handle click for mobile
        button.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            this.toggleDropdown(menu);
        });
    }

    /**
     * Initialize alert functionality
     */
    initializeAlerts() {
        this.alerts.forEach(alert => {
            const closeBtn = alert.querySelector('.alert-close');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    this.handleAlertClose(alert);
                });
            }

            // Auto-hide alerts after 5 seconds
            if (alert.dataset.autoHide !== 'false') {
                setTimeout(() => {
                    this.handleAlertClose(alert);
                }, 5000);
            }
        });
    }

    /**
     * Initialize global event listeners
     */
    initializeEventListeners() {
        // Handle outside clicks
        document.addEventListener('click', this.handleOutsideClick);
        
        // Handle keyboard events
        document.addEventListener('keydown', this.handleKeyDown);
        
        // Handle window resize
        window.addEventListener('resize', this.debounce(this.handleResize, 250));

        // Handle form submissions with loading states
        document.addEventListener('submit', this.handleFormSubmit.bind(this));
    }

    /**
     * Initialize search functionality
     */
    initializeSearch() {
        const searchInput = document.querySelector('.search-box input');
        if (!searchInput) return;

        let searchTimeout;
        
        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            const query = e.target.value.trim();
            
            if (query.length >= 2) {
                searchTimeout = setTimeout(() => {
                    this.performSearch(query);
                }, 300);
            }
        });

        // Handle search shortcuts
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchInput.focus();
            }
        });
    }

    /**
     * Handle sidebar toggle
     */
    handleSidebarToggle(e) {
        e.preventDefault();
        if (!this.sidebar) return;

        const isVisible = this.sidebar.classList.contains('show');
        
        if (isVisible) {
            this.hideSidebar();
        } else {
            this.showSidebar();
        }
        
        this.saveSidebarState(!isVisible);
    }

    /**
     * Handle sidebar close
     */
    handleSidebarClose(e) {
        e.preventDefault();
        this.hideSidebar();
        this.saveSidebarState(false);
    }

    /**
     * Handle overlay click
     */
    handleOverlayClick(e) {
        e.preventDefault();
        this.hideSidebar();
        this.saveSidebarState(false);
    }

    /**
     * Handle navigation group toggle
     */
    handleNavGroupToggle(group) {
        const isExpanded = group.classList.contains('expanded');
        
        if (isExpanded) {
            this.collapseNavGroup(group);
        } else {
            this.expandNavGroup(group);
        }
        
        this.saveNavigationState();
    }

    /**
     * Handle alert close
     */
    handleAlertClose(alert) {
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-10px)';
        
        setTimeout(() => {
            if (alert.parentNode) {
                alert.parentNode.removeChild(alert);
            }
        }, 300);
    }

    /**
     * Handle outside clicks
     */
    handleOutsideClick(e) {
        // Close dropdowns when clicking outside
        const dropdownMenus = document.querySelectorAll('.notification-menu, .user-menu');
        dropdownMenus.forEach(menu => {
            if (!menu.closest('.notification-dropdown, .user-dropdown').contains(e.target)) {
                this.hideDropdown(menu);
            }
        });
    }

    /**
     * Handle keyboard events
     */
    handleKeyDown(e) {
        // ESC key functionality
        if (e.key === 'Escape') {
            // Close sidebar on mobile
            if (window.innerWidth <= 768 && this.sidebar && this.sidebar.classList.contains('show')) {
                this.hideSidebar();
            }
            
            // Close dropdowns
            const openDropdowns = document.querySelectorAll('.notification-menu, .user-menu');
            openDropdowns.forEach(dropdown => {
                this.hideDropdown(dropdown);
            });
        }
    }

    /**
     * Handle window resize
     */
    handleResize() {
        this.updateSidebarState();
    }

    /**
     * Handle form submission
     */
    handleFormSubmit(e) {
        const form = e.target;
        const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
        
        if (submitBtn && !submitBtn.disabled) {
            this.showLoadingState(submitBtn);
            
            // Reset loading state after 5 seconds as fallback
            setTimeout(() => {
                this.hideLoadingState(submitBtn);
            }, 5000);
        }
    }

    /**
     * Show sidebar
     */
    showSidebar() {
        if (this.sidebar) {
            this.sidebar.classList.add('show');
        }
        if (this.sidebarOverlay) {
            this.sidebarOverlay.classList.add('show');
        }
    }

    /**
     * Hide sidebar
     */
    hideSidebar() {
        if (this.sidebar) {
            this.sidebar.classList.remove('show');
        }
        if (this.sidebarOverlay) {
            this.sidebarOverlay.classList.remove('show');
        }
    }

    /**
     * Update sidebar state based on screen size
     */
    updateSidebarState() {
        if (window.innerWidth <= 768) {
            // Mobile: hide sidebar by default
            if (this.sidebar && !this.sidebar.classList.contains('show')) {
                this.hideSidebar();
            }
        } else {
            // Desktop: always show sidebar
            if (this.sidebarOverlay) {
                this.sidebarOverlay.classList.remove('show');
            }
        }
    }

    /**
     * Expand navigation group
     */
    expandNavGroup(group) {
        group.classList.add('expanded');
        const items = group.querySelector('.nav-group-items');
        if (items) {
            // Set max-height for smooth animation
            items.style.maxHeight = items.scrollHeight + 'px';
        }
    }

    /**
     * Collapse navigation group
     */
    collapseNavGroup(group) {
        group.classList.remove('expanded');
        const items = group.querySelector('.nav-group-items');
        if (items) {
            items.style.maxHeight = '0px';
        }
    }

    /**
     * Show dropdown
     */
    showDropdown(dropdown) {
        dropdown.style.opacity = '1';
        dropdown.style.visibility = 'visible';
        dropdown.style.transform = 'translateY(0)';
    }

    /**
     * Hide dropdown
     */
    hideDropdown(dropdown) {
        dropdown.style.opacity = '0';
        dropdown.style.visibility = 'hidden';
        dropdown.style.transform = 'translateY(8px)';
    }

    /**
     * Toggle dropdown
     */
    toggleDropdown(dropdown) {
        const isVisible = dropdown.style.visibility === 'visible' || 
                         window.getComputedStyle(dropdown).visibility === 'visible';
        
        if (isVisible) {
            this.hideDropdown(dropdown);
        } else {
            this.showDropdown(dropdown);
        }
    }

    /**
     * Show loading state
     */
    showLoadingState(element) {
        element.disabled = true;
        const originalText = element.textContent;
        element.dataset.originalText = originalText;
        element.innerHTML = '<i class="feather" data-feather="loader"></i> Loading...';
        
        // Re-initialize feather icons
        if (window.feather) {
            feather.replace();
        }
    }

    /**
     * Hide loading state
     */
    hideLoadingState(element) {
        element.disabled = false;
        const originalText = element.dataset.originalText;
        if (originalText) {
            element.textContent = originalText;
        }
    }

    /**
     * Perform search
     */
    performSearch(query) {
        // This is a basic implementation - you can extend it based on your needs
        console.log('Searching for:', query);
        
        // You can implement actual search functionality here
        // For example, filter sidebar navigation items, make API calls, etc.
        this.highlightSearchResults(query);
    }

    /**
     * Highlight search results in navigation
     */
    highlightSearchResults(query) {
        const navItems = document.querySelectorAll('.nav-item-text, .nav-sub-item span');
        
        navItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            const searchQuery = query.toLowerCase();
            
            // Remove previous highlights
            item.innerHTML = item.textContent;
            
            if (text.includes(searchQuery)) {
                const regex = new RegExp(`(${searchQuery})`, 'gi');
                const highlightedText = item.textContent.replace(regex, '<mark>$1</mark>');
                item.innerHTML = highlightedText;
            }
        });

        // Clear highlights after 3 seconds
        setTimeout(() => {
            navItems.forEach(item => {
                item.innerHTML = item.textContent;
            });
        }, 3000);
    }

    /**
     * Save sidebar state to localStorage
     */
    saveSidebarState(isOpen) {
        try {
            localStorage.setItem('modernDashboard_sidebarOpen', JSON.stringify(isOpen));
        } catch (error) {
            console.warn('Unable to save sidebar state:', error);
        }
    }

    /**
     * Load sidebar state from localStorage
     */
    loadSidebarState() {
        try {
            const saved = localStorage.getItem('modernDashboard_sidebarOpen');
            if (saved !== null) {
                const isOpen = JSON.parse(saved);
                if (window.innerWidth > 768 && isOpen) {
                    this.showSidebar();
                }
            }
        } catch (error) {
            console.warn('Unable to load sidebar state:', error);
        }
    }

    /**
     * Save navigation state to localStorage
     */
    saveNavigationState() {
        try {
            const expandedGroups = this.navGroups
                .filter(group => group.classList.contains('expanded'))
                .map(group => group.dataset.group || group.querySelector('.nav-group-toggle .nav-item-text')?.textContent)
                .filter(Boolean);
                
            localStorage.setItem('modernDashboard_expandedGroups', JSON.stringify(expandedGroups));
        } catch (error) {
            console.warn('Unable to save navigation state:', error);
        }
    }

    /**
     * Load navigation state from localStorage
     */
    loadNavigationState() {
        try {
            const saved = localStorage.getItem('modernDashboard_expandedGroups');
            if (saved) {
                const expandedGroups = JSON.parse(saved);
                
                this.navGroups.forEach(group => {
                    const groupName = group.dataset.group || 
                                    group.querySelector('.nav-group-toggle .nav-item-text')?.textContent;
                    
                    if (expandedGroups.includes(groupName)) {
                        this.expandNavGroup(group);
                    }
                });
            }
        } catch (error) {
            console.warn('Unable to load navigation state:', error);
        }
    }

    /**
     * Utility: Debounce function
     */
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func.apply(this, args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    /**
     * Show notification
     */
    showNotification(message, type = 'info', duration = 4000) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} fade-in`;
        notification.innerHTML = `
            <i class="feather" data-feather="${this.getNotificationIcon(type)}"></i>
            ${message}
            <button type="button" class="alert-close">
                <i class="feather" data-feather="x"></i>
            </button>
        `;

        // Insert at the top of main wrapper
        const mainWrapper = document.querySelector('.main-wrapper');
        if (mainWrapper) {
            mainWrapper.insertBefore(notification, mainWrapper.firstChild);
        }

        // Initialize feather icons
        if (window.feather) {
            feather.replace();
        }

        // Add close event listener
        const closeBtn = notification.querySelector('.alert-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                this.handleAlertClose(notification);
            });
        }

        // Auto-hide after duration
        if (duration > 0) {
            setTimeout(() => {
                this.handleAlertClose(notification);
            }, duration);
        }

        return notification;
    }

    /**
     * Get notification icon based on type
     */
    getNotificationIcon(type) {
        const icons = {
            success: 'check-circle',
            error: 'alert-circle',
            warning: 'alert-triangle',
            info: 'info'
        };
        return icons[type] || 'info';
    }

    /**
     * Destroy the dashboard instance
     */
    destroy() {
        // Remove event listeners
        if (this.sidebarToggle) {
            this.sidebarToggle.removeEventListener('click', this.handleSidebarToggle);
        }
        if (this.sidebarClose) {
            this.sidebarClose.removeEventListener('click', this.handleSidebarClose);
        }
        if (this.sidebarOverlay) {
            this.sidebarOverlay.removeEventListener('click', this.handleOverlayClick);
        }

        document.removeEventListener('click', this.handleOutsideClick);
        document.removeEventListener('keydown', this.handleKeyDown);
        window.removeEventListener('resize', this.handleResize);

        this.isInitialized = false;
        window.modernDashboardInstance = null;
    }
}

// Auto-initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    ModernDashboard.init();
});

// Export for manual initialization
window.ModernDashboard = ModernDashboard;
