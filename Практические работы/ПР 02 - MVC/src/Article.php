<?php
class Article {
 function all():array {return json_decode(file_get_contents(__DIR__.'/../data/articles.json'),true,512,JSON_THROW_ON_ERROR);}
 function find(string $id):?array {foreach($this->all() as $a){if((string)$a['id']===$id)return $a;}return null;}
}
