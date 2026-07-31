<?php

require_once "Product.php";
require_once "Category.php";
require_once "DigitalProduct.php";

$product = new Product("Laptop", 5000);
$product->setPrice(-500);
$digitalProduct = new DigitalProduct("Laravel Course", 200, "2 GB");

$product->display();

echo "<br><br>";

$digitalProduct->display();