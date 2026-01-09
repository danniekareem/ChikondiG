<?php $this->view('includes/header'); ?>

<h2>Add Loan Product</h2>

<form method="POST" action="<?= ROOT ?>/loanproducts/store">

    <label>
        Loan Name
        <br>
        <input type="text" name="name" required>
    </label>

    <br><br>

    <label>
        Interest Rate (%)
        <br>
        <input type="number" step="0.01" name="interest_rate" required>
    </label>

    <br><br>

    <label>
        Duration (Months)
        <br>
        <input type="number" name="duration_months" required>
    </label>

    <br><br>

    <label>
        Interest Type
        <br>
        <select name="interest_type" required>
            <option value="">-- Select --</option>
            <option value="fixed">Fixed</option>
            <option value="reducing">Reducing</option>
        </select>
    </label>

    <br><br>

    <button type="submit">Save Loan Product</button>
    <a href="<?= ROOT ?>/loanproducts">Cancel</a>

</form>

<?php $this->view('includes/footer'); ?>