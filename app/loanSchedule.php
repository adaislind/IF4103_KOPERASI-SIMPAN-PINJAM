<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LoanSchedule extends Model
{
    protected $table = 'loan_schedules';
    
    protected $fillable = [
        'noTransaksi',
        'installment_number',
        'due_date',
        'principal_amount',
        'interest_amount',
        'total_amount',
        'paid_amount',
        'status',
        'paid_at',
        'late_fee'
    ];
    
    protected $dates = ['due_date', 'paid_at', 'created_at', 'updated_at'];
    
    /**
     * Get the loan transaction that owns this schedule
     */
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'noTransaksi', 'noTransaksi');
    }
    
    /**
     * Check if installment is overdue
     */
    public function isOverdue()
    {
        return $this->status === 'pending' && $this->due_date < now();
    }
    
    /**
     * Calculate late fee
     */
    public function calculateLateFee($percentage = 2)
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        
        $daysLate = now()->diffInDays($this->due_date);
        $dailyFee = ($this->total_amount * $percentage) / 100 / 30;
        
        return $dailyFee * $daysLate;
    }
    
    /**
     * Mark as paid
     */
    public function markAsPaid($amount)
    {
        $this->paid_amount = $amount;
        $this->status = 'paid';
        $this->paid_at = now();
        $this->save();
    }
}
