<?php $this->view('includes/header'); ?>

<h2>Edit Loan Product</h2>

<form method="POST" action="<?= ROOT ?>/loanproducts/update/<?= $product->id ?>">

    <label>
        Loan Name
        <br>
        <input type="text" name="name" value="<?= esc($product->name) ?>" required>
    </label>

    <br><br>

    <label>
        Interest Rate (%)
        <br>
        <input type="number" step="0.01" name="interest_rate"
            value="<?= esc($product->interest_rate) ?>" required>
    </label>

    <br><br>

    <label>
        Duration (Months)
        <br>
        <input type="number" name="duration_months"
            value="<?= esc($product->duration_months) ?>" required>
    </label>

    <br><br>

    <label>
        Interest Type
        <br>
        <select name="interest_type" required>
            <option value="fixed" <?= $product->interest_type == 'fixed' ? 'selected' : '' ?>>
                Fixed
            </option>
            <option value="reducing" <?= $product->interest_type == 'reducing' ? 'selected' : '' ?>>
                Reducing
            </option>
        </select>
    </label>

    <br><br>

    <button type="submit">Update Loan Product</button>
    <a href="<?= ROOT ?>/loanproducts">Cancel</a>

</form>

<?php $this->view('includes/footer'); ?>