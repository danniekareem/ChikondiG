<?php $this->view('includes/header'); ?>
<?php $this->view('includes/navbar'); ?>

<div class="d-flex" style="min-height:100vh;">

    <!-- Sidebar -->
    <?php $this->view('includes/sidebar'); ?>

    <!-- Main content -->
    <div class="flex-grow-1 p-4 bg-light">

        <h2 class="mb-4">Dashboard</h2>

        <!-- Dashboard Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-primary shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Active Clients</h5>
                        <p class="card-text display-6"><?= count($clients) ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card text-white bg-success shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Active Loans</h5>
                        <p class="card-text display-6"><?= count($active_loans) ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card text-white bg-danger shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Overdue Loans</h5>
                        <p class="card-text display-6"><?= count($overdue_count) ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card text-white bg-info shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Total Collected</h5>
                        <p class="card-text display-6"><?= number_format($total_collected, 2) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Loans Table -->
        <h4 class="mb-3">Active Loans Details</h4>
        <div class="table-responsive shadow-sm">
            <table class="table table-bordered table-hover bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Loan Product</th>
                        <th>Principal</th>
                        <th>Interest Type</th>
                        <th>Interest Rate (%)</th>
                        <th>Total Payable</th>
                        <th>Monthly Payment</th>
                        <th>Start Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($active_loans)): ?>
                        <?php foreach ($active_loans as $index => $loan): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <?= isset($clientsMap[$loan->client_id])
                                        ? htmlspecialchars($clientsMap[$loan->client_id]->fullname)
                                        : 'Unknown'; ?>
                                </td>
                                <td><?= htmlspecialchars($loan->loan_product_id) ?></td>
                                <td><?= number_format($loan->principal_amount, 2) ?></td>
                                <td><?= htmlspecialchars(ucfirst($loan->interest_type)) ?></td>
                                <td><?= number_format($loan->interest_rate, 2) ?></td>
                                <td><?= number_format($loan->total_payable, 2) ?></td>
                                <td><?= number_format($loan->monthly_payment, 2) ?></td>
                                <td><?= htmlspecialchars($loan->start_date) ?></td>
                                <td>
                                    <span class="badge 
                                        <?= $loan->status === 'active' ? 'bg-success' : '' ?>
                                        <?= $loan->status === 'defaulted' ? 'bg-danger' : '' ?>
                                        <?= $loan->status === 'completed' ? 'bg-secondary' : '' ?>
                                    ">
                                        <?= htmlspecialchars(ucfirst($loan->status)) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted">No active loans found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php $this->view('includes/footer'); ?>