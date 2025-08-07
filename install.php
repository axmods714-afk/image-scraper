<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"]);
  $config = ["notify_email" => $email];
  file_put_contents("config.json", json_encode($config, JSON_PRETTY_PRINT));
  echo "✔ Setup complete. You can now log in to /admin/login.php";
  exit;
}
?>
<!DOCTYPE html>
<html><head><title>Gallery Setup</title></head><body>
<h2>Gallery First-Time Setup</h2>
<form method="post">
  <label>Email for upload alerts:</label><br>
  <input type="email" name="email" required><br><br>
  <input type="submit" value="Install & Configure">
</form>
</body></html>
