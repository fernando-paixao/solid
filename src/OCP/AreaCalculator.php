<?php

require_once 'ShapeInterface.php';

class AreaCalculator
{
    public function calculateTotalArea(array $shapes): float
    {
        $totalArea = 0;
        
        foreach ($shapes as $shape) {
            if ($shape instanceof ShapeInterface) {
                $totalArea += $shape->area();
            }
        }
        
        return $totalArea;
    }
}