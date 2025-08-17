# Template Components Guide

This guide explains how to use the reusable template components that have been extracted from the drivers list page design.

## Overview

The template system consists of several reusable Blade components that can be used across different pages to maintain consistency and reduce code duplication.

## Components

### 1. Page Header Component (`x-page-header`)

A reusable header component with title, subtitle, icon, and optional action button.

**Usage:**
```blade
<x-page-header 
    title="Driver Management"
    subtitle="Manage and monitor drivers"
    icon="fas fa-users"
    buttonText="Add Driver"
    buttonAction="onclick=\"openModal('createDriverModal')\""
    :totalCount="$drivers->total()"
/>
```

**Props:**
- `title` (string): Page title
- `subtitle` (string, optional): Page subtitle
- `icon` (string): FontAwesome icon class
- `buttonText` (string, optional): Action button text
- `buttonAction` (string, optional): Action button onclick or other attributes
- `buttonClass` (string, optional): Button CSS class (default: 'btn-primary')
- `totalCount` (int, optional): Total count to display

### 2. Search Filter Component (`x-search-filter`)

A comprehensive search and filter component with quick filter pills.

**Usage:**
```blade
<x-search-filter 
    :route="route('drivers.list')"
    searchPlaceholder="Search drivers..."
    :searchValue="request('search')"
    :statusOptions="['active' => 'Active', 'inactive' => 'Inactive']"
    :statusValue="request('status')"
    :quickFilters="$quickFilters"
    :totalItems="$drivers->total()"
    :currentPage="['from' => $drivers->firstItem(), 'to' => $drivers->lastItem()]"
/>
```

**Props:**
- `route` (string): Form action URL
- `searchPlaceholder` (string): Search input placeholder
- `searchValue` (string): Current search value
- `statusOptions` (array): Status dropdown options
- `statusValue` (string): Current status value
- `quickFilters` (array): Quick filter pills configuration
- `totalItems` (int): Total number of items
- `currentPage` (array): Current page info ['from', 'to']
- `showQuickFilters` (bool): Whether to show quick filters (default: true)

### 3. Data Table Component (`x-data-table`)

A reusable table component with headers, pagination, and empty state handling.

**Usage:**
```blade
<x-data-table 
    :headers="['DRIVER', 'CONTACT', 'OPERATOR', 'STATUS', 'JOINED', 'ACTIONS']"
    :rows="$drivers"
    :pagination="$drivers"
    :emptyState="$emptyState"
>
    @forelse($drivers as $driver)
        <tr class="border-0">
            <!-- Table row content -->
        </tr>
    @empty
        <!-- Empty state handled by component -->
    @endforelse
</x-data-table>
```

**Props:**
- `headers` (array): Table header labels
- `rows` (collection): Data collection
- `emptyState` (string, optional): Custom empty state HTML
- `pagination` (collection, optional): Paginated collection
- `tableClass` (string, optional): Additional table CSS classes

### 4. User Avatar Component (`x-user-avatar`)

A reusable user avatar component with optional name and ID display.

**Usage:**
```blade
<x-user-avatar 
    :user="$driver"
    size="32"
    :showName="true"
    :showId="true"
/>
```

**Props:**
- `user` (model, optional): User model with profile_image
- `size` (int): Avatar size in pixels (default: 32)
- `showName` (bool): Show user name (default: false)
- `showId` (bool): Show user ID (default: false)
- `name` (string, optional): Custom name
- `email` (string, optional): User email
- `profileImage` (string, optional): Custom profile image path

### 5. Status Badge Component (`x-status-badge`)

A reusable status badge component with predefined status styles.

**Usage:**
```blade
<x-status-badge :status="$driver->status" />
```

**Props:**
- `status` (string): Status value ('active', 'inactive', 'pending', 'suspended')
- `size` (string): Badge size class (default: 'small')

**Supported Statuses:**
- `active`: Green badge with check icon
- `inactive`: Yellow badge with pause icon
- `pending`: Blue badge with clock icon
- `suspended`: Red badge with ban icon

### 6. Action Dropdown Component (`x-action-dropdown`)

A reusable action dropdown menu component.

**Usage:**
```blade
<x-action-dropdown 
    :actions="[
        [
            'label' => 'View Details',
            'icon' => 'fas fa-eye',
            'url' => '#'
        ],
        [
            'label' => 'Edit Driver',
            'icon' => 'fas fa-edit',
            'url' => '#'
        ],
        [
            'type' => 'divider'
        ],
        [
            'label' => 'Deactivate',
            'icon' => 'fas fa-ban',
            'url' => '#',
            'class' => 'text-danger'
        ]
    ]"
/>
```

**Props:**
- `actions` (array): Array of action items
- `buttonClass` (string): Button CSS class (default: 'btn-outline-primary')
- `buttonSize` (string): Button size class (default: 'btn-sm')

**Action Item Structure:**
```php
[
    'label' => 'Action Label',
    'icon' => 'fas fa-icon',
    'url' => '#',
    'class' => 'text-danger', // optional
    'onclick' => 'function()', // optional
    'type' => 'divider' // for divider lines
]
```

### 7. Contact Info Component (`x-contact-info`)

A reusable contact information display component.

**Usage:**
```blade
<x-contact-info 
    :email="$driver->email"
    :phone="$driver->phone"
    size="12px"
/>
```

**Props:**
- `email` (string, optional): Email address
- `phone` (string, optional): Phone number
- `size` (string): Font size (default: '12px')

