<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Communication Logs</h3>
            <p class="text-muted">History of all automated alerts sent to parents.</p>
        </div>
        <span class="badge bg-info text-dark p-2">Total Logs: <?= count($messages) ?></span>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date & Time</th>
                            <th>Parent Name</th>
                            <th>Phone Number</th>
                            <th>Message Preview</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($messages)): ?>
                            <?php foreach($messages as $msg): ?>
                            <tr>
                                <td class="small text-muted">
                                    <?= date('M d, Y', strtotime($msg['created_at'])) ?><br>
                                    <?= date('h:i A', strtotime($msg['created_at'])) ?>
                                </td>
                                <td class="fw-bold"><?= $msg['parent_name'] ?></td>
                                <td><?= $msg['phone_number'] ?></td>
                                <td>
                                    <span class="text-wrap" style="max-width: 300px; display: inline-block;">
                                        <?= $msg['message'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($msg['status'] == 'logged'): ?>
                                        <span class="badge bg-secondary-subtle text-secondary border">
                                            <i class="bi bi-journal-text me-1"></i> Logged (Simulation)
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success-subtle text-success">
                                            <i class="bi bi-check2-all me-1"></i> Sent
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <p class="text-muted">No messages have been triggered yet.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>