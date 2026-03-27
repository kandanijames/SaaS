<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="<?= base_url('clerk') ?>">Registrar Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $class['class_name'] ?> (<?= $class['program_level'] ?>)</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Students in <?= $class['class_name'] ?></h3>
        <span class="badge bg-primary rounded-pill"><?= count($students) ?> Total</span>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="row">
        <?php if (empty($students)): ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No students currently enrolled in this class.</p>
                <a href="<?= base_url('schooladmin/addStudent') ?>" class="btn btn-primary btn-sm">Admit New Student</a>
            </div>
        <?php else: ?>
            <?php foreach ($students as $student): ?>
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card border-start border-primary border-4 shadow-sm h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 fw-bold"><?= $student['full_name'] ?></h6>
                                <small class="text-muted"><?= $student['admission_number'] ?></small>
                                <div class="mt-1">
                                    <span class="badge bg-light text-dark border" style="font-size: 0.7em;">
                                        <?= $student['gender'] ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                    <li>
                                        <a class="dropdown-item" href="<?= base_url('clerk/manageStudentSubjects/' . $student['id']) ?>">
                                            <i class="bi bi-book me-2 text-info"></i>Manage Subjects
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?= base_url('clerk/transferStudent/' . $student['id']) ?>">
                                            <i class="bi bi-arrow-left-right me-2 text-warning"></i>Transfer Class
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="javascript:void(0)" onclick="confirmWithdraw(<?= $student['id'] ?>, '<?= $student['full_name'] ?>')">
                                            <i class="bi bi-person-x me-2"></i>Withdraw Student
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
function confirmWithdraw(id, name) {
    if (confirm("Are you sure you want to withdraw " + name + " from the school? This will mark them as inactive.")) {
        window.location.href = "<?= base_url('clerk/withdrawStudent/') ?>/" + id;
    }
}
</script>
<?= $this->endSection() ?>