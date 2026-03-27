<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Exam Blueprints</h2>
            <p class="text-muted">Manage assessment weightings and AOs for all subjects.</p>
        </div>
        <a href="<?= base_url('schooladmin/setup-blueprint') ?>" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Create New Blueprint
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Program & Subject</th>
                            <th>Exam Series</th>
                            <th>Route</th>
                            <th>Components (Weight)</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($blueprints)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">No blueprints found. Create your first one to get started.</td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($blueprints as $bp): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark"><?= $bp['subject_name'] ?></div>
                                    <div class="small text-muted"><?= $bp['program_name'] ?></div>
                                </td>
                                <td><span class="badge bg-info text-dark"><?= $bp['exam_series'] ?></span></td>
                                <td><span class="badge bg-light text-dark border"><?= $bp['route'] ?></span></td>
                                <td>
                                    <?php foreach ($bp['components'] as $comp): ?>
                                        <div class="small mb-1">
                                            <strong><?= $comp['component_name'] ?></strong> 
                                            <span class="text-primary">(<?= $comp['weight'] ?>%)</span>
                                            <span class="text-muted ms-1" style="font-size: 0.75rem;">
                                                AOs: <?= $comp['ao1'] ?>/<?= $comp['ao2'] ?>/<?= $comp['ao3'] ?>
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group shadow-sm">
                                        <a href="<?= base_url('schooladmin/view-blueprint/'.$bp['id']) ?>" class="btn btn-sm btn-outline-secondary" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        
                                        <a href="<?= base_url('schooladmin/edit-blueprint/'.$bp['id']) ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        
                                        <a href="<?= base_url('schooladmin/clone-blueprint/'.$bp['id']) ?>" class="btn btn-sm btn-outline-info" title="Clone/Copy" onclick="return confirm('Create a copy of this blueprint?')">
                                            <i class="bi bi-files"></i>
                                        </a>
                                        
                                        <a href="<?= base_url('schooladmin/deleteBlueprint/'.$bp['id']) ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Are you sure you want to delete this blueprint?')" 
                                           title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>