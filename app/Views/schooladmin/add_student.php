<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold">Student Admission</h3>
            <p class="text-muted">Register a new student. The Admission Number will be generated automatically based on school, year, and gender.</p>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger border-0 shadow-sm"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="<?= base_url('schooladmin/saveStudent') ?>" method="POST">
                <?= csrf_field() ?>
                
                <div class="row">
                    <div class="col-md-6 border-end">
                        <h5 class="mb-4 text-primary"><i class="fas fa-user-graduate me-2"></i>Student Details</h5>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" name="student_name" class="form-control" placeholder="Enter student's full name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Admission Number</label>
                            <input type="text" class="form-control bg-light text-muted" placeholder="Auto-generated (e.g. SCHOOL/YEAR/G/00001)" readonly disabled>
                            <div class="form-text text-info small">
                                <i class="fas fa-info-circle me-1"></i> Generated automatically upon saving.
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Date of Birth</label>
                                <input type="date" name="dob" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Gender</label>
                                <select name="gender" class="form-select" required>
                                    <option value="">-- Select --</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Assign to Class</label>
                            <select name="class_id" class="form-select" required>
                                <option value="">-- Select Class --</option>
                                <?php foreach($classes as $class): ?>
                                    <option value="<?= $class['id'] ?>"><?= $class['class_name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h5 class="mb-4 text-success"><i class="fas fa-user-friends me-2"></i>Parent / Guardian Details</h5>
                        <p class="small text-muted mb-3 border-start ps-2">If the parent is already in the system, enter their email to link them automatically.</p>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Parent Email (System Login)</label>
                            <input type="email" name="parent_email" class="form-control" placeholder="parent@example.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Parent Full Name</label>
                            <input type="text" name="parent_name" class="form-control" placeholder="Enter parent's name">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Phone Number (Notifications)</label>
                            <input type="text" name="parent_phone" class="form-control" placeholder="e.g. +260XXXXXXXXX" required>
                            <div class="form-text mt-1 text-info small">Used for attendance and registration alerts.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Relationship</label>
                            <select name="relationship" class="form-select">
                                <option value="Father">Father</option>
                                <option value="Mother">Mother</option>
                                <option value="Guardian">Guardian</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end align-items-center">
                    <span class="text-muted me-3 small"><i class="fas fa-shield-alt me-1"></i> Data will be securely saved to the directory.</span>
                    <a href="<?= base_url('schooladmin/students') ?>" class="btn btn-light me-2 px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary px-5 shadow-sm">
                        <i class="fas fa-check-circle me-2"></i>Confirm Admission
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>