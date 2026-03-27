<?= $this->extend('layouts/teacher_layout') ?>
<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">Add Exam Question</div>
                <div class="card-body">
                    <textarea class="form-control mb-3" rows="3" placeholder="Type your question here..."></textarea>
                    <div class="row">
                        <div class="col-md-6">
                            <label>Marks</label>
                            <input type="number" class="form-control" id="q-marks">
                        </div>
                        <div class="col-md-6">
                            <label>Target Skill (AO)</label>
                            <select class="form-select" id="q-ao">
                                <option value="ao1">AO1: Knowledge</option>
                                <option value="ao2">AO2: Application</option>
                                <option value="ao3">AO3: Analysis</option>
                            </select>
                        </div>
                    </div>
                    <button class="btn btn-outline-primary mt-3 w-100">Add to Paper</button>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header">Cambridge Validation</div>
                <div class="card-body">
                    <p class="small text-muted">Blueprint: <strong>IGCSE Biology P2</strong></p>
                    
                    <div class="mb-3">
                        <small>AO1 (Target: <?= $blueprint['ao1_weight'] ?>%)</small>
                        <div class="progress"><div class="progress-bar bg-info" style="width: 10%">10%</div></div>
                    </div>
                    <div class="mb-3">
                        <small>AO2 (Target: <?= $blueprint['ao2_weight'] ?>%)</small>
                        <div class="progress"><div class="progress-bar bg-success" style="width: 0%">0%</div></div>
                    </div>
                    
                    <hr>
                    <button class="btn btn-dark w-100" disabled>Submit for Review</button>
                    <p class="text-danger x-small mt-2 text-center">Requires 40 more AO2 marks to validate.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>