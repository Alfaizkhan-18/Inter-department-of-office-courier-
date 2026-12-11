
<?php
include 'db.php';

$result = null;
$history = null;

if (isset($_GET['tid'])) {

    $tid = $_GET['tid'];

    $s = $conn->prepare("SELECT c.*, f.name fname, t.name tname
        FROM couriers c
        JOIN departments f ON c.from_dept=f.id
        JOIN departments t ON c.to_dept=t.id
        WHERE c.tracking_id=?");

    $s->bind_param("s", $tid);
    $s->execute();

    $result = $s->get_result()->fetch_assoc();

    if ($result) {
        $history = $conn->query("SELECT * FROM status_history
            WHERE courier_id={$result['id']}
            ORDER BY changed_at");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Track Courier</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Track Courier</h1>

    <nav>
        <a href="index.php">Back</a>
    </nav>
</header>

<form method="get">

    <label>Enter Tracking ID</label>

    <input type="text" name="tid" required>

    <button type="submit">Track</button>

</form>

<?php if (isset($_GET['tid'])): ?>

    <?php if ($result): ?>

        <h3><?= htmlspecialchars($result['title']) ?></h3>

        <p>
            <?= htmlspecialchars($result['fname']) ?>
            &rarr;
            <?= htmlspecialchars($result['tname']) ?> |
            Status: <b><?= htmlspecialchars($result['status']) ?></b>
        </p>

        <table>
            <tr>
                <th>Date/Time</th>
                <th>Status</th>
                <th>Handled By</th>
                <th>Remark</th>
            </tr>

            <?php while ($h = $history->fetch_assoc()): ?>

            <tr>
                <td><?= $h['changed_at'] ?></td>
                <td><?= htmlspecialchars($h['status']) ?></td>
                <td><?= htmlspecialchars($h['handled_by']) ?></td>
                <td><?= htmlspecialchars($h['remark']) ?></td>
            </tr>

            <?php endwhile; ?>

        </table>

    <?php else: ?>

        <p class="msg">
            No courier found with this tracking ID.
        </p>

    <?php endif; ?>

<?php endif; ?>

</body>
</html>
