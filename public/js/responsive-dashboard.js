/**
 * Responsive Dashboard JavaScript
 * KingSmart Farm Management System
 */

'use strict';

class ResponsiveDashboard {
    constructor() {
        this.sidebar = document.getElementById('sidebar');
        this.sidebarOverlay = document.getElementById('sidebar-overlay');
        this.mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        this.sidebarToggle = document.getElementById('sidebar-toggle');
        this.searchInput = document.querySelector('.search-input');
        this.sidebarSearchInput = document.getElementById('sidebar-search');
        
        this.isMobile = window.innerWidth < 992;
        this.isTablet = window.innerWidth >= 768 && window.innerWidth < 1200;
        this.sidebarCollapsed = false;
        
        this.init();
    }
    
    init() {
        this.bindEvents();
        this.initializeNavigation();
        this.initializeDropdowns();
        this.initializeSearch();
        this.initializeKeyboardShortcuts();
        this.handleResize();
        
        // Initialize sidebar state based on screen size
        if (this.isMobile) {
            this.closeSidebar();
        }
        
        console.log('ResponsiveDashboard initialized');
    }
    
    bindEvents() {
        // Mobile menu toggle
        if (this.mobileMenuToggle) {
            this.mobileMenuToggle.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggleMobileSidebar();
            });
        }
        
        // Desktop sidebar toggle
        if (this.sidebarToggle) {
            this.sidebarToggle.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggleSidebar();
            });
        }
        
        // Sidebar overlay (mobile)
        if (this.sidebarOverlay) {
            this.sidebarOverlay.addEventListener('click', () => {
                this.closeSidebar();
            });
        }
        
        // Window resize handler
        window.addEventListener('resize', () => {
            this.debounce(this.handleResize.bind(this), 250)();
        });
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.dropdown')) {
                this.closeAllDropdowns();
            }
        });
        
        // Escape key handler
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.handleEscapeKey();
            }
        });
    }
    
    initializeNavigation() {
        // Handle navigation menu items with submenus
        const navItems = document.querySelectorAll('.nav-item.has-submenu');
        
        navItems.forEach(item => {
            const navLink = item.querySelector('.nav-link');
            const submenu = item.querySelector('.submenu');
            
            if (navLink && submenu) {
                navLink.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.toggleSubmenu(item);
                });
            }
        });
        
        // Handle active states
        this.updateActiveStates();
        
        // Auto-expand active submenus on page load
        this.expandActiveSubmenus();
    }
    
    initializeDropdowns() {
        const dropdownToggles = document.querySelectorAll('[data-bs-toggle="dropdown"]');
        
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                const dropdown = toggle.closest('.dropdown');
                const menu = dropdown.querySelector('.dropdown-menu');
                
                if (menu) {
                    this.toggleDropdown(dropdown, menu);
                }
            });
        });
    }
    
    initializeSearch() {
        // Global search functionality
        if (this.searchInput) {
            this.searchInput.addEventListener('input', (e) => {
                this.debounce(this.handleGlobalSearch.bind(this), 300)(e.target.value);
            });
        }
        
        // Sidebar search functionality
        if (this.sidebarSearchInput) {
            this.sidebarSearchInput.addEventListener('input', (e) => {
                this.debounce(this.handleSidebarSearch.bind(this), 300)(e.target.value);
            });
        }
    }
    
    initializeKeyboardShortcuts() {
        document.addEventListener('keydown', (e) => {
            // Ctrl/Cmd + K for search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                this.focusSearch();
            }
            
            // Alt + M for mobile menu toggle
            if (e.altKey && e.key === 'm' && this.isMobile) {
                e.preventDefault();
                this.toggleMobileSidebar();
            }
            
            // Alt + S for sidebar toggle
            if (e.altKey && e.key === 's' && !this.isMobile) {
                e.preventDefault();
                this.toggleSidebar();
            }
        });
    }
    
    toggleMobileSidebar() {
        if (!this.sidebar) return;
        
        const isActive = this.sidebar.classList.contains('active');
        
        if (isActive) {
            this.closeSidebar();
        } else {
            this.openSidebar();
        }
        
        // Animate hamburger menu
        this.animateHamburgerMenu(!isActive);
    }
    
    toggleSidebar() {
        if (this.isMobile) {
            this.toggleMobileSidebar();
            return;
        }
        
        if (!this.sidebar) return;
        
        this.sidebarCollapsed = !this.sidebarCollapsed;
        
        if (this.sidebarCollapsed) {
            this.sidebar.classList.add('collapsed');
        } else {
            this.sidebar.classList.remove('collapsed');
        }
        
        // Store preference in localStorage
        localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed.toString());
        
        // Trigger resize event to update charts and components
        setTimeout(() => {
            window.dispatchEvent(new Event('resize'));
        }, 300);
    }
    
    openSidebar() {
        if (!this.sidebar || !this.sidebarOverlay) return;
        
        this.sidebar.classList.add('active');
        this.sidebarOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        // Focus management for accessibility
        const firstFocusable = this.sidebar.querySelector('a, button, input');
        if (firstFocusable) {
            setTimeout(() => firstFocusable.focus(), 100);
        }
    }
    
    closeSidebar() {
        if (!this.sidebar || !this.sidebarOverlay) return;
        
        this.sidebar.classList.remove('active');
        this.sidebarOverlay.classList.remove('active');
        document.body.style.overflow = '';
        
        this.animateHamburgerMenu(false);
    }
    
    animateHamburgerMenu(isOpen) {
        if (!this.mobileMenuToggle) return;
        
        if (isOpen) {
            this.mobileMenuToggle.classList.add('active');
        } else {
            this.mobileMenuToggle.classList.remove('active');
        }
    }
    
    toggleSubmenu(navItem) {
        const isOpen = navItem.classList.contains('open');
        const submenu = navItem.querySelector('.submenu');
        
        if (!submenu) return;
        
        // Close other open submenus (accordion behavior)
        const otherOpenItems = document.querySelectorAll('.nav-item.has-submenu.open');
        otherOpenItems.forEach(item => {
            if (item !== navItem) {
                item.classList.remove('open');
            }
        });
        
        if (isOpen) {
            navItem.classList.remove('open');
        } else {
            navItem.classList.add('open');
        }
        
        // Animate submenu
        this.animateSubmenu(submenu, !isOpen);
    }
    
    animateSubmenu(submenu, shouldOpen) {
        if (shouldOpen) {
            submenu.style.maxHeight = submenu.scrollHeight + 'px';
        } else {
            submenu.style.maxHeight = '0px';
        }
    }
    
    toggleDropdown(dropdown, menu) {
        const isOpen = dropdown.classList.contains('show');
        
        // Close all other dropdowns
        this.closeAllDropdowns();
        
        if (!isOpen) {
            dropdown.classList.add('show');
            menu.classList.add('show');
            
            // Position dropdown if needed
            this.positionDropdown(dropdown, menu);
            
            // Add animation class
            menu.style.opacity = '0';
            menu.style.transform = 'translateY(-10px)';
            
            setTimeout(() => {
                menu.style.opacity = '1';
                menu.style.transform = 'translateY(0)';
            }, 10);
        }
    }
    
    closeAllDropdowns() {
        const openDropdowns = document.querySelectorAll('.dropdown.show');
        
        openDropdowns.forEach(dropdown => {
            const menu = dropdown.querySelector('.dropdown-menu');
            
            dropdown.classList.remove('show');
            if (menu) {
                menu.classList.remove('show');
            }
        });
    }
    
    positionDropdown(dropdown, menu) {
        // Simple positioning logic - can be enhanced based on needs
        const rect = dropdown.getBoundingClientRect();
        const menuRect = menu.getBoundingClientRect();
        const viewportHeight = window.innerHeight;
        
        // Check if dropdown would go off-screen
        if (rect.bottom + menuRect.height > viewportHeight) {
            menu.classList.add('dropdown-menu-up');
        } else {
            menu.classList.remove('dropdown-menu-up');
        }
    }
    
    handleGlobalSearch(query) {
        if (!query.trim()) return;
        
        // Implement global search functionality
        console.log('Global search:', query);
        
        // Show search suggestions or results
        this.showSearchSuggestions(query);
    }
    
    handleSidebarSearch(query) {
        const navItems = document.querySelectorAll('.nav-item');
        
        if (!query.trim()) {
            // Show all items
            navItems.forEach(item => {
                item.style.display = '';
            });
            return;
        }
        
        const searchTerm = query.toLowerCase();
        
        navItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            const shouldShow = text.includes(searchTerm);
            
            item.style.display = shouldShow ? '' : 'none';
            
            // If submenu item matches, show parent too
            if (shouldShow && item.closest('.submenu')) {
                const parentNavItem = item.closest('.nav-item.has-submenu');
                if (parentNavItem) {
                    parentNavItem.style.display = '';
                    parentNavItem.classList.add('open');
                }
            }
        });
    }
    
    showSearchSuggestions(query) {
        // Implement search suggestions
        // This would typically make an API call and show results
        console.log('Showing search suggestions for:', query);
    }
    
    focusSearch() {
        if (this.searchInput) {
            this.searchInput.focus();
        } else if (this.sidebarSearchInput) {
            this.sidebarSearchInput.focus();
        }
    }
    
    updateActiveStates() {
        const currentPath = window.location.pathname;
        const navLinks = document.querySelectorAll('.nav-link, .submenu-link');
        
        navLinks.forEach(link => {
            const href = link.getAttribute('href');
            
            if (href && currentPath.startsWith(href) && href !== '/') {
                link.classList.add('active');
                
                // If it's a submenu link, also activate parent
                const parentNavItem = link.closest('.nav-item.has-submenu');
                if (parentNavItem) {
                    parentNavItem.querySelector('.nav-link').classList.add('active');
                }
            }
        });
    }
    
    expandActiveSubmenus() {
        const activeSubmenus = document.querySelectorAll('.submenu-link.active');
        
        activeSubmenus.forEach(link => {
            const parentNavItem = link.closest('.nav-item.has-submenu');
            if (parentNavItem) {
                parentNavItem.classList.add('open');
            }
        });
    }
    
    handleResize() {
        const newIsMobile = window.innerWidth < 992;
        const newIsTablet = window.innerWidth >= 768 && window.innerWidth < 1200;
        
        // Update mobile state
        if (this.isMobile !== newIsMobile) {
            this.isMobile = newIsMobile;
            
            if (this.isMobile) {
                // Switched to mobile
                this.closeSidebar();
                this.sidebar?.classList.remove('collapsed');
            } else {
                // Switched to desktop
                this.sidebar?.classList.remove('active');
                this.sidebarOverlay?.classList.remove('active');
                document.body.style.overflow = '';
                
                // Restore sidebar collapsed state
                const savedState = localStorage.getItem('sidebarCollapsed');
                if (savedState === 'true') {
                    this.sidebar?.classList.add('collapsed');
                    this.sidebarCollapsed = true;
                }
            }
        }
        
        this.isTablet = newIsTablet;
        
        // Close dropdowns on resize
        this.closeAllDropdowns();
    }
    
    handleEscapeKey() {
        // Close any open modals, dropdowns, or mobile sidebar
        this.closeAllDropdowns();
        
        if (this.isMobile && this.sidebar?.classList.contains('active')) {
            this.closeSidebar();
        }
    }
    
    // Utility functions
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Public API methods
    refreshStats() {
        const refreshButtons = document.querySelectorAll('.stats-refresh');
        refreshButtons.forEach(button => {
            button.classList.add('fa-spin');
            
            setTimeout(() => {
                button.classList.remove('fa-spin');
            }, 1000);
        });
        
        // Trigger stats refresh (would typically make API call)
        console.log('Refreshing dashboard stats...');
    }
    
    showNotification(type, title, message) {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-modern alert-dismissible`;
        
        notification.innerHTML = `
            <div class="alert-icon">
                <i class="fas fa-${this.getNotificationIcon(type)}"></i>
            </div>
            <div class="alert-content">
                <div class="alert-title">${title}</div>
                <div class="alert-message">${message}</div>
            </div>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        // Insert at top of content
        const contentContainer = document.querySelector('.content-container');
        if (contentContainer) {
            contentContainer.insertBefore(notification, contentContainer.firstChild);
        }
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }
    
    getNotificationIcon(type) {
        const icons = {
            success: 'check-circle',
            danger: 'exclamation-circle',
            warning: 'exclamation-triangle',
            info: 'info-circle'
        };
        
        return icons[type] || 'info-circle';
    }
    
    // Animation helpers
    fadeIn(element, duration = 300) {
        element.style.opacity = '0';
        element.style.display = 'block';
        
        setTimeout(() => {
            element.style.transition = `opacity ${duration}ms ease-in-out`;
            element.style.opacity = '1';
        }, 10);
    }
    
    fadeOut(element, duration = 300) {
        element.style.transition = `opacity ${duration}ms ease-in-out`;
        element.style.opacity = '0';
        
        setTimeout(() => {
            element.style.display = 'none';
        }, duration);
    }
}

