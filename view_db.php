<head>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    $('#datatable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        responsive: true,
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
    });
});
</script>

<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AX ImageScraper</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body><?php include 'menu.php'; ?><div class="container mt-3">
<table class="table table-striped table-dark" id=\"datatable\"><thead><tr><th>ID</th><th>Image</th><th>Page</th></tr></thead><tbody>
<?php $db=new SQLite3('images.db');$res=$db->query('SELECT id, image_url, page_url, title, alt, downloaded, width, height, format FROM images');
while($r=$res->fetchArray(SQLITE3_ASSOC)){echo"<tr><td>{$r['id']}</td>".
"<td><a href='{$r['image_url']}' target='_blank'>IMG</a></td>".
"<td><a href='{$r['page_url']}' target='_blank'>PAGE</a></td></tr>";} ?>
</tbody></table></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script><footer class='text-center text-muted p-3'>Powered by AXMods • Termux AI Scraper</footer>
</body>