<?php

class Product
{
    private $name;
    private $price;

    public function __construct($name, $price)
    {
        $this->name = $name;
        $this->price = $price;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getPrice()
    {
        return $this->price;
    }
    public function setPrice($price)
{
    if ($price > 0)
    {
        $this->price = $price;
    }
    else
    {
        echo "Invalid price!";
    }
}

    public function display()
    {
        echo "Product: " . $this->name . "<br>";
        echo "Price: " . $this->price;
    }
}