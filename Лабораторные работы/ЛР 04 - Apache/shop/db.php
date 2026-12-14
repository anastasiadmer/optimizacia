<?php
function db(): PDO {
    $pdo = new PDO('sqlite:' . __DIR__ . '/data/shop.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys=ON');
    return $pdo;
}
function h($value): string {return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');}
function pageStart(string $title): void {echo '<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($title).'</title><style>body{font:18px system-ui;max-width:740px;margin:40px auto;padding:16px}label{display:block;margin:12px 0}input,select,textarea,button{font:inherit;padding:8px;max-width:100%}</style></head><body><nav><a href="/">Каталог</a> | <a href="/admin/add-product">Добавить товар</a></nav><h1>'.h($title).'</h1>';}
function pageEnd():void{echo '</body></html>';}
function notFound(): never {http_response_code(404);pageStart('Страница не найдена');echo '<p>Проверьте адрес.</p>';pageEnd();exit;}
