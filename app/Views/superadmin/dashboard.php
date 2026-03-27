<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>SuperAdmin Dashboard</h2>
                <a href="<?= base_url('superadmin/addSchool') ?>" class="btn btn-primary">+ Register New School</a>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <h5>Total Schools</h5>
                    <h2 class="mb-0"><?= count($schools) ?></h2>
                </div>
            </div>
        </div>
        </div>

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Registered Schools</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>School Name</th>
                            <th>Official Email</th>
                            <th>Programs</th>
                            <th>Registered Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($schools) && is_array($schools)): ?>
                            <?php foreach ($schools as $school): ?>
                                <tr>
                                    <td><?= $school['id'] ?></td>
                                    <td><strong><?= $school['school_name'] ?></strong></td>
                                    <td><?= $school['school_email'] ?></td>
                                    <td>
                                        <?php if($school['has_early_years']): ?><span class="badge bg-info text-dark">EY</span><?php endif; ?>
                                        <?php if($school['has_primary']): ?><span class="badge bg-success">Primary</span><?php endif; ?>
                                        <?php if($school['has_lower_secondary']): ?><span class="badge bg-warning text-dark">LS</span><?php endif; ?>
                                        <?php if($school['has_igcse']): ?><span class="badge bg-primary">IGCSE</span><?php endif; ?>
                                        <?php if($school['has_alevel']): ?><span class="badge bg-danger">A-Level</span><?php endif; ?>
                                    </td>
                                    <td><?= date('M d, Y', strtotime($school['created_at'])) ?></td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-outline-secondary">Manage</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No schools registered yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>