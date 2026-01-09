<?php

class Loan extends Model
{
    // Optional: whitelist columns for safety
    protected array $columns = [
        'client_id',
        'loan_product_id',
        'principal_amount',
        'interest_rate',
        'interest_amount',
        'duration_months',
        'total_payable',
        'monthly_payment',
        'start_date',
        'status',
        'interest_type', // new
    ];

    // Optional: table name override (if needed)
    // protected string $table = 'loans';

    public function getTotalPaid($loan_id)
    {
        $query = "SELECT SUM(amount) AS total_paid 
              FROM loan_repayments 
              WHERE loan_id = :loan_id";

        $result = $this->query($query, [
            'loan_id' => $loan_id
        ]);

        return $result[0]->total_paid ?? 0;
    }

    public function getRemainingBalance($loan_id)
    {
        $loan = $this->findById($loan_id);

        if (!$loan) {
            return 0;
        }

        $total_paid = $this->getTotalPaid($loan_id);

        return max(0, $loan->total_payable - $total_paid);
    }

    public function updateStatusIfCompleted($loan_id)
    {
        $remaining = $this->getRemainingBalance($loan_id);

        if ($remaining <= 0) {
            $this->update($loan_id, [
                'status' => 'completed'
            ]);
        }
    }

    public function getOverdueLoans()
    {
        $today = date('Y-m-d');
        $query = "SELECT * FROM {$this->table} 
              WHERE status = 'active' AND due_date < :today";
        return $this->query($query, ['today' => $today]);
    }
}
