
<?php
include 'db.php';

$id = (int)$_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $status = $_POST['status'];
    $by = trim($_POST['handled_by']);
    $remark = trim($_POST['remark']);

    $u = $conn->prepare("UPDATE couriers SET status=? WHERE id=?");

    $u->bind_param("si", $status, $id);
    $u->execute();

    $h = $conn->prepare("INSERT INTO status_history
        (courier_id,status,handled_by,remark)
        VALUES (?,?,?,?)");

    $h->bind_param("isss", $id, $status, $by, $remark);
    $h->execute();

    header("Location: index.php");
    exit;
}

$c = $conn->query("SELECT * FROM couriers WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Status</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Update: <?= htmlspecialchars($c['tracking_id']) ?></h1>

    <nav>
        <a href="index.php">Back</a>
    </nav>
</header>

<form method="post">

    <label>New Status</label>

    <select name="status">
        <option>Dispatched</option>
        <option>In Transit</option>
        <option>Delivered</option>
    </select>

    <label>Handled By</label>
    <input type="text" name="handled_by" required>

    <label>Remark</label>
    <input type="text" name="remark">

    <button type="submit">Update</button>

</form>

</body>
</html>
