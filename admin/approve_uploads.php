<?php
session_start();
if (!isset($_SESSION["logged_in"])) {
  header("Location: login.php");
  exit;
}
$pending = array_diff(scandir("../pending_uploads"), [".", ".."]);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $img = $_POST["file"];
  $action = $_POST["action"];
  $src = "../pending_uploads/$img";
  if ($action === "approve") {
    $dst = "../images/uploads/$img";
    rename($src, $dst);
  } elseif ($action === "reject") {
    unlink($src);
  }
  header("Location: approve_uploads.php");
  exit;
}
?>
<!DOCTYPE html>
<html><head><title>Moderate Uploads</title>
<link rel="stylesheet" href="../assets/style.css"></head>
<body>
<h2>Approve or Reject Uploads</h2>
<?php foreach ($pending as $file): ?>
  <div style="margin: 10px; background: #222; padding: 10px;">
    <img src="../pending_uploads/<?php echo $file; ?>" style="max-width: 200px;"><br>
    <form method="post" style="display:inline;">
      <input type="hidden" name="file" value="<?php echo $file; ?>">
      <button type="submit" name="action" value="approve">✅ Approve</button>
      <button type="submit" name="action" value="reject">❌ Reject</button>
    </form>
  </div>
<?php endforeach; ?>
</body>
</html>
