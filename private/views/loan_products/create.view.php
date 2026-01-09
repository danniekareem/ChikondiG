<?php $this->view('includes/header'); ?>
<div class="d-flex" style="min-height: 100vh;">

    <!-- Sidebar -->
    <?php $this->view('includes/sidebar'); ?>

    <!-- Main content -->
    <div class="flex-grow-1 p-4">
        <h2 class="mb-4">Add Loan Product</h2>

        <form method="POST" action="<?= ROOT ?>/loanproducts/store" class="w-50">

            <div class="mb-3">
                <label for="name" class="form-label">Loan Name</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="interest_rate" class="form-label">Interest Rate (%)</label>
                <input type="number" step="0.01" id="interest_rate" name="interest_rate" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="duration_months" class="form-label">Duration (Months)</label>
                <input type="number" id="duration_months" name="duration_months" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="interest_type" class="form-label">Interest Type</label>
                <select name="interest_type" id="interest_type" class="form-select" required>
                    <option value="">-- Select --</option>
                    <option value="flat">Flat</option>
                    <option value="reducing">Reducing</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Save Loan Product</button>
            <a href="<?= ROOT ?>/loanproducts" class="btn btn-secondary">Cancel</a>

        </form>
    </div>

</div>
<?php $this->view('includes/footer'); ?>