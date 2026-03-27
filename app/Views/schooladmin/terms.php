<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Academic Terms</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#termModal">
            <i class="fas fa-plus me-2"></i>Add New Term
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Term Name</th>
                        <th>Academic Year</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($terms as $term): ?>
                    <tr>
                        <td>
                            <?= $term['term_name'] ?>
                            <?php if($term['is_current']): ?>
                                <span class="badge bg-success ms-2">Current</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $term['year_name'] ?></td>
                        <td><?= $term['start_date'] ?> to <?= $term['end_date'] ?></td>
                        <td><span class="badge bg-info"><?= $term['status'] ?></span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary edit-btn" 
                                    data-id="<?= $term['id'] ?>"
                                    data-name="<?= $term['term_name'] ?>"
                                    data-ay="<?= $term['academic_year_id'] ?>"
                                    data-start="<?= $term['start_date'] ?>"
                                    data-end="<?= $term['end_date'] ?>"
                                    data-current="<?= $term['is_current'] ?>">Edit</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="termModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= base_url('schooladmin/saveTerm') ?>" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Term Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="term_id">
                <div class="mb-3">
                    <label class="form-label">Academic Year</label>
                    <select name="academic_year_id" id="academic_year_id" class="form-select" required>
                        <?php foreach($academic_years as $ay): ?>
                            <option value="<?= $ay['id'] ?>"><?= $ay['year_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Term Name</label>
                    <input type="text" name="term_name" id="term_name" class="form-control" placeholder="e.g. Term 1" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" required>
                    </div>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_current" id="is_current" value="1">
                    <label class="form-check-label">Set as Current Active Term</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary w-100">Save Term</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.onclick = function() {
            document.getElementById('term_id').value = this.dataset.id;
            document.getElementById('term_name').value = this.dataset.name;
            document.getElementById('academic_year_id').value = this.dataset.ay;
            document.getElementById('start_date').value = this.dataset.start;
            document.getElementById('end_date').value = this.dataset.end;
            document.getElementById('is_current').checked = this.dataset.current == "1";
            new bootstrap.Modal(document.getElementById('termModal')).show();
        }
    });
</script>
<?= $this->endSection() ?>