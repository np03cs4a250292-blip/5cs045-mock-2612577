<?php
require __DIR__ . '/connect.php';

$stmt = $pdo->query('SELECT * FROM exam_snacks ORDER BY snackID');
$snacks = $stmt->fetchALL();
?>

<?php
require __DIR__ . '/header.php';
?>

<main>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Cost</th>
        </thead>
        <?php foreach($snacks as $snack): ?>
            <tbody>
                <tr>
                    <td><?php echo htmlspecialchars($snack['snackName']); ?></td>
                    <td><?php echo htmlspecialchars($snack['price']); ?></td>
                </tr>
            </tbody>
        <?php endforeach; ?>
    </table>


   <br><a href="add.php">Add New Snack</a>


</main>

<?php
require __DIR__ . '/footer.php';
?>
