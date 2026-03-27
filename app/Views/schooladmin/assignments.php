<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="text-primary">Staff Assignments</h3>
                <p class="text-muted small">Year: <span class="badge bg-dark"><?= $currentYear->year_name ?></span></p>
            </div>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#assignModal">Assign Teacher</button>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Teacher</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th>Roles</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($assignments as $a): ?>
                    <tr>
                        <td class="ps-4 fw-bold"><?= $a['teacher_name'] ?></td>
                        <td><?= $a['class_name'] ?></td>
                        <td><?= $a['subject_name'] ?? '<span class="text-muted italic small">No Subject</span>' ?></td>
                        <td>
                            <?php if($a['is_class_teacher']): ?>
                                <span class="badge bg-success small"><i class="bi bi-journal-check"></i> Class Teacher</span>
                            <?php endif; ?>
                            <?php if($a['subject_id']): ?>
                                <span class="badge bg-primary small"><i class="bi bi-book"></i> Subject Teacher</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-outline-primary me-1" 
                                    onclick="editAssignment(<?= $a['id'] ?>, <?= $a['teacher_id'] ?>, <?= $a['class_id'] ?>, '<?= $a['subject_id'] ?? '' ?>', <?= $a['is_class_teacher'] ?>)">
                                <i class="bi bi-pencil"></i> Edit
                            </button>

                            <a href="<?= base_url('schooladmin/deleteAssignment/'.$a['id']) ?>" 
                               class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove this assignment?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= base_url('schooladmin/saveAssignment') ?>" method="post" class="modal-content">
            <div class="modal-header"><h5>New Assignment</h5></div>
            <div class="modal-body">
                <input type="hidden" name="academic_year_id" value="<?= $currentYear->id ?>">
                <div class="mb-3">
                    <label class="form-label">Teacher</label>
                    <select name="teacher_id" class="form-select" required>
                        <?php foreach($teachers as $t): ?> <option value="<?= $t['id'] ?>"><?= $t['full_name'] ?></option> <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Class</label>
                    <select name="class_id" class="form-select" required>
                        <?php foreach($classes as $c): ?> <option value="<?= $c['id'] ?>"><?= $c['class_name'] ?></option> <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Subject (Optional)</label>
                    <select name="subject_id" class="form-select">
                        <option value="">-- Class Teacher Only --</option>
                        <?php foreach($subjects as $s): ?> <option value="<?= $s['id'] ?>"><?= $s['subject_name'] ?></option> <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_class_teacher" value="1" id="is_ct">
                    <label class="form-check-label" for="is_ct">Responsible for Daily Register?</label>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary w-100">Save Assignment</button></div>
            <input type="hidden" name="id" id="assignment_id"> <input type="hidden" name="academic_year_id" value="<?= $currentYear->id ?>">
        </form>
    </div>
</div>

<script>
    let aModal;
    document.addEventListener('DOMContentLoaded', function() {
        aModal = new bootstrap.Modal(document.getElementById('assignModal'));
    });

    function addAssignment() {
        document.getElementById('modalTitle').innerText = 'New Assignment';
        document.getElementById('assignment_id').value = '';
        document.getElementById('teacher_id').value = '';
        document.getElementById('class_id').value = '';
        document.getElementById('subject_id').value = '';
        document.getElementById('is_ct').checked = false;
        aModal.show();
    }

    function editAssignment(id, teacher, className, subject, isCT) {
        document.getElementById('modalTitle').innerText = 'Edit Assignment';
        document.getElementById('assignment_id').value = id;
        document.getElementById('teacher_id').value = teacher;
        document.getElementById('class_id').value = className;
        document.getElementById('subject_id').value = subject;
        document.getElementById('is_ct').checked = (isCT == 1);
        aModal.show();
    }
</script>
<?= $this->endSection() ?>