<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AX ImageScraper</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body><?php include 'menu.php'; ?><div class="container mt-3"><ul class="list-group">
<?php $it=new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__));
foreach($it as$f){if($f->isFile()){ $rel=substr($f->getPathname(),strlen(__DIR__)+1);
echo"<li class='list-group-item'><a href='$rel'>".htmlspecialchars($rel)."</a></li>";}}
?></ul></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script><footer class='text-center text-muted p-3'>Powered by AXMods • Termux AI Scraper</footer>
</body>