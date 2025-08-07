
<?php
$db = new SQLite3('data.db');
$total_pages = $db->querySingle("SELECT COUNT(*) FROM pages");
$total_images = $db->querySingle("SELECT COUNT(*) FROM images");
$total_flagged = $db->querySingle("SELECT COUNT(*) FROM pages WHERE score = 0");
$total_blacklist = $db->querySingle("SELECT COUNT(*) FROM blacklist");
if (isset($_POST['retry_flagged'])) {
    $db->exec("UPDATE pages SET score = NULL WHERE score = 0");
    $msg = "Flagged URLs have been reset.";
}

// Fetch top 10 words in titles
$tags = [];
$res = $db->query("SELECT title FROM pages WHERE title IS NOT NULL");
while ($row = $res->fetchArray()) {
    $words = preg_split('/\s+/', strtolower($row['title']));
    foreach ($words as $word) {
        $word = preg_replace('/[^a-z]/', '', $word);
        if (strlen($word) >= 3) {
            if (!isset($tags[$word])) $tags[$word] = 0;
            $tags[$word]++;
        }
    }
}
arsort($tags);
$top_tags = array_slice($tags, 0, 10);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Scraper Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="p-4">
<h2>📊 Scraper Admin Dashboard</h2>
<?php if (isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

<div class="row mb-4">
  <div class="col-md-3"><div class="card p-3"><h5>Total Pages</h5><p><?= $total_pages ?></p></div></div>
  <div class="col-md-3"><div class="card p-3"><h5>Total Images</h5><p><?= $total_images ?></p></div></div>
  <div class="col-md-3"><div class="card p-3"><h5>Flagged Pages</h5><p><?= $total_flagged ?></p></div></div>
  <div class="col-md-3"><div class="card p-3"><h5>Blacklisted Domains</h5><p><?= $total_blacklist ?></p></div></div>
</div>

<div class="mb-3">
  <a href="blacklist_admin.php" class="btn btn-danger me-2">Manage Blacklist</a>
  <a href="flagged_pages.php" class="btn btn-warning me-2">View Flagged URLs</a>
  <a href="view_db.php" class="btn btn-info me-2">View All Pages</a>
  <a href="logs_sqlite.php" class="btn btn-secondary me-2">View Logs</a>
</div>

<form method="POST" class="mb-4">
  <button type="submit" name="retry_flagged" class="btn btn-success">🔁 Retry All Flagged URLs</button>
</form>

<h4>📈 Top Keywords in Titles</h4>
<canvas id="tagChart" height="120"></canvas>
<script>
const ctx = document.getElementById('tagChart').getContext('2d');
const tagChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_keys($top_tags)) ?>,
        datasets: [{
            label: 'Keyword Frequency',
            data: <?= json_encode(array_values($top_tags)) ?>,
            backgroundColor: 'rgba(0,123,255,0.6)'
        }]
    },
    options: {
        scales: { y: { beginAtZero: true } }
    }
});
</script>

</body>
</html>
