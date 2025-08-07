<?php
session_start();
if (!isset($_SESSION["logged_in"])) {
  header("Location: login.php");
  exit;
}
$images_dir = "../images";
$thumbs_dir = "../thumbnails";
$thumbs = array_diff(scandir($thumbs_dir), ['.', '..']);
foreach ($thumbs as $thumb) {
    $image_path = "$images_dir/$thumb";
    $thumb_path = "$thumbs_dir/$thumb";
    if (!file_exists($image_path)) {
        unlink($thumb_path);
        echo "Deleted $thumb_path<br>";
    }
}
?>
