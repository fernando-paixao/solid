<?php

class AreaCalculator
{
    public function calculateArea($shape)
    {
        // This method should work with any shape that extends Rectangle
        // According to LSP, we should be able to substitute a Square for a Rectangle
        // without breaking the functionality
        return $shape->getArea();
    }
    
    public function calculateMultipleAreas($shapes)
    {
        $totalArea = 0;
        foreach ($shapes as $shape) {
            // This demonstrates LSP - any shape that extends Rectangle can be used here
            $totalArea += $this->calculateArea($shape);
        }
        return $totalArea;
    }
}