<?php

require './vendor/autoload.php';

use Abdallah\Pms\Classes\Database;
use Abdallah\Pms\Classes\ProductRepository;

// require 'classes/Products.php';

$page = $_GET['page'] ?? 'products';
$page = explode('&',$page)[0];

$db = new Database;
$pdo = $db->connect();
// var_dump($pdo);

$stmt = $pdo->prepare("CREATE TABLE IF NOT EXISTS `users`(
`id` INT PRIMARY KEY AUTO_INCREMENT,
`name` VARCHAR(255) NOT NULL,
`email` VARCHAR(255) NOT NULL,
`phone` CHAR(15)
)");
$stmt->execute();

$stmt = $pdo->prepare('CREATE TABLE IF NOT EXISTS products(
id int PRIMARY KEY AUTO_INCREMENT,
name VARCHAR(255) NOT NULL,
price DECIMAL(10,2) NOT NULL,
brand VARCHAR(255) NULL,
description VARCHAR(255) NOT NULL,
image VARCHAR(255) NOT NULL,
discount DECIMAL(2,2) NULL
)');
$stmt->execute();

// repo object
$repo = new ProductRepository($pdo);

// $stmt = $pdo->prepare("INSERT INTO users(name,email,phone) VALUES(?,?,?)");
// $stmt->execute(['Abdallah', 'abdallah@gmail.com', '01204267500']);


// $repo->create('Laptop', 10000, 'Dell',  'Gaming Laptop', 'laptop.jpeg',  0.2);
// $p1 = $repo->find(1);
// var_dump($p1);


// routing
$route = match($page){
    'home' => '',
    'products' => './views/products.php',
    'cart' => './views/cart.php',
    'create-product' => './views/create_product.php',
    'edit-product' => './views/update_product.php'
};


include './inc/header.php';
include $route;
include './inc/footer.php';























// Positional Placeholder
// $stmt = $pdo->prepare("INSERT INTO users(name) VALUES(?)");
// $stmt->execute(["Ali"]);

// Named Placeholder
// $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
// $stmt->execute([$email]);

// Query
// $stmt = $pdo->query("SELECT * FROM users");
// $data = $stmt->fetchAll();

// exec
// $count = $pdo->exec("DELETE FROM users WHERE id = 5");