<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow border-0">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h4 class="mb-0">SaaS Login</h4>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (session()->getFlashdata('error')) : ?>
                        <div class="alert alert-danger small"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('success')) : ?>
                        <div class="alert alert-success small"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>

                    <form action="<?= base_url('loginProcess') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="name@example.com" required autofocus>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <label class="form-label small fw-bold">Password</label>
                                <a href="<?= base_url('auth/activate') ?>" class="small text-decoration-none">Forgot?</a>
                            </div>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>
                    </form>

                    <hr class="text-muted">

                    <div class="text-center mt-3">
                        <p class="small text-muted mb-1">New parent? First time here?</p>
                        <a href="<?= base_url('auth/activate') ?>" class="btn btn-outline-dark btn-sm w-100">
                            <i class="bi bi-shield-lock me-1"></i> Activate Parent Account
                        </a>
                    </div>

                </div>
            </div>
            <div class="text-center mt-4">
                <small class="text-muted">&copy; <?= date('Y') ?> Your School SaaS Name</small>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>