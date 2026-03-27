<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="mb-3">
                <a href="<?= base_url('login') ?>" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left"></i> Back to Login
                </a>
            </div>

            <div class="card shadow border-0">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h4 class="mb-0">Account Activation</h4>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (session()->getFlashdata('error')) : ?>
                        <div class="alert alert-danger small"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>

                    <div class="text-center mb-4">
                        <div class="bg-light d-inline-block p-3 rounded-circle mb-2">
                            <i class="bi bi-phone fs-3 text-primary"></i>
                        </div>
                        <p class="text-muted small">Enter the phone number registered with the school to receive your activation code.</p>
                    </div>

                    <form action="<?= base_url('auth/sendOtp') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-telephone text-muted"></i></span>
                                <input type="text" name="phone" class="form-control" placeholder="e.g. 0712345678" required autofocus>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2">
                            Send Activation Code
                        </button>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <p class="small text-muted">Having trouble? Contact the school administration for assistance.</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>