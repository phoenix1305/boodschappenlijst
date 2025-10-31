<?php
require 'Database.php';
require __DIR__ . '/../functions.php'; 
require __DIR__ . '/../Validator.php';

$config = require __DIR__ . '/../config.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $errors = [];

    if (!Validator::string($_POST['name'], 1, 100)) {
        $errors['name'] = 'A name of no more than 100 characters is required.';
    }
    if (!Validator::number($_POST['quantity'], 1, 100)) {
        $errors['quantity'] = 'A quantity between 1 and 100 is required.';
    }

    if (!Validator::decimal($_POST['unit_price'], 0.01, 100.00)) {
        $errors['unit_price'] = 'A unit price between 0.01 and 100.00 is required.';
    }

    $db = new Database($config['db']);

    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $unit_price = $_POST['unit_price'];

    if (empty($errors)) {
     
        $db->query('INSERT INTO groceries (name, quantity, unit_price) VALUES (:name, :quantity, :unit_price)', [
        'name' => $name,
        'quantity' => $quantity,
        'unit_price' => $unit_price
    ]);
}

}



require __DIR__ . '/../views/create.view.php';
