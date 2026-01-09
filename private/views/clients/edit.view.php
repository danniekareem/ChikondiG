<?php $this->view('includes/header'); ?>
<?php $this->view('includes/navbar'); ?>
<div class="d-flex" style="min-height:100vh;">

    <!-- Sidebar -->
    <?php $this->view('includes/sidebar'); ?>
    <div class="container mt-4">
        <h3>Edit Client</h3>

        <form method="POST" action="<?= ROOT ?>/clients/update/<?= $client->id ?>">

            <div class="mb-3">
                <label>Full Name</label>
                <input type="text"
                    name="fullname"
                    class="form-control"
                    value="<?= esc($client->fullname) ?>"
                    required>
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text"
                    name="phone"
                    class="form-control"
                    value="<?= esc($client->phone) ?>">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email"
                    name="email"
                    class="form-control"
                    value="<?= esc($client->email) ?>">
            </div>

            <div class="mb-3">
                <label>National ID</label>
                <input type="text"
                    name="national_id"
                    class="form-control"
                    value="<?= esc($client->national_id) ?>">
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="active" <?= $client->status == 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $client->status == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>

            <button class="btn btn-primary">Update Client</button>
            <a href="<?= ROOT ?>/clients" class="btn btn-secondary">Cancel</a>

        </form>
    </div>
</div>

<?php $this->view('includes/footer'); ?>