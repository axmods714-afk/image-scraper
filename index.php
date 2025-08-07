<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AX ImageScraper</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body><?php include 'menu.php'; ?><div class="container mt-3">
<?php $folders=json_decode(file_get_contents('downloaded_images/folders.json'),true);
foreach($folders as$f=>$u){echo"<h3>".htmlspecialchars($u)."</h3><div class='row'>";
foreach(glob("downloaded_images/$f/*.jpg")as$img){
$m=json_decode(file_get_contents(pathinfo($img,PATHINFO_DIRNAME).'/'.pathinfo($img,PATHINFO_FILENAME).'.json'),true);
echo"<div class='col-md-4'><div class='card mb-3'><img src='$img' class='card-img-top'>".
"<div class='card-body'><p><strong>Title:</strong>".htmlspecialchars($m['title'])."</p>".
"<p><strong>Size:</strong>{$m['width']}x{$m['height']} ({$m['megapixels']}MP)</p></div></div></div>";}
echo"</div>";} ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script><footer class='text-center text-muted p-3'>Powered by AXMods • Termux AI Scraper</footer>
</body>