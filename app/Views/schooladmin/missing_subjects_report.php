<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-primary">Students Missing Subject Assignments (<?= $yearName ?>)</h5>
        <span class="badge bg-danger"><?= count($students) ?> Students Pending</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Adm No.</th>
                        <th>Student Name</th>
                        <th>Class</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($students)): ?>
                        <tr><td colspan="5" class="text-center">All students have subjects assigned! 🎉</td></tr>
                    <?php else: ?>
                        <?php foreach($students as $s): ?>
                        <tr>
                            <td><?= $s['admission_number'] ?></td>
                            <td><strong><?= $s['full_name'] ?></strong></td>
                            <td><?= $s['class_name'] ?></td>
                            <td><span class="badge bg-warning text-dark">No Subjects Set</span></td>
                            <td>
                                <a href="<?= base_url('schooladmin/manageStudentSubjects/'.$s['id']) ?>" class="btn btn-sm btn-primary">
                                    <i class="bi bi-plus-circle me-1"></i> Assign Now
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>