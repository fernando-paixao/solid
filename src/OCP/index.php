<?php

require_once 'Rectangle.php';
require_once 'Circle.php';
require_once 'AreaCalculator.php';

// Create different shapes
$rectangle = new Rectangle(5, 3);
$circle = new Circle(2);
$anotherRectangle = new Rectangle(4, 6);

// Calculate total area using the area calculator
$calculator = new AreaCalculator();
$shapes = [$rectangle, $circle, $anotherRectangle];
$totalArea = $calculator->calculateTotalArea($shapes);

echo "Total area of all shapes: " . $totalArea . "\n";

// Demonstrate extensibility - we can add new shapes without modifying existing code
class Triangle implements ShapeInterface
{
    private float $base;
    private float $height;

    public function __construct(float $base, float $height)
    {
        $this->base = $base;
        $this->height = $height;
    }

    public function area(): float
    {
        return 0.5 * $this->base * $this->height;
    }
}

$triangle = new Triangle(4, 5);
$shapesWithTriangle = [$rectangle, $circle, $anotherRectangle, $triangle];
$totalAreaWithTriangle = $calculator->calculateTotalArea($shapesWithTriangle);

echo "Total area including triangle: " . $totalAreaWithTriangle . "\n";