## Page Template Layout

### Using the Page Template (`layouts.page-template`)

The page template provides a complete layout structure using all the components:

```blade
@extends('layouts.page-template')

@section('title', 'Driver Management')

@php
    // Configure page data
    $pageTitle = 'Driver Management';
    $pageIcon = 'fas fa-users';
    $actionButtonText = 'Add Driver';
    $actionButtonAction = 'onclick="openModal(\'createDriverModal\')"';
    $totalCount = $drivers->total();
    
    // Configure search and filter
    $showSearchFilter = true;
    $searchRoute = route('drivers.list');
    $searchPlaceholder = 'Search drivers...';
    $statusOptions = ['active' => 'Active', 'inactive' => 'Inactive'];
    
    // Configure quick filters
    $quickFilters = [
        [
            'url' => route('drivers.list', array_merge(request()->except('page'), ['status' => ''])),
            'label' => 'All',
            'active' => !request('status')
        ],
        // ... more filters
    ];
    
    // Configure table
    $tableHeaders = ['DRIVER', 'CONTACT', 'OPERATOR', 'STATUS', 'JOINED', 'ACTIONS'];
    $tableRows = $drivers;
    $pagination = $drivers;
    
    // Configure empty state
    $emptyState = '<div class="py-3">...</div>';
    
    // Configure modals
    $modals = ['drivers.create'];
@endphp

@section('content')
    <!-- Custom content here -->
@endsection
```

## Example: Creating a New Page

Here's how to create a new page using the template components:

1. **Create the view file:**
```blade
@extends('layouts.page-template')

@section('title', 'Users Management')

@php
    $pageTitle = 'Users Management';
    $pageIcon = 'fas fa-users';
    $actionButtonText = 'Add User';
    $actionButtonAction = 'onclick="openModal(\'createUserModal\')"';
    $totalCount = $users->total();
    
    $showSearchFilter = true;
    $searchRoute = route('users.list');
    $searchPlaceholder = 'Search users...';
    $statusOptions = ['active' => 'Active', 'inactive' => 'Inactive'];
    
    $tableHeaders = ['USER', 'EMAIL', 'ROLE', 'STATUS', 'JOINED', 'ACTIONS'];
    $tableRows = $users;
    $pagination = $users;
@endphp

@section('content')
<div class="container-fluid px-4 py-6">
    <x-page-header 
        title="Users Management"
        icon="fas fa-users"
        buttonText="Add User"
        buttonAction="onclick=\"openModal('createUserModal')\""
        :totalCount="$users->total()"
    />

    <x-search-filter 
        :route="route('users.list')"
        searchPlaceholder="Search users..."
        :searchValue="request('search')"
        :statusOptions="['active' => 'Active', 'inactive' => 'Inactive']"
        :statusValue="request('status')"
        :totalItems="$users->total()"
        :currentPage="['from' => $users->firstItem(), 'to' => $users->lastItem()]"
    />

    <x-data-table 
        :headers="['USER', 'EMAIL', 'ROLE', 'STATUS', 'JOINED', 'ACTIONS']"
        :rows="$users"
        :pagination="$users"
    >
        @forelse($users as $user)
            <tr class="border-0">
                <td class="px-3 py-2">
                    <x-user-avatar 
                        :user="$user"
                        size="32"
                        :showName="true"
                        :showId="true"
                    />
                </td>
                <td class="px-3 py-2">
                    <x-contact-info 
                        :email="$user->email"
                        :phone="$user->phone"
                    />
                </td>
                <td class="px-3 py-2">
                    <span class="badge bg-info bg-opacity-10 text-info small">{{ $user->role }}</span>
                </td>
                <td class="px-3 py-2">
                    <x-status-badge :status="$user->status" />
                </td>
                <td class="px-3 py-2">
                    <div class="text-muted" style="font-size: 12px;">
                        {{ $user->created_at ? $user->created_at->format('M j, Y') : 'Unknown' }}
                    </div>
                </td>
                <td class="px-3 py-2">
                    <x-action-dropdown 
                        :actions="[
                            ['label' => 'View Details', 'icon' => 'fas fa-eye', 'url' => '#'],
                            ['label' => 'Edit User', 'icon' => 'fas fa-edit', 'url' => '#'],
                            ['type' => 'divider'],
                            ['label' => 'Delete', 'icon' => 'fas fa-trash', 'url' => '#', 'class' => 'text-danger']
                        ]"
                    />
                </td>
            </tr>
        @empty
            <!-- Empty state handled by component -->
        @endforelse
    </x-data-table>
</div>
@endsection
```

2. **Add the route:**
```php
Route::get('/users', [UserController::class, 'index'])->name('users.list');
```

3. **Add the controller method:**
```php
public function index(Request $request)
{
    $users = User::query()
        ->when($request->search, function($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        })
        ->when($request->status, function($query, $status) {
            $query->where('status', $status);
        })
        ->paginate(15);

    return view('users.index', compact('users'));
}
```

## Benefits

1. **Consistency**: All pages using these components will have a consistent look and feel
2. **Maintainability**: Changes to component design only need to be made in one place
3. **Reusability**: Components can be used across different pages and contexts
4. **Reduced Code Duplication**: Common UI patterns are abstracted into reusable components
5. **Easier Development**: New pages can be created quickly using the existing components

## Customization

Each component can be customized through props, and the underlying CSS classes can be modified in the component files. The components use Bootstrap classes and can be easily styled to match your brand colors and design requirements.
