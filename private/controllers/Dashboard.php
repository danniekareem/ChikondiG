    <?php

    class Dashboard extends Controller
    {
        public function index()
        {
            // Load models
            $clientModel = $this->load_model('Client');
            $loanModel   = $this->load_model('Loan');
            $repaymentModel = $this->load_model('LoanRepayment');

            // Active Clients
            $clients = $clientModel->where('status', 'active') ?: [];

            // Active Loans
            $active_loans = $loanModel->where('status', 'active') ?: [];

            // Overdue Loans
            $overdue_loans = [];
            $allLoans = $loanModel->findAll() ?: [];
            $today = date('Y-m-d');

            foreach ($allLoans as $loan) {
                // Ensure duration_months is numeric
                $duration = is_numeric($loan->duration_months) ? $loan->duration_months : 0;

                $dueDate = date('Y-m-d', strtotime($loan->start_date . " + $duration months"));
                if ($loan->status === 'active' && $dueDate < $today) {
                    $overdue_loans[] = $loan;
                }
            }

            // Total Collected
            $total_collected = 0;
            $repayments = $repaymentModel->findAll() ?: [];
            foreach ($repayments as $repay) {
                $total_collected += isset($repay->amount) ? $repay->amount : 0;
            }

            // Pass data to view
            $this->view('dashboard', [
                'clients' => $clients,
                'active_loans' => $active_loans,
                'overdue_count' => $overdue_loans,
                'total_collected' => $total_collected,
                'loanModel' => $loanModel
            ]);
        }
    }
