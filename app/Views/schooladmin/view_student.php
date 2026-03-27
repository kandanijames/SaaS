<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4">
                <div class="mb-3">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($student['full_name']) ?>&size=128&background=random" class="rounded-circle border" alt="Profile">
                </div>
                <h4 class="fw-bold"><?= $student['full_name'] ?></h4>
                <p class="text-muted small">Adm: <?= $student['admission_number'] ?></p>
                <hr>
                <div class="text-start">
                    <p class="small mb-1"><strong>Class:</strong> <?= $student['class_name'] ?></p>
                    <p class="small mb-1"><strong>Parent:</strong> <?= $student['parent_name'] ?></p>
                    <p class="small mb-0"><strong>Phone:</strong> <?= $student['parent_phone'] ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <ul class="nav nav-tabs card-header-tabs">
                        <li class="nav-item"><a class="nav-link active" href="#">Overview</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Attendance</a></li>
                    </ul>
                </div>
                <div class="card-body">
                    <h5>Student Overview</h5>
                    <p>This is where you'll later add charts for academic performance or attendance summaries.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>