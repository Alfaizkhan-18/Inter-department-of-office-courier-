
<?php
include 'db.php';

$total = $conn->query("SELECT COUNT(*) c FROM couriers")->fetch_assoc()['c'];

$pending = $conn->query("SELECT COUNT(*) c FROM couriers WHERE status<>'Delivered'")->fetch_assoc()['c'];

$done = $total - $pending;

$sql = "SELECT c.*, f.name AS fname, t.name AS tname
        FROM couriers c
        JOIN departments f ON c.from_dept=f.id
        JOIN departments t ON c.to_dept=t.id
        ORDER BY c.created_at DESC";

$rows = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Courier & Document Tracker</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>

<body>

<header>
    <h1>Inter-Department Courier & Document Tracker</h1>

    <nav>
        <a href="index.php">Dashboard</a>
        <a href="add.php">Add Courier</a>
        <a href="track.php">Track</a>
    </nav>
</header>

<div class="cards">
    <div class="card">Total<br><b><?= $total ?></b></div>
    <div class="card">Pending<br><b><?= $pending ?></b></div>
    <div class="card">Delivered<br><b><?= $done ?></b></div>
</div>

<input type="text" id="search"
       onkeyup="filterTable()"
       placeholder="Filter records...">

<table id="tbl">
    <tr>
        <th>Tracking ID</th>
        <th>Title</th>
        <th>From</th>
        <th>To</th>
        <th>Priority</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php while ($r = $rows->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($r['tracking_id']) ?></td>
        <td><?= htmlspecialchars($r['title']) ?></td>
        <td><?= htmlspecialchars($r['fname']) ?></td>
        <td><?= htmlspecialchars($r['tname']) ?></td>
        <td><?= $r['priority'] ?></td>

        <td>
            <span class="badge <?= str_replace(' ', '', $r['status']) ?>">
                <?= $r['status'] ?>
            </span>
        </td>

        <td>
            <a href="update.php?id=<?= $r['id'] ?>">Update</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
