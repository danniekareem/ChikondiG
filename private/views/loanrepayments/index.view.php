<?php $this->view('includes/header'); ?>
<?php $this->view('includes/navbar'); ?>

<div class="d-flex" style="min-height:100vh;">

    <!-- Sidebar -->
    <?php $this->view('includes/sidebar'); ?>

    <div class="flex-grow-1 p-4">
        <h2 class="mb-4">Loan Repayments</h2>

        <!-- Filters -->
        <form method="GET" class="mb-4 d-flex gap-3">
            <select name="client_id" class="form-control">
                <option value="">-- Filter by Client --</option>
                <?php foreach ($clients as $client): ?>
                    <option value="<?= $client->id ?>" <?= ($filterClient == $client->id) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($client->fullname) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="loan_id" class="form-control">
                <option value="">-- Filter by Loan --</option>
                <?php foreach ($loans as $loan): ?>
                    <option value="<?= $loan->id ?>" <?= ($filterLoan == $loan->id) ? 'selected' : '' ?>>
                        Loan #<?= $loan->id ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-primary">Filter</button>
        </form>

        <a href="<?= ROOT ?>/loanrepayments/create" class="btn btn-success mb-3">Add Repayment</a>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Loan ID</th>
                        <th>Amount</th>
                        <th>Payment Date</th>
                        <th>Recorded By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($repayments)): ?>
                        <?php foreach ($repayments as $index => $repay): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= isset($clientsMap[$loansMap[$repay->loan_id]->client_id])
                                        ? htmlspecialchars($clientsMap[$loansMap[$repay->loan_id]->client_id]->fullname)
                                        : 'Unknown' ?></td>
                                <td><?= $repay->loan_id ?></td>
                                <td><?= number_format($repay->amount, 2) ?></td>
                                <td><?= htmlspecialchars($repay->payment_date) ?></td>
                                <td><?= isset($repay->recorded_by) ? $repay->recorded_by : 'Unknown' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No repayments found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
<?php $this->view('includes/footer'); ?>