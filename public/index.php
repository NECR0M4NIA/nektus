<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>

<?php

require_once __DIR__ . '/../app/core/Router.php';

$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

Router::route($url);

?>