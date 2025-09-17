# Uniform UI Design System Guide

## Overview

This guide outlines the uniform design system implemented across both Superadmin and Operator interfaces to ensure consistency, maintainability, and a professional user experience.

## Design Principles

### 1. Consistency
- **Color Scheme**: Unified color palette using CSS custom properties
- **Typography**: Consistent font weights, sizes, and spacing
- **Components**: Reusable UI components with standardized styling
- **Layout**: Consistent spacing, padding, and margins

### 2. Accessibility
- **Color Contrast**: High contrast ratios for readability
- **Focus States**: Clear focus indicators for keyboard navigation
- **Responsive Design**: Mobile-first approach with breakpoint consistency

### 3. User Experience
- **Intuitive Navigation**: Consistent navigation patterns
- **Visual Hierarchy**: Clear information architecture
- **Loading States**: Consistent loading indicators
- **Error Handling**: Uniform error messages and validation

## Color System

### Primary Colors
```css
--primary-color: #0d6efd;      /* Main brand color */
--success-color: #198754;      /* Success states */
--warning-color: #ffc107;      /* Warning states */
--danger-color: #dc3545;       /* Error states */
--info-color: #0dcaf0;         /* Information states */
--secondary-color: #6c757d;    /* Secondary elements */
```

### Light Variants
```css
--primary-light: rgba(13, 110, 253, 0.1);
--success-light: rgba(25, 135, 84, 0.1);
--warning-light: rgba(255, 193, 7, 0.1);
--danger-light: rgba(220, 53, 69, 0.1);
--info-light: rgba(13, 202, 240, 0.1);
--secondary-light: rgba(108, 117, 125, 0.1);
```

## Component Library

### 1. Page Header Component
**File**: `resources/views/shared/partials/page-header.blade.php`

**Usage**:
```php
@include('shared.partials.page-header', [
    'title' => 'Driver Management',
    'subtitle' => 'Manage all drivers',
    'icon' => 'fas fa-users',
    'actionButton' => '<button class="btn btn-primary">Add Driver</button>'
])
```

### 2. Filter Section Component
**File**: `resources/views/shared/partials/filter-section.blade.php`

**Usage**:
```php
@include('shared.partials.filter-section', [
    'action' => route('drivers.list'),
    'searchPlaceholder' => 'Search drivers...',
    'showStatusFilter' => true,
    'showBannedStatus' => true,
    'paginationInfo' => $drivers->firstItem() . '–' . $drivers->lastItem() . ' of ' . $drivers->total()
])
```

### 3. Data Table Component
**File**: `resources/views/shared/partials/data-table.blade.php`

**Usage**:
```php
@include('shared.partials.data-table', [
    'headers' => ['DRIVER', 'CONTACT', 'STATUS', 'ACTIONS'],
    'items' => $drivers,
    'pagination' => $drivers,
    'rowTemplate' => function($driver) {
        return view('partials.driver-row', compact('driver'));
    },
    'emptyTitle' => 'No drivers found',
    'emptyMessage' => 'Get started by adding your first driver.',
    'emptyAction' => '<button class="btn btn-primary">Add Driver</button>'
])
```

### 4. Status Badge Component
**File**: `resources/views/shared/partials/status-badge.blade.php`

**Usage**:
```php
@include('shared.partials.status-badge', ['status' => $driver->status])
```

**Supported Statuses**:
- `active` - Green badge
- `inactive` - Yellow badge
- `banned` - Red badge
- `online` - Green badge with location icon
- `offline` - Gray badge with location icon

### 5. User Avatar Component
**File**: `resources/views/shared/partials/user-avatar.blade.php`

**Usage**:
```php
@include('shared.partials.user-avatar', [
    'user' => $driver,
    'size' => 40,
    'showId' => true,
    'subtitle' => 'Driver ID: #' . $driver->id
])
```

### 6. Action Dropdown Component
**File**: `resources/views/shared/partials/action-dropdown.blade.php`

**Usage**:
```php
@include('shared.partials.action-dropdown', [
    'showView' => true,
    'viewUrl' => route('drivers.show', $driver->id),
    'showEdit' => true,
    'editUrl' => route('drivers.edit', $driver->id),
    'showDelete' => true,
    'deleteUrl' => route('drivers.destroy', $driver->id),
    'deleteConfirmMessage' => 'Are you sure you want to delete this driver?'
])
```

## Layout Structure

### Dashboard Layout
Both Superadmin and Operator dashboards follow the same structure:

1. **Header Section**
   - Page title with icon
   - User profile dropdown
   - Welcome message

2. **Statistics Cards**
   - 4-column grid layout
   - Consistent card styling
   - Icon + number + description format

3. **Content Area**
   - Map integration
   - Data tables
   - Action buttons

### List Page Layout
All list pages follow this structure:

1. **Page Header**
   - Title with icon
   - Subtitle with count
   - Primary action button

2. **Filter Section**
   - Search input
   - Status filter
   - Quick filter pills
   - Pagination info

