<?php
function get_image_hash($file) {
  return hash_file('sha256', $file);
}

try {
  $db = new SQLite3('gallery.db');
  $db->exec(file_get_contents('init.sql'));
} catch (Exception $e) {
  die("DB Init failed: " . $e->getMessage());
}

$dir = '/sdcard/Pictures/ImageSearch/';
$thumb_dir = __DIR__ . '/thumbs/';
$webp_dir = __DIR__ . '/webp/';

foreach ([$thumb_dir, $webp_dir, $dir] as $folder) {
  if (!is_dir($folder)) { mkdir($folder, 0755, true); chmod($folder, 0755); }
}

$dirs = scandir($dir);
foreach ($dirs as $sdir) {
$files= scandir("$dir/$sdir/");
foreach ($files as $file) {
  $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
  if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) continue;

  $src_path = $dir .$sdir.'/'. $file;
  $hash = get_image_hash($src_path);

  // Skip if hash already exists
  $check = $db->prepare('SELECT COUNT(*) as count FROM photos WHERE hash = ?');
  $check->bindValue(1, $hash, SQLITE3_TEXT);
  $res = $check->execute()->fetchArray(SQLITE3_ASSOC);
  if ($res['count'] > 0) continue;

  $src_data = @file_get_contents($src_path);
  if (!$src_data) continue;

  $src = @imagecreatefromstring($src_data);
  if (!$src) continue;

  $name = pathinfo($file, PATHINFO_FILENAME);
  $webp = "$name.webp";
  $thumb = "{$name}_thumb.webp";

  // Save full WebP at 99% quality (lossless if PNG source)
  imagewebp($src, "$webp_dir$webp", 99);

  // Crop thumbnail 240x360
  $src_w = imagesx($src);
  $src_h = imagesy($src);
  $aspect_src = $src_w / $src_h;
  $aspect_thumb = 240 / 360;

  if ($aspect_src > $aspect_thumb) {
    $new_w = (int) round($src_h * $aspect_thumb);
    $new_h = $src_h;
    $src_x = (int) round(($src_w - $new_w) / 2);
    $src_y = 0;
  } else {
    $new_w = $src_w;
    $new_h = (int) round($src_w / $aspect_thumb);
    $src_x = 0;
    $src_y = (int) round(($src_h - $new_h) / 2);
  }

  $thumb_img = imagecreatetruecolor(240, 360);
  imagecopyresampled($thumb_img, $src, 0, 0, $src_x, $src_y, 240, 360, $new_w, $new_h);
  imagewebp($thumb_img, "$thumb_dir$thumb", 99);

  // Caption & timestamps
  $caption = $name;
  $exif_date = null;
  if (function_exists('exif_read_data') && in_array($ext, ['jpg', 'jpeg'])) {
    $exif = @exif_read_data($src_path);
    if (!empty($exif['DateTimeOriginal'])) {
      $exif_date = date('Y-m-d H:i:s', strtotime($exif['DateTimeOriginal']));
    }
  }
  $mod_time = filemtime($src_path);
  $mod_date = date('Y-m-d H:i:s', $mod_time);

  // Tags and category
  
  // Extract words 3+ chars from filename and exif
  $filename_words = preg_split('/[^a-zA-Z0-9]+/', strtolower($name));
  $exif_words = [];
  if (!empty($exif)) {
    $joined = json_encode($exif);
    preg_match_all("/\\b[a-zA-Z0-9]{3,}\\b/", strtolower($joined), $matches);
    $exif_words = $matches[0];
  }

  $all_words = array_unique(array_merge($filename_words, $exif_words));
  $tags = implode(',', array_filter($all_words, fn($w) => strlen($w) >= 3));

  // Check category match from combined string
  $scan_text = strtolower($name . ' ' . json_encode($exif));
  $category = '';
  foreach (["ass", "booty", "butt", "tits", "titties", "melons", "jugs", "knockers", "legs", "thighs", "hips", "stomach", "belly", "navel", "naval ring", "pierced", "piercing", "pussy", "slut", "cunt", "twat", "cum", "jizz", "squirt", "cumshot", "cum shot", "facial"] as $word) {
    if (strpos($scan_text, $word) !== false) {
      $category = $word;
      break;
    }
  }


  $stmt = $db->prepare('INSERT OR IGNORE INTO photos (filename, thumb, webp, caption, exif_date, mod_time, tags, category, hash)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
  $stmt->bindValue(1, $file, SQLITE3_TEXT);
  $stmt->bindValue(2, $thumb, SQLITE3_TEXT);
  $stmt->bindValue(3, $webp, SQLITE3_TEXT);
  $stmt->bindValue(4, $caption, SQLITE3_TEXT);
  $stmt->bindValue(5, $exif_date ?: null, SQLITE3_TEXT);
  $stmt->bindValue(6, $mod_date, SQLITE3_TEXT);
  $stmt->bindValue(7, $tags, SQLITE3_TEXT);
  $stmt->bindValue(8, $category, SQLITE3_TEXT);
  $stmt->bindValue(9, $hash, SQLITE3_TEXT);
  $stmt->execute();

  imagedestroy($src);
  imagedestroy($thumb_img);
}

}
echo "Import complete.";
?>
