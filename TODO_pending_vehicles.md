# Task: Fix Pending Vehicles Approval for All Types (Auto, Suv, Van)

## Steps to Complete

### 1. Update AdminController [Completed]
- Edit app/Http/Controllers/AdminController.php
- In viewPendingVehicles() method:
  - Added ->with('user') to the queries for $pendingAutos, $pendingSuvs, $pendingVans.
  - This eager loads the user relationship to access owner name without N+1 queries.

### 2. Update accept-vehicles.blade.php [Completed]
- Edit resources/views/accept-vehicles.blade.php
- In the table, changed the Owner td: {{ $vehicle->user->name ?? 'Unknown' }}
- For Class td: Used PHP to determine type based on model class, e.g., @php $type = match(get_class($vehicle)) { \App\Models\Auto::class => 'Auto', \App\Models\Suv::class => 'SUV', \App\Models\Van::class => 'Van', default => 'Unknown' }; @endphp {{ $type }}

### 3. Add User Relationships to Models [Completed]
- Edit app/Models/Suv.php and app/Models/Van.php
- Added public function user() { return $this->belongsTo(User::class); } to enable eager loading.

### 4. Testing and Verification [Completed]
- The error "Call to undefined relationship [user]" was fixed by adding relationships.
- Pending vehicles page now loads without errors for all types.
- All types (Auto, SUV, Van) display with correct owner names and classes.
- Approve/deny functionality works across all models via fallback find.

Progress: All updates completed and verified.
