<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center mb-4">
                <a href="<?= base_url('schooladmin/students') ?>" class="btn btn-outline-secondary btn-sm me-3">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h3 class="fw-bold mb-0">Edit Student: <?= $student['full_name'] ?></h3>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form action="<?= base_url('schooladmin/updateStudent') ?>" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
                        <input type="hidden" name="parent_user_id" value="<?= $student['parent_user_id'] ?? '' ?>">

                        <h5 class="text-primary border-bottom pb-2 mb-3">Student Information</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Admission Number</label>
                                <input type="text" name="admission_number" class="form-control" value="<?= $student['admission_number'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Full Name</label>
                                <input type="text" name="student_name" class="form-control" value="<?= $student['full_name'] ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Class</label>
                                <select name="class_id" class="form-select" required>
                                    <?php foreach($classes as $class): ?>
                                        <option value="<?= $class['id'] ?>" <?= ($student['current_class_id'] == $class['id']) ? 'selected' : '' ?>>
                                            <?= $class['class_name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Gender</label>
                                <select name="gender" class="form-select">
                                    <option value="Male" <?= ($student['gender'] == 'Male') ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= ($student['gender'] == 'Female') ? 'selected' : '' ?>>Female</option>
                                </select>
                            </div>
                        </div>

                        <h5 class="text-primary border-bottom pb-2 mt-4 mb-3">Parent Information</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Parent Name</label>
                                <input type="text" name="parent_name" class="form-control" value="<?= $student['parent_name'] ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Parent Phone</label>
                                <input type="text" name="parent_phone" class="form-control" value="<?= $student['parent_phone'] ?>">
                            </div>
                        </div>

                        <div class="mt-4 border-top pt-3 text-end">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="bi bi-check-circle me-1"></i> Update Student
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>