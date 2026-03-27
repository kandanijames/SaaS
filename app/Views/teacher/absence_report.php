<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h3 class="fw-bold text-danger">Absence Summary</h3>
            <p class="text-muted">Students marked absent today: <?= date('d M Y') ?></p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="<?= base_url('teacher/dashboard') ?>" class="btn btn-outline-secondary shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-dark">Today's Absentee List</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Student Name</th>
                            <th>Class</th>
                            <th>Register Type</th>
                            <th>Remarks</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($absentees)): ?>
                            <?php foreach($absentees as $row): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark"><?= $row['full_name'] ?></div>
                                    <small class="text-muted">Adm: <?= $row['admission_number'] ?></small>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= $row['class_name'] ?></span></td>
                                <td>
                                    <?php if($row['subject_id']): ?>
                                        <span class="text-primary small"><i class="bi bi-book me-1"></i> <?= $row['subject_name'] ?></span>
                                    <?php else: ?>
                                        <span class="text-success small"><i class="bi bi-sun me-1"></i> Daily Register</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="fst-italic small text-muted">
                                        <?= $row['remarks'] ? $row['remarks'] : '<span class="opacity-50">No remarks</span>' ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <?php if($row['subject_id']): ?>
                                        <a href="<?= base_url('teacher/subject-register/'.$row['class_id']) ?>" class="btn btn-sm btn-light">View Register</a>
                                    <?php else: ?>
                                        <a href="<?= base_url('teacher/daily-register/'.$row['class_id']) ?>" class="btn btn-sm btn-light">View Register</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-emoji-smile fs-1 text-success opacity-25"></i>
                                    <p class="text-muted mt-2">Excellent! No students are absent today.</p>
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