<?php
session_start();
if (!isset($_SESSION["logged_in"])) {
  header("Location: login.php");
  exit;
}
$desc_file = "../descriptions.json";
$descriptions = json_decode(file_get_contents($desc_file), true);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $img = $_POST["image"];
    $desc = $_POST["description"];
    $descriptions[$img] = $desc;
    file_put_contents($desc_file, json_encode($descriptions, JSON_PRETTY_PRINT));
}
$images = array_diff(scandir("../images"), [".", ".."]);
?>
<!DOCTYPE html>
<html>
<head><title>Edit Descriptions</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<h2>Edit Image Descriptions</h2>
<form method="post">
  <select name="image">
    <?php foreach ($images as $img): ?>
    <option value="<?php echo $img; ?>"><?php echo $img; ?></option>
    <?php endforeach; ?>
  </select>
  <br><textarea name="description" rows="4" cols="50" placeholder="Enter description..."></textarea>
  <br><input type="submit" value="Save Description">
</form>
</body>
</html>
