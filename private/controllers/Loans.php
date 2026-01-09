<?php

class Loans extends Controller
{
    /**
     * List all loans
     */
    public function index()
    {
        $loanModel = new Loan();
        $loans = $loanModel->findAll();

        $this->view('loans/index', [
            'loans' => $loans
        ]);
    }

    public function dashboard()
    {
        $loanModel = new Loan();
        $repaymentModel = new LoanRepayment();

        // Loan stats
        $all_loans      = $loanModel->findAll() ?: [];
        $active_loans   = count(array_filter($all_loans, fn($l) => $l->status === 'active'));
        $completed_loans = count(array_filter($all_loans, fn($l) => $l->status === 'completed'));
        $defaulted_loans = count(array_filter($all_loans, fn($l) => $l->status === 'defaulted'));

        // Total principal & collected
        $total_principal = array_sum(array_map(fn($l) => $l->principal_amount, $all_loans));
        $total_collected = array_sum(array_map(fn($l) => $loanModel->getTotalPaid($l->id), $all_loans));

        $this->view('loans/dashboard', [
            'all_loans'       => $all_loans,
            'active_loans'    => $active_loans,
            'completed_loans' => $completed_loans,
            'defaulted_loans' => $defaulted_loans,
            'total_principal' => $total_principal,
            'total_collected' => $total_collected
        ]);

        $overdue_loans = $loanModel->getOverdueLoans();
        $overdue_count = count($overdue_loans);

        $this->view('loans/dashboard', [
            'all_loans'       => $all_loans,
            'active_loans'    => $active_loans,
            'completed_loans' => $completed_loans,
            'defaulted_loans' => $defaulted_loans,
            'overdue_count'   => $overdue_count,
            'overdue_loans'   => $overdue_loans,
            'total_principal' => $total_principal,
            'total_collected' => $total_collected
        ]);
    }


    /**
     * Show create loan form
     */
    public function create()
    {
        // Get all clients and active loan products
        $clients = (new Client())->where('status', 'active');
        $products = (new LoanProduct())->where('status', 'active');

        $this->view('loans/create', [
            'clients' => $clients,
            'products' => $products
        ]);
    }

    /**
     * Save new loan
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $principal = $_POST['principal_amount'] ?? 0;
            $interest_rate = $_POST['interest_rate'] ?? 0;
            $duration = $_POST['duration_months'] ?? 0;
            $interest_type = $_POST['interest_type'] ?? 'flat';

            $interest_amount = 0;
            $total_payable = 0;
            $monthly_payment = 0;

            switch ($interest_type) {
                case 'flat':
                    // Flat interest: percentage of principal
                    $interest_amount = $principal * ($interest_rate / 100);
                    $total_payable = $principal + $interest_amount;
                    $monthly_payment = $total_payable / $duration;
                    break;

                case 'reducing':
                    // Reducing balance: interest decreases each month
                    $monthly_rate = ($interest_rate / 100) / 12;
                    $monthly_payment = ($principal * $monthly_rate) / (1 - pow(1 + $monthly_rate, -$duration));
                    $total_payable = $monthly_payment * $duration;
                    $interest_amount = $total_payable - $principal;
                    break;
            }

            $data = [
                'client_id' => $_POST['client_id'] ?? null,
                'loan_product_id' => $_POST['loan_product_id'] ?? null,
                'principal_amount' => $principal,
                'interest_rate' => $interest_rate,
                'interest_amount' => round($interest_amount, 2),
                'duration_months' => $duration,
                'total_payable' => round($total_payable, 2),
                'monthly_payment' => round($monthly_payment, 2),
                'start_date' => $_POST['start_date'] ?? date('Y-m-d'),
                'status' => 'active',
                'interest_type' => $interest_type
            ];

            $loan = new Loan();
            $loan->insert($data);

            redirect('loans');
        }
    }

    public function show($id = null)
    {
        if (!$id) {
            redirect('loans');
        }

        $loanModel = new Loan();
        $loan = $loanModel->findById($id);

        if (!$loan) {
            die('Loan not found');
        }

        // Get repayments
        $repaymentModel = new LoanRepayment();
        $repayments = $repaymentModel->where('loan_id', $id) ?? [];

        // Calculations
        $total_paid = $loanModel->getTotalPaid($id);
        $remaining  = $loanModel->getRemainingBalance($id);

        $this->view('loans/show', [
            'loan'        => $loan,
            'repayments'  => $repayments,
            'total_paid'  => $total_paid,
            'remaining'   => $remaining
        ]);
    }
}
