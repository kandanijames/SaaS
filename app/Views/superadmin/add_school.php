<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Register School & Admin</h4>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('superadmin/storeSchool') ?>" method="post">
                        <?= csrf_field() ?>

                        <h5>School Details</h5>
                        <div class="mb-3">
                            <label class="form-label">School Name</label>
                            <input type="text" name="school_name" class="form-control" placeholder="e.g. Hillside Academy" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Official School Email</label>
                            <input type="email" name="school_email" class="form-control" placeholder="info@school.com" required>
                        </div>
                        
                        <hr>
                        <h5>Authorized Cambridge Programs</h5>
                        <div class="mb-4">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="early_years" id="p0">
                                <label class="form-check-label" for="p0">Early Years</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="primary" id="p1">
                                <label class="form-check-label" for="p1">Primary</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="lower_secondary" id="p1.5">
                                <label class="form-check-label" for="p1.5">Lower Secondary</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="igcse" id="p2">
                                <label class="form-check-label" for="p2">IGCSE</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="alevel" id="p3">
                                <label class="form-check-label" for="p3">A Level</label>
                            </div>
                        </div>

                        <hr>
                        <h5>School Admin Account</h5>
                        <p class="text-muted small">This person will be the primary administrator for this school.</p>
                        
                        <div class="mb-3">
                            <label class="form-label">Admin Full Name</label>
                            <input type="text" name="admin_name" class="form-control" placeholder="John Doe" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Admin Login Email</label>
                            <input type="email" name="admin_email" class="form-control" placeholder="admin@school.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Login Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimum 8 characters" required>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success btn-lg w-100">Register & Activate School</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>