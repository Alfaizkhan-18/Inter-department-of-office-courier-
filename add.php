

<?php
include 'db.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);
    $from = (int)$_POST['from_dept'];
    $to = (int)$_POST['to_dept'];
    $prio = $_POST['priority'];

    $tid = "CT" . date("ymd") . rand(100, 999);

    $stmt = $conn->prepare("INSERT INTO couriers
        (tracking_id,title,description,from_dept,to_dept,priority)
        VALUES (?,?,?,?,?,?)");

    $stmt->bind_param("sssiis", $tid, $title, $desc, $from, $to, $prio);
    $stmt->execute();

    $cid = $conn->insert_id;

    $h = $conn->prepare("INSERT INTO status_history
        (courier_id,status,handled_by,remark)
        VALUES (?,?,?,?)");

    $st = "Registered";
    $by = "Office Clerk";
    $rm = "Courier registered";

    $h->bind_param("isss", $cid, $st, $by, $rm);
    $h->execute();

    $msg = "Courier added. Tracking ID: <b>$tid</b>";
}

$depts = $conn->query("SELECT * FROM departments");

$opts = "";

while ($d = $depts->fetch_assoc()) {
    $opts .= "<option value='{$d['id']}'>{$d['name']}</option>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Courier</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>

<body>

<header>
    <h1>Add Courier / Document</h1>
    <nav>
        <a href="index.php">Back</a>
    </nav>
</header>

<p class="msg"><?= $msg ?></p>

<form method="post" onsubmit="return validateForm()">

    <label>Title</label>
    <input type="text" name="title" id="title">

    <label>Description</label>
    <textarea name="description"></textarea>

    <label>From Department</label>
    <select name="from_dept" id="from">
        <?= $opts ?>
    </select>

    <label>To Department</label>
    <select name="to_dept" id="to">
        <?= $opts ?>
    </select>

    <label>Priority</label>
    <select name="priority">
        <option>Normal</option>
        <option>Urgent</option>
    </select>

    <button type="submit">Register Courier</button>

</form>

</body>
</html>
