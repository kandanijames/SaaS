<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #444; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .status-present { color: green; font-weight: bold; }
        .status-absent { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2><?= $school['school_name'] ?></h2>
        <h3>Student Attendance Report</h3>
    </div>
    
    <p><strong>Student:</strong> <?= $student['full_name'] ?> (Adm: <?= $student['admission_number'] ?>)</p>
    <p><strong>Report Date:</strong> <?= date('d M Y') ?></p>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($attendance as $row): ?>
            <tr>
                <td><?= date('d/m/Y', strtotime($row['attendance_date'])) ?></td>
                <td><?= $row['subject_name'] ?></td>
                <td class="<?= ($row['status'] == 'present') ? 'status-present' : 'status-absent' ?>">
                    <?= ucfirst($row['status']) ?>
                </td>
                <td><?= $row['remarks'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>