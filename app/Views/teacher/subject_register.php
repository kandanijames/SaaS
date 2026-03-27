<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h3 class="fw-bold text-dark">Subject Attendance</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('teacher/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active"><?= $assignment['class_name'] ?> - <?= $assignment['subject_name'] ?></li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4 text-end">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body py-2">
                    <small class="d-block text-white-50">Today's Date</small>
                    <span class="fw-bold"><?= date('l, d M Y') ?></span>
                </div>
            </div>
        </div>
    </div>

    <form action="<?= base_url('teacher/saveSubjectAttendance') ?>" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="assignment_id" value="<?= $assignment['id'] ?>">
        <input type="hidden" name="class_id" value="<?= $assignment['class_id'] ?>">
        <input type="hidden" name="subject_id" value="<?= $assignment['subject_id'] ?>">

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="mb-0">Student List (<?= count($students) ?> Enrolled)</h5>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-circle me-1"></i> Submit Register
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="100">Adm #</th>
                                <th>Student Name</th>
                                <th>Gender</th>
                                <th class="text-center" width="150">Attendance</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($students as $student): ?>
                            <tr>
                                <td class="fw-bold"><?= $student['admission_number'] ?></td>
                                <td><?= $student['full_name'] ?></td>
                                <td><?= ucfirst($student['gender']) ?></td>
                                <td class="text-center">
                                    <div class="btn-group w-100" role="group">
                                        <input type="radio" class="btn-check" name="status[<?= $student['id'] ?>]" id="p_<?= $student['id'] ?>" value="present" checked>
                                        <label class="btn btn-sm btn-outline-success" for="p_<?= $student['id'] ?>">P</label>

                                        <input type="radio" class="btn-check" name="status[<?= $student['id'] ?>]" id="a_<?= $student['id'] ?>" value="absent">
                                        <label class="btn btn-sm btn-outline-danger" for="a_<?= $student['id'] ?>">A</label>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" name="remarks[<?= $student['id'] ?>]" class="form-control form-control-sm" placeholder="Optional note...">
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>