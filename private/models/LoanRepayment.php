<?php

class LoanRepayment extends Model
{
    protected string $table = 'loan_repayments';

    protected array $columns = [
        'loan_id',
        'amount',
        'payment_date',
        'recorded_by'
    ];
}
