
<?php
$db = new SQLite3('data.db');
if (isset($_POST['add'])) {
    $domain = strtolower(trim($_POST['domain']));
    if ($domain) {
        $db->exec("INSERT OR IGNORE INTO blacklist (domain) VALUES ('$domain')");
    }
}
if (isset($_GET['delete'])) {
    $domain = $_GET['delete'];
    $db->exec("DELETE FROM blacklist WHERE domain = '$domain'");
}
if (isset($_GET['flag'])) {
    $url = $_GET['flag'];
    $db->exec("UPDATE pages SET score = 0 WHERE url = '$url'");
}
$db->exec("CREATE TABLE IF NOT EXISTS blacklist (domain TEXT PRIMARY KEY)");
$res = $db->query("SELECT * FROM blacklist");
?>
<!DOCTYPE html>
<html>
<head>
<title>Blacklist Manager</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<h3>Manage Blacklist & Broken URLs</h3>
<form method="POST" class="mb-3">
  <div class="input-group">
    <input type="text" name="domain" class="form-control" placeholder="Add domain to blacklist">
    <button type="submit" name="add" class="btn btn-danger">Add</button>
  </div>
</form>
<table class="table table-bordered">
  <thead><tr><th>Domain</th><th>Action</th></tr></thead>
  <tbody>
<?php while ($row = $res->fetchArray()) {
  echo "<tr><td>{$row['domain']}</td><td><a href='?delete={$row['domain']}' class='btn btn-sm btn-warning'>Remove</a></td></tr>";
} ?>
  </tbody>
</table>
<hr>
<h4>Flag Broken Page</h4>
<form method="GET" class="mb-3">
  <div class="input-group">
    <input type="text" name="flag" class="form-control" placeholder="Enter full URL to mark as broken">
    <button type="submit" class="btn btn-warning">Flag</button>
  </div>
</form>
</body>
</html>
