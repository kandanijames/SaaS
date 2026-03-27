<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h3 class="fw-bold text-dark">Daily Class Register</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('teacher/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Daily Register: <?= $class['class_name'] ?></li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4 text-end">
            <div class="card bg-info text-white shadow-sm border-0">
                <div class="card-body py-2">
                    <small class="d-block text-white-50">General Attendance Date</small>
                    <span class="fw-bold"><?= date('l, d M Y') ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" id="studentSearch" class="form-control border-start-0 ps-0" placeholder="Type name or Admission # to filter...">
            </div>
        </div>
    </div>

    <form action="<?= base_url('teacher/saveDailyAttendance') ?>" method="POST">
        <?= csrf_field() ?>
        
        <input type="hidden" name="class_id" value="<?= $class['id'] ?>">

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="mb-0 text-primary">
                            <i class="bi bi-people-fill me-2"></i>
                            Class Students (<span id="studentCount"><?= count($students) ?></span>)
                        </h5>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary px-5 shadow-sm">
                            <i class="bi bi-save me-1"></i> Save Daily Register
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="120">Adm #</th>
                                <th>Student Full Name</th>
                                <th>Gender</th>
                                <th class="text-center" width="200">Daily Status</th>
                                <th>General Remarks</th>
                            </tr>
                        </thead>
                        <tbody id="studentTableBody">
                            <?php if(!empty($students)): ?>
                                <?php foreach($students as $student): ?>
                                <tr class="student-row">
                                    <td class="fw-bold text-secondary adm-cell"><?= $student['admission_number'] ?></td>
                                    <td class="name-cell">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm me-2 bg-light text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:30px; height:30px;">
                                                <?= strtoupper(substr($student['full_name'], 0, 1)) ?>
                                            </div>
                                            <span><?= $student['full_name'] ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <?= ucfirst($student['gender']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group w-100" role="group">
                                            <input type="radio" class="btn-check" 
                                                   name="status[<?= $student['id'] ?>]" 
                                                   id="p_<?= $student['id'] ?>" 
                                                   value="present" checked>
                                            <label class="btn btn-sm btn-outline-success" for="p_<?= $student['id'] ?>">
                                                <i class="bi bi-check-lg"></i> Present
                                            </label>

                                            <input type="radio" class="btn-check" 
                                                   name="status[<?= $student['id'] ?>]" 
                                                   id="a_<?= $student['id'] ?>" 
                                                   value="absent">
                                            <label class="btn btn-sm btn-outline-danger" for="a_<?= $student['id'] ?>">
                                                <i class="bi bi-x-lg"></i> Absent
                                            </label>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" name="remarks[<?= $student['id'] ?>]" 
                                               class="form-control form-control-sm border-0 bg-light" 
                                               placeholder="e.g. Sick, Permission...">
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr id="noResults">
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        No students found in this class.
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <tr id="jsNoResults" style="display: none;">
                                <td colspan="5" class="text-center py-5 text-muted">
                                    No students match your search.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="card-footer bg-white text-end py-3">
                <small class="text-muted me-3">Ensure all students are accounted for before submitting.</small>
                <button type="submit" class="btn btn-primary px-5 shadow-sm">
                    Submit Register
                </button>
            </div>
        </div>
    </form>
</div>

<style>
    .table thead th {
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .btn-check:checked + .btn-outline-success {
        background-color: #198754;
        color: white;
    }
    .btn-check:checked + .btn-outline-danger {
        background-color: #dc3545;
        color: white;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('studentSearch');
    const tableRows = document.querySelectorAll('.student-row');
    const jsNoResults = document.getElementById('jsNoResults');

    searchInput.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        let visibleCount = 0;

        tableRows.forEach(row => {
            const name = row.querySelector('.name-cell').textContent.toLowerCase();
            const adm = row.querySelector('.adm-cell').textContent.toLowerCase();

            if (name.includes(query) || adm.includes(query)) {
                row.style.display = "";
                visibleCount++;
            } else {
                row.style.display = "none";
            }
        });

        // Toggle "No matches" message
        jsNoResults.style.display = (visibleCount === 0 && query !== "") ? "" : "none";
    });
});
</script>
<?= $this->endSection() ?>