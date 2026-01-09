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

    // Get total paid for a loan
    public function getTotalPaid($loan_id)
    {
        $repaymentModel = new LoanRepayment();
        $payments = $repaymentModel->where('loan_id', $loan_id);
        $total = 0;
        if ($payments) {
            foreach ($payments as $p) {
                $total += $p->amount;
            }
        }
        return $total;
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
