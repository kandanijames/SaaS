<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Registrar Dashboard</h3>
            <p class="text-muted small">Manage school enrollment and class distributions</p>
        </div>
        <a href="<?= base_url('clerk/addStudent') ?>" class="btn btn-primary shadow-sm">
            <i class="bi bi-person-plus-fill me-2"></i>New Admission
        </a>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body d-flex align-items-center">
                    <div class="display-5 me-3"><i class="bi bi-people"></i></div>
                    <div>
                        <h5 class="mb-0">Total Students</h5>
                        <h2 class="fw-bold mb-0"><?= $total_students ?></h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-white">
                <div class="card-body d-flex align-items-center text-dark">
                    <div class="display-5 me-3 text-info"><i class="bi bi-door-open"></i></div>
                    <div>
                        <h5 class="mb-0">Active Classes</h5>
                        <h2 class="fw-bold mb-0"><?= count($classes) ?></h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <a href="<?= base_url('clerk/withdrawnStudents') ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm bg-white">
                    <div class="card-body d-flex align-items-center text-dark">
                        <div class="display-5 me-3 text-danger"><i class="bi bi-person-x"></i></div>
                        <div>
                            <h5 class="mb-0">Withdrawals</h5>
                            <p class="text-muted mb-0">View Inactive Records</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <h5 class="fw-bold mb-3">Class Distribution</h5>
    <div class="row">
        <?php if(empty($classes)): ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No classes have been set up yet. Contact the School Admin.</p>
            </div>
        <?php else: ?>
            <?php foreach ($classes as $class): ?>
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card border-0 shadow-sm h-100 text-center transition-up">
                        <div class="card-body p-4">
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-mortarboard text-primary fs-3"></i>
                            </div>
                            <h5 class="fw-bold mb-1"><?= $class['class_name'] ?></h5>
                            <p class="text-muted small mb-3"><?= $class['program_level'] ?></p>
                            
                            <div class="bg-light rounded py-2 mb-3">
                                <h4 class="fw-bold mb-0"><?= $class['student_count'] ?></h4>
                                <small class="text-muted text-uppercase" style="font-size: 0.65rem;">Students</small>
                            </div>
                            
                            <a href="<?= base_url('clerk/viewClass/' . $class['id']) ?>" class="btn btn-outline-primary btn-sm w-100">
                                <i class="bi bi-eye me-1"></i> Manage Class
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
    .transition-up:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
</style>
<?= $this->endSection() ?>