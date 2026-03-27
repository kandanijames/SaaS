<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Staff Management</h3>
            <p class="text-muted small">Manage school administrators, clerks, and accounts staff</p>
        </div>
        <a href="<?= base_url('schooladmin/addUser') ?>" class="btn btn-primary shadow-sm">
            <i class="bi bi-person-plus-fill me-2"></i>Add New Staff
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="<?= base_url('schooladmin/users') ?>" method="get" class="row g-3">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" 
                               placeholder="Search by name, email or username..." 
                               value="<?= set_value('search', $search ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="role" class="form-select" onchange="this.form.submit()">
                            <option value="">All Roles</option>
                            <?php if (!empty($available_roles)): ?>
                                <?php foreach ($available_roles as $roleName): ?>
                                    <?php if ($roleName): // Ensure role isn't null ?>
                                        <option value="<?= $roleName ?>" <?= ($role_filter == $roleName) ? 'selected' : '' ?>>
                                            <?= ucfirst($roleName) ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100">Filter</button>
                    <a href="<?= base_url('schooladmin/staff') ?>" class="btn btn-light border w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Full Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($users)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-person-exclamation fs-2 d-block mb-2"></i>
                                    No staff members found matching your criteria.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?= $user['full_name'] ?? 'Unknown Name' ?></div>
                                    </td>
                                    <td><?= $user['username'] ?? '<span class="text-muted small">no-username</span>' ?></td>
                                    <td><?= $user['email'] ?? 'N/A' ?></td>
                                    <td>
                                        <?php 
                                            $role = $user['role'] ?? 'staff';
                                            $badgeClass = 'bg-secondary';
                                            if($role == 'clerk') $badgeClass = 'bg-info';
                                            if($role == 'schooladmin') $badgeClass = 'bg-primary';
                                            if($role == 'accounts') $badgeClass = 'bg-success';
                                        ?>
                                        <span class="badge <?= $badgeClass ?> text-uppercase" style="font-size: 0.7rem;">
                                            <?= $role ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <a href="<?= base_url('schooladmin/editUser/'.$user['id']) ?>" class="btn btn-sm btn-outline-secondary border-0"><i class="bi bi-pencil"></i></a>
                                            <a href="<?= base_url('schooladmin/deleteUser/'.$user['id']) ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Delete this user?')"><i class="bi bi-trash"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if ($pager): ?>
            <div class="card-footer bg-white border-0 py-3">
                <?= $pager->only(['search', 'role'])->links('default', 'default_full') ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>