// Theme management
class ThemeManager {
    constructor() {
        this.theme = localStorage.getItem('theme') || 'light';
        this.init();
    }
    
    init() {
        this.applyTheme();
        this.bindEvents();
    }
    
    bindEvents() {
        // Listen for theme toggle buttons if they exist
        const themeToggle = document.querySelector('[data-theme-toggle]');
        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                this.toggleTheme();
            });
        }
    }
    
    toggleTheme() {
        this.theme = this.theme === 'light' ? 'dark' : 'light';
        this.applyTheme();
        localStorage.setItem('theme', this.theme);
    }
    
    applyTheme() {
        document.documentElement.setAttribute('data-theme', this.theme);
        
        // Update theme toggle button if exists
        const themeToggle = document.querySelector('[data-theme-toggle]');
        if (themeToggle) {
            const icon = themeToggle.querySelector('i');
            if (icon) {
                icon.className = this.theme === 'light' ? 'fas fa-moon' : 'fas fa-sun';
            }
        }
    }
}

// Performance monitoring
class PerformanceMonitor {
    constructor() {
        this.metrics = {
            loadTime: 0,
            renderTime: 0,
            interactionTime: 0
        };
        
        this.init();
    }
    
    init() {
        // Monitor page load performance
        window.addEventListener('load', () => {
            this.measureLoadTime();
        });
        
        // Monitor interaction performance
        this.monitorInteractions();
    }
    
    measureLoadTime() {
        if (performance.timing) {
            this.metrics.loadTime = performance.timing.loadEventEnd - performance.timing.navigationStart;
            console.log(`Page load time: ${this.metrics.loadTime}ms`);
        }
    }
    
    monitorInteractions() {
        const observer = new PerformanceObserver((list) => {
            for (const entry of list.getEntries()) {
                if (entry.entryType === 'measure') {
                    console.log(`${entry.name}: ${entry.duration}ms`);
                }
            }
        });
        
        try {
            observer.observe({ entryTypes: ['measure'] });
        } catch (e) {
            // Performance Observer not supported
        }
    }
    
    startMeasure(name) {
        performance.mark(`${name}-start`);
    }
    
    endMeasure(name) {
        performance.mark(`${name}-end`);
        performance.measure(name, `${name}-start`, `${name}-end`);
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    // Initialize main dashboard
    window.dashboardInstance = new ResponsiveDashboard();
    
    // Initialize theme manager
    window.themeManager = new ThemeManager();
    
    // Initialize performance monitor
    window.performanceMonitor = new PerformanceMonitor();
    
    // Global utility functions
    window.showNotification = (type, title, message) => {
        window.dashboardInstance.showNotification(type, title, message);
    };
    
    window.refreshStats = () => {
        window.dashboardInstance.refreshStats();
    };
    
    // Setup global error handling
    window.addEventListener('error', (e) => {
        console.error('Global error:', e.error);
        
        if (window.dashboardInstance) {
            window.dashboardInstance.showNotification(
                'danger',
                'Application Error',
                'An unexpected error occurred. Please refresh the page if the problem persists.'
            );
        }
    });
    
    // Setup unhandled promise rejection handling
    window.addEventListener('unhandledrejection', (e) => {
        console.error('Unhandled promise rejection:', e.reason);
        
        if (window.dashboardInstance) {
            window.dashboardInstance.showNotification(
                'warning',
                'Network Error',
                'A network request failed. Please check your connection.'
            );
        }
    });
});

// Service Worker registration (for PWA capabilities)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then((registration) => {
                console.log('SW registered: ', registration);
            })
            .catch((registrationError) => {
                console.log('SW registration failed: ', registrationError);
            });
    });
}

// Export for module usage if needed
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        ResponsiveDashboard,
        ThemeManager,
        PerformanceMonitor
    };
}
