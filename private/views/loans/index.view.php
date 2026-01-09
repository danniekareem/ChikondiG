<?php $this->view('includes/header'); ?>
<?php $this->view('includes/navbar'); ?>
<div class="d-flex" style="min-height:100vh;">

    <!-- Sidebar -->
    <?php $this->view('includes/sidebar'); ?>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Loans</h3>
            <a href="<?= ROOT ?>/loans/create" class="btn btn-primary">Add Loan</a>
        </div>

        <?php if (!empty($loans)): ?>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Product</th>
                        <th>Principal</th>
                        <th>Interest Type</th>
                        <th>Rate (%)</th>
                        <th>Interest</th>
                        <th>Total Payable</th>
                        <th>Monthly</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($loans as $loan): ?>
                        <tr>
                            <td><?= esc($loan->id) ?></td>
                            <td><?= esc($loan->client_name ?? '') ?></td>
                            <td><?= esc($loan->product_name ?? '') ?></td>
                            <td><?= number_format($loan->principal_amount, 2) ?></td>
                            <td><?= ucfirst(esc($loan->interest_type)) ?></td>
                            <td><?= esc($loan->interest_rate) ?></td>
                            <td><?= number_format($loan->interest_amount, 2) ?></td>
                            <td><?= number_format($loan->total_payable, 2) ?></td>
                            <td><?= number_format($loan->monthly_payment, 2) ?></td>
                            <td><?= esc($loan->duration_months) ?> months</td>
                            <td>
                                <span class="badge bg-<?= $loan->status === 'active' ? 'success' : 'secondary' ?>">
                                    <?= ucfirst($loan->status) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= ROOT ?>/loans/edit/<?= $loan->id ?>" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <a href="<?= ROOT ?>/loans/delete/<?= $loan->id ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Deactivate this loan?')">
                                    Deactivate
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No loans found.</p>
        <?php endif; ?>
    </div>
</div>
<?php $this->view('includes/footer'); ?>