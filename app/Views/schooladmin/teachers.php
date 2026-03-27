<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="text-primary">Manage Teachers</h3>
                <p class="text-muted">Register and manage teaching staff for <strong><?= $school['school_name'] ?></strong></p>
            </div>
            <button type="button" class="btn btn-success shadow-sm" 
                    data-bs-toggle="modal" 
                    data-bs-target="#teacherModal" 
                    onclick="addTeacher()">
                <i class="bi bi-person-plus"></i> Add New Teacher
            </button>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Full Name</th>
                            <th>Email Address</th>
                            <th>Joined Date</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($teachers)): ?>
                            <?php foreach($teachers as $t): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-dark"><?= $t['full_name'] ?></td>
                                <td><?= $t['email'] ?></td>
                                <td class="text-muted small"><?= date('M d, Y', strtotime($t['created_at'])) ?></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary me-1" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#teacherModal"
                                            onclick="editTeacher(<?= $t['id'] ?>, '<?= addslashes($t['full_name']) ?>', '<?= $t['email'] ?>')">
                                        Edit
                                    </button>
                                    <a href="<?= base_url('schooladmin/deleteTeacher/'.$t['id']) ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Are you sure you want to remove this teacher?')">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">No teachers registered yet. Click "Add New Teacher" to start.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="teacherModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="<?= base_url('schooladmin/saveTeacher') ?>" method="post">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="modalTitle">Add New Teacher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="teacher_id">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Full Name</label>
                        <input type="text" name="full_name" id="full_name" class="form-control" placeholder="Enter teacher's full name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="email@school.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Enter password">
                        <div id="pw-hint" class="form-text small text-info">Leave blank to keep current password when editing.</div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success px-4">Save Teacher</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Global variable for the modal instance
    let tModal;

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize the modal once the page is ready
        tModal = new bootstrap.Modal(document.getElementById('teacherModal'));
    });

    function addTeacher() {
        document.getElementById('modalTitle').innerText = 'Add New Teacher';
        document.getElementById('teacher_id').value = '';
        document.getElementById('full_name').value = '';
        document.getElementById('email').value = '';
        
        const pwField = document.getElementById('password');
        pwField.value = '';
        pwField.required = true; // Required for new teachers
        document.getElementById('pw-hint').style.display = 'none';
    }

    function editTeacher(id, name, email) {
        document.getElementById('modalTitle').innerText = 'Edit Teacher Profile';
        document.getElementById('teacher_id').value = id;
        document.getElementById('full_name').value = name;
        document.getElementById('email').value = email;
        
        const pwField = document.getElementById('password');
        pwField.value = '';
        pwField.required = false; // Optional for editing
        document.getElementById('pw-hint').style.display = 'block';
    }
</script>
<?= $this->endSection() ?>