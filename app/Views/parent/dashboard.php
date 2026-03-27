<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <h3 class="fw-bold mb-4">Welcome, <?= session()->get('full_name') ?></h3>

    <div class="row">
        <div class="col-md-8">
            <h5 class="mb-3"><i class="bi bi-people me-2"></i>My Children</h5>
            <div class="row">
                <?php foreach($children as $child): ?>
                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary-subtle p-3 rounded-circle me-3">
                                    <i class="bi bi-person text-primary fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold"><?= $child['full_name'] ?></h6>
                                    <small class="text-muted">Class: <?= $child['class_name'] ?></small>
                                </div>
                            </div>
                            <div class="d-grid">
                                <a href="<?= base_url('parent/attendance/'.$child['id']) ?>" class="btn btn-outline-primary btn-sm">
                                    View Attendance History
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-md-4">
            <h5 class="mb-3"><i class="bi bi-bell me-2"></i>Recent Alerts</h5>
            <div class="card border-0 shadow-sm">
                <div class="list-group list-group-flush">
                    <?php if(!empty($notifications)): ?>
                        <?php foreach($notifications as $note): ?>
                        <div class="list-group-item">
                            <small class="text-muted d-block"><?= date('M d, h:i A', strtotime($note['created_at'])) ?></small>
                            <p class="mb-0 small"><?= $note['message'] ?></p>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="p-4 text-center text-muted">No recent alerts.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>