<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h3 class="text-primary text-capitalize fw-bold mb-1">Welcome, <?= session()->get('full_name') ?></h3>
            <p class="text-muted small mb-0">Academic Year: <strong><?= $currentYear->year_name ?></strong></p>
        </div>
        <div class="col-md-5 mt-3 mt-md-0">
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" id="classSearch" class="form-control border-start-0 ps-0" placeholder="Search class or subject...">
            </div>
        </div>
    </div>

    <div class="row" id="assignmentContainer">
        <?php if(!empty($myAssignments)): ?>
            <?php foreach($myAssignments as $assign): ?>
                <div class="col-md-6 col-lg-4 mb-4 assignment-card">
                    <div class="card shadow-sm border-0 h-100 transition-hover">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="card-title fw-bold mb-0 class-name"><?= $assign['class_name'] ?></h5>
                                    <span class="text-muted small subject-name"><?= $assign['subject_name'] ?? 'Class Teacher Duties' ?></span>
                                </div>
                                <div class="text-end">
                                    <?php if($assign['subject_id']): ?>
                                        <span class="badge rounded-pill <?= $assign['subject_done'] ? 'bg-success' : 'bg-warning text-dark' ?> mb-1 d-block shadow-sm">
                                            <i class="bi <?= $assign['subject_done'] ? 'bi-check-circle-fill' : 'bi-clock-history' ?>"></i> 
                                            Subject: <?= $assign['subject_done'] ? 'Done' : 'Pending' ?>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if($assign['is_class_teacher']): ?>
                                        <span class="badge rounded-pill <?= $assign['daily_done'] ? 'bg-info text-dark' : 'bg-secondary' ?> d-block shadow-sm">
                                            <i class="bi <?= $assign['daily_done'] ? 'bi-calendar-check-fill' : 'bi-calendar-x' ?>"></i> 
                                            Daily: <?= $assign['daily_done'] ? 'Done' : 'Pending' ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <hr class="opacity-25">

                            <div class="d-grid gap-2">
                                <?php if($assign['is_class_teacher']): ?>
                                    <a href="<?= base_url('teacher/daily-register/'.$assign['class_id']) ?>" 
                                       class="btn <?= $assign['daily_done'] ? 'btn-outline-success' : 'btn-success' ?> btn-sm py-2 shadow-sm">
                                        <i class="bi bi-calendar-check me-2"></i> 
                                        <?= $assign['daily_done'] ? 'Update Daily Register' : 'Take Daily Register' ?>
                                    </a>
                                <?php endif; ?>

                                <?php if($assign['subject_id']): ?>
                                    <a href="<?= base_url('teacher/subject-register/'.$assign['id']) ?>" 
                                       class="btn <?= $assign['subject_done'] ? 'btn-outline-primary' : 'btn-primary' ?> btn-sm py-2 shadow-sm">
                                        <i class="bi bi-book me-2"></i> 
                                        <?= $assign['subject_done'] ? 'Update Lesson Attendance' : 'Lesson Attendance' ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 py-3">
                             <small class="text-muted d-flex align-items-center">
                                <i class="bi bi-info-circle me-1"></i> 
                                <?= $assign['is_class_teacher'] ? 'Primary Responsible' : 'Subject Tutor' ?>
                             </small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076402.png" width="100" class="mb-3 opacity-50">
                <p class="text-muted">You have no class assignments for this academic year yet.</p>
            </div>
        <?php endif; ?>

        <div id="noMatch" class="col-12 text-center py-5" style="display: none;">
            <p class="text-muted">No classes or subjects match your search.</p>
        </div>
    </div>
</div>

<style>
    .transition-hover {
        transition: all 0.3s ease;
    }
    .transition-hover:hover {
        transform: translateY(-4px);
        box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important;
    }
    .badge { font-size: 0.75rem; font-weight: 500; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('classSearch');
    const cards = document.querySelectorAll('.assignment-card');
    const noMatch = document.getElementById('noMatch');

    searchInput.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        let count = 0;

        cards.forEach(card => {
            const className = card.querySelector('.class-name').textContent.toLowerCase();
            const subjectName = card.querySelector('.subject-name').textContent.toLowerCase();
            
            if (className.includes(query) || subjectName.includes(query)) {
                card.style.display = "";
                count++;
            } else {
                card.style.display = "none";
            }
        });
        noMatch.style.display = (count === 0 && query !== "") ? "block" : "none";
    });
});
</script>
<?= $this->endSection() ?>