<?php require dirname(__DIR__).'/db.php';pageStart('Каталог книжных товаров');
foreach(db()->query('SELECT name,slug FROM categories ORDER BY id') as $c) echo '<p><a href="/category/'.h($c['slug']).'">'.h($c['name']).'</a></p>';
pageEnd();
