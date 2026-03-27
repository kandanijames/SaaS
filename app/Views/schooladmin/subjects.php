<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="text-primary fw-bold">School Subjects</h3>
                <p class="text-muted small">Configure subjects and assessment limits per term.</p>
            </div>
            <button type="button" class="btn btn-dark shadow-sm" onclick="addSubject()">
                <i class="bi bi-journal-plus"></i> Add New Subject
            </button>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Subject Name</th>
                        <th>Code</th>
                        <th>Level</th>
                        <th>AFLs (Assignments)</th>
                        <th>Exams</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($subjects)): ?>
                        <?php foreach($subjects as $s): ?>
                        <tr>
                            <td class="ps-4 fw-bold"><?= $s['subject_name'] ?></td>
                            <td><span class="badge bg-secondary"><?= $s['subject_code'] ?: 'N/A' ?></span></td>
                            <td><span class="badge bg-light text-dark border"><?= $s['program_level'] ?></span></td>
                            <td><span class="badge rounded-pill bg-info text-dark"><?= $s['afl_count'] ?> per term</span></td>
                            <td><span class="badge rounded-pill bg-light text-dark border"><?= $s['exam_count'] ?> per term</span></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-outline-primary me-1" 
                                        onclick="editSubject(<?= $s['id'] ?>, '<?= addslashes($s['subject_name']) ?>', '<?= $s['subject_code'] ?>', '<?= $s['program_id'] ?>', <?= $s['afl_count'] ?>, <?= $s['exam_count'] ?>)">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <a href="<?= base_url('schooladmin/deleteSubject/'.$s['id']) ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Delete this subject?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No subjects found. Click "Add New Subject" to begin.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="subjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= base_url('schooladmin/saveSubject') ?>" method="post" class="modal-content border-0 shadow">
            <?= csrf_field() ?>
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="modalTitle">Subject Configuration</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="subject_id">
                
                <div class="mb-3">
                    <label class="form-label small fw-bold">Subject Name</label>
                    <input type="text" name="subject_name" id="subject_name" class="form-control" placeholder="e.g. Mathematics" required>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Code</label>
                        <input type="text" name="subject_code" id="subject_code" class="form-control" placeholder="MATH101">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Program / Level</label>
                        <select name="program_id" id="program_id" class="form-select" required>
                            <option value="" disabled selected>Select Program</option>
                            <?php foreach($programs as $p): ?>
                                <option value="<?= $p['id'] ?>" data-levelname="<?= $p['program_name'] ?>">
                                    <?= $p['program_name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="program_level" id="program_level_text">
                    </div>
                </div>

                <div class="p-3 bg-light rounded border mt-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-sliders me-2"></i>Assessment Settings</h6>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label small fw-bold">AFLs per Term</label>
                            <input type="number" name="afl_count" id="afl_count" class="form-control" min="1" max="15" value="3" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Exams per Term</label>
                            <input type="number" name="exam_count" id="exam_count" class="form-control" min="1" max="5" value="1" required>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-dark px-4">Save Subject</button>
            </div>
        </form>
    </div>
</div>

<script>
    let sModal;
    document.addEventListener('DOMContentLoaded', function() {
        sModal = new bootstrap.Modal(document.getElementById('subjectModal'));

        // Keep program_level hidden text in sync with program_id selection
        const programSelect = document.getElementById('program_id');
        programSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            document.getElementById('program_level_text').value = selectedOption.getAttribute('data-levelname');
        });
    });

    function addSubject() {
        document.getElementById('modalTitle').innerText = 'New Subject';
        document.getElementById('subject_id').value = '';
        document.getElementById('subject_name').value = '';
        document.getElementById('subject_code').value = '';
        document.getElementById('program_id').value = '';
        document.getElementById('program_level_text').value = '';
        document.getElementById('afl_count').value = 3;
        document.getElementById('exam_count').value = 1;
        sModal.show();
    }

    function editSubject(id, name, code, programId, afl, exam) {
        document.getElementById('modalTitle').innerText = 'Edit Subject';
        document.getElementById('subject_id').value = id;
        document.getElementById('subject_name').value = name;
        document.getElementById('subject_code').value = code;
        
        // Select the program by ID
        const programSelect = document.getElementById('program_id');
        programSelect.value = programId;
        
        // Update the hidden text field based on the selected program
        const selectedOption = programSelect.options[programSelect.selectedIndex];
        document.getElementById('program_level_text').value = selectedOption ? selectedOption.getAttribute('data-levelname') : '';
        
        document.getElementById('afl_count').value = afl;
        document.getElementById('exam_count').value = exam;
        sModal.show();
    }
</script>
<?= $this->endSection() ?>