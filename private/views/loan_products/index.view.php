<?php $this->view('includes/header'); ?>
<?php $this->view('includes/navbar'); ?>

<div class="d-flex" style="min-height: 100vh;">

    <!-- Sidebar -->
    <?php $this->view('includes/sidebar'); ?>

    <!-- Main content -->
    <div class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Loan Products</h2>
            <a href="<?= ROOT ?>/loanproducts/create" class="btn btn-success">Add Loan Product</a>
        </div>

        <?php if (!empty($products)): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Interest Rate (%)</th>
                            <th>Duration (Months)</th>
                            <th>Interest Type</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= htmlspecialchars($product->name) ?></td>
                                <td><?= htmlspecialchars($product->interest_rate) ?></td>
                                <td><?= htmlspecialchars($product->duration_months) ?></td>
                                <td><?= htmlspecialchars(ucfirst($product->interest_type)) ?></td>
                                <td><?= htmlspecialchars(ucfirst($product->status)) ?></td>
                                <td>
                                    <a href="<?= ROOT ?>/loanproducts/edit/<?= $product->id ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="<?= ROOT ?>/loanproducts/deactivate/<?= $product->id ?>"
                                        class="btn btn-sm btn-warning"
                                        onclick="return confirm('Deactivate this loan product?')">
                                        Deactivate
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-center text-muted">No loan products found.</p>
        <?php endif; ?>
    </div>

</div>

<?php $this->view('includes/footer'); ?>