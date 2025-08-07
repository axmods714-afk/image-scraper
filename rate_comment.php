<?php
session_start();
$image = $_POST['image'];
$rating = intval($_POST['rating']);
$comment = trim($_POST['comment']);
if (!$image || $rating < 1 || $rating > 5) exit("Invalid input.");
$ratings = json_decode(file_get_contents("ratings.json"), true);
$comments = json_decode(file_get_contents("comments.json"), true);
$ratings[$image][] = $rating;
if ($comment) $comments[$image][] = $comment;
file_put_contents("ratings.json", json_encode($ratings, JSON_PRETTY_PRINT));
file_put_contents("comments.json", json_encode($comments, JSON_PRETTY_PRINT));
header("Location: index.php");
exit;

?>