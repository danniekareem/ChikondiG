<?php

class LoanProducts extends Controller
{
    /**
     * List loan products
     */
    public function index()
    {
        require_auth();
        $products = (new LoanProduct)->active();

        $this->view('loan_products/index', [
            'products' => $products
        ]);
    }

    /**
     * Show create form
     */
    public function create()
    {
        require_auth();
        $this->view('loan_products/create');
    }

    /**
     * Store new loan product
     */
    public function store()
    {
        require_auth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'name'            => $_POST['name'] ?? '',
                'interest_rate'   => $_POST['interest_rate'] ?? '',
                'duration_months' => $_POST['duration_months'] ?? '',
                'interest_type'   => $_POST['interest_type'] ?? '',
                'status'          => 'active',
            ];

            (new LoanProduct)->insert($data);

            redirect('loanproducts');
        }
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $product = (new LoanProduct)->findById($id);

        if (!$product) {
            die('Loan product not found');
        }

        $this->view('loan_products/edit', [
            'product' => $product
        ]);
    }


    /**
     * Update loan product
     */
    public function update($id = null)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {

            $data = [
                'name'            => $_POST['name'] ?? '',
                'interest_rate'   => $_POST['interest_rate'] ?? '',
                'duration_months' => $_POST['duration_months'] ?? '',
                'interest_type'   => $_POST['interest_type'] ?? '',
            ];

            (new LoanProduct)->update($id, $data);

            redirect('loanproducts');
        }
    }


    // Deactivate loan product (soft delete)
    public function deactivate($id = null)
    {
        require_auth();
        if (!$id) {
            redirect('loanproducts');
        }

        $model = new LoanProduct();

        // soft delete
        $model->update($id, [
            'status' => 'inactive'
        ]);

        redirect('loanproducts');
    }
}
