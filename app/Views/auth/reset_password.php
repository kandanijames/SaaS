<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow border-0">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h4 class="mb-0">Final Step</h4>
                </div>
                <div class="card-body p-4">
                    
                    <div class="text-center mb-4">
                        <div class="bg-success-subtle d-inline-block p-3 rounded-circle mb-2">
                            <i class="bi bi-shield-check fs-3 text-success"></i>
                        </div>
                        <h5 class="fw-bold">Set Your Password</h5>
                        <p class="text-muted small">Your identity is verified! Choose a strong password to secure your account.</p>
                    </div>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger small"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>

                    <form action="<?= base_url('auth/updatePassword') ?>" method="POST" id="passwordForm">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">New Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" name="password" id="password" class="form-control" placeholder="At least 6 characters" required autofocus minlength="6">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-check-all text-muted"></i></span>
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Repeat password" required>
                            </div>
                            <div id="passwordHelp" class="form-text text-danger d-none">Passwords do not match!</div>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold">
                            <i class="bi bi-check-circle me-1"></i> Save & Login
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const form = document.getElementById('passwordForm');
    const password = document.getElementById('password');
    const confirm = document.getElementById('confirm_password');
    const help = document.getElementById('passwordHelp');

    form.addEventListener('submit', function(e) {
        if (password.value !== confirm.value) {
            e.preventDefault();
            help.classList.remove('d-none');
            confirm.classList.add('is-invalid');
            confirm.focus();
        } else {
            help.classList.add('d-none');
            confirm.classList.remove('is-invalid');
        }
    });

    // Real-time matching check
    confirm.addEventListener('input', function() {
        if (password.value === confirm.value) {
            help.classList.add('d-none');
            confirm.classList.remove('is-invalid');
            confirm.classList.add('is-valid');
        }
    });
</script>
<?= $this->endSection() ?>