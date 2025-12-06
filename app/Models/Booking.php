<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\User;

class Booking extends Model
{
    protected $fillable = [
        'customer_id',
        'vehicle_id',
        'vehicle_type',
        'pickup_date',
        'pickup_time',
        'dropoff_date',
        'dropoff_time',
        'status',
        'total_amount',
        'additional_driver',
        'notes',
        'cancellation_reason',
        'cancellation_comments',
    ];



    protected $casts = [
        'pickup_date' => 'date',
        'dropoff_date' => 'date',
        'pickup_time' => 'datetime:H:i',
        'dropoff_time' => 'datetime:H:i',
        'total_amount' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function vehicle()
    {
        return $this->morphTo();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * Calculate the duration in days.
     */
    public function getDurationInDaysAttribute()
    {
        $pickupDateTime = Carbon::createFromFormat('Y-m-d H:i', $this->pickup_date . ' ' . $this->pickup_time);
        $dropoffDateTime = Carbon::createFromFormat('Y-m-d H:i', $this->dropoff_date . ' ' . $this->dropoff_time);
        $durationHours = $pickupDateTime->diffInHours($dropoffDateTime);
        return ceil($durationHours / 24);
    }

    /**
     * Calculate the duration in hours.
     */
    public function getDurationInHoursAttribute()
    {
        $pickupDateTime = Carbon::createFromFormat('Y-m-d H:i', $this->pickup_date . ' ' . $this->pickup_time);
        $dropoffDateTime = Carbon::createFromFormat('Y-m-d H:i', $this->dropoff_date . ' ' . $this->dropoff_time);
        return $pickupDateTime->diffInHours($dropoffDateTime);
    }

    /**
     * Get formatted pickup datetime.
     */
    public function getFormattedPickupAttribute()
    {
        return Carbon::createFromFormat('Y-m-d H:i', $this->pickup_date . ' ' . $this->pickup_time)->format('M d, Y \a\t g:i A');
    }

    /**
     * Get formatted dropoff datetime.
     */
    public function getFormattedDropoffAttribute()
    {
        return Carbon::createFromFormat('Y-m-d H:i', $this->dropoff_date . ' ' . $this->dropoff_time)->format('M d, Y \a\t g:i A');
    }

    /**
     * Calculate total amount based on vehicle rate and duration.
     */
    public static function calculateTotalAmount($vehicle, $pickupDate, $pickupTime, $dropoffDate, $dropoffTime, $additionalDriver = false)
    {
        $pickupDateTime = Carbon::createFromFormat('Y-m-d H:i', $pickupDate . ' ' . $pickupTime);
        $dropoffDateTime = Carbon::createFromFormat('Y-m-d H:i', $dropoffDate . ' ' . $dropoffTime);
        $durationHours = $pickupDateTime->diffInHours($dropoffDateTime);
        $durationDays = ceil($durationHours / 24);

        $dailyRate = $vehicle->price;
        $additionalDriverFee = $additionalDriver ? 1500 : 0;
        $totalAmount = ($dailyRate * $durationDays) + $additionalDriverFee;

        return $totalAmount;
    }

    /**
     * Get status badge class for UI.
     */
    public function getStatusBadgeClassAttribute()
    {
        return match(strtolower($this->status)) {
            'pending' => 'status-pending',
            'confirmed' => 'status-confirmed',
            'cancelled' => 'status-cancelled',
            'completed' => 'status-completed',
            default => 'status-pending'
        };
    }

    /**
     * Get status icon for UI.
     */
    public function getStatusIconAttribute()
    {
        return match(strtolower($this->status)) {
            'pending' => 'fa-clock',
            'confirmed' => 'fa-check-circle',
            'cancelled' => 'fa-times-circle',
            'completed' => 'fa-check-double',
            default => 'fa-clock'
        };
    }
}
