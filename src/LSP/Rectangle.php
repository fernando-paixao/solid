<?php
require_once __DIR__ . '/ShapeInterface.php';

class Rectangle implements ShapeInterface
{
    protected $width;
    protected $height;

    public function __construct($width = 0, $height = 0)
    {
        $this->width = $width;
        $this->height = $height;
    }

    public function setWidth($width)
    {
        $this->width = $width;
    }

    public function setHeight($height)
    {
        $this->height = $height;
    }

    public function getWidth()
    {
        return $this->width;
    }

    public function getHeight()
    {
        return $this->height;
    }

    public function getArea()
    {
        return $this->width * $this->height;
    }
}