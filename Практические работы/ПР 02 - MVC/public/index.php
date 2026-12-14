<?php
require __DIR__.'/../src/Router.php';
require __DIR__.'/../src/Article.php';
require __DIR__.'/../src/View.php';
require __DIR__.'/../src/Controller.php';
$r=new Router();$c=new Controller();
$r->get('/',[$c,'home']);$r->get('/about',[$c,'about']);
$r->get('/article/{id}',[$c,'show']);
$r->dispatch($_SERVER['REQUEST_METHOD'],$_SERVER['REQUEST_URI']);
