<?php
class Controller {
 function home():void{View::render('list',['articles'=>(new Article)->all()]);}
 function about():void{View::render('about');}
 function show(string $id):void{$a=(new Article)->find($id);if(!$a){http_response_code(404);View::render('missing');return;}View::render('show',['article'=>$a]);}
}
