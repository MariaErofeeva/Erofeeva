<?php
requireRole('patient');

$patient_id = $_SESSION['patient_id'];

$tests = $pdo->prepare("
    SELECT ta.*, tt.name as test_name,
           tr.result_value, tr.result_date, tr.is_normal
    FROM test_assignments ta
    JOIN test_types tt ON ta.test_type_id = tt.id
    LEFT JOIN test_results tr ON ta.id = tr.assignment_id
    WHERE ta.patient_id = ?
    ORDER BY ta.assignment_date DESC
");
$tests->execute([$patient_id]);
$tests = $tests->fetchAll();
?>

<h2>🔬 Мои анализы</h2>

<?php if (count($tests) > 0): ?>
    <table class="table">
        <thead>
            <tr>
                <th>Анализ</th>
                <th>Дата назначения</th>
                <th>Срок сдачи</th>
                <th>Результат</th>
                <th>Дата сдачи</th>
                <th>Статус</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tests as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['test_name']) ?></td>
                    <td><?= date('d.m.Y', strtotime($t['assignment_date'])) ?></td>
                    <td><?= date('d.m.Y', strtotime($t['due_date'])) ?></td>
                    <td><?= htmlspecialchars($t['result_value'] ?? '-') ?></td>
                    <td><?= $t['result_date'] ? date('d.m.Y', strtotime($t['result_date'])) : '-' ?></td>
                    <td>
                        <?php
                        if ($t['result_value']) {
                            echo $t['is_normal'] ? '✅ В норме' : '⚠️ Отклонение';
                        } elseif ($t['status'] == 'assigned') {
                            echo '🟡 Назначен';
                        } else {
                            echo '🔵 В процессе';
                        }
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    瞄
<?php else: ?>
    <p>Нет назначенных анализов</p>
<?php endif; ?>