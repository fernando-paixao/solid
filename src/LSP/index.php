<?php
require_once __DIR__ . '/Rectangle.php';
require_once __DIR__ . '/Square.php';
require_once __DIR__ . '/AreaCalculator.php';

echo "<h2>Liskov Substitution Principle (LSP) Example</h2>";
echo "<p>The Liskov Substitution Principle states that objects of a superclass should be replaceable with objects of its subclasses without breaking the application.</p>";

// Create shapes
$rectangle = new Rectangle(5, 3);
$square = new Square(4);

// Test with rectangle
echo "<h3>Rectangle:</h3>";
echo "Initial area (5x3): " . $rectangle->getArea() . "<br>";
$rectangle->setWidth(6);
$rectangle->setHeight(2);
echo "After changing dimensions (6x2): " . $rectangle->getArea() . "<br>";

// Test with square - this should work the same way as rectangle
echo "<h3>Square:</h3>";
echo "Initial area (4x4): " . $square->getArea() . "<br>";
$square->setWidth(5); // This should set both width and height to 5
echo "After changing width to 5: " . $square->getArea() . "<br>";
echo "Width: " . $square->getWidth() . ", Height: " . $square->getHeight() . "<br>";

// Demonstrating LSP - using AreaCalculator with different shapes
echo "<h3>Using AreaCalculator (demonstrating LSP):</h3>";
$calculator = new AreaCalculator();

echo "Rectangle area via calculator: " . $calculator->calculateArea($rectangle) . "<br>";
echo "Square area via calculator: " . $calculator->calculateArea($square) . "<br>";

// Multiple shapes calculation
$shapes = [$rectangle, $square, new Square(3), new Rectangle(2, 7)];
echo "Total area of all shapes: " . $calculator->calculateMultipleAreas($shapes) . "<br>";

echo "<h3>Key Point:</h3>";
echo "<p>Notice that we can use Square wherever we expect a Rectangle, and the behavior remains consistent.</p>";
echo "<p>This demonstrates the Liskov Substitution Principle - subclasses can replace their parent classes without affecting the correctness of the program.</p>";