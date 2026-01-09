<?php $this->view('includes/header'); ?>
<?php $this->view('includes/navbar'); ?>

<div class="d-flex" style="min-height:100vh;">

    <!-- Sidebar -->
    <?php $this->view('includes/sidebar'); ?>
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Clients</h3>
            <a href="<?= ROOT ?>/clients/create" class="btn btn-primary">
                + Add Client
            </a>
        </div>

        <?php if (!empty($clients)): ?>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>National ID</th>
                        <th>Status</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $index => $client): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($client->fullname) ?></td>
                            <td><?= htmlspecialchars($client->phone) ?></td>
                            <td><?= htmlspecialchars($client->email) ?></td>
                            <td><?= htmlspecialchars($client->national_id) ?></td>
                            <td><?= htmlspecialchars($client->status) ?></td>
                            <td>
                                <a href="<?= ROOT ?>/clients/edit/<?= $client->id ?>"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <a href="<?= ROOT ?>/clients/delete/<?= $client->id ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this client?');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">
                No clients found.
            </div>
        <?php endif; ?>

    </div>
</div>

<?php $this->view('includes/footer'); ?>