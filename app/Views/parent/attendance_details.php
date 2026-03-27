<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="<?= current_url() ?>" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold">Filter by Subject</label>
                <select name="subject" class="form-select">
                    <option value="">All Subjects</option>
                    <?php foreach($subjects as $sub): ?>
                        <option value="<?= $sub['id'] ?>" <?= (request()->getGet('subject') == $sub['id']) ? 'selected' : '' ?>>
                            <?= $sub['subject_name'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">From Date</label>
                <input type="date" name="from" class="form-control" value="<?= request()->getGet('from') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">To Date</label>
                <input type="date" name="to" class="form-control" value="<?= request()->getGet('to') ?>">
            </div>
            <div class="col-md-2 d-grid gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="<?= base_url('parent/downloadAttendancePdf/'.$student['id'].'?'.http_build_query($_GET)) ?>" class="btn btn-outline-danger">
                    <i class="bi bi-file-pdf"></i> PDF
                </a>
            </div>
        </form>
    </div>
</div>
    <div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary text-white text-center">
            <div class="card-body">
                <h6 class="text-white-50 small mb-1">Overall Attendance</h6>
                <h2 class="fw-bold mb-0"><?= $stats['percentage'] ?>%</h2>
                <div class="progress mt-2" style="height: 6px; background: rgba(255,255,255,0.2);">
                    <div class="progress-bar bg-white" role="progressbar" style="width: <?= $stats['percentage'] ?>%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <h6 class="text-muted small mb-1">Classes Present</h6>
                <h2 class="fw-bold text-success mb-0"><?= $stats['present'] ?> <small class="text-muted fw-normal fs-6">/ <?= $stats['total'] ?></small></h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <h6 class="text-muted small mb-1">Classes Missed</h6>
                <h2 class="fw-bold text-danger mb-0"><?= $stats['absent'] ?></h2>
            </div>
        </div>
    </div>
</div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold"><?= $student['full_name'] ?></h3>
            <p class="text-muted">Detailed Subject-wise Attendance History</p>
        </div>
        <a href="<?= base_url('parent/dashboard') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Subject</th>
                            <th>Teacher</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($attendance)): ?>
                            <?php foreach($attendance as $record): ?>
                            <tr>
                                <td><?= date('D, M d, Y', strtotime($record['attendance_date'])) ?></td>
                                <td class="fw-bold text-primary"><?= $record['subject_name'] ?? 'General' ?></td>
                                <td class="small"><?= $record['teacher_name'] ?></td>
                                <td>
                                    <?php if($record['status'] == 'present'): ?>
                                        <span class="badge bg-success">Present</span>
                                    <?php elseif($record['status'] == 'absent'): ?>
                                        <span class="badge bg-danger">Absent</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark"><?= ucfirst($record['status']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small italic">
                                    <?= $record['remarks'] ?: '-' ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    No attendance records found for this student.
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