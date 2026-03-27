<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-body bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="text-primary mb-0"><?= $school['school_name'] ?></h3>
                        <p class="text-muted mb-0">Welcome to your school management panel.</p>
                    </div>
                    <div>
                        <a href="<?= base_url('schooladmin/addStudent') ?>" class="btn btn-primary shadow-sm">
                            <i class="bi bi-person-plus-fill me-1"></i> Admit New Student
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-start border-info border-4 shadow-sm h-100">
                <div class="card-body">
                    <h6>Total Subjects</h6>
                    <h2 class="mt-2"><?= $subject_count ?? 0 ?></h2>
                    <a href="<?= base_url('schooladmin/subjects') ?>" class="small text-info text-decoration-none">View Details →</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-start border-success border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h6>Teachers</h6>
                        <a href="<?= base_url('schooladmin/teachers') ?>" class="btn btn-sm btn-outline-success py-0">Manage</a>
                    </div>
                    <h2 class="mt-2"><?= $teacher_count ?? 0 ?></h2>
                    <p class="text-muted small mb-0">Manage school staff</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-start border-primary border-4 shadow-sm h-100">
                <div class="card-body">
                    <h6>Active Students (Total)</h6>
                    <h2 class="fw-bold"><?= $student_count ?? 0 ?></h2>
                    <a href="<?= base_url('schooladmin/students') ?>" class="small text-primary text-decoration-none">View Student List →</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-12">
            <h5 class="text-muted mb-3">Active Students by Program</h5>
        </div>
        <?php 
        $program_list = [
            'early_years'     => ['label' => 'Early Years', 'color' => 'info', 'key' => 'Early Years'],
            'primary'         => ['label' => 'Primary', 'color' => 'success', 'key' => 'Primary'],
            'lower_secondary' => ['label' => 'Lower Secondary', 'color' => 'warning', 'key' => 'Lower Secondary'],
            'igcse'           => ['label' => 'IGCSE', 'color' => 'primary', 'key' => 'IGCSE'],
            'alevel'          => ['label' => 'A-Level', 'color' => 'danger', 'key' => 'A-Level']
        ];

        foreach($program_list as $field => $config): 
            if($school['has_'.$field]): 
        ?>
            <div class="col-md-2 mb-4">
                <div class="card border-0 shadow-sm h-100 text-center border-bottom border-<?= $config['color'] ?> border-3">
                    <div class="card-body">
                        <p class="text-muted small fw-bold mb-1"><?= $config['label'] ?></p>
                        <h3 class="fw-bold mb-0 text-<?= $config['color'] ?>">
                            <?= $program_stats[$config['key']] ?? 0 ?>
                        </h3>
                        <p class="text-muted x-small mb-2">Active Students</p>
                        <a href="<?= base_url('schooladmin/students?program=' . urlencode($config['key'])) ?>" class="btn btn-sm btn-light w-100 py-0">View</a>
                    </div>
                </div>
            </div>
        <?php 
            endif; 
        endforeach; 
        ?>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1 small text-white-50">Staffing</p>
                            <h5 class="fw-bold">Assign Roles</h5>
                        </div>
                        <i class="bi bi-person-check fs-1 opacity-50"></i>
                    </div>
                    <a href="<?= base_url('schooladmin/assignments') ?>" class="btn btn-sm btn-light mt-2 w-100">Manage Assignments</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">School Programs Status</h6>
                    <div class="d-flex flex-wrap mt-3">
                        <?php if($school['has_early_years']): ?><span class="badge bg-info p-2 me-2 mb-2"><i class="bi bi-check-circle me-1"></i> Early Years</span><?php endif; ?>
                        <?php if($school['has_primary']): ?><span class="badge bg-success p-2 me-2 mb-2"><i class="bi bi-check-circle me-1"></i> Primary</span><?php endif; ?>
                        <?php if($school['has_lower_secondary']): ?><span class="badge bg-warning text-dark p-2 me-2 mb-2"><i class="bi bi-check-circle me-1"></i> Lower Secondary</span><?php endif; ?>
                        <?php if($school['has_igcse']): ?><span class="badge bg-primary p-2 me-2 mb-2"><i class="bi bi-check-circle me-1"></i> IGCSE</span><?php endif; ?>
                        <?php if($school['has_alevel']): ?><span class="badge bg-danger p-2 me-2 mb-2"><i class="bi bi-check-circle me-1"></i> A-Level</span><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>