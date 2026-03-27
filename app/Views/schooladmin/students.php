<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Student Directory</h3>
            <p class="text-muted">Manage all students enrolled in <?= $school['school_name'] ?></p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="printTable()" class="btn btn-outline-secondary">
                <i class="bi bi-printer me-1"></i> Print
            </button>
            <button onclick="exportToExcel()" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-excel me-1"></i> Excel
            </button>
            
            <a href="<?= base_url('schooladmin/missing-subjects') ?>" class="btn btn-outline-danger">
                <i class="bi bi-shield-exclamation me-1"></i> Audit
            </a>
            <a href="<?= base_url('schooladmin/addStudent') ?>" class="btn btn-primary shadow-sm">
                <i class="bi bi-person-plus-fill me-1"></i> Admit New Student
            </a>
        </div>
    </div>

    <?php if (isset($current_filter) && $current_filter): ?>
        <div class="alert alert-info d-flex justify-content-between align-items-center shadow-sm border-0 mb-4">
            <span><i class="bi bi-filter-circle-fill me-2"></i> Showing only students in: <strong><?= esc($current_filter) ?></strong></span>
            <a href="<?= base_url('schooladmin/students') ?>" class="btn btn-sm btn-info text-white rounded-pill px-3">
                <i class="bi bi-x-circle me-1"></i> Clear Filter
            </a>
        </div>
    <?php endif; ?>

    <div class="card mb-4 border-0 shadow-sm d-print-none">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="studentSearch" class="form-control border-start-0 ps-0" placeholder="Search by name or admission number...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select id="classFilter" class="form-select">
                        <option value="">All Classes</option>
                        <?php 
                            $classes = array_unique(array_column($students, 'class_name'));
                            sort($classes);
                            foreach($classes as $class): 
                        ?>
                            <option value="<?= $class ?>"><?= $class ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-light border w-100" onclick="resetFilters()">Reset</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="studentTable">
                    <thead class="table-light">
                        <tr>
                            <th>Adm #</th>
                            <th>Student Name</th>
                            <th>Class</th>
                            <th>Parent / Guardian</th>
                            <th>Parent Phone</th>
                            <th>Status</th>
                            <th class="text-center d-print-none">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($students)): ?>
                            <?php foreach($students as $student): ?>
                            <tr class="student-row">
                                <td class="fw-bold adm-col"><?= $student['admission_number'] ?></td>
                                <td>
                                    <div class="fw-bold text-dark name-col"><?= $student['full_name'] ?></div>
                                    <small class="text-muted small">ID: #<?= $student['id'] ?></small>
                                </td>
                                <td class="class-col">
                                    <span class="badge bg-light text-dark border">
                                        <?= $student['class_name'] ?? 'Unassigned' ?>
                                    </span>
                                </td>
                                <td><?= $student['parent_name'] ?? 'N/A' ?></td>
                                <td><?= $student['parent_phone'] ?? 'N/A' ?></td>
                                <td><span class="text-success small">Active</span></td>
                                <td class="text-center d-print-none">
                                    <div class="btn-group shadow-sm">
                                        <a href="<?= base_url('schooladmin/viewStudent/'.$student['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                                        
                                        <?php 
                                            $className = $student['class_name'] ?? '';
                                            $isHighLevel = (strpos($className, 'IGCSE') !== false || strpos($className, 'A Level') !== false);
                                        ?>
                                        <a href="<?= base_url('schooladmin/manageStudentSubjects/'.$student['id']) ?>" 
                                           class="btn btn-sm <?= $isHighLevel ? 'btn-info text-white' : 'btn-outline-info' ?>">
                                            <i class="bi bi-journal-check"></i>
                                        </a>

                                        <a href="<?= base_url('schooladmin/editStudent/'.$student['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No students found for this selection.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('studentSearch');
        const classFilter = document.getElementById('classFilter');
        const rows = document.querySelectorAll('.student-row');

        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const filterClass = classFilter.value.toLowerCase();

            rows.forEach(row => {
                const name = row.querySelector('.name-col').textContent.toLowerCase();
                const adm = row.querySelector('.adm-col').textContent.toLowerCase();
                const className = row.querySelector('.class-col').textContent.toLowerCase();

                const matchesSearch = name.includes(searchTerm) || adm.includes(searchTerm);
                const matchesClass = filterClass === "" || className.includes(filterClass);
                row.style.display = (matchesSearch && matchesClass) ? "" : "none";
            });
        }
        searchInput.addEventListener('input', filterTable);
        classFilter.addEventListener('change', filterTable);
    });

    function printTable() {
        window.print();
    }

    function exportToExcel() {
        let csv = [];
        let rows = document.querySelectorAll("#studentTable tr");
        
        for (let i = 0; i < rows.length; i++) {
            if (rows[i].style.display === 'none') continue; 
            
            let row = [], cols = rows[i].querySelectorAll("td, th");
            
            for (let j = 0; j < cols.length - 1; j++) { 
                let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, " ").replace(/(\s\s+)/gm, ' ');
                row.push('"' + data + '"');
            }
            csv.push(row.join(","));
        }

        let csvString = csv.join("\n");
        let filename = 'Student_Directory_' + new Date().toLocaleDateString() + '.csv';
        let link = document.createElement("a");
        link.setAttribute("href", "data:text/csv;charset=utf-8," + encodeURIComponent(csvString));
        link.setAttribute("download", filename);
        link.click();
    }

    function resetFilters() {
        // If there is a program filter in the URL, we need to refresh the page to clear it
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('program')) {
            window.location.href = "<?= base_url('schooladmin/students') ?>";
        } else {
            document.getElementById('studentSearch').value = '';
            document.getElementById('classFilter').value = '';
            document.querySelectorAll('.student-row').forEach(row => row.style.display = "");
        }
    }
</script>

<style>
    @media print {
        .d-print-none, .btn-group, .btn, .card-header, .input-group, select, .alert {
            display: none !important;
        }
        body { padding: 0; margin: 0; background: white; }
        .container-fluid { width: 100%; padding: 0; }
        .card { box-shadow: none !important; border: none !important; }
        .table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #dee2e6 !important; padding: 8px !important; }
    }
</style>
<?= $this->endSection() ?>