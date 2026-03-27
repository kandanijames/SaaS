<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-dark">Exam Blueprint Configuration</h2>
            <p class="text-muted">Define the weighting and Assessment Objectives for specific exam series or terms.</p>
        </div>
    </div>

    <form action="<?= base_url('schooladmin/save-blueprint') ?>" method="post" id="blueprintForm">
        <?= csrf_field() ?>
        
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary fw-bold"><i class="bi bi-gear-fill me-2"></i>1. Exam Context & Program Route</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Program / Level</label>
                        <select name="program_id" id="program_select" class="form-select" required>
                            <option value="" selected disabled>Select Program...</option>
                            <?php foreach($programs as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= $p['program_name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Subject</label>
                        <select name="subject_id" id="subject_select" class="form-select" required disabled>
                            <option value="" id="subject_default_option">Select Program First...</option>
                            <?php foreach($subjects as $s): ?>
                                <option value="<?= $s['id'] ?>" 
                                        data-program="<?= $s['program_id'] ?>" 
                                        class="subject-opt d-none">
                                    <?= $s['subject_name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Term / Exam Series</label>
                        <select name="exam_series" class="form-select" required>
                            <option value="Term 1">Term 1</option>
                            <option value="Term 2">Term 2</option>
                            <option value="Mock Exam">Mock Exam</option>
                            <option value="Final Board">Final Board</option>
                        </select>
                    </div>
                    <div class="col-md-3" id="route_container" style="display:none;">
                        <label class="form-label fw-semibold text-danger">Cambridge Route</label>
                        <select name="route" id="route_select" class="form-select border-danger">
                            <option value="N/A" selected>Standard (Linear)</option>
                            <option value="AS-Only">AS Level Only</option>
                            <option value="A2-Only">A2 Level (Carry forward AS)</option>
                            <option value="Linear">Full A-Level (Linear)</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-layers-fill me-2"></i>2. Assessed Components</h5>
            <div class="d-flex gap-2">
                <div id="overall-total-indicator" class="badge bg-danger fs-6 px-3 py-2 rounded-pill">Total Weight: 0%</div>
                <button type="button" onclick="addComponent()" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Add Component
                </button>
            </div>
        </div>

        <div id="components-container"></div>

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body p-4 text-end">
                <button type="submit" id="save-btn" class="btn btn-secondary btn-lg px-5" disabled>
                    <i class="bi bi-check-circle-fill me-2"></i> Confirm Blueprint for this Exam
                </button>
            </div>
        </div>
    </form>
</div>

<template id="component-template">
    <div class="card border-0 shadow-sm mb-3 component-card border-start border-primary border-4">
        <div class="card-body py-3">
            <div class="row align-items-center g-2">
                <div class="col-md-3">
                    <input type="text" name="components[{id}][name]" class="form-control" placeholder="Component Name (e.g. Paper 1)" required>
                </div>
                <div class="col-md-2">
                    <div class="input-group">
                        <input type="number" name="components[{id}][weight]" class="form-control comp-overall-weight" placeholder="Weight" min="1" max="100" required>
                        <span class="input-group-text">%</span>
                    </div>
                </div>
                <div class="col-md-2">
                    <input type="number" name="components[{id}][ao1]" class="form-control ao-input" placeholder="AO1 %">
                </div>
                <div class="col-md-2">
                    <input type="number" name="components[{id}][ao2]" class="form-control ao-input" placeholder="AO2 %">
                </div>
                <div class="col-md-2">
                    <input type="number" name="components[{id}][ao3]" class="form-control ao-input" placeholder="AO3 %">
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm border-0" onclick="removeComponent(this)">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
                <div class="col-12 mt-2">
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar ao-progress-bar" role="progressbar" style="width: 0%"></div>
                    </div>
                    <small class="ao-status-text text-danger" style="font-size: 0.7rem;">AO Total: 0%</small>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    let componentCount = 0;

    // Filter Subjects by Program & Toggle Route Visibility
    document.getElementById('program_select').addEventListener('change', function() {
        const selectedProgramId = this.value.toString();
        const programText = this.options[this.selectedIndex].text;
        const subjectSelect = document.getElementById('subject_select');
        const defaultOption = document.getElementById('subject_default_option');
        const routeContainer = document.getElementById('route_container');
        const routeSelect = document.getElementById('route_select');

        // 1. Reset and enable subject select
        subjectSelect.disabled = false;
        subjectSelect.value = "";
        defaultOption.text = "Select Subject for " + programText + "...";
        
        // 2. Logic for Showing Route only for AS or A Level
        if (programText.toUpperCase().includes('A LEVEL') || programText.toUpperCase().includes('AS LEVEL')) {
            routeContainer.style.display = 'block';
        } else {
            routeContainer.style.display = 'none';
            routeSelect.value = "N/A"; // Reset value to neutral if hidden
        }

        // 3. Filter Subjects Loop
        let foundMatch = false;
        document.querySelectorAll('.subject-opt').forEach(opt => {
            const subjectProgramId = opt.getAttribute('data-program').toString();
            if (subjectProgramId === selectedProgramId) {
                opt.classList.remove('d-none');
                foundMatch = true;
            } else {
                opt.classList.add('d-none');
            }
        });

        if (!foundMatch) {
            defaultOption.text = "No subjects found for this program";
            subjectSelect.disabled = true;
        }
    });

    function addComponent() {
        componentCount++;
        const container = document.getElementById('components-container');
        const template = document.getElementById('component-template').innerHTML;
        container.insertAdjacentHTML('beforeend', template.replace(/{id}/g, componentCount));
        initListeners();
    }

    function removeComponent(btn) {
        btn.closest('.component-card').remove();
        calculateEverything();
    }

    function initListeners() {
        document.querySelectorAll('input[type="number"]').forEach(input => {
            input.removeEventListener('input', calculateEverything); // Prevent duplicates
            input.addEventListener('input', calculateEverything);
        });
        document.querySelectorAll('input[type="text"]').forEach(input => {
            input.addEventListener('input', calculateEverything);
        });
    }

    function calculateEverything() {
        const cards = document.querySelectorAll('.component-card');
        const saveBtn = document.getElementById('save-btn');
        let overallWeightTotal = 0;
        let allAOsValid = true;
        let allNamesFilled = true;

        cards.forEach(card => {
            const weight = parseInt(card.querySelector('.comp-overall-weight').value || 0);
            const name = card.querySelector('input[name*="[name]"]').value;
            
            if(!name.trim()) allNamesFilled = false;
            overallWeightTotal += weight;

            let cardAOTotal = 0;
            card.querySelectorAll('.ao-input').forEach(ao => cardAOTotal += parseInt(ao.value || 0));

            const progressBar = card.querySelector('.ao-progress-bar');
            const statusText = card.querySelector('.ao-status-text');
            
            progressBar.style.width = cardAOTotal + '%';
            statusText.innerText = `AO Total: ${cardAOTotal}%`;
            
            if (cardAOTotal === 100) {
                progressBar.classList.remove('bg-danger');
                progressBar.classList.add('bg-success');
                statusText.classList.replace('text-danger', 'text-success');
            } else {
                progressBar.classList.remove('bg-success');
                progressBar.classList.add('bg-danger');
                statusText.classList.replace('text-success', 'text-danger');
                allAOsValid = false;
            }
        });

        const indicator = document.getElementById('overall-total-indicator');
        indicator.innerText = `Total Weight: ${overallWeightTotal}%`;
        indicator.className = `badge ${overallWeightTotal === 100 ? 'bg-success' : 'bg-danger'} fs-6 px-3 py-2 rounded-pill`;

        // Enable button only if weight is exactly 100%, AOs are 100%, and there is at least one paper
        saveBtn.disabled = !(overallWeightTotal === 100 && allAOsValid && allNamesFilled && cards.length > 0);
        saveBtn.classList.toggle('btn-primary', !saveBtn.disabled);
        saveBtn.classList.toggle('btn-secondary', saveBtn.disabled);
    }

    document.addEventListener('DOMContentLoaded', addComponent);
</script>
<?= $this->endSection() ?>