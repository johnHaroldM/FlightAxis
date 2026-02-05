# Invoice Filtering System - Enhancements

## Overview

The invoice filtering system has been significantly enhanced with advanced, multi-criteria filtering capabilities to provide comprehensive invoice management and search functionality.

## New Filtering Features

### 1. **Multiple Status Selection**

- Users can now select multiple invoice statuses simultaneously
- Checkboxes allow independent selection of: Done, Offset, Revised, Billed, Cancelled
- Provides greater flexibility than single-select dropdown

### 2. **Date Range Filtering**

- **Date Issued From**: Filter invoices from a specific start date
- **Date Issued To**: Filter invoices until a specific end date
- Includes validation to ensure "from" date is not after "to" date
- Quick filter buttons for common date ranges:
    - Today
    - This Week
    - This Month
    - This Year

### 3. **Amount Range Filtering**

- **Amount Min/Max**: Filter invoices by amount range
- Quick amount filter buttons:
    - Under $1K
    - $1K-$10K
    - Over $10K
- Includes validation for range consistency

### 4. **Expenses & Revenue Range Filtering**

- **Expenses Range (Min/Max)**: Filter by minimum and maximum expenses
- **Revenue Range (Min)**: Filter by minimum revenue
- Useful for financial analysis and reporting

### 5. **Currency Filtering**

- Filter invoices by currency
- Pre-populated with common currencies: USD, EUR, GBP, JPY, CAD, AUD
- Easy to extend with additional currencies

### 6. **Gross Month Filtering**

- Filter invoices by specific month (YYYY-MM format)
- Useful for monthly reconciliation and reporting

### 7. **Client Filtering**

- Filter invoices by specific client
- Dropdown populated from database
- Essential for client-specific reporting

### 8. **Text Search**

- Enhanced search across multiple fields:
    - Invoice number
    - Description
    - Client name (via relationship)

## Enhanced Features

### Active Filters Indicator

- Badge showing the count of active filters
- Automatic display/hide based on filter usage
- Visual feedback for users

### Clear All Filters Button

- One-click reset to remove all active filters
- Restores page to default view

### Filter Section Toggle

- Expandable/collapsible filter panel
- Hide filters to focus on results
- Remembers state within session

### Quick Filter Buttons

- Pre-set common filter ranges
- Single-click activation
- Visual feedback with active state
- Examples: Date ranges, amount ranges

### Form Validation

- Real-time validation of range inputs
- Ensures min values don't exceed max values
- Invalid feedback with error messages
- Prevents invalid filter submissions

### Sort Enhancements

- Extended sort options including:
    - Date Issued
    - Currency
    - Expenses
    - Revenue
    - Created At (default)
    - Invoice Number
    - Client Name
    - Status
    - Amount

## Implementation Details

### Backend (Controller)

File: `app/Http/Controllers/InvoicesController.php`

Added query filters for:

- `client_id` - Single client selection
- `statuses` - Multiple status selection
- `currency` - Currency code
- `date_from` - Start date for invoice date issued
- `date_to` - End date for invoice date issued
- `gross_month` - Specific month
- `amount_min/amount_max` - Amount range
- `expenses_min/expenses_max` - Expenses range
- `revenue_min` - Revenue minimum

### Frontend (View)

File: `resources/views/invoices/index.blade.php`

Features:

- Advanced filter card with multiple sections
- Responsive grid layout (6 sections of filters)
- Status checkboxes for multiple selection
- Date, amount, and range inputs
- Quick filter buttons with event handlers
- Active filters indicator
- Clear filters button
- Filter toggle functionality

### JavaScript

File: `public/js/invoices.js`

Enhancements:

- Form submission handling with multiple status collection
- Range validation logic
- Quick filter button handlers
- Date range quick filters (Today, Week, Month, Year)
- Active filters counter update
- LocalStorage integration for form persistence
- Event handlers for all filter inputs

### Styles

File: `resources/views/invoices/index.blade.php` (style section)

Features:

- Filter section card styling
- Status filter group layout
- Quick button styling and active states
- Validation feedback styling
- Responsive design for mobile devices
- Smooth animations and transitions
- Badge styling for active filters indicator

## Usage Examples

### Filter by Multiple Statuses

1. Check "Done" and "Billed" checkboxes
2. Click "Apply Filters"
3. View invoices with either status

### Filter by Date Range and Client

1. Select start date (Date Issued From)
2. Select end date (Date Issued To)
3. Select specific client
4. Click "Apply Filters"

### Quick Filter by Amount

1. Click "Over $10K" button
2. Amount Min and Max are auto-populated
3. Click "Apply Filters"

### Clear All Filters

1. Click "Clear All" button
2. Page returns to default view with all invoices

### Toggle Filters

1. Click "Hide" button to collapse filter section
2. Click "Show" button to expand again

## Database Requirements

Ensure your `invoices` table includes these columns:

- `invoice_no` (string)
- `date_issued` (date)
- `currency` (string)
- `amount` (decimal)
- `status` (enum or string)
- `client_id` (foreign key)
- `description` (text)
- `expenses` (decimal)
- `revenue` (decimal)
- `gross_month` (string/date)
- `user_id` (foreign key)

## Browser Compatibility

- All modern browsers (Chrome, Firefox, Safari, Edge)
- Responsive design for mobile and tablet devices
- LocalStorage support for form persistence

## Performance Considerations

- Pagination: 10 invoices per page
- Query optimization with eager loading of relationships
- Proper indexing recommended on frequently filtered columns:
    - `client_id`
    - `status`
    - `currency`
    - `date_issued`
    - `user_id`

## Future Enhancement Possibilities

1. Save custom filter presets
2. Export filtered results to CSV/PDF
3. Scheduled reports based on filters
4. Advanced filtering UI with drag-and-drop
5. Filter templates for common scenarios
6. Filters API for programmatic access
7. Advanced search with regex support
8. Filter history/undo functionality
