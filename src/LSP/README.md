# Liskov Substitution Principle (LSP) Implementation

## Overview
The Liskov Substitution Principle states that objects of a superclass should be replaceable with objects of its subclasses without breaking the application. In other words, child classes should behave in the same way as their parent class when used polymorphically.

## Classes Implemented

### ShapeInterface
- Defines the contract that all shapes must follow
- Ensures consistent behavior across all shape implementations

### Rectangle
- Base class that implements ShapeInterface
- Has width and height properties that can be set independently

### Square
- Extends Rectangle while maintaining the square property (width = height)
- Overrides setWidth and setHeight to ensure the square property is maintained
- Properly implements the Liskov Substitution Principle by ensuring substitutability

### AreaCalculator
- Demonstrates LSP by working with any shape that implements ShapeInterface
- Can calculate area for any shape without knowing the specific type

## Key Points Demonstrated
1. Square can be substituted wherever Rectangle is expected
2. When using setWidth() or setHeight() on a Square, both dimensions change to maintain the square property
3. The AreaCalculator works with both Rectangle and Square objects without modification
4. All implementations follow the ShapeInterface contract

## Running the Example
Execute `php src/LSP/index.php` to see the LSP principle in action.