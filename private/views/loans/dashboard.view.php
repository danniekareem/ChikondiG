<?php $this->view('includes/header'); ?>
<?php $this->view('includes/navbar'); ?>

<div class="container mt-5">
    <h3>Loan Dashboard</h3>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Active Loans</h5>
                    <p class="card-text"><?= $active_loans ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Completed Loans</h5>
                    <p class="card-text"><?= $completed_loans ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Defaulted Loans</h5>
                    <p class="card-text"><?= $defaulted_loans ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Total Principal Disbursed</h5>
                    <p><?= number_format($total_principal, 2) ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Total Collected</h5>
                    <p><?= number_format($total_collected, 2) ?></p>
                </div>
            </div>
        </div>
    </div>

    <h5>All Loans</h5>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Principal</th>
                <th>Status</th>
                <th>Remaining</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($all_loans as $loan): ?>
                <?php
                $remaining = $loan->total_payable - $loanModel->getTotalPaid($loan->id);
                ?>
                <tr>
                    <td><?= $loan->id ?></td>
                    <td>Client #<?= $loan->client_id ?></td>
                    <td><?= number_format($loan->principal_amount, 2) ?></td>
                    <td><?= ucfirst($loan->status) ?></td>
                    <td><?= number_format($remaining, 2) ?></td>
                    <td>
                        <a href="<?= ROOT ?>/loans/show/<?= $loan->id ?>" class="btn btn-sm btn-primary">View</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="col-md-4">
    <div class="card text-white bg-warning mb-3">
        <div class="card-body">
            <h5 class="card-title">Overdue Loans</h5>
            <p class="card-text"><?= $overdue_count ?></p>
        </div>
    </div>
</div>
<h5>Overdue Loans</h5>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Client</th>
            <th>Principal</th>
            <th>Due Date</th>
            <th>Remaining</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($overdue_loans as $loan): ?>
            <?php
            $remaining = $loan->total_payable - $loanModel->getTotalPaid($loan->id);
            ?>
            <tr class="table-warning">
                <td><?= $loan->id ?></td>
                <td>Client #<?= $loan->client_id ?></td>
                <td><?= number_format($loan->principal_amount, 2) ?></td>
                <td><?= $loan->due_date ?></td>
                <td><?= number_format($remaining, 2) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>


<?php $this->view('includes/footer'); ?>