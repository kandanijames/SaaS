<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-exchange-alt me-2"></i>Class Transfer</h5>
        </div>
        <div class="card-body p-4">
            <form action="<?= base_url('clerk/processTransfer') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="student_id" value="<?= $student['id'] ?>">

                <div class="row mb-4">
                    <div class="col-md-5 text-center">
                        <div class="p-3 bg-light rounded">
                            <small class="text-muted d-block">Current Class</small>
                            <span class="h5 fw-bold"><?= $current_class['class_name'] ?></span>
                        </div>
                    </div>
                    <div class="col-md-2 text-center align-self-center">
                        <i class="fas fa-arrow-right fa-2x text-muted"></i>
                    </div>
                    <div class="col-md-5 text-center">
                        <div class="p-3 border border-primary rounded">
                            <label class="form-label small text-primary fw-bold">Select New Class</label>
                            <select name="new_class_id" class="form-select border-primary" required>
                                <option value="">-- Choose Destination --</option>
                                <?php foreach($classes as $class): ?>
                                    <?php if($class['id'] != $current_class['id']): ?>
                                        <option value="<?= $class['id'] ?>"><?= $class['class_name'] ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Reason for Transfer</label>
                    <textarea name="reason" class="form-control" rows="2" placeholder="e.g. Changed stream, performance based, etc."></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="<?= base_url('clerk/viewClass/' . $student['current_class_id']) ?>" class="btn btn-light">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4">Complete Transfer</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>