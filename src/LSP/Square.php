<?php
require_once __DIR__ . '/Rectangle.php';

class Square extends Rectangle implements ShapeInterface
{
    public function __construct($side)
    {
        parent::__construct($side, $side);
    }

    public function setWidth($width)
    {
        $this->width = $width;
        $this->height = $width; // Maintain square property
    }

    public function setHeight($height)
    {
        $this->width = $height; // Maintain square property
        $this->height = $height;
    }

    // Override setters to ensure the square property is maintained
    public function setSide($side)
    {
        $this->width = $side;
        $this->height = $side;
    }
}