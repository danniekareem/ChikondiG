<?php

class LoanRepayment extends Model
{
    protected string $table = 'loan_repayments';

    protected array $columns = [
        'id',
        'loan_id',
        'amount',
        'payment_date',
        'recorded_by',
        'user_id',
        'paid_on',
        'created_at'
    ];
}
