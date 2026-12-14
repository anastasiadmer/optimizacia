<?php
require __DIR__.'/db.php';
if (!is_dir(__DIR__.'/data')) mkdir(__DIR__.'/data', 0770, true);
db()->exec(file_get_contents(__DIR__.'/schema.sql'));
echo "SQLite initialized
";
