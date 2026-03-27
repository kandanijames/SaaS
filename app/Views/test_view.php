<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
    <div class="card shadow-sm">
        <div class="card-body">
            <h3>Congratulations, James!</h3>
            <p>Your CodeIgniter 4 and Bootstrap 5 environment is fully configured.</p>
            <button class="btn btn-primary">Primary Button</button>
            <button class="btn btn-success">Success Button</button>
        </div>
    </div>
<?= $this->endSection() ?>