<?php
require 'db.php';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
if($q!==''){
  $s = $x->prepare("SELECT id,title,content,author,created_at FROM posts WHERE title LIKE ? OR content LIKE ?");
  $k = "%".$q."%";
  $s->execute([$k,$k]);
  $rows = $s->fetchAll(PDO::FETCH_ASSOC);
}else{
  $s = $x->query("SELECT id,title,content,author,created_at FROM posts ORDER BY id DESC");
  $rows = $s->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Search Posts</title>
<style>
body{font-family:Arial;background:#f4f5f8;padding:30px}
.box{max-width:700px;margin:auto;background:white;padding:20px;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.08)}
input[type=text]{width:100%;padding:10px;border:1px solid #ccc;border-radius:8px;font-size:15px}
.post{margin-top:20px;padding:15px;border:1px solid #e5e7eb;border-radius:10px;background:#fafafa}
.title{font-size:18px;font-weight:600;margin-bottom:6px}
.author{font-size:13px;color:#4b5563}
</style>
</head>
<body>
<div class="box">
<form method="get">
<input type="text" name="q" placeholder="Search posts..." value="<?=htmlspecialchars($q,ENT_QUOTES)?>">
</form>
<?php if(count($rows)>0): ?>
<?php foreach($rows as $r): ?>
<div class="post">
<div class="title"><?=htmlspecialchars($r['title'])?></div>
<div class="author"><?=htmlspecialchars($r['author'])?></div>
<div><?=htmlspecialchars($r['content'])?></div>
</div>
<?php endforeach; ?>
<?php else: ?>
<p>No results found</p>
<?php endif; ?>
</div>
</body>
</html>
