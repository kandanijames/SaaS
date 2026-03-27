<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="text-primary">Manage Classes</h3>
                <p class="text-muted">Create and edit classes for <strong><?= $school['school_name'] ?></strong></p>
            </div>
            <button type="button" class="btn btn-primary shadow-sm" 
                data-bs-toggle="modal" 
                data-bs-target="#classModal" 
                onclick="addClass()">
                <i class="bi bi-plus-lg"></i> Add New Class
            </button>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Cambridge Program</th>
                            <th>Class Name</th>
                            <th>Created At</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($classes)): ?>
                            <?php foreach($classes as $class): ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="badge rounded-pill 
                                        <?= $class['program_level'] == 'IGCSE' ? 'bg-primary' : 
                                           ($class['program_level'] == 'A-Level' ? 'bg-danger' : 'bg-info') ?>">
                                        <?= $class['program_level'] ?>
                                    </span>
                                </td>
                                <td class="fw-bold text-dark"><?= $class['class_name'] ?></td>
                                <td class="text-muted small"><?= date('M d, Y', strtotime($class['created_at'])) ?></td>
                                <td class="text-end pe-4">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-primary me-1" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#classModal"
                                            onclick="editClass('<?= $class['id'] ?>', '<?= $class['program_level'] ?>', '<?= addslashes($class['class_name']) ?>')">
                                                Edit
                                    </button>
                                    <a href="<?= base_url('schooladmin/deleteClass/'.$class['id']) ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Are you sure you want to delete this class?')">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">No classes found. Click "Add New Class" to start.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="classModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="<?= base_url('schooladmin/saveClass') ?>" method="post">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="modalTitle">Add New Class</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="class_id">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Select Cambridge Program</label>
                        <select name="program_level" id="program_level" class="form-select" required>
                            <option value="" disabled selected>Choose level...</option>
                            <?php if($school['has_early_years']): ?><option value="Early Years">Early Years</option><?php endif; ?>
                            <?php if($school['has_primary']): ?><option value="Primary">Primary</option><?php endif; ?>
                            <?php if($school['has_lower_secondary']): ?><option value="Lower Secondary">Lower Secondary</option><?php endif; ?>
                            <?php if($school['has_igcse']): ?><option value="IGCSE">IGCSE</option><?php endif; ?>
                            <?php if($school['has_alevel']): ?><option value="A-Level">A-Level</option><?php endif; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Class Name</label>
                        <input type="text" name="class_name" id="class_name" class="form-control" placeholder="e.g. Year 10 Alpha" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const classModal = new bootstrap.Modal(document.getElementById('classModal'));

    function addClass() {
        document.getElementById('modalTitle').innerText = 'Add New Class';
        document.getElementById('class_id').value = '';
        document.getElementById('class_name').value = '';
        document.getElementById('program_level').value = '';
        classModal.show();
    }

    function editClass(id, program, name) {
        document.getElementById('modalTitle').innerText = 'Edit Class';
        document.getElementById('class_id').value = id;
        document.getElementById('program_level').value = program;
        document.getElementById('class_name').value = name;
        classModal.show();
    }
</script>
<?= $this->endSection() ?>