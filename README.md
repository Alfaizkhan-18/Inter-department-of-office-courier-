 ?php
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


CREATE DATABASE courier_db;
USE courier_db;

CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE
);

INSERT INTO departments (name) VALUES
('Computer Science'),
('Mechanical'),
('Civil'),
('Electronics'),
('Accounts'),
('Examination Cell'),
('Library'),
('Principal Office');

CREATE TABLE couriers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tracking_id VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(120) NOT NULL,
    description TEXT,
    from_dept INT NOT NULL,
    to_dept INT NOT NULL,
    priority ENUM('Normal','Urgent') DEFAULT 'Normal',
    status ENUM('Registered','Dispatched','In Transit','Delivered') DEFAULT 'Registered',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (from_dept) REFERENCES departments(id),
    FOREIGN KEY (to_dept) REFERENCES departments(id)
);

CREATE TABLE status_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    courier_id INT NOT NULL,
    status VARCHAR(20) NOT NULL,
    handled_by VARCHAR(80),
    remark VARCHAR(200),
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (courier_id) REFERENCES couriers(id)
);


<?php
$conn = new mysqli("localhost", "root", "", "courier_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>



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



function validateForm() {

    var title = document.getElementById("title").value.trim();

    var from = document.getElementById("from").value;

    var to = document.getElementById("to").value;

    if (title === "") {
        alert("Please enter a title.");
        return false;
    }

    if (from === to) {
        alert("Sender and receiver department must be different.");
        return false;
    }

    return true;
}

function filterTable() {

    var q = document.getElementById("search").value.toLowerCase();

    var rows = document.getElementById("tbl").getElementsByTagName("tr");

    for (var i = 1; i < rows.length; i++) {

        rows[i].style.display =
            rows[i].innerText.toLowerCase().indexOf(q) > -1 ? "" : "none";
    }
}



body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: #f4f6f9;
}

header {
    background: #1f3b73;
    color: #fff;
    padding: 12px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header h1 {
    font-size: 20px;
    margin: 0;
}

nav a {
    color: #fff;
    margin-left: 16px;
    text-decoration: none;
}

.cards {
    display: flex;
    gap: 16px;
    padding: 20px 24px;
}

.card {
    background: #fff;
    padding: 16px 28px;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,.15);
    text-align: center;
}

.card b {
    font-size: 26px;
    color: #1f3b73;
}

table {
    width: calc(100% - 48px);
    margin: 12px 24px;
    border-collapse: collapse;
    background: #fff;
}

th, td {
    border: 1px solid #ccc;
    padding: 8px;
    text-align: left;
}

th {
    background: #e8edf7;
}

form {
    background: #fff;
    max-width: 420px;
    margin: 20px auto;
    padding: 20px;
    border-radius: 8px;
}

label {
    display: block;
    margin-top: 10px;
    font-weight: bold;
}

input, select, textarea {
    width: 100%;
    padding: 8px;
    margin-top: 4px;
    box-sizing: border-box;
}

button {
    margin-top: 16px;
    padding: 10px 18px;
    background: #1f3b73;
    color: #fff;
    border: 0;
    border-radius: 4px;
}

#search {
    margin: 0 24px;
    width: 300px;
}

.msg {
    text-align: center;
    color: #b00020;
}

.badge {
    padding: 3px 10px;
    border-radius: 12px;
    color: #fff;
    font-size: 12px;
}

.Registered {
    background: #607d8b;
}

.Dispatched {
    background: #1976d2;
}

.InTransit {
    background: #f57c00;
}

.Delivered {
    background: #2e7d32;
}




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


