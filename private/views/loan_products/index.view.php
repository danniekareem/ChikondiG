<?php $this->view('includes/header'); ?>
<?php $this->view('includes/navbar'); ?>

<h2>Loan Products</h2>

<a href="<?= ROOT ?>/loanproducts/create">Add Loan Product</a>

<br><br>

<?php if (!empty($products)): ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Name</th>
            <th>Interest Rate (%)</th>
            <th>Duration (Months)</th>
            <th>Interest Type</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= esc($product->name) ?></td>
                <td><?= esc($product->interest_rate) ?></td>
                <td><?= esc($product->duration_months) ?></td>
                <td><?= esc($product->interest_type) ?></td>
                <td><?= esc($product->status) ?></td>
                <td>
                    <a href="<?= ROOT ?>/loanproducts/edit/<?= $product->id ?>">Edit</a> |

                    <a href="<?= ROOT ?>/loanproducts/deactivate/<?= $product->id ?>"
                        onclick="return confirm('Deactivate this loan product?')">
                        Deactivate
                    </a>

                </td>
            </tr>
        <?php endforeach; ?>

    </table>

<?php else: ?>
    <p>No loan products found.</p>
<?php endif; ?>

<?php $this->view('includes/footer'); ?>