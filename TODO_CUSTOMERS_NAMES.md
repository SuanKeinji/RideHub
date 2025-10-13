# Task: Fix First Name and Last Name Output in Admin Customers List

## Steps to Complete

### 1. Update Blade File [Pending]
- Edit resources/views/admin-customers-list.blade.php
- Update h2 full name to use $customer->customer->firstname and $customer->customer->lastname with fallbacks.
- Update First Name p tag to {{ $customer->customer->firstname ?? $customer->first_name ?? 'Not Provided' }}
- Update Last Name p tag to {{ $customer->customer->lastname ?? $customer->last_name ?? 'Not Provided' }}
- Remove redundant explode parsing from $customer->name as it's not reliable.

### 2. Testing and Verification [Pending]
- Run `php artisan serve`.
- Navigate to /admin/customers-list.
- Confirm names display correctly (e.g., for keinji@gmail.com).
- If still blank, check DB data in customers table.

Progress: None completed yet.