3. **Data Table**
   - Responsive table
   - Consistent column headers
   - Action dropdowns
   - Empty state handling

## Typography

### Headings
```css
h1 { font-size: 1.5rem; font-weight: 700; }
h2 { font-size: 1.25rem; font-weight: 600; }
h3 { font-size: 1.125rem; font-weight: 600; }
h4 { font-size: 1rem; font-weight: 600; }
```

### Body Text
```css
.text-muted { color: #6c757d; }
.text-primary { color: var(--primary-color); }
.fw-semibold { font-weight: 600; }
.fw-bold { font-weight: 700; }
```

## Spacing System

### Margins and Padding
```css
.mb-1 { margin-bottom: 0.25rem; }
.mb-2 { margin-bottom: 0.5rem; }
.mb-3 { margin-bottom: 1rem; }
.mb-4 { margin-bottom: 1.5rem; }
.mb-5 { margin-bottom: 3rem; }

.p-1 { padding: 0.25rem; }
.p-2 { padding: 0.5rem; }
.p-3 { padding: 1rem; }
.p-4 { padding: 1.5rem; }
.p-5 { padding: 3rem; }
```

## Responsive Design

### Breakpoints
```css
/* Mobile First */
@media (min-width: 576px) { /* Small devices */ }
@media (min-width: 768px) { /* Medium devices */ }
@media (min-width: 992px) { /* Large devices */ }
@media (min-width: 1200px) { /* Extra large devices */ }
```

### Mobile Adaptations
- Stacked card layouts
- Collapsible navigation
- Touch-friendly button sizes
- Simplified table views

## Animation and Transitions

### Hover Effects
```css
.btn:hover { transform: translateY(-1px); }
.card:hover { box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15); }
```

### Loading States
```css
.loading { opacity: 0.6; pointer-events: none; }
.loading::after { /* Spinner animation */ }
```

### Page Transitions
```css
.fade-in { animation: fadeIn 0.3s ease-in; }
```

## Form Styling

### Input Fields
```css
.form-control, .form-select {
    border-radius: 0.375rem;
    border: 1px solid #dee2e6;
    padding: 0.5rem 0.75rem;
    transition: border-color 0.15s ease-in-out;
}
```

### Validation States
```css
.is-invalid { border-color: var(--danger-color); }
.is-valid { border-color: var(--success-color); }
.invalid-feedback { color: var(--danger-color); }
```

## Modal Styling

### Modal Structure
```css
.modal-content {
    border: none;
    border-radius: 0.5rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}
```

### Modal Sizes
- `modal-sm` - Small modals
- `modal` - Default size
- `modal-lg` - Large modals
- `modal-xl` - Extra large modals

## Implementation Guidelines

### 1. Use Shared Components
Always use the shared components instead of creating custom ones:
- Page headers
- Filter sections
- Data tables
- Status badges
- User avatars
- Action dropdowns

### 2. Follow Color Guidelines
Use the defined CSS custom properties:
```css
color: var(--primary-color);
background-color: var(--primary-light);
```

### 3. Maintain Consistent Spacing
Use Bootstrap spacing utilities:
```html
<div class="mb-4">Content</div>
<div class="p-3">Content</div>
```

### 4. Implement Responsive Design
Always test on multiple screen sizes and use responsive utilities:
```html
<div class="col-md-6 col-lg-4">Content</div>
```

### 5. Use Semantic HTML
Structure content properly:
```html
<main class="container-fluid">
    <header>Page header</header>
    <section>Main content</section>
    <footer>Footer content</footer>
</main>
```

## Best Practices

### 1. Accessibility
- Use proper ARIA labels
- Ensure keyboard navigation
- Maintain color contrast ratios
- Provide alt text for images

### 2. Performance
- Minimize CSS and JavaScript
- Use efficient selectors
- Optimize images
- Implement lazy loading

### 3. Maintainability
- Use consistent naming conventions
- Document custom components
- Follow DRY principles
- Regular code reviews

### 4. User Experience
- Provide clear feedback
- Handle loading states
- Implement error boundaries
- Use progressive enhancement

## Testing Checklist

### Visual Consistency
- [ ] Colors match design system
- [ ] Typography is consistent
- [ ] Spacing follows guidelines
- [ ] Components look uniform

### Responsive Design
- [ ] Mobile layout works correctly
- [ ] Tablet layout is optimized
- [ ] Desktop layout is polished
- [ ] Touch targets are appropriate

### Accessibility
- [ ] Keyboard navigation works
- [ ] Screen reader compatibility
- [ ] Color contrast is sufficient
- [ ] Focus indicators are visible

### Performance
- [ ] Page load times are acceptable
- [ ] Animations are smooth
- [ ] No layout shifts
- [ ] Efficient resource usage

## Conclusion

This uniform design system ensures that both Superadmin and Operator interfaces provide a consistent, professional, and user-friendly experience. By following these guidelines and using the shared components, developers can maintain high-quality, maintainable code while delivering excellent user experiences.

For questions or updates to this design system, please refer to the development team or update this documentation accordingly.
