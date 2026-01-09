<?php $this->view('includes/header'); ?>
<?php $this->view('includes/navbar'); ?>

<div class="d-flex" style="min-height:100vh;">

    <!-- Sidebar -->
    <?php $this->view('includes/sidebar'); ?>
    <div class="container mt-4">
        <h3>Add Client</h3>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= ROOT ?>/clients/store">
            <div class="mb-3">
                <label>Full Name *</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Phone *</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
                <label>National ID *</label>
                <input type="text" name="national_id" class="form-control" required>
            </div>

            <button class="btn btn-success">Save Client</button>
            <a href="<?= ROOT ?>/clients" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php $this->view('includes/footer'); ?>