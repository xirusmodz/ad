<?php
session_start();
include 'db.php';

/* ================= LOGIN ================= */
if (isset($_POST['login'])) {
    if ($_POST['admin_pass'] === "xirusfamily977") {
        $_SESSION['admin'] = true;
        header("Location: admin.php"); exit;
    } else {
        $error = "WRONG PASSWORD";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php"); exit;
}

if (!isset($_SESSION['admin'])) {
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body{background:#050008;color:#fff;font-family:Orbitron;display:flex;justify-content:center;align-items:center;height:100vh}
.card{background:#0d001a;padding:30px;border-radius:15px;box-shadow:0 0 30px #a100ff}
input,button{width:100%;padding:12px;margin-top:10px;background:#080012;color:#fff;border:1px solid #333;border-radius:8px}
button{background:linear-gradient(90deg,#a100ff,#ff003c)}
</style>
</head>
<body>
<div class="card">
<form method="post">
<input type="password" name="admin_pass" placeholder="Admin Password">
<button name="login">LOGIN</button>
<?php if(isset($error)) echo "<p>$error</p>"; ?>
</form>
</div>
</body>
</html>
<?php exit; }

/* ============ AUTO DELETE EXPIRED ============ */
$conn->query("DELETE FROM premium_keys WHERE expiry_date < NOW()");
$conn->query("DELETE FROM random_keys WHERE expiry_time < NOW()");

/* ============ CREATE VIP KEY ============ */
if (isset($_POST['create_vip'])) {
    $key = trim($_POST['key']);
    $days = (int)$_POST['days'];
    $exp = date("Y-m-d H:i:s", strtotime("+$days days"));

    if ($key && $days > 0) {
        $stmt = $conn->prepare("INSERT INTO premium_keys (key_code,expiry_date) VALUES (?,?)");
        $stmt->bind_param("ss", $key, $exp);
        $stmt->execute();
    }
}

/* ============ DELETE OPTIONS ============ */
if (isset($_GET['del_all_vip'])) $conn->query("TRUNCATE premium_keys");
if (isset($_GET['del_all_random'])) $conn->query("TRUNCATE random_keys");

/* ============ DOWNLOAD RANDOM KEYS ============ */
if (isset($_GET['download_random'])) {
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=random_keys.csv");
    $r=$conn->query("SELECT * FROM random_keys");
    echo "Key,IP,State,Mobile,Expiry,Created\n";
    while($row=$r->fetch_assoc()){
        echo implode(",", $row)."\n";
    }
    exit;
}

/* ============ STATS ============ */
$vip = $conn->query("SELECT COUNT(*) c FROM premium_keys")->fetch_assoc()['c'];
$random = $conn->query("SELECT COUNT(*) c FROM random_keys")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html>
<head>
<title>XIRUS ADMIN</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron&display=swap" rel="stylesheet">
<style>
body{margin:0;background:#050008;color:#fff;font-family:Orbitron}
.container{max-width:1100px;margin:auto;padding:20px}
.card{background:#0d001a;padding:20px;border-radius:15px;margin-bottom:20px;box-shadow:0 0 25px rgba(161,0,255,.4)}
button,a{padding:10px;border-radius:8px;background:#a100ff;color:#fff;text-decoration:none;border:none}
table{width:100%;border-collapse:collapse}
td,th{border-bottom:1px solid #222;padding:8px;font-size:13px}
</style>
</head>
<body>
<div class="container">

<h2>XIRUS ADMIN PANEL</h2>
<p>VIP: <?php echo $vip; ?> | RANDOM: <?php echo $random; ?></p>

<div class="card">
<h3>Create VIP Key</h3>
<form method="post">
<input name="key" placeholder="Custom Key">
<input name="days" type="number" placeholder="Validity Days">
<button name="create_vip">CREATE</button>
</form>
</div>

<div class="card">
<h3>VIP KEYS</h3>
<table>
<tr><th>KEY</th><th>EXPIRY</th></tr>
<?php
$r=$conn->query("SELECT * FROM premium_keys ORDER BY id DESC");
while($row=$r->fetch_assoc()){
echo "<tr><td>{$row['key_code']}</td><td>{$row['expiry_date']}</td></tr>";
}
?>
</table>
<a href="?del_all_vip=1">DELETE ALL VIP</a>
</div>

<div class="card">
<h3>RANDOM KEYS</h3>
<a href="?download_random=1">DOWNLOAD CSV</a>
<table>
<tr><th>KEY</th><th>IP</th><th>STATE</th><th>MOBILE</th><th>EXP</th></tr>
<?php
$r=$conn->query("SELECT * FROM random_keys ORDER BY id DESC");
while($row=$r->fetch_assoc()){
echo "<tr>
<td>{$row['key_code']}</td>
<td>{$row['ip_address']}</td>
<td>{$row['state']}</td>
<td>{$row['mobile']}</td>
<td>{$row['expiry_time']}</td>
</tr>";
}
?>
</table>
<a href="?del_all_random=1">DELETE ALL RANDOM</a>
</div>

<a href="?logout=1">LOGOUT</a>

</div>
</body>
</html>
