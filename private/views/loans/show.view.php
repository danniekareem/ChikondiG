<?php $this->view('includes/header'); ?>
<?php $this->view('includes/navbar'); ?>
<div class="d-flex" style="min-height:100vh;">

    <!-- Sidebar -->
    <?php $this->view('includes/sidebar'); ?>
    <div class="container mt-5">

        <h3>Loan Details</h3>

        <div class="card mb-3">
            <div class="card-body">
                <p><strong>Loan ID:</strong> <?= $loan->id ?></p>
                <p><strong>Principal:</strong> <?= number_format($loan->principal_amount, 2) ?></p>
                <p><strong>Total Payable:</strong> <?= number_format($loan->total_payable, 2) ?></p>
                <p><strong>Total Paid:</strong> <?= number_format($total_paid, 2) ?></p>
                <p><strong>Remaining Balance:</strong>
                    <span class="<?= $remaining <= 0 ? 'text-success' : 'text-danger' ?>">
                        <?= number_format($remaining, 2) ?>
                    </span>
                </p>
                <p><strong>Status:</strong> <?= ucfirst($loan->status) ?></p>
            </div>
        </div>

        <?php if ($loan->status !== 'completed'): ?>
            <a href="<?= ROOT ?>/loanrepayments/create/<?= $loan->id ?>" class="btn btn-primary mb-3">
                Record Payment
            </a>
        <?php endif; ?>

        <h5>Repayment History</h5>

        <?php if (!empty($repayments)): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Recorded By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($repayments as $pay): ?>
                        <tr>
                            <td><?= $pay->payment_date ?></td>
                            <td><?= number_format($pay->amount, 2) ?></td>
                            <td>User #<?= $pay->recorded_by ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No repayments yet.</p>
        <?php endif; ?>

    </div>
</div>

<?php $this->view('includes/footer'); ?>