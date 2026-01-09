<?php

class LoanRepayments extends Controller
{
    public function index()
    {
        $repaymentModel = $this->load_model('LoanRepayment');
        $loanModel = $this->load_model('Loan');
        $clientModel = $this->load_model('Client');

        // Active clients and all loans
        $clients = $clientModel->where('status', 'active') ?: [];
        $loans = $loanModel->findAll() ?: [];

        // Build lookup maps for easy reference
        $clientsMap = [];
        foreach ($clients as $client) {
            $clientsMap[$client->id] = $client;
        }

        $loansMap = [];
        foreach ($loans as $loan) {
            $loansMap[$loan->id] = $loan;
        }

        // Optional filters
        $filterClient = isset($_GET['client_id']) ? intval($_GET['client_id']) : null;
        $filterLoan   = isset($_GET['loan_id']) ? intval($_GET['loan_id']) : null;

        // Fetch all repayments
        $repayments = $repaymentModel->findAll() ?: [];

        // Apply filters
        if ($filterClient) {
            $repayments = array_filter($repayments, function ($r) use ($loansMap, $filterClient) {
                return isset($loansMap[$r->loan_id]) && $loansMap[$r->loan_id]->client_id == $filterClient;
            });
        }

        if ($filterLoan) {
            $repayments = array_filter($repayments, function ($r) use ($filterLoan) {
                return $r->loan_id == $filterLoan;
            });
        }

        // Pass data to view
        $this->view('loanrepayments/index', [
            'repayments' => $repayments,
            'clients' => $clients,
            'loans' => $loans,
            'clientsMap' => $clientsMap,
            'loansMap' => $loansMap,
            'filterClient' => $filterClient,
            'filterLoan' => $filterLoan
        ]);
    }

    // Show create repayment form

    public function create($loan_id = null)
    {
        $loanModel = $this->load_model('Loan');

        if ($loan_id) {
            $loan = $loanModel->findById($loan_id);

            if (!$loan) {
                die('Loan not found');
            }

            $this->view('loanrepayments/create', [
                'loan' => $loan
            ]);
        } else {
            // No specific loan, show dropdown to select loan
            $loans = $loanModel->where('status', 'active') ?: [];
            $this->view('loanrepayments/create', [
                'loans' => $loans
            ]);
        }
    }


    // Store repayment
    public function store()
    {
        if (!isset($_SESSION['user'])) {
            redirect('auth/login');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('loanrepayments');
        }

        // Validate required fields
        if (empty($_POST['loan_id']) || empty($_POST['amount']) || empty($_POST['payment_date'])) {
            die('Missing required fields');
        }

        $repaymentModel = $this->load_model('LoanRepayment');

        $data = [
            'loan_id'      => $_POST['loan_id'],
            'amount'       => $_POST['amount'],
            'payment_date' => $_POST['payment_date'],
            'recorded_by'  => $_SESSION['user']['id'],
        ];

        $repaymentModel->insert($data);

        // Optional: update loan status if fully paid
        $loanModel = $this->load_model('Loan');
        if (method_exists($loanModel, 'updateStatusIfCompleted')) {
            $loanModel->updateStatusIfCompleted($_POST['loan_id']);
        }

        redirect('loanrepayments');
    }
}
