<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="mb-3">
                <a href="<?= base_url('auth/activate') ?>" class="text-decoration-none small text-muted">
                    <i class="bi bi-chevron-left"></i> Change Phone Number
                </a>
            </div>

            <div class="card shadow border-0">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h4 class="mb-0">Verification</h4>
                </div>
                <div class="card-body p-4 text-center">
                    
                    <?php if (session()->getFlashdata('error')) : ?>
                        <div class="alert alert-danger small"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <div class="bg-warning-subtle d-inline-block p-3 rounded-circle mb-2">
                            <i class="bi bi-shield-lock fs-3 text-warning"></i>
                        </div>
                        <h5 class="fw-bold">Enter 4-Digit Code</h5>
                        <p class="text-muted small">
                            We've sent a code to:<br>
                            <span class="fw-bold text-dark"><?= session()->get('reset_phone') ?></span>
                        </p>
                    </div>

                    <form action="<?= base_url('auth/checkOtp') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-4">
                            <input type="text" 
                                   name="otp" 
                                   maxlength="4" 
                                   pattern="\d{4}" 
                                   inputmode="numeric"
                                   required 
                                   class="form-control text-center fs-1 fw-bold tracking-widest" 
                                   style="letter-spacing: 0.5rem;"
                                   placeholder="0000"
                                   autofocus>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold">
                            Verify & Continue <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </form>

                    <div class="mt-4 pt-2 border-top">
                        <p class="small text-muted mb-0">
                            Didn't get the code?<br>
                            <a href="<?= base_url('auth/activate') ?>" class="text-decoration-none">Resend Code</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Makes the placeholder and text look like a proper OTP field */
    .tracking-widest {
        letter-spacing: 15px;
        font-family: 'Courier New', Courier, monospace;
    }
</style>
<?= $this->endSection() ?>