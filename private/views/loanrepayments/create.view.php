<?php $this->view('includes/header'); ?>
<div class="d-flex" style="min-height:100vh;">

    <!-- Sidebar -->
    <?php $this->view('includes/sidebar'); ?>

    <div class="flex-grow-1 p-4">
        <h2 class="mb-4">Add Loan Repayment</h2>

        <form method="POST" action="<?= ROOT ?>/loanrepayments/store">

            <?php if (isset($loan)): ?>
                <!-- If coming from a specific loan -->
                <div class="mb-3">
                    <label class="form-label">Loan ID</label>
                    <input type="text" class="form-control" value="<?= $loan->id ?>" readonly>
                    <input type="hidden" name="loan_id" value="<?= $loan->id ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Client</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($loan->client_id) ?>" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Principal Amount</label>
                    <input type="text" class="form-control" value="<?= number_format($loan->principal_amount, 2) ?>" readonly>
                </div>
            <?php else: ?>
                <!-- Dropdown if selecting loan manually -->
                <div class="mb-3">
                    <label class="form-label">Select Loan</label>
                    <select name="loan_id" class="form-control" required>
                        <option value="">-- Select Loan --</option>
                        <?php foreach ($loans as $loanItem): ?>
                            <option value="<?= $loanItem->id ?>">
                                Loan #<?= $loanItem->id ?> | Client ID: <?= $loanItem->client_id ?> | Principal: <?= number_format($loanItem->principal_amount, 2) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Amount Paid</label>
                <input type="number" step="0.01" name="amount" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Payment Date</label>
                <input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>

            <button type="submit" class="btn btn-success">Save Repayment</button>
            <a href="<?= ROOT ?>/loanrepayments" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

</div>
<?php $this->view('includes/footer'); ?>