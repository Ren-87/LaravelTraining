<?php

class Category
{
    public $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function display()
    {
        echo "Category: " . $this->name;
    }
}