<?php
$db = new SQLite3('gallery.db');
$photos = $db->query("SELECT * FROM photos ORDER BY id DESC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];
    $stmt = $db->prepare("DELETE FROM photos WHERE id = ?");
    $stmt->bindValue(1, $id, SQLITE3_INTEGER);
    $stmt->execute();
    header("Location: admin.php");
    exit;
  }
  if (isset($_POST['edit_id'])) {
    $id = (int) $_POST['edit_id'];
    $caption = trim($_POST['caption']);
    $tags = trim($_POST['tags']);
    $category = trim($_POST['category']);
    $stmt = $db->prepare("UPDATE photos SET caption=?, tags=?, category=? WHERE id=?");
    $stmt->bindValue(1, $caption, SQLITE3_TEXT);
    $stmt->bindValue(2, $tags, SQLITE3_TEXT);
    $stmt->bindValue(3, $category, SQLITE3_TEXT);
    $stmt->bindValue(4, $id, SQLITE3_INTEGER);
    $stmt->execute();
    header("Location: admin.php");
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Dirty Dillion Exposed</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav>
  <ul>
    <li><strong>Upload Links:</strong></li>
    <li><a href="user_upload.php">User Upload.Php</a></li>
<li><a href="user_upload.html">User Upload.Html</a></li>
<li><a href="admin/upload.php">Upload.Php</a></li>
<li><a href="admin/approve_uploads.php">Approve Uploads.Php</a></li>
<li><a href="admin/review_uploads.php">Review Uploads.Php</a></li>
  </ul>
</nav>
<nav>
  <ul>
    <li><strong>Admin Panel:</strong></li>
    <li><a href="admin.php">Admin.Php</a></li>
<li><a href="admin/upload.php">Upload.Php</a></li>
<li><a href="admin/login.php">Login.Php</a></li>
<li><a href="admin/edit_description.php">Edit Description.Php</a></li>
<li><a href="admin/cleanup_thumbnails.php">Cleanup Thumbnails.Php</a></li>
<li><a href="admin/approve_uploads.php">Approve Uploads.Php</a></li>
<li><a href="admin/review_uploads.php">Review Uploads.Php</a></li>
<li><a href="admin/export_csv.php">Export Csv.Php</a></li>
  </ul>
</nav>


<div class="container py-4">
  <h1 class="mb-4">Admin Dashboard</h1>
  <div class="row">
    <?php while ($row = $photos->fetchArray(SQLITE3_ASSOC)): ?>
    <div class="col-12 col-sm-6 col-md-4 mb-4">
      <div class="card">
        <img src="thumbs/<?= htmlspecialchars($row['thumb'], ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8') ?>" class="card-img-top" alt="">
        <div class="card-body">
          <form method="post">
            <input type="hidden" name="edit_id" value="<?= $row['id'] ?>">
            <div class="mb-2">
              <label class="form-label">Caption</label>
              <input type="text" name="caption" class="form-control" value="<?= htmlspecialchars($row['caption'], ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8') ?>">
            </div>
            <div class="mb-2">
              <label class="form-label">Tags (comma-separated)</label>
              <input type="text" name="tags" class="form-control" value="<?= htmlspecialchars($row['tags'], ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8') ?>">
            </div>
            <div class="mb-2">
              <label class="form-label">Category</label>
              <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($row['category'], ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8') ?>">
            </div>
            <button type="submit" class="btn btn-sm btn-primary">Update</button>
          </form>
          <form method="post" class="mt-2">
            <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
            <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('Delete this photo?')">Delete</button>
          </form>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
