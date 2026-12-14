<h1>Статьи</h1><?php foreach($articles as $a): ?><article><h2><?=htmlspecialchars($a['title'])?></h2><a href="/article/<?= (int)$a['id']?>">Читать</a></article><?php endforeach;?>
