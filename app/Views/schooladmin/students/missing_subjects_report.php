<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-danger">Audit: Missing Subject Combinations</h3>
            <p class="text-muted">The following students are registered in IGCSE/A-Level classes but have no subjects assigned.</p>
        </div>
        <span class="badge bg-danger fs-6"><?= count($missing) ?> Students Found</span>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Adm No.</th>
                            <th>Student Name</th>
                            <th>Class</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($missing)): ?>
                            <?php foreach($missing as $row): ?>
                            <tr>
                                <td class="fw-bold"><?= $row['admission_number'] ?></td>
                                <td><?= $row['full_name'] ?></td>
                                <td><span class="badge bg-info text-dark"><?= $row['class_name'] ?></span></td>
                                <td class="text-end">
                                    <a href="<?= base_url('schooladmin/manageStudentSubjects/'.$row['id']) ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-plus-circle me-1"></i> Assign Subjects
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-success">
                                    <i class="bi bi-check-circle fs-1 d-block mb-2"></i>
                                    All students in high-level classes have their subjects assigned!
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>