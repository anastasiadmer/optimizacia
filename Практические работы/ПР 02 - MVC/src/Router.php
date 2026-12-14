<?php
class Router {
 private array $routes=[];
 function get(string $path, callable $handler):void {$this->routes['GET'][$path]=$handler;}
 function post(string $path, callable $handler):void {$this->routes['POST'][$path]=$handler;}
 function dispatch(string $method,string $uri):void {
  $path=rtrim(parse_url($uri,PHP_URL_PATH),'/')?:'/';$known=false;
  foreach($this->routes as $verb=>$routes)foreach($routes as $pattern=>$handler){
   $regex=str_replace('\{id\}','([0-9]+)',preg_quote($pattern,'~'));
   if(preg_match('~^'.$regex.'$~D',$path,$m)){$known=true;if($verb===$method){array_shift($m);$handler(...$m);return;}}
  }
  http_response_code($known?405:404);echo $known?'405: Method Not Allowed':'404: Not Found';
 }
}
