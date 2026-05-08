<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LoanProduct extends Model
{
    protected $table = 'loan_products';
    
    protected $fillable = [
        'name',
        'description',
        'interest_rate',
        'min_amount',
        'max_amount',
        'min_tenor',
        'max_tenor',
        'is_active'
    ];
    
    /**
     * Get active loan products
     */
    public static function getActiveProducts()
    {
        return static::where('is_active', 1)->get();
    }
    
    /**
     * Check if amount is within range
     */
    public function isValidAmount($amount)
    {
        return $amount >= $this->min_amount && $amount <= $this->max_amount;
    }
    
    /**
     * Check if tenor is within range
     */
    public function isValidTenor($tenor)
    {
        return $tenor >= $this->min_tenor && $tenor <= $this->max_tenor;
    }
    
    /**
     * Calculate monthly installment
     */
    public function calculateMonthlyInstallment($amount, $tenor)
    {
        $interest = ($amount * $this->interest_rate * $tenor) / 100;
        $total = $amount + $interest;
        
        return $total / $tenor;
    }
}
