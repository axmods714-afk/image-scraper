
<?php
$db = new SQLite3('data.db');
if (isset($_GET['unflag'])) {
    $url = $_GET['unflag'];
    $db->exec("UPDATE pages SET score = NULL WHERE url = '$url'");
}
$res = $db->query("SELECT url, title, last_scraped FROM pages WHERE score = 0 ORDER BY last_scraped DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Flagged Pages</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<h3>Flagged (Broken) Pages</h3>
<table class="table table-bordered table-hover">
  <thead>
    <tr>
      <th>URL</th>
      <th>Title</th>
      <th>Last Scraped</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
<?php while ($row = $res->fetchArray()) {
  echo "<tr>";
  echo "<td><a href='{$row['url']}' target='_blank'>" . htmlspecialchars($row['url']) . "</a></td>";
  echo "<td>" . htmlspecialchars($row['title']) . "</td>";
  echo "<td>{$row['last_scraped']}</td>";
  echo "<td><a href='?unflag=" . urlencode($row['url']) . "' class='btn btn-sm btn-success'>Unflag</a></td>";
  echo "</tr>";
} ?>
  </tbody>
</table>
</body>
</html>
