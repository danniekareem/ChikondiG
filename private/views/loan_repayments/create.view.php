<?php $this->view('includes/header'); ?>
<?php $this->view('includes/navbar'); ?>

<div class="container mt-5">
    <h3>Record Loan Repayment</h3>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Loan ID:</strong> <?= $loan->id ?></p>
            <p><strong>Total Payable:</strong> <?= number_format($loan->total_payable, 2) ?></p>
            <p><strong>Status:</strong> <?= ucfirst($loan->status) ?></p>
        </div>
    </div>

    <form method="post" action="<?= ROOT ?>/loanrepayments/store">

        <input type="hidden" name="loan_id" value="<?= $loan->id ?>">

        <div class="mb-3">
            <label class="form-label">Payment Amount</label>
            <input type="number" step="0.01" name="amount" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Payment Date</label>
            <input type="date" name="payment_date" class="form-control" required>
        </div>

        <button class="btn btn-success">Save Payment</button>
        <a href="<?= ROOT ?>/loans/show/<?= $loan->id ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php $this->view('includes/footer'); ?>