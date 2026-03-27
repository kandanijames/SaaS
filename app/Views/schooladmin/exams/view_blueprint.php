<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="mb-4">
        <a href="<?= base_url('schooladmin/blueprints') ?>" class="btn btn-sm btn-light mb-3">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
        <h2 class="fw-bold"><?= $bp['subject_name'] ?> <span class="text-muted text-sm fs-5">| <?= $bp['program_name'] ?></span></h2>
        <p class="text-muted">Exam Series: <strong><?= $bp['exam_series'] ?></strong> | Route: <strong><?= $bp['route'] ?></strong></p>
    </div>

    <div class="row">
        <?php foreach ($bp['components'] as $comp): ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white fw-bold">
                        <?= $comp['component_name'] ?> (<?= $comp['weight'] ?>%)
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered mb-0">
                            <tr class="text-center">
                                <th class="bg-light">AO1</th>
                                <th class="bg-light">AO2</th>
                                <th class="bg-light">AO3</th>
                            </tr>
                            <tr class="text-center fs-4">
                                <td><?= $comp['ao1'] ?>%</td>
                                <td><?= $comp['ao2'] ?>%</td>
                                <td><?= $comp['ao3'] ?>%</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>