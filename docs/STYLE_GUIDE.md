# KingSmart Farm - Enhanced Responsive Dashboard Style Guide

## 🎨 Design System Overview

This style guide documents the enhanced responsive dashboard design system for KingSmart Farm, providing comprehensive guidelines for maintaining consistent and beautiful user interfaces across all devices.

## Color Palette

### Primary Colors
```css
--color-primary: #2563EB        /* Main brand color */
--color-primary-50: #EFF6FF     /* Lightest tint */
--color-primary-100: #DBEAFE    /* Very light */
--color-primary-200: #BFDBFE    /* Light */
--color-primary-300: #93C5FD    /* Medium light */
--color-primary-400: #60A5FA    /* Medium */
--color-primary-500: #3B82F6    /* Base */
--color-primary-600: #2563EB    /* Primary (same as base) */
--color-primary-700: #1D4ED8    /* Dark */
--color-primary-800: #1E40AF    /* Very dark */
--color-primary-900: #1E3A8A    /* Darkest */
```

### Semantic Colors
```css
/* Success - Green */
--color-emerald-50: #ECFDF5
--color-emerald-500: #10B981
--color-emerald-600: #059669

/* Warning - Amber */
--color-amber-50: #FFFBEB
--color-amber-500: #F59E0B
--color-amber-600: #D97706

/* Danger - Rose */
--color-rose-50: #FFF1F2
--color-rose-500: #EF4444
--color-rose-600: #DC2626

/* Info - Cyan */
--color-cyan-50: #ECFEFF
--color-cyan-500: #06B6D4
--color-cyan-600: #0891B2
```

### Gradients
```css
--gradient-primary: linear-gradient(135deg, var(--color-primary-600), var(--color-primary-500));
--gradient-success: linear-gradient(135deg, var(--color-emerald-600), var(--color-emerald-500));
--gradient-warning: linear-gradient(135deg, var(--color-amber-600), var(--color-amber-500));
--gradient-danger: linear-gradient(135deg, var(--color-rose-600), var(--color-rose-500));
```

## Typography

### Font Stack
```css
--font-family-display: 'Inter', 'SF Pro Display', -apple-system, BlinkMacSystemFont, sans-serif;
--font-family-body: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
--font-family-mono: 'SF Mono', 'Monaco', 'Inconsolata', 'Roboto Mono', monospace;
```

### Font Sizes
```css
--font-size-xs: 0.75rem      /* 12px */
--font-size-sm: 0.875rem     /* 14px */
--font-size-base: 1rem       /* 16px */
--font-size-lg: 1.125rem     /* 18px */
--font-size-xl: 1.25rem      /* 20px */
--font-size-2xl: 1.5rem      /* 24px */
--font-size-3xl: 1.875rem    /* 30px */
--font-size-4xl: 2.25rem     /* 36px */
```

### Font Weights
```css
--font-weight-thin: 100
--font-weight-light: 300
--font-weight-normal: 400
--font-weight-medium: 500
--font-weight-semibold: 600
--font-weight-bold: 700
--font-weight-extrabold: 800
--font-weight-black: 900
```

## Spacing System

### Scale
```css
--space-1: 0.25rem      /* 4px */
--space-2: 0.5rem       /* 8px */
--space-3: 0.75rem      /* 12px */
--space-4: 1rem         /* 16px */
--space-5: 1.25rem      /* 20px */
--space-6: 1.5rem       /* 24px */
--space-8: 2rem         /* 32px */
--space-10: 2.5rem      /* 40px */
--space-12: 3rem        /* 48px */
--space-16: 4rem        /* 64px */
--space-20: 5rem        /* 80px */
--space-24: 6rem        /* 96px */
```

## Component Library

### 1. Enhanced Buttons

#### Primary Button
```html
<button class="btn-modern primary">
    <i class="fas fa-save"></i>
    Save Changes
</button>
```

#### Button Variants
```html
<button class="btn-modern success">Success</button>
<button class="btn-modern warning">Warning</button>
<button class="btn-modern danger">Danger</button>
<button class="btn-modern outline">Outline</button>
<button class="btn-modern ghost">Ghost</button>
```

### 2. Enhanced Cards

#### Dashboard Card
```html
<div class="dashboard-card">
    <div class="card-header">
        <h5 class="card-title">Card Title</h5>
    </div>
    <div class="card-body">
        Card content goes here
    </div>
</div>
```

#### Metric Card
```html
<div class="metric-card">
    <div class="metric-header">
        <div class="metric-icon">
            <i class="fas fa-cow"></i>
        </div>
    </div>
    <div class="metric-value">152</div>
    <div class="metric-label">Total Cattle</div>
    <div class="metric-change positive">
        <i class="fas fa-arrow-up"></i>
        <span>+8.3%</span>
    </div>
</div>
```

### 3. Enhanced Forms

#### Modern Form Control
```html
<div class="input-group-modern">
    <i class="fas fa-user input-icon"></i>
    <input type="text" class="form-control-modern" placeholder="Enter name..." required>
</div>
```

### 4. Status Badges
```html
<span class="status-badge success">Active</span>
<span class="status-badge warning">Pending</span>
<span class="status-badge danger">Critical</span>
<span class="status-badge info">Processing</span>
```

### 5. Progress Bars
```html
<div class="progress-bar-modern">
    <div class="progress-fill" data-progress="75" style="width: 75%;"></div>
</div>
```

## Responsive Breakpoints

### Mobile First Approach
```css
/* Mobile (default) */
/* 0px and up */

/* Small tablets */
@media (min-width: 576px) { ... }

/* Tablets */
@media (min-width: 768px) { ... }

/* Small desktops */
@media (min-width: 992px) { ... }

/* Large desktops */
@media (min-width: 1200px) { ... }

/* Extra large screens */
@media (min-width: 1400px) { ... }
```

### Layout Variables
```css
--sidebar-width: 288px
--sidebar-collapsed-width: 88px
--header-height: 80px
--mobile-header-height: 64px
--content-max-width: 1400px
```

## Shadows and Elevation

```css
--shadow-xs: 0 1px 2px 0 rgb(0 0 0 / 0.05);
--shadow-sm: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
--shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
--shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
--shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
```

## Border Radius

```css
--radius-none: 0px
--radius-xs: 0.125rem    /* 2px */
--radius-sm: 0.25rem     /* 4px */
--radius-base: 0.375rem  /* 6px */
--radius-md: 0.5rem      /* 8px */
--radius-lg: 0.75rem     /* 12px */
--radius-xl: 1rem        /* 16px */
--radius-2xl: 1.5rem     /* 24px */
--radius-full: 9999px
```

## Transitions and Animations

```css
--transition-all: all 150ms cubic-bezier(0.4, 0, 0.2, 1);
--transition-colors: color, background-color, border-color 150ms cubic-bezier(0.4, 0, 0.2, 1);
--transition-opacity: opacity 150ms cubic-bezier(0.4, 0, 0.2, 1);
--transition-transform: transform 150ms cubic-bezier(0.4, 0, 0.2, 1);
--transition-smooth: all 300ms cubic-bezier(0.25, 0.46, 0.45, 0.94);
```

## Dark Theme Support

The design system includes full dark theme support with automatic variable switching:

```css
[data-theme="dark"] {
    --color-white: #1F2937;
    --bg-primary: #1F2937;
    --bg-secondary: #111827;
    --color-gray-50: #374151;
    --color-gray-800: #F9FAFB;
    /* ... additional dark theme variables */
}
```

## Accessibility Guidelines

### Focus States
- All interactive elements must have visible focus indicators
- Focus indicators should be 2px outline with 2px offset
- Use `--color-primary-500` for focus colors

### Color Contrast
- Text on backgrounds must meet WCAG AA standards (4.5:1)
- Important UI elements should meet AAA standards (7:1)
- Use the semantic color system for status indicators

### Screen Reader Support
- All interactive elements must have appropriate ARIA labels
- Use semantic HTML elements when possible
- Provide alternative text for all images and icons

### Keyboard Navigation
- All functionality must be accessible via keyboard
- Tab order should be logical and intuitive
- Provide keyboard shortcuts for common actions:
  - `Ctrl+K`: Search
  - `Ctrl+B`: Toggle sidebar
  - `Esc`: Close modals/dropdowns

## Animation Guidelines

### Performance
- Use `transform` and `opacity` for animations when possible
- Avoid animating layout properties (`width`, `height`, `padding`)
- Keep animation durations under 300ms for micro-interactions

### Reduced Motion
- Respect `prefers-reduced-motion: reduce` media query
- Disable animations for users who prefer reduced motion
- Maintain functionality without animations

## Browser Support

### Minimum Support
- Chrome 88+
- Firefox 85+
- Safari 14+
- Edge 88+

### Progressive Enhancement
- Core functionality works without JavaScript
- Enhanced features gracefully degrade
- Mobile-first responsive design

## Usage Examples

### Creating a New Page
```html
@extends('layouts.enhanced-responsive-dashboard')

@section('title', 'Page Title')

@section('page_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Page Title</h1>
            <p class="page-subtitle">Page description</p>
        </div>
        <div class="page-actions">
            <button class="btn-modern primary">
                <i class="fas fa-plus"></i>
                Add New
            </button>
        </div>
    </div>
@endsection

@section('content')
    <div class="row g-4">
        <div class="col-lg-12">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="card-title">Content</h5>
                </div>
                <div class="card-body">
                    Your content here
                </div>
            </div>
        </div>
    </div>
@endsection
```

## Best Practices

### Performance
1. Use CSS custom properties for theming
2. Minimize reflows and repaints
3. Use efficient selectors
4. Optimize animations

### Maintainability
1. Follow consistent naming conventions
2. Use the design system variables
3. Document component variations
4. Keep components modular

### User Experience
1. Provide immediate feedback for interactions
2. Use consistent patterns across pages
3. Implement proper loading states
4. Ensure fast page transitions

---

This style guide should be referenced for all new development and maintained as the design system evolves.
