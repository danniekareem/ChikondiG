<?php $this->view('includes/header'); ?>
<?php $this->view('includes/navbar'); ?>
<div class="d-flex" style="min-height:100vh;">

    <!-- Sidebar -->
    <?php $this->view('includes/sidebar'); ?>
    <div class="container mt-5">
        <h3>Add Loan</h3>

        <form action="<?= ROOT ?>/loans/store" method="post">
            <!-- Client -->
            <div class="mb-3">
                <label for="client_id" class="form-label">Client</label>
                <select name="client_id" id="client_id" class="form-control" required>
                    <option value="">Select Client</option>
                    <?php foreach ($clients as $client): ?>
                        <option value="<?= $client->id ?>"><?= $client->fullname ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Loan Product -->
            <div class="mb-3">
                <label for="loan_product_id" class="form-label">Loan Product</label>
                <select name="loan_product_id" id="loan_product_id" class="form-control" required onchange="updateInterestRate()">
                    <option value="">Select Product</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?= $product->id ?>" data-rate="<?= $product->interest_rate ?>">
                            <?= $product->name ?> (<?= $product->interest_rate ?>%)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Principal Amount -->
            <div class="mb-3">
                <label for="principal_amount" class="form-label">Principal Amount</label>
                <input type="number" step="0.01" name="principal_amount" class="form-control" required>
            </div>

            <!-- Interest Rate (auto-filled) -->
            <div class="mb-3">
                <label for="interest_rate" class="form-label">Interest Rate (%)</label>
                <input type="number" step="0.01" name="interest_rate" id="interest_rate" class="form-control" readonly required>
            </div>

            <!-- Interest Type -->
            <div class="mb-3">
                <label for="interest_type" class="form-label">Interest Type</label>
                <select name="interest_type" id="interest_type" class="form-control" required>
                    <option value="flat">Flat</option>
                    <option value="reducing">Reducing</option>
                </select>
            </div>

            <!-- Duration -->
            <div class="mb-3">
                <label for="duration_months" class="form-label">Duration (months)</label>
                <input type="number" name="duration_months" class="form-control" required>
            </div>

            <!-- Start Date -->
            <div class="mb-3">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">Save Loan</button>
        </form>
    </div>
</div>
<script>
    function updateInterestRate() {
        const productSelect = document.getElementById('loan_product_id');
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        const rate = selectedOption.getAttribute('data-rate') || 0;
        document.getElementById('interest_rate').value = rate;
    }
</script>

<?php $this->view('includes/footer'); ?>