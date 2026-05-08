<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SavingsProduct extends Model
{
    protected $table = 'savings_products';
    
    protected $fillable = [
        'name',
        'description',
        'type',
        'min_balance',
        'interest_rate',
        'is_active'
    ];
    
    /**
     * Get active savings products
     */
    public static function getActiveProducts()
    {
        return static::where('is_active', 1)->get();
    }
    
    /**
     * Get products by type
     */
    public static function getByType($type)
    {
        return static::where('type', $type)
                      ->where('is_active', 1)
                      ->get();
    }
    
    /**
     * Calculate interest for given balance and period
     */
    public function calculateInterest($balance, $months = 1)
    {
        $annualInterest = ($balance * $this->interest_rate) / 100;
        $monthlyInterest = $annualInterest / 12;
        
        return $monthlyInterest * $months;
    }
}
