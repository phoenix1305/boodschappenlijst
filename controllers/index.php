<?php 

require 'Database.php';
require __DIR__ . '/../functions.php';    

$config = require __DIR__ . '/../config.php';

$db = new Database($config['db']);

$products = $db->query("select * from groceries")->fetchAll();

$total = totalCost($products);

function totalCost(array $items) 
{
    if ($items === null) {
        return 0;
    }

    return array_reduce($items, function ($carry, $product) {
        return $carry + $product["unit_price"] * $product["quantity"];
    }, 0);
}


require __DIR__ . '/../views/index.view.php';


?>