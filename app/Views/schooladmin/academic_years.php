<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="text-primary">Academic Calendar</h3>
                <p class="text-muted">Define the active school sessions for <strong><?= $school['school_name'] ?></strong></p>
            </div>
            <button type="button" class="btn btn-dark shadow-sm" onclick="addYear()">
                <i class="bi bi-calendar-plus"></i> Create New Year
            </button>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Year Name</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($years)): ?>
                            <?php foreach($years as $y): ?>
                            <tr>
                                <td class="ps-4 fw-bold"><?= $y['year_name'] ?></td>
                                <td><?= date('d M Y', strtotime($y['start_date'])) ?></td>
                                <td><?= date('d M Y', strtotime($y['end_date'])) ?></td>
                                <td>
                                    <?php if($y['is_current']): ?>
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Current Active Year</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Previous/Upcoming</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary" 
                                            onclick="editYear(<?= $y['id'] ?>, '<?= $y['year_name'] ?>', '<?= $y['start_date'] ?>', '<?= $y['end_date'] ?>', <?= $y['is_current'] ?>)">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center py-5 text-muted">No academic years defined yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="yearModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="<?= base_url('schooladmin/saveAcademicYear') ?>" method="post">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="modalTitle">Setup Academic Year</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="year_id">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Year Name (e.g. 2025/2026)</label>
                        <input type="text" name="year_name" id="year_name" class="form-control" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">End Date</label>
                            <input type="date" name="end_date" id="end_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-check form-switch mt-4 p-3 bg-light rounded">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="is_current" id="is_current" value="1">
                        <label class="form-check-label fw-bold" for="is_current">Set as Current Active Year</label>
                        <div class="form-text small">Only one year can be active at a time. Activating this will deactivate others.</div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark px-4">Save Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let yModal;
    document.addEventListener('DOMContentLoaded', function() {
        yModal = new bootstrap.Modal(document.getElementById('yearModal'));
    });

    function addYear() {
        document.getElementById('modalTitle').innerText = 'New Academic Session';
        document.getElementById('year_id').value = '';
        document.getElementById('year_name').value = '';
        document.getElementById('start_date').value = '';
        document.getElementById('end_date').value = '';
        document.getElementById('is_current').checked = false;
        yModal.show();
    }

    function editYear(id, name, start, end, current) {
        document.getElementById('modalTitle').innerText = 'Edit Academic Session';
        document.getElementById('year_id').value = id;
        document.getElementById('year_name').value = name;
        document.getElementById('start_date').value = start;
        document.getElementById('end_date').value = end;
        document.getElementById('is_current').checked = current == 1;
        yModal.show();
    }
</script>
<?= $this->endSection() ?>