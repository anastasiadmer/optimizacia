<?php
require dirname(__DIR__).'/db.php';
// Учебная локальная административная форма; не публиковать без авторизации.
session_start();$_SESSION['csrf']??=bin2hex(random_bytes(32));$pdo=db();$cats=$pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();$errors=[];
$name=trim((string)($_POST['name']??''));$slug=trim((string)($_POST['slug']??''));$price=$_POST['price']??'';$desc=trim((string)($_POST['description']??''));$category=(int)($_POST['category_id']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??'')))$errors[]='Недействительный токен формы';
 if(!in_array($category,array_column($cats,'id'),false))$errors[]='Выберите категорию';
 if($name===''||strlen($name)>400)$errors[]='Укажите название';
 if(!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug)||strlen($slug)>100)$errors[]='Некорректный слаг';
 if(!is_numeric($price)||!is_finite((float)$price)||(float)$price<=0)$errors[]='Цена должна быть больше нуля';
 $q=$pdo->prepare('SELECT 1 FROM products WHERE slug=?');$q->execute([$slug]);if($q->fetchColumn())$errors[]='Такой слаг уже существует';
 if(!$errors){try{$pdo->prepare('INSERT INTO products(category_id,name,slug,price,description) VALUES(?,?,?,?,?)')->execute([$category,$name,$slug,(float)$price,$desc]);header('Location: /product/'.rawurlencode($slug),true,303);exit;}catch(PDOException $e){$errors[]='Не удалось сохранить товар';}}
}
pageStart('Добавление товара');foreach($errors as $error)echo '<p role="alert">'.h($error).'</p>';
?><form method="post"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><label>Категория <select name="category_id" required><option value="">Выберите категорию</option><?php foreach($cats as $c):?><option value="<?=h($c['id'])?>" <?=$category==(int)$c['id']?'selected':''?>><?=h($c['name'])?></option><?php endforeach;?></select></label><label>Название <input name="name" required value="<?=h($name)?>"></label><label>Слаг <input name="slug" pattern="[a-z0-9]+(-[a-z0-9]+)*" required value="<?=h($slug)?>"></label><label>Цена <input name="price" type="number" min="0.01" step="0.01" required value="<?=h($price)?>"></label><label>Описание <textarea name="description"><?=h($desc)?></textarea></label><button>Сохранить</button></form><?php pageEnd();
