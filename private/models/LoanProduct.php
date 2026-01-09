<?php

class LoanProduct extends Model
{
    /**
     * Explicit table name
     * This avoids relying on auto-pluralization
     */
    protected string $table = 'loan_products';

    /**
     * Whitelisted columns
     * Only these fields can be inserted/updated
     */
    protected array $columns = [
        'name',
        'interest_rate',
        'duration_months',
        'interest_type',
        'status',
    ];

    public function active()
    {
        return $this->where('status', 'active');
    }
}
