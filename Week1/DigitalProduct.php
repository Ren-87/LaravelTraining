<?php 
require_once "Product.php";
class DigitalProduct extends Product {
    public $fileSize;

    public function __construct($name, $price, $fileSize)
{
    parent::__construct($name, $price);
    $this->fileSize = $fileSize;
}
    public function display()
    {
        parent::display();
        echo "<br>File Size: " . $this->fileSize . " MB";
    }
}