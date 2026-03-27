<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Edit Staff Member: <?= esc($user['full_name']) ?></h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('schooladmin/updateUser/' . $user['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?= esc($user['full_name']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?= esc($user['email']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="teacher" <?= ($user['role'] == 'teacher') ? 'selected' : '' ?>>Teacher</option>
                                <option value="clerk" <?= ($user['role'] == 'clerk') ? 'selected' : '' ?>>Clerk</option>
                                <option value="schooladmin" <?= ($user['role'] == 'schooladmin') ? 'selected' : '' ?>>School Admin</option>
                            </select>
                        </div>

                       <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="Active" <?= (($user['status'] ?? 'Active') == 'Active') ? 'selected' : '' ?>>Active</option>
                                <option value="Inactive" <?= (($user['status'] ?? '') == 'Inactive') ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>

                        <hr>
                        <div class="mb-3">
                            <label class="form-label text-danger">New Password (Leave blank to keep current)</label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('schooladmin/users') ?>" class="btn btn-light">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>