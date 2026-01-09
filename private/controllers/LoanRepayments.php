<?php

class LoanRepayments extends Controller
{
    /**
     * Show repayment form
     * URL: /loanrepayments/create/{loan_id}
     */
    public function create($loan_id = null)
    {
        if (!$loan_id) {
            die('Loan ID is required');
        }

        $loanModel = new Loan();
        $loan = $loanModel->findById($loan_id);

        if (!$loan) {
            die('Loan not found');
        }

        $this->view('loan_repayments/create', [
            'loan' => $loan
        ]);
    }

    /**
     * Store repayment
     * URL: /loanrepayments/store
     */
    public function store()
    {
        // Must be logged in
        if (!isset($_SESSION['user'])) {
            redirect('auth/login');
        }

        // Must be POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('loans');
        }

        // Validate required fields
        if (
            empty($_POST['loan_id']) ||
            empty($_POST['amount']) ||
            empty($_POST['payment_date'])
        ) {
            die('Missing required fields');
        }

        // Save repayment
        $repayment = new LoanRepayment();

        $data = [
            'loan_id'      => $_POST['loan_id'],
            'amount'       => $_POST['amount'],
            'payment_date' => $_POST['payment_date'],
            'recorded_by'  => $_SESSION['user']['id'],
        ];

        $repayment->insert($data);

        // Auto update loan status if fully paid
        $loanModel = new Loan();
        $loanModel->updateStatusIfCompleted($_POST['loan_id']);

        // Redirect back to loan details
        redirect('loans/show/' . $_POST['loan_id']);
    }
}
