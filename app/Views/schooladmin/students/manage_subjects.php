<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $rolePath = (session()->get('role') === 'clerk') ? 'clerk' : 'schooladmin'; ?>

<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="fw-bold text-dark">Subject Enrollment</h3>
        <p class="text-muted">
            Student: <span class="badge bg-white text-dark border fs-6"><?= esc($student['full_name']) ?></span> 
            | Class: <span class="badge bg-primary fs-6"><?= esc($student['class_name']) ?></span>
        </p>
    </div>
    <div class="col-md-4 text-end">
        <a href="<?= base_url($rolePath . '/students') ?>" class="btn btn-outline-secondary shadow-sm">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
        <h5 class="mb-0 text-primary fw-bold">
            <i class="bi bi-journal-check me-2"></i>Assign Subjects (<?= esc($student['class_program']) ?>)
        </h5>
        <?php if(!empty($subjects)): ?>
        <div class="btn-group">
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="toggleAll(true)">Select All</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleAll(false)">Clear All</button>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="card-body p-4">
        <div class="alert alert-light border mb-4">
            <small class="text-muted"><i class="bi bi-info-circle-fill me-2 text-info"></i> Select the subjects this student is currently taking. Unselected subjects will not appear on reports.</small>
        </div>

        <form action="<?= base_url('schooladmin/saveStudentSubjects') ?>" method="POST" id="subjectForm">
            <?= csrf_field() ?>
            <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
            
            <div class="row g-3">
                <?php if(!empty($subjects)): ?>
                    <?php foreach($subjects as $sub): ?>
                    <div class="col-md-6 col-xl-4">
                        <label class="subject-card p-3 border rounded d-flex align-items-center" for="sub_<?= $sub['id'] ?>">
                            <input class="form-check-input me-3 subject-checkbox" type="checkbox" 
                                   name="subjects[]" value="<?= $sub['id'] ?>" 
                                   id="sub_<?= $sub['id'] ?>"
                                   <?= in_array($sub['id'], $enrolled) ? 'checked' : '' ?>>
                            <div>
                                <span class="fw-bold d-block"><?= esc($sub['subject_name']) ?></span>
                                <code class="text-muted small"><?= esc($sub['subject_code']) ?></code>
                            </div>
                        </label>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-folder-x fs-1 text-muted"></i>
                        <p class="mt-2">No subjects configured for <?= esc($student['class_program']) ?>.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-5 pt-3 border-top">
                <button type="submit" class="btn btn-primary px-5 py-2 fw-bold">
                    <i class="bi bi-save2 me-2"></i> Save Subject Combination
                </button>
                <span id="statusMsg" class="ms-3 text-primary animate-pulse" style="display:none;">
                    <i class="bi bi-pencil"></i> Pending changes...
                </span>
            </div>
        </form>
    </div>
</div>

<style>
    .subject-card { 
        cursor: pointer; 
        transition: all 0.2s; 
        background: #fdfdfd; 
    }
    .subject-card:hover { 
        border-color: #0d6efd !important; 
        background: #f0f7ff; 
        transform: translateY(-2px); 
    }
    .subject-checkbox { width: 1.2rem; height: 1.2rem; }
    .animate-pulse { animation: pulse 2s infinite; }
    @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.5; } 100% { opacity: 1; } }
</style>

<script>
    function toggleAll(checked) {
        document.querySelectorAll('.subject-checkbox').forEach(cb => cb.checked = checked);
        document.getElementById('statusMsg').style.display = 'inline';
    }
    document.querySelectorAll('.subject-checkbox').forEach(cb => {
        cb.addEventListener('change', () => {
            document.getElementById('statusMsg').style.display = 'inline';
        });
    });
</script>
<?= $this->endSection() ?>