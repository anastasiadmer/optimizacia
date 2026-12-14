<?php
// Альтернативная модель для MySQL: не подключена в локальной демонстрации.
class ArticlePDO { public function __construct(private PDO $pdo){} public function all():array{return $this->pdo->query('SELECT id,title,content FROM articles ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);}public function find(string $id):?array{$q=$this->pdo->prepare('SELECT id,title,content FROM articles WHERE id = ?');$q->execute([$id]);return $q->fetch(PDO::FETCH_ASSOC)?:null;}}
