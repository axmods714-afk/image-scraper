
<?php
$output = null;
if (isset($_POST['reanalyze'])) {
    $output = shell_exec("python reanalyze_images.py 2>&1");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Re-analyze Images</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<h3>🧠 Re-analyze Thumbnails & Tags</h3>
<form method="POST">
  <button name="reanalyze" class="btn btn-primary">Re-analyze Images</button>
</form>
<?php if ($output): ?>
<pre class="mt-3 bg-dark text-white p-3"><?= htmlspecialchars($output) ?></pre>
<?php endif; ?>
</body>
</html>
