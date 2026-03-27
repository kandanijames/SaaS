<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4">Withdrawn Students</h3>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Adm No.</th>
                        <th>Last Class</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($students as $s): ?>
                    <tr>
                        <td><?= $s['full_name'] ?></td>
                        <td><?= $s['admission_number'] ?></td>
                        <td>ID: <?= $s['current_class_id'] ?></td>
                        <td>
                            <a href="<?= base_url('clerk/reEnroll/'.$s['id']) ?>" class="btn btn-sm btn-success">
                                <i class="fas fa-undo me-1"></i> Re-enroll
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($students)): ?>
                        <tr><td colspan="4" class="text-center text-muted">No withdrawn students found